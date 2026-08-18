<?php

namespace App\Services\Payments;

/**
 * Result of creating a payment intent. `data` is provider-specific
 * (redirect URL, checkout payload, or manual instructions).
 */
final readonly class PaymentIntent
{
    public function __construct(
        public string $kind, // 'redirect' | 'payload' | 'manual'
        public array $data,
        public string $reference,
    ) {}
}
