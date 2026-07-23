<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    /**
     * Initializes the payment and returns the response (e.g., checkout URL or form data).
     *
     * @param Order $order
     * @param array $lineItems
     * @return array
     */
    public function initializePayment(Order $order, array $lineItems): array;

    /**
     * Handles the webhook/callback from the payment provider.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handleWebhook(Request $request);
}
