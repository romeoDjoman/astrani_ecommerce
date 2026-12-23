<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CheckoutRequest;
use App\Models\Article;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PromoCode;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;
use CinetPay\CinetPay;
use CinetPay\Country;
use CinetPay\Currency;
use CinetPay\Language;
use CinetPay\Request\CreatePaymentRequest;

class CheckoutController extends Controller
{
    public function createSession(CheckoutRequest $request)
    {
        $order = null;
        $items = $request->input('items', []);
        $paymentProvider = $request->input('payment_provider', 'cinetpay');
        
        if (empty($items)) {
            return response()->json(['error' => 'Cart is empty'], 400);
        }

        $lineItems = [];
        $orderItemsMetadata = [];

        $subtotal = 0;

        $exchange_rate = 1;
        $currency = $request->input('currency', 'FCFA');
        $locale = $request->input('locale', 'fr');

        if ($currency !== 'FCFA') {
            $exchangeRateService = new \App\Services\ExchangeRateService();
            $exchange_rate = $exchangeRateService->getRate($currency);
        }

        if ($paymentProvider === 'jeko' && $currency !== 'FCFA') {
            return response()->json(['error' => 'Le paiement Mobile Money Jèko est actuellement disponible en FCFA uniquement.'], 422);
        }

        $productIds = array_column($items, 'product_id');
        $articles = Article::whereIn('id', $productIds)->get()->keyBy('id');

        // Verify stock for all items before processing
        foreach ($items as $item) {
            $article = $articles->get($item['product_id']);
            if (!$article) {
                return response()->json(['error' => "Produit introuvable : {$item['product_id']}"], 404);
            }
            if ($article->stock !== null && $article->stock < $item['quantity']) {
                return response()->json([
                    'error' => "Stock insuffisant pour \"" . $article->nom . "\". Disponible : {$article->stock}, demandé : {$item['quantity']}",
                    'product_id' => $article->id,
                    'available_stock' => $article->stock,
                ], 422);
            }
        }

        foreach ($items as $item) {
            $article = $articles->get($item['product_id']);

            $item_price_converted = round($article->prix * $exchange_rate, 2);
            $subtotal += $item_price_converted * $item['quantity'];

            $orderItemsMetadata[] = [
                'product_id' => $article->id,
                'quantity' => $item['quantity'],
                'item_price' => $item_price_converted,
                'item_size' => $item['size'] ?? null,
                'item_color' => $item['color'] ?? null,
                'item_name' => $article->nom,
            ];
        }

        try {
            $discountAmount = 0;
            $appliedPromoCode = null;

            if ($request->filled('promo_code')) {
                $codeStr = strtoupper(trim($request->promo_code));
                $promo = PromoCode::where('code', $codeStr)->first();

                if ($promo && $promo->is_active && (!$promo->expiry_date || !Carbon::parse($promo->expiry_date)->isPast())) {
                    if (!$promo->min_cart_value || $subtotal >= $promo->min_cart_value) {
                        $appliedPromoCode = $promo->code;
                        if ($promo->type === 'percentage') {
                            $discountAmount = ($subtotal * $promo->value) / 100;
                        } elseif ($promo->type === 'fixed') {
                            $discountAmount = $promo->value;
                        }

                        if ($discountAmount > $subtotal) {
                            $discountAmount = $subtotal;
                        }
                    }
                }
            }

            $total = $subtotal - $discountAmount;
            
            $user = $request->user();
            $customer = $request->input('customer');
            $billingData = $request->input('billing_address', []);
            $shippingData = $request->input('shipping_address', []);
            $billingPhone = $billingData['phone'] ?? ($user?->phone ?? '0000000000');
            $trackingNumber = 'ASTR-' . strtoupper(\Illuminate\Support\Str::random(10));
            $checkoutToken = \Illuminate\Support\Str::random(64);
            $frontendUrl = rtrim((string) config('services.astrani.frontend_url'), '/');
            $returnQuery = http_build_query([
                'session_id' => $trackingNumber,
                'checkout_token' => $checkoutToken,
            ]);
            $successUrl = $frontendUrl . '/success?' . $returnQuery;
            $failedUrl = $frontendUrl . '/cancel?' . $returnQuery;

            // Update user addresses
            if ($user && !empty($billingData)) {
                $user->address = $billingData['line1'] ?? $user->address;
                $user->city = $billingData['city'] ?? $user->city;
                $user->postal_code = $billingData['postal_code'] ?? $user->postal_code;
                $user->country = $billingData['country'] ?? $user->country;
                $user->phone = $billingData['phone'] ?? $user->phone;
                
                if (!empty($shippingData)) {
                    $existingAddresses = is_array($user->addresses) ? $user->addresses : json_decode($user->addresses ?? '[]', true);
                    $existingAddresses['last_shipping'] = $shippingData;
                    $user->addresses = $existingAddresses; 
                }
                
                $user->save();
            }

            $order = Order::create([
                'tracking_number' => $trackingNumber,
                'session_id' => session()->getId() ?? uniqid('guest_'),
                'checkout_access_token' => $checkoutToken,
                'user_id' => $user?->id,
                'billing_name' => trim($customer['firstname'] . ' ' . $customer['lastname']),
                'billing_prenom' => $customer['firstname'],
                'billing_email' => $customer['email'],
                'billing_phone' => $billingPhone,
                'shipping_address' => json_encode($shippingData),
                'payment_method' => $paymentProvider,
                'payment_provider' => $paymentProvider,
                'order_subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'order_total' => $total,
                'currency' => $currency,
                'exchange_rate' => $exchange_rate,
                'locale' => $locale,
                'promo_code' => $appliedPromoCode,
                'status' => \App\Enums\OrderStatus::Pending->value,
                'order_date' => now(),
            ]);

            foreach ($orderItemsMetadata as $oi) {
                OrderItem::create(array_merge($oi, ['order_id' => $order->id]));
            }

            if ($paymentProvider === 'jeko') {
                $payment = (new \App\Services\Payment\JekoPaymentGateway())->createRedirectPayment(
                    reference: $trackingNumber,
                    amountCents: (int) round($total * 100),
                    method: $request->input('jeko_payment_method', 'wave'),
                    successUrl: $successUrl,
                    errorUrl: $failedUrl,
                );

                $order->update([
                    'transaction_reference' => $payment['id'] ?? null,
                    'payment_details' => json_encode(['jeko_payment_request_id' => $payment['id'] ?? null]),
                ]);

                return response()->json(['url' => $payment['redirectUrl']]);
            }

            $cinetpayApiKey = config('services.cinetpay.api_key');
            $cinetpayApiPassword = config('services.cinetpay.api_password');
            $isSandbox = config('services.cinetpay.sandbox');

            // Bypass for local development if keys are not set
            if (app()->environment('testing') || empty($cinetpayApiKey) || str_contains($cinetpayApiKey, 'YOUR_API_KEY') || empty($cinetpayApiPassword)) {
                $order->status = \App\Enums\OrderStatus::Paid->value;
                $order->save();
                return response()->json(['url' => $successUrl]);
            }

            $isEur = $currency === 'EUR';
            $cinetpayCurrency = $isEur ? Currency::XOF : ($currency === 'FCFA' ? Currency::XOF : Currency::from($currency));
            $unitAmount = $isEur ? (int)round($total * 655.957) : (int)round($total);

            // Initialize CinetPay SDK
            $cinetpay = $isSandbox 
                ? CinetPay::sandbox(apiKey: $cinetpayApiKey, apiPassword: $cinetpayApiPassword, country: Country::IvoryCoast)
                : CinetPay::production(apiKey: $cinetpayApiKey, apiPassword: $cinetpayApiPassword, country: Country::IvoryCoast);

            $paymentRequest = new CreatePaymentRequest(
                currency: $cinetpayCurrency,
                merchantTransactionId: $trackingNumber,
                amount: $unitAmount,
                successUrl: $successUrl,
                failedUrl: $failedUrl,
                notifyUrl: url('/api/webhooks/cinetpay'),
                language: Language::French,
                designation: 'Achat sur ASTRANI',
                clientFirstName: $customer['firstname'],
                clientLastName: $customer['lastname'],
                clientEmail: $customer['email'],
                clientPhoneNumber: ($billingPhone && str_starts_with($billingPhone, '+225')) ? $billingPhone : null,
                extra: $isEur ? ['alternative_currency' => 'EUR'] : [],
            );

            $payment = $cinetpay->payments()->create($paymentRequest);

            $order->update([
                'transaction_reference' => $payment->transactionId,
                'payment_details' => json_encode([
                    'cinetpay_notify_token' => $payment->notifyToken,
                    'cinetpay_payment_token' => $payment->paymentToken,
                ]),
            ]);

            return response()->json(['url' => $payment->paymentUrl]);

        } catch (\Exception $e) {
            Log::error('Checkout Session Error: ' . $e->getMessage(), ['tracking_number' => $order?->tracking_number]);
            $order?->update(['payment_error' => \Illuminate\Support\Str::limit($e->getMessage(), 255)]);

            $message = 'Impossible d’initialiser le paiement. Réessayez dans quelques instants.';
            if (str_contains(strtolower($e->getMessage()), 'withlisted') || str_contains(strtolower($e->getMessage()), 'whitelist')) {
                $message = 'Le prestataire de paiement refuse temporairement l’accès du serveur. Notre équipe a été alertée.';
            }

            return response()->json(['error' => $message], 502);
        }
    }

