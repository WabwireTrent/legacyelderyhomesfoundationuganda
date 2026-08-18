<?php

namespace App\Services;

use App\Enums\DonationStatus;
use App\Events\DonationCompleted;
use App\Models\Donation;
use App\Models\DonationReceipt;
use App\Models\Program;
use App\Models\User;
use App\Services\Payments\PaymentGatewayException;
use App\Services\Payments\PaymentGatewayFactory;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DonationService
{
    public function __construct(private readonly PaymentGatewayFactory $gateways) {}

    /**
     * Create a pending donation and ask the payment gateway for a
     * payment intent. The reference is unique so the same intent can
     * never be created twice.
     *
     * @param  array<string, mixed>  $data
     */
    public function initiate(array $data, ?User $donor = null): Donation
    {
        return DB::transaction(function () use ($data, $donor) {
            $donation = Donation::query()->create([
                'donor_user_id' => $donor?->id,
                'impact_program_id' => $data['impact_program_id'] ?? null,
                'transaction_reference' => $this->generateTransactionReference(),
                'donor_first_name' => $data['first_name'] ?? $donor?->name,
                'donor_last_name' => $data['last_name'] ?? '',
                'donor_email' => $data['email'] ?? $donor?->email,
                'donor_phone' => $data['phone'] ?? $donor?->phone,
                'donor_country' => $data['country'] ?? $donor?->country,
                'currency' => strtoupper($data['currency'] ?? 'UGX'),
                'amount' => $data['amount'],
                'is_recurring' => (bool) ($data['is_recurring'] ?? false),
                'frequency' => $data['frequency'] ?? 'one_time',
                'payment_method' => $data['payment_method'],
                'payment_gateway' => $data['payment_gateway'] ?? 'manual',
                'is_anonymous' => (bool) ($data['is_anonymous'] ?? false),
                'dedication' => $data['dedication'] ?? null,
                'status' => DonationStatus::Pending->value,
            ]);

            if (filled($donation->impact_program_id) && ! Program::query()->whereKey($donation->impact_program_id)->where('is_active', true)->exists()) {
                throw new ModelNotFoundException('The earmarked program is not available.');
            }

            try {
                $intent = $this->gateways->for($donation)->createPaymentIntent($donation);
            } catch (PaymentGatewayException $e) {
                $donation->forceFill(['status' => DonationStatus::Failed->value])->save();
                Log::warning('Payment intent failed', ['donation' => $donation->id, 'error' => $e->getMessage()]);

                throw $e;
            }

            $donation->forceFill(['payment_intent' => [
                'kind' => $intent->kind,
                'data' => $intent->data,
                'reference' => $intent->reference,
            ]])->save();

            return $donation;
        });
    }

    /**
     * Confirm the donation settled. Idempotent: a completed donation
     * is never double-completed.
     */
    public function complete(Donation $donation, ?string $gatewayReference = null): Donation
    {
        if ($donation->status === DonationStatus::Completed->value) {
            return $donation;
        }

        return DB::transaction(function () use ($donation, $gatewayReference) {
            $receiptNo = $this->generateReceiptNumber();

            $donation->forceFill([
                'status' => DonationStatus::Completed->value,
                'gateway_reference' => $gatewayReference ?? $donation->gateway_reference,
                'receipt_no' => $receiptNo,
                'received_at' => now(),
            ])->save();

            DonationReceipt::query()->create([
                'donation_id' => $donation->id,
                'receipt_number' => $receiptNo,
                'issued_at' => now(),
            ]);

            DonationCompleted::dispatch($donation);

            return $donation;
        });
    }

    /**
     * Verify settlement with the provider, then complete or fail.
     */
    public function verifyAndSettle(Donation $donation): Donation
    {
        $gateway = $this->gateways->for($donation);
        $verification = $gateway->verifyPayment($donation);

        return $verification->paid
            ? $this->complete($donation, $verification->providerReference)
            : $this->markFailed($donation);
    }

    /**
     * Resolve a donation from a gateway webhook and settle it.
     */
    public function settleFromWebhook(string $gatewayName, array $payload): Donation
    {
        $gateway = $this->gateways->byName($gatewayName);
        $verification = $gateway->verifyWebhookPayload($payload);

        $donation = $this->findByGatewayReference($verification->providerReference)
            ?? $this->findByReference($payload['data']['tx_ref'] ?? null);

        if (! $donation) {
            throw new ModelNotFoundException('No donation matches the webhook payload.');
        }

        return $verification->paid
            ? $this->complete($donation, $verification->providerReference)
            : $this->markFailed($donation);
    }

    public function markFailed(Donation $donation): Donation
    {
        if ($donation->status === DonationStatus::Completed->value) {
            return $donation;
        }

        $donation->forceFill(['status' => DonationStatus::Failed->value])->save();

        return $donation;
    }

    public function markRefunded(Donation $donation): Donation
    {
        $donation->forceFill(['status' => DonationStatus::Refunded->value])->save();

        return $donation;
    }

    /**
     * Total successfully received donations, in the account currency.
     */
    public function totalReceived(): float
    {
        return (float) Donation::query()
            ->where('status', DonationStatus::Completed->value)
            ->sum('amount');
    }

    public function generateTransactionReference(): string
    {
        do {
            $reference = 'TXN-'.now()->format('ymd').'-'.strtoupper(Str::random(8));
        } while (Donation::query()->where('transaction_reference', $reference)->withTrashed()->exists());

        return $reference;
    }

    public function generateReceiptNumber(): string
    {
        do {
            $number = 'RCP-'.now()->format('Y').'-'.str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (Donation::query()->where('receipt_no', $number)->withTrashed()->exists());

        return $number;
    }

    protected function findByGatewayReference(string $reference): ?Donation
    {
        return Donation::query()->where('gateway_reference', $reference)->first();
    }

    protected function findByReference(?string $reference): ?Donation
    {
        if (blank($reference)) {
            return null;
        }

        return Donation::query()->where('transaction_reference', $reference)->first();
    }
}
