<?php

namespace App\Services\Payments;

use App\Models\Donation;
use App\Models\Setting;

/**
 * Manual / offline gateway. Used for bank transfers, cash and as the
 * development default. Produces payment instructions instead of a
 * redirect; settlement is confirmed by an admin in the CMS.
 */
class ManualGateway implements PaymentGateway
{
    public function name(): string
    {
        return 'manual';
    }

    public function createPaymentIntent(Donation $donation): PaymentIntent
    {
        $instructions = [
            'bank_name' => Setting::getPublic('donation.bank_name'),
            'account_name' => Setting::getPublic('donation.bank_account_name'),
            'account_number' => Setting::getPublic('donation.bank_account_number'),
            'currency' => $donation->currency,
            'amount' => $donation->amount,
        ];

        return new PaymentIntent(
            kind: 'manual',
            data: $instructions,
            reference: $donation->transaction_reference,
        );
    }

    public function verifyPayment(Donation $donation): PaymentVerification
    {
        return new PaymentVerification(
            paid: false,
            providerReference: $donation->transaction_reference,
        );
    }

    public function verifyWebhookPayload(array $payload): PaymentVerification
    {
        return new PaymentVerification(
            paid: false,
            providerReference: $payload['reference'] ?? 'manual',
        );
    }
}
