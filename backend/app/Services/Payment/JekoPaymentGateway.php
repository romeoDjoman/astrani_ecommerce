<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class JekoPaymentGateway
{
    public function createRedirectPayment(string $reference, int $amountCents, string $method, string $successUrl, string $errorUrl): array
    {
        $apiKey = config('services.jeko.api_key');
        $apiKeyId = config('services.jeko.api_key_id');
        $storeId = config('services.jeko.store_id');

        if (blank($apiKey) || blank($apiKeyId) || blank($storeId)) {
            throw new RuntimeException('Le paiement Jèko n’est pas encore configuré.');
        }

        $response = Http::acceptJson()
            ->withHeaders([
                'X-API-KEY' => $apiKey,
                'X-API-KEY-ID' => $apiKeyId,
            ])
            ->post(rtrim(config('services.jeko.base_url'), '/') . '/partner_api/payment_requests', [
                'storeId' => $storeId,
                'amountCents' => $amountCents,
                'currency' => 'XOF',
                'reference' => $reference,
                'paymentDetails' => [
                    'type' => 'redirect',
                    'data' => [
                        'paymentMethod' => $method,
                        'successUrl' => $successUrl,
                        'errorUrl' => $errorUrl,
                    ],
                ],
            ]);

        if ($response->failed() || blank($response->json('redirectUrl'))) {
            report(new RuntimeException('Jèko payment request failed: ' . $response->body()));
            throw new RuntimeException('Le service de paiement Mobile Money est indisponible. Veuillez réessayer ou choisir un autre moyen de paiement.');
        }

        return $response->json();
    }
}