    public function webhook(Request $request)
    {
        // CinetPay V3 sends a JSON payload. We extract the transaction ID.
        $payload = $request->json()->all();
        $merchantTransactionId = $payload['merchant_transaction_id'] ?? $payload['cpm_trans_id'] ?? null;
        
        if (!$merchantTransactionId) {
            return response()->json(['error' => 'Missing merchant_transaction_id'], 400);
        }

        $order = Order::where('tracking_number', $merchantTransactionId)
            ->where('payment_provider', 'cinetpay')
            ->first();
        $details = json_decode($order?->payment_details ?? '[]', true) ?: [];
        $expectedNotifyToken = $details['cinetpay_notify_token'] ?? null;
        $receivedNotifyToken = $payload['notify_token'] ?? null;

        if (!$order || !is_string($expectedNotifyToken) || !is_string($receivedNotifyToken)
            || !hash_equals($expectedNotifyToken, $receivedNotifyToken)) {
            Log::warning('Rejected CinetPay webhook: invalid notification token.', ['reference' => $merchantTransactionId]);
            return response()->json(['error' => 'Invalid notification token'], 401);
        }

        $this->verifyCinetPayTransaction($merchantTransactionId);

        // Always return success to acknowledge receipt to CinetPay
        return response()->json(['status' => 'success'], 200);
    }

