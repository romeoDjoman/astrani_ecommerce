<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use App\Models\Article;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Log;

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

        foreach ($items as $item) {
            $article = Article::find($item['product_id']);
            
            if (!$article) {
                return response()->json(['error' => "Product not found: {$item['product_id']}"], 404);
            }

            // Real price from DB (in FCFA)
            // Note: Stripe requires price in smallest currency unit, but for EUR it's cents.
            // If the user's stripe is in EUR, we might need to convert. 
            // We assume the DB price is FCFA and we'll process in EUR for Stripe if needed, or XOF.
            // Let's use EUR for Stripe for simplicity, using the conversion 1 EUR = 655.957 FCFA
            $priceEUR = round($article->prix / 655.957, 2);
            $subtotal += $article->prix * $item['quantity'];

            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => $article->nom,
                        'description' => "Taille: " . ($item['size'] ?? 'N/A') . " - Couleur: " . ($item['color'] ?? 'N/A'),
                    ],
                    'unit_amount' => (int)($priceEUR * 100), // in cents
                ],
                'quantity' => $item['quantity'],
            ];

            $orderItemsMetadata[] = [
                'product_id' => $article->id,
                'quantity' => $item['quantity'],
                'item_price' => $article->prix,
                'item_size' => $item['size'] ?? null,
                'item_color' => $item['color'] ?? null,
            ];
        }

        try {
            // Encode metadata so we can read it in the webhook
            $metadataPayload = json_encode($orderItemsMetadata);
            // Stripe metadata has a 500 character limit per key. 
            // Better approach: Create the Order in DB as "pending", and pass order_id in metadata.
            
            $user = $request->user();
            $currency = $request->input('currency', 'FCFA');
            $locale = $request->input('locale', 'fr');

            $order = Order::create([
                'session_id' => session()->getId() ?? uniqid('guest_'),
                'user_id' => $user->id,
                'billing_name' => 'Pending',
                'billing_prenom' => 'Pending',
                'billing_email' => $user->email ?? 'pending@example.com',
                'billing_phone' => $user->phone ?? '000',
                'shipping_address' => '{}',
                'payment_method' => 'stripe',
                'order_subtotal' => $subtotal,
                'order_total' => $subtotal,
                'currency' => $currency,
                'locale' => $locale,
                'order_status' => 'pending',
                'order_date' => now(),
            ]);

            foreach ($orderItemsMetadata as $oi) {
                OrderItem::create(array_merge($oi, ['order_id' => $order->id]));
            }

            $stripeKey = env('STRIPE_SECRET_KEY');
            if (empty($stripeKey) || str_contains($stripeKey, 'placeholder')) {
                // Local dev bypass
                $order->order_status = 'paid';
                $order->save();
                return response()->json(['url' => env('FRONTEND_URL', 'http://localhost:3000') . '/success?session_id=local_bypass_' . $order->id]);
            }

            $checkoutSession = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => env('FRONTEND_URL', 'http://localhost:3000') . '/success?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => env('FRONTEND_URL', 'http://localhost:3000') . '/cancel',
                'metadata' => [
                    'order_id' => $order->id,
                ],
                // Collect shipping info
                'shipping_address_collection' => [
                    'allowed_countries' => ['FR', 'IT', 'BE', 'CH', 'CI', 'SN'],
                ],
            ]);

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
                    $order->order_status = 'paid';
                    
                    // Extract customer details from Stripe Session
                    $customerDetails = $session->customer_details;
                    if ($customerDetails) {
                        $order->billing_name = $customerDetails->name ?? 'Unknown';
                        $order->billing_email = $customerDetails->email ?? 'Unknown';
                        $order->billing_phone = $customerDetails->phone ?? 'Unknown';
                        
                        // Extract address
                        if (isset($customerDetails->address)) {
                            $order->shipping_address = json_encode([
                                'line1' => $customerDetails->address->line1,
                                'line2' => $customerDetails->address->line2,
                                'city' => $customerDetails->address->city,
                                'postal_code' => $customerDetails->address->postal_code,
                                'country' => $customerDetails->address->country,
                            ]);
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
