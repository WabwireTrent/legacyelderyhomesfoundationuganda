<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\DonationInitiateRequest;
use App\Http\Requests\Api\V1\DonationVerifyRequest;
use App\Http\Resources\V1\DonationResource;
use App\Models\Donation;
use App\Services\DonationService;
use Illuminate\Http\JsonResponse;

class DonationController extends Controller
{
    public function __construct(private readonly DonationService $donations) {}

    /**
     * Create a pending donation and ask the gateway for a payment intent.
     */
    public function initiate(DonationInitiateRequest $request): JsonResponse
    {
        $data = $request->validated();

        if (! isset($data['payment_gateway'])) {
            $data['payment_gateway'] = $this->gatewayFor($data['payment_method']);
        }

        $donation = $this->donations->initiate($data, $request->user());

        return (new DonationResource($donation))->response()->setStatusCode(201);
    }

    /**
     * Verify settlement with the provider for the referenced donation.
     */
    public function verify(DonationVerifyRequest $request): JsonResponse
    {
        $donation = Donation::query()
            ->where('transaction_reference', $request->string('transaction_reference'))
            ->firstOrFail();

        $donation = $this->donations->verifyAndSettle($donation);

        return (new DonationResource($donation))->response();
    }

    /**
     * Donor-facing donation detail (owner or staff with permission).
     */
    public function show(Donation $donation): JsonResponse
    {
        $this->authorize('view', $donation);

        return (new DonationResource($donation->load('impactProgram')))->response();
    }

    protected function gatewayFor(string $paymentMethod): string
    {
        $method = PaymentMethod::from($paymentMethod);

        return in_array($method, [PaymentMethod::BankTransfer, PaymentMethod::Cash], true)
            ? 'manual'
            : 'flutterwave';
    }
}