    public function jekoWebhook(Request $request)
    {
        $secret = config('services.jeko.webhook_secret');
        $signature = $request->header('Jeko-Signature');
        $rawPayload = $request->getContent();

        if (blank($secret) || blank($signature) || !hash_equals(hash_hmac('sha256', $rawPayload, $secret), strtolower($signature))) {
            Log::warning('Rejected Jèko webhook: invalid signature.');
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        if ($request->header('Jeko-Event') !== 'TRANSACTION_COMPLETED') {
            return response()->json(['status' => 'ignored']);
        }

        $payload = $request->json()->all();
        $reference = data_get($payload, 'transactionDetails.reference');
        if (blank($reference) || data_get($payload, 'transactionType') !== 'payment') {
            return response()->json(['status' => 'ignored']);
        }

        $order = Order::where('tracking_number', $reference)->where('payment_provider', 'jeko')->first();
        if (!$order) {
            Log::warning('Jèko webhook for an unknown order.', ['reference' => $reference]);
            return response()->json(['status' => 'ignored']);
        }

        if (data_get($payload, 'status') !== 'success') {
            Log::info('Jèko payment did not succeed.', ['reference' => $reference, 'status' => data_get($payload, 'status')]);
            return response()->json(['status' => 'received']);
        }

        if ($order->status !== \App\Enums\OrderStatus::Paid) {
            $order->update([
                'status' => \App\Enums\OrderStatus::Paid,
                'transaction_reference' => data_get($payload, 'id'),
                'amount_paid' => $order->order_total,
                'payment_details' => json_encode(['jeko_transaction_id' => data_get($payload, 'id'), 'payment_method' => data_get($payload, 'paymentMethod')]),
            ]);

            foreach ($order->items as $orderItem) {
                $product = Article::find($orderItem->product_id);
                if ($product && $product->stock !== null) {
                    $product->decrement('stock', min($product->stock, $orderItem->quantity));
                }
            }

            \Illuminate\Support\Facades\Mail::to($order->billing_email)->send(new \App\Mail\OrderConfirmation($order));
            \Illuminate\Support\Facades\Mail::to(config('services.astrani.admin_email'))->send(new \App\Mail\AdminNewOrder($order));
        }

        return response()->json(['status' => 'received']);
    }

    public function verifyPayment(Request $request)
    {
        $trackingNumber = $request->input('session_id');
        if (!$trackingNumber) {
            return response()->json(['error' => 'Missing session_id'], 400);
        }

        $order = Order::where('tracking_number', $trackingNumber)
            ->where('user_id', $request->user()->id)
            ->first();
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        if ($order->status === \App\Enums\OrderStatus::Paid->value) {
            return response()->json(['status' => 'paid']);
        }

        $status = $this->verifyCinetPayTransaction($trackingNumber);

        return response()->json(['status' => $status === 'ACCEPTED' ? 'paid' : 'pending']);
    }

    public function status(Request $request, string $trackingNumber)
    {
        $order = Order::where('tracking_number', $trackingNumber)
            ->firstOrFail();

        $checkoutToken = $request->query('checkout_token');
        if (!is_string($checkoutToken) || !is_string($order->checkout_access_token)
            || !hash_equals($order->checkout_access_token, $checkoutToken)) {
            abort(403);
        }

        return response()->json([
            'status' => $order->status->value,
            'payment_provider' => $order->payment_provider,
        ]);
    }

    private function verifyCinetPayTransaction($transactionId)
    {
        $cinetpayApiKey = config('services.cinetpay.api_key');
        $cinetpayApiPassword = config('services.cinetpay.api_password');
        $isSandbox = config('services.cinetpay.sandbox');
        
        if (empty($cinetpayApiKey) || str_contains($cinetpayApiKey, 'YOUR_API_KEY') || empty($cinetpayApiPassword)) {
            return 'PENDING';
        }

        try {
            $cinetpay = $isSandbox 
                ? CinetPay::sandbox(apiKey: $cinetpayApiKey, apiPassword: $cinetpayApiPassword, country: Country::IvoryCoast)
                : CinetPay::production(apiKey: $cinetpayApiKey, apiPassword: $cinetpayApiPassword, country: Country::IvoryCoast);

            // Fetch canonical payment status from CinetPay API
            $payment = $cinetpay->payments()->find($transactionId);
            $paymentStatus = $payment->status; // enum or string representation

            if ($payment->isSuccessful()) {
                $order = Order::where('tracking_number', $transactionId)->first();
                
                if ($order && $order->status !== \App\Enums\OrderStatus::Paid->value) {
                    $order->status = \App\Enums\OrderStatus::Paid->value;
                    
                    // Decrement stock for each ordered item
                    foreach ($order->items as $orderItem) {
                        $product = Article::find($orderItem->product_id);
                        if ($product && $product->stock !== null) {
                            $product->stock = max(0, $product->stock - $orderItem->quantity);
                            $product->save();
                        }
                    }

                    $order->save();
                    Log::info("Order {$transactionId} marked as paid via CinetPay.");

                    // Generate permanent PDF Invoice
                    try {
                        $order->load(['items', 'statusHistories']);
                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('invoices.order', ['order' => $order]);
                        \Illuminate\Support\Facades\Storage::disk('public')->put("invoices/order_{$order->id}.pdf", $pdf->output());
                    } catch (\Exception $e) {
                        Log::error("Failed to generate PDF for order {$order->id}: " . $e->getMessage());
                    }

                    // Send confirmation email to customer
                    \Illuminate\Support\Facades\Mail::to($order->billing_email)
                        ->send(new \App\Mail\OrderConfirmation($order));
                        
                    // Send notification email to admin
                    $adminEmail = config('services.astrani.admin_email');
                    \Illuminate\Support\Facades\Mail::to($adminEmail)
                        ->send(new \App\Mail\AdminNewOrder($order));
                }
                return 'ACCEPTED';
            } else {
                Log::warning("Order {$transactionId} received CinetPay status: " . $paymentStatus);
                return $paymentStatus;
            }
        } catch (\Exception $e) {
            Log::error("CinetPay Verify Exception: " . $e->getMessage());
        }

        return 'ERROR';
    }
}
