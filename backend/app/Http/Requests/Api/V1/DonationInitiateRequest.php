<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\DonationFrequency;
use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DonationInitiateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:1000'],
            'currency' => ['sometimes', 'string', 'size:3'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'payment_gateway' => ['sometimes', 'string', 'in:flutterwave,pesapal,manual'],
            'frequency' => ['sometimes', Rule::enum(DonationFrequency::class)],
            'is_recurring' => ['sometimes', 'boolean'],
            'impact_program_id' => ['nullable', 'integer', Rule::exists('programs', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'first_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'size:2'],
            'is_anonymous' => ['sometimes', 'boolean'],
            'dedication' => ['nullable', 'string', 'max:500'],
        ];
    }
}
