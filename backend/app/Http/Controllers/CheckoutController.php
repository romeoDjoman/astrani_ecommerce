<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use App\Models\Article;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PromoCode;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class CheckoutController extends Controller
{
    public function createSession(Request $request)
    {
        $items = $request->input('items', []);
        
        if (empty($items)) {
            return response()->json(['error' => 'Cart is empty'], 400);
        }

        // Set Stripe API key
        Stripe::setApiKey(config('services.stripe.secret'));

        $lineItems = [];
        $orderItemsMetadata = []; // We will pass this to Stripe metadata

        $subtotal = 0;

        $exchange_rate = 1;
        $currency = $request->input('currency', 'FCFA');
        $locale = $request->input('locale', 'fr');

        if ($currency !== 'FCFA') {
            $exchangeRateService = new \App\Services\ExchangeRateService();
            $exchange_rate = $exchangeRateService->getRate($currency);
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

            $stripeCurrency = strtolower($currency === 'FCFA' ? 'xof' : $currency);
            $isZeroDecimal = in_array($stripeCurrency, ['xof', 'xaf', 'jpy', 'gnf', 'rwf', 'vuv', 'xpf', 'bif', 'djf', 'kmf', 'krw', 'mga', 'pyg', 'ugx', 'vnd', 'clp']);
            $unitAmount = $isZeroDecimal ? (int)round($item_price_converted) : (int)round($item_price_converted * 100);

            $lineItems[] = [
                'price_data' => [
                    'currency' => $stripeCurrency,
                    'product_data' => [
                        'name' => $article->nom,
                        'description' => "Taille: " . ($item['size'] ?? 'N/A') . " - Couleur: " . ($item['color'] ?? 'N/A'),
                    ],
                    'unit_amount' => $unitAmount,
                ],
                'quantity' => $item['quantity'],
            ];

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
            // Encode metadata so we can read it in the webhook
            $metadataPayload = json_encode($orderItemsMetadata);
            // Stripe metadata has a 500 character limit per key. 
            // Better approach: Create the Order in DB as "pending", and pass order_id in metadata.
            // Handle Promo Code
            $discountAmount = 0;
            $appliedPromoCode = null;
            $stripeCouponId = null;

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

                        // Create Stripe Coupon dynamically
                        if ($discountAmount > 0) {
                            $stripeCurrency = strtolower($currency === 'FCFA' ? 'xof' : $currency);
                            $isZeroDecimal = in_array($stripeCurrency, ['xof', 'xaf', 'jpy', 'gnf', 'rwf', 'vuv', 'xpf', 'bif', 'djf', 'kmf', 'krw', 'mga', 'pyg', 'ugx', 'vnd', 'clp']);
                            $couponAmount = $isZeroDecimal ? (int)round($discountAmount) : (int)round($discountAmount * 100);
                            
                            try {
                                $stripeCoupon = \Stripe\Coupon::create([
                                    'amount_off' => $couponAmount,
                                    'currency' => $stripeCurrency,
                                    'duration' => 'once',
                                    'name' => 'Promo: ' . $appliedPromoCode,
                                ]);
                                $stripeCouponId = $stripeCoupon->id;
                            } catch (\Exception $e) {
                                Log::error('Stripe Coupon Error: ' . $e->getMessage());
                            }
                        }
                    }
                }
            }

            $total = $subtotal - $discountAmount;
            
            $user = $request->user();
            // Get billing and shipping from request
            $billingData = $request->input('billing_address', []);
            $shippingData = $request->input('shipping_address', []);
            $billingPhone = $billingData['phone'] ?? ($user->phone ?? '000');
            $trackingNumber = 'ASTR-' . strtoupper(\Illuminate\Support\Str::random(8));

            // Mettre à jour l'adresse de l'utilisateur pour ses prochains achats
            if ($user && !empty($billingData)) {
                $user->address = $billingData['line1'] ?? $user->address;
                $user->city = $billingData['city'] ?? $user->city;
                $user->postal_code = $billingData['postal_code'] ?? $user->postal_code;
                $user->country = $billingData['country'] ?? $user->country;
                $user->phone = $billingData['phone'] ?? $user->phone;
                
                // On peut stocker l'adresse de livraison dans le champ JSON addresses si besoin
                if (!empty($shippingData)) {
                    $existingAddresses = is_array($user->addresses) ? $user->addresses : json_decode($user->addresses ?? '[]', true);
                    $existingAddresses['last_shipping'] = $shippingData;
                    $user->addresses = $existingAddresses; // Will be casted or saved as JSON
                }
                
                $user->save();
            }

            $order = Order::create([
                'tracking_number' => $trackingNumber,
                'session_id' => session()->getId() ?? uniqid('guest_'),
                'user_id' => $user->id,
                'billing_name' => $user->firstname . ' ' . $user->lastname,
                'billing_prenom' => $user->firstname ?? 'Pending',
                'billing_email' => $user->email ?? 'pending@example.com',
                'billing_phone' => $billingPhone,
                'shipping_address' => json_encode($shippingData),
                'payment_method' => 'stripe',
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

            $stripeKey = config('services.stripe.secret');
            if (empty($stripeKey) || str_contains($stripeKey, 'placeholder')) {
                // You can update the order status to paid here
                $order->status = \App\Enums\OrderStatus::Paid->value;
                $order->save();
                return response()->json(['url' => config('services.astrani.frontend_url') . '/success?session_id=local_bypass_' . $order->id]);
            }

            $sessionData = [
                // 'payment_method_types' => ['card'], // Removed: Now managed via Stripe Dashboard (Dynamic Payment Methods)
                // This allows the user to disable "Link" directly from their Stripe Dashboard Settings.
                'line_items' => $lineItems,
                'mode' => 'payment',
                'customer_email' => $user->email,
                'success_url' => config('services.astrani.frontend_url') . '/success?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => config('services.astrani.frontend_url') . '/cart',
                'metadata' => [
                    'order_id' => $order->id,
                ],
            ];

            if ($stripeCouponId) {
                $sessionData['discounts'] = [['coupon' => $stripeCouponId]];
            }

            $checkoutSession = StripeSession::create($sessionData);

            return response()->json(['url' => $checkoutSession->url]);
        } catch (\Exception $e) {
            Log::error('Stripe Session Error: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la création de la session Stripe. Vérifiez vos clés API.'], 500);
        }
    }

    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload, $sigHeader, $endpointSecret
            );
        } catch(\UnexpectedValueException $e) {
            // Invalid payload
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch(\Stripe\Exception\SignatureVerificationException $e) {
            // Invalid signature
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Handle the event
        if ($event->type == 'checkout.session.completed') {
            $session = $event->data->object;

            $orderId = $session->metadata->order_id ?? null;
            if ($orderId) {
                $order = Order::find($orderId);
                if ($order) {
                    $order->status = \App\Enums\OrderStatus::Paid->value;
                    
                    // Extract customer details from Stripe Session
                    $customerDetails = $session->customer_details;
                    if ($customerDetails) {
                        // Only update if missing, though we already set it earlier.
                        // We will avoid overwriting shipping_address to keep the custom one safe.
                        if (!isset($order->billing_name) || $order->billing_name === 'Pending') {
                            $order->billing_name = $customerDetails->name ?? 'Unknown';
                        }
                    }

                    // Decrement stock for each ordered item
                    foreach ($order->items as $orderItem) {
                        $product = Article::find($orderItem->product_id);
                        if ($product && $product->stock !== null) {
                            $product->stock = max(0, $product->stock - $orderItem->quantity);
                            $product->save();
                        }
                    }

                    $order->save();
                    Log::info("Order {$orderId} marked as paid.");

                    // Task 3.5: Generate permanent PDF Invoice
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
            }
        }

        return response()->json(['status' => 'success'], 200);
    }
}
