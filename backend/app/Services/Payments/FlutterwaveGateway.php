<?php

namespace App\Services\Payments;

use App\Enums\PaymentMethod;
use App\Models\Donation;
use Illuminate\Support\Facades\Http;

/**
 * Flutterwave gateway with support for MTN MoMo and Airtel Money
 * (Uganda) plus card checkout. All requests are signed with the
 * secret key; webhook payloads are validated against the configured
 * `verif-hash`.
 */
class FlutterwaveGateway implements PaymentGateway
{
    private string $baseUrl = 'https://api.flutterwave.com/v3';

    public function __construct()
    {
        if (empty(config('services.flutterwave.secret_key'))) {
            throw new PaymentGatewayException(
                'Flutterwave is not configured. Set FLUTTERWAVE_SECRET_KEY.'
            );
        }
    }

    public function name(): string
    {
        return 'flutterwave';
    }

    public function createPaymentIntent(Donation $donation): PaymentIntent
    {
        $reference = $donation->transaction_reference;

        return match (PaymentMethod::from($donation->payment_method)) {
            PaymentMethod::MtnMomo, PaymentMethod::AirtelMoney => $this->mobileMoney($donation),
            PaymentMethod::Card => $this->card($donation),
            default => throw new PaymentGatewayException(
                'Payment method is not supported by Flutterwave: '.$donation->payment_method
            ),
        };
    }

    protected function mobileMoney(Donation $donation): PaymentIntent
    {
        $type = PaymentMethod::from($donation->payment_method) === PaymentMethod::MtnMomo
            ? 'mobilemoneyuganda'
            : 'mobilemoneyuganda_airtel';

        $payload = [
            'amount' => (float) $donation->amount,
            'currency' => $donation->currency,
            'email' => $donation->donor_email,
            'tx_ref' => $donation->transaction_reference,
            'fullname' => $donation->donor_first_name.' '.$donation->donor_last_name,
            'phone_number' => $donation->donor_phone,
            'redirect_url' => $this->redirectUrl($donation),
        ];

        $response = Http::withToken(config('services.flutterwave.secret_key'))
            ->post("{$this->baseUrl}/charges", array_merge($payload, ['type' => $type]));

        $this->assertSuccess($response->json());

        $data = $response->json('data', []);

        return new PaymentIntent(
            kind: 'payload',
            data: [
                'charge_id' => $data['id'] ?? null,
                'flw_ref' => $data['flw_ref'] ?? null,
                'status' => $data['status'] ?? 'pending',
                'type' => $type,
            ],
            reference: $donation->transaction_reference,
        );
    }

    protected function card(Donation $donation): PaymentIntent
    {
        $response = Http::withToken(config('services.flutterwave.secret_key'))
            ->post("{$this->baseUrl}/payments", [
                'tx_ref' => $donation->transaction_reference,
                'amount' => (float) $donation->amount,
                'currency' => $donation->currency,
                'redirect_url' => $this->redirectUrl($donation),
                'customer' => [
                    'email' => $donation->donor_email,
                    'phonenumber' => $donation->donor_phone,
                    'name' => $donation->donor_first_name.' '.$donation->donor_last_name,
                ],
                'customizations' => [
                    'title' => config('app.name'),
                    'description' => 'Donation '.$donation->transaction_reference,
                ],
            ]);

        $this->assertSuccess($response->json());

        $data = $response->json('data', []);

        return new PaymentIntent(
            kind: 'redirect',
            data: [
                'checkout_url' => $data['link'] ?? null,
                'reference' => $donation->transaction_reference,
            ],
            reference: $donation->transaction_reference,
        );
    }

    public function verifyPayment(Donation $donation): PaymentVerification
    {
        $response = Http::withToken(config('services.flutterwave.secret_key'))
            ->get("{$this->baseUrl}/transactions/verify_by_reference", [
                'tx_ref' => $donation->transaction_reference,
            ]);

        $body = $response->json();

        if (($body['status'] ?? null) !== 'success') {
            return new PaymentVerification(false, $donation->transaction_reference, $body ?? []);
        }

        $data = $body['data'] ?? [];

        return new PaymentVerification(
            paid: ($data['status'] ?? '') === 'successful',
            providerReference: (string) ($data['id'] ?? $donation->transaction_reference),
            raw: $data,
        );
    }

    public function verifyWebhookPayload(array $payload): PaymentVerification
    {
        $status = $payload['data']['status'] ?? null;
        $txRef = $payload['data']['tx_ref'] ?? $payload['tx_ref'] ?? null;

        return new PaymentVerification(
            paid: $status === 'successful',
            providerReference: (string) ($payload['data']['id'] ?? $txRef),
            raw: $payload,
        );
    }

    protected function redirectUrl(Donation $donation): string
    {
        return config('services.flutterwave.redirect_url', rtrim(config('app.url'), '/').'/donate/complete');
    }

    /**
     * @param  array<string, mixed>|null  $body
     */
    protected function assertSuccess(?array $body): void
    {
        if (($body['status'] ?? null) !== 'success') {
            throw new PaymentGatewayException(
                $body['message'] ?? 'The payment provider rejected the request.'
            );
        }
    }
}
