<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DjamoPaymentGateway implements PaymentGatewayInterface
{
    public function initializePayment(Order $order, array $lineItems): array
    {
        // Placeholder pour l'intégration de Djamo (ou CinetPay, Wave, etc.)
        Log::info("Initialisation du paiement Djamo pour la commande {$order->id}");

        // Dans une vraie implémentation, on appellerait l'API Djamo ici
        // et on retournerait l'URL de paiement ou les informations nécessaires.
        
        // Simuler un paiement pour le développement/tests
        return [
            // On peut rediriger vers une page temporaire ou simuler un succès
            'url' => env('FRONTEND_URL', 'http://localhost:3000') . '/success?session_id=djamo_bypass_' . $order->id
        ];
    }

    public function handleWebhook(Request $request)
    {
        // Placeholder pour gérer le webhook de Djamo
        // Ex: vérification de la signature HMAC
        
        // Simuler la validation
        $orderId = $request->input('order_id');
        if ($orderId) {
            $order = Order::find($orderId);
            if ($order && $order->status !== \App\Enums\OrderStatus::Paid) {
                $order->status = \App\Enums\OrderStatus::Paid->value;
                $order->transaction_reference = $request->input('transaction_id', uniqid('djamo_'));
                $order->save();
                Log::info("Order {$order->id} marked as paid via Djamo.");
            }
        }

        return response()->json(['status' => 'success'], 200);
    }
}
