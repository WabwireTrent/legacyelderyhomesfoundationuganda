<?php

namespace App\Services\Payments;

/**
 * Outcome of verifying a payment with a provider.
 */
final readonly class PaymentVerification
{
    public function __construct(
        public bool $paid,
        public string $providerReference,
        public array $raw = [],
    ) {}
}
