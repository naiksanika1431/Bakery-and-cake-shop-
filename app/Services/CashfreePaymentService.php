<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class CashfreePaymentService
{
    private function baseUrl(): string
    {
        return config('services.cashfree.environment') === 'production'
            ? 'https://api.cashfree.com/pg'
            : 'https://sandbox.cashfree.com/pg';
    }

    private function headers(): array
    {
        $appId = config('services.cashfree.app_id');
        $secretKey = config('services.cashfree.secret_key');

        if (empty($appId) || empty($secretKey)) {
            throw new RuntimeException('Cashfree credentials are not configured.');
        }

        return [
            'x-client-id' => $appId,
            'x-client-secret' => $secretKey,
            'x-api-version' => config('services.cashfree.api_version', '2025-01-01'),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }

    public function createOrder(array $data): array
    {
        $response = Http::withHeaders($this->headers())
            ->timeout(30)
            ->post($this->baseUrl() . '/orders', $data);

        if (!$response->successful()) {
            throw new RuntimeException(
                'Cashfree order creation failed: ' . $response->body()
            );
        }

        return $response->json();
    }

    public function getPayments(string $cashfreeOrderId): array
    {
        $response = Http::withHeaders($this->headers())
            ->timeout(30)
            ->get(
                $this->baseUrl() . '/orders/' .
                rawurlencode($cashfreeOrderId) . '/payments'
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Cashfree payment verification failed: ' . $response->body()
            );
        }

        return $response->json();
    }
}
