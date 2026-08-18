<?php

namespace App\Services\Payments;

use App\Models\Donation;

/**
 * Contract for payment providers. Implementations must translate a
 * Donation into a provider-specific payment intent and know how to
 * verify settlement later.
 */
interface PaymentGateway
{
    /**
     * Machine-readable provider name (must match Donation.payment_gateway).
     */
    public function name(): string;

    /**
     * Create a payment intent for the given (pending) donation.
     */
    public function createPaymentIntent(Donation $donation): PaymentIntent;

    /**
     * Verify whether a payment actually settled with the provider.
     */
    public function verifyPayment(Donation $donation): PaymentVerification;

    /**
     * Parse a provider webhook into a verification result.
     */
    public function verifyWebhookPayload(array $payload): PaymentVerification;
}
