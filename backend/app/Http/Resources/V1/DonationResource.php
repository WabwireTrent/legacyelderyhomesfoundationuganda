<?php

namespace App\Http\Resources\V1;

use App\Enums\DonationFrequency;
use App\Enums\DonationStatus;
use App\Enums\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'transaction_reference' => $this->transaction_reference,
            'donor_first_name' => $this->donor_first_name,
            'donor_last_name' => $this->donor_last_name,
            'donor_email' => $this->donor_email,
            'donor_phone' => $this->donor_phone,
            'donor_address' => $this->donor_address,
            'donor_country' => $this->donor_country,
            'currency' => $this->currency,
            'amount' => $this->amount,
            'is_recurring' => $this->is_recurring,
            'frequency' => $this->frequency,
            'frequency_label' => DonationFrequency::tryFrom($this->frequency)?->label(),
            'payment_method' => $this->payment_method,
            'payment_method_label' => PaymentMethod::tryFrom($this->payment_method)?->label(),
            'payment_gateway' => $this->payment_gateway,
            'gateway_reference' => $this->gateway_reference,
            'payment_intent' => $this->payment_intent,
            'status' => $this->status,
            'status_label' => DonationStatus::tryFrom($this->status)?->label(),
            'is_anonymous' => $this->is_anonymous,
            'dedication' => $this->dedication,
            'receipt_no' => $this->receipt_no,
            'received_at' => $this->received_at,
            'notes' => $this->notes,
            'impact_program' => $this->whenLoaded('impactProgram', fn () => [
                'id' => $this->impactProgram->id,
                'slug' => $this->impactProgram->slug,
                'title' => $this->impactProgram->title,
            ]),
            'donor' => $this->whenLoaded('donor', fn () => [
                'id' => $this->donor->id,
                'name' => $this->donor->name,
                'email' => $this->donor->email,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
