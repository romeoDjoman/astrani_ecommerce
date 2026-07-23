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
        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        $lineItems = [];
        $orderItemsMetadata = []; // We will pass this to Stripe metadata

        $subtotal = 0;

        $exchange_rate = 1;
        $currency = $request->input('currency', 'FCFA');
        $locale = $request->input('locale', 'fr');

        if ($currency !== 'FCFA') {
            try {
                // Fetch real-time global exchange rate
                $response = \Illuminate\Support\Facades\Http::timeout(5)->get('https://api.exchangerate-api.com/v4/latest/XOF');
                if ($response->successful()) {
                    $rates = $response->json()['rates'] ?? [];
                    if (isset($rates[$currency])) {
                        $exchange_rate = $rates[$currency];
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Exchange rate API failed, falling back to local DB.', ['error' => $e->getMessage()]);
            }

            // Fallback to local DB or hardcoded rates if API fails
            if ($exchange_rate === 1) {
                $rateRecord = \App\Models\CurrencyRate::where('code', $currency)->first();
                if ($rateRecord) {
                    $exchange_rate = $rateRecord->rate;
                } else {
                    if ($currency === 'EUR') {
                        $exchange_rate = 1 / 655.957;
                    } elseif ($currency === 'USD') {
                        $exchange_rate = 1 / 600;
                    }
                }
            }
        }

        foreach ($items as $item) {
            $article = Article::find($item['product_id']);
            
            if (!$article) {
                return response()->json(['error' => "Product not found: {$item['product_id']}"], 404);
            }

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

            $stripeKey = env('STRIPE_SECRET_KEY');
            if (empty($stripeKey) || str_contains($stripeKey, 'placeholder')) {
                // You can update the order status to paid here
                $order->status = \App\Enums\OrderStatus::Paid->value;
                $order->save();
                return response()->json(['url' => env('FRONTEND_URL', 'http://localhost:3000') . '/success?session_id=local_bypass_' . $order->id]);
            }

            $sessionData = [
                // 'payment_method_types' => ['card'], // Removed: Now managed via Stripe Dashboard (Dynamic Payment Methods)
                // This allows the user to disable "Link" directly from their Stripe Dashboard Settings.
                'line_items' => $lineItems,
                'mode' => 'payment',
                'customer_email' => $user->email,
                'success_url' => env('FRONTEND_URL', 'http://localhost:3000') . '/success?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => env('FRONTEND_URL', 'http://localhost:3000') . '/cart',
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
        $endpointSecret = env('STRIPE_WEBHOOK_SECRET');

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

                    $order->save();
                    Log::info("Order {$orderId} marked as paid.");

                    // Send confirmation email to customer
                    \Illuminate\Support\Facades\Mail::to($order->billing_email)
                        ->send(new \App\Mail\OrderConfirmation($order));
                        
                    // Send notification email to admin
                    $adminEmail = env('ADMIN_EMAIL', 'admin@astrani.com');
                    \Illuminate\Support\Facades\Mail::to($adminEmail)
                        ->send(new \App\Mail\AdminNewOrder($order));
                }
            }
        }

        return response()->json(['status' => 'success'], 200);
    }
}
