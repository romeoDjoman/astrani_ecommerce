<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Illuminate\Support\Facades\Log;

class StripePaymentGateway implements PaymentGatewayInterface
{
    public function initializePayment(Order $order, array $lineItems): array
    {
        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
        
        $stripeKey = env('STRIPE_SECRET_KEY');
        if (empty($stripeKey) || str_contains($stripeKey, 'placeholder')) {
            // Local dev bypass
            $order->status = \App\Enums\OrderStatus::Paid->value;
            $order->save();
            return ['url' => env('FRONTEND_URL', 'http://localhost:3000') . '/success?session_id=local_bypass_' . $order->id];
        }

        try {
            $checkoutSession = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => env('FRONTEND_URL', 'http://localhost:3000') . '/success?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => env('FRONTEND_URL', 'http://localhost:3000') . '/cancel',
                'metadata' => [
                    'order_id' => $order->id,
                ],
                'shipping_address_collection' => [
                    'allowed_countries' => ['FR', 'IT', 'BE', 'CH', 'CI', 'SN', 'US'],
                ],
            ]);

            return ['url' => $checkoutSession->url];
        } catch (\Exception $e) {
            Log::error('Stripe Session Error: ' . $e->getMessage());
            throw new \Exception('Erreur lors de la création de la session Stripe. Vérifiez vos clés API.');
        }
    }

    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = env('STRIPE_WEBHOOK_SECRET');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload, $sigHeader, $endpointSecret
            );
        } catch(\UnexpectedValueException $e) {
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch(\Stripe\Exception\SignatureVerificationException $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        if ($event->type == 'checkout.session.completed') {
            $session = $event->data->object;
            $orderId = $session->metadata->order_id ?? null;
            
            if ($orderId) {
                $order = Order::find($orderId);
                if ($order && $order->status !== \App\Enums\OrderStatus::Paid) {
                    $order->status = \App\Enums\OrderStatus::Paid->value;
                    $order->transaction_reference = $session->id;
                    
                    // Extract customer details
                    $customerDetails = $session->customer_details;
                    if ($customerDetails) {
                        $order->billing_name = $customerDetails->name ?? 'Unknown';
                        $order->billing_email = $customerDetails->email ?? 'Unknown';
                        $order->billing_phone = $customerDetails->phone ?? 'Unknown';
                        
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
                    Log::info("Order {$orderId} marked as paid via Stripe.");

                    \Illuminate\Support\Facades\Mail::to($order->billing_email)
                        ->send(new \App\Mail\OrderConfirmation($order));
                        
                    $adminEmail = env('ADMIN_EMAIL', 'admin@astrani.com');
                    \Illuminate\Support\Facades\Mail::to($adminEmail)
                        ->send(new \App\Mail\AdminNewOrder($order));
                }
            }
        }

        return response()->json(['status' => 'success'], 200);
    }
}
