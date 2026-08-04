<?php
/**
 * Payment Gateway controller scaffold.
 */
class PaymentGatewayController
{
    public static function initiateStkPush(array $payload): array
    {
        return [
            'status' => 'queued',
            'provider' => $payload['provider'] ?? 'mpesa',
            'phone' => $payload['phone'] ?? '',
        ];
    }
}
