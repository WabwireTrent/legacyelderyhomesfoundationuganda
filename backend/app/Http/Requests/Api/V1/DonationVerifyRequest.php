<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DonationVerifyRequest extends FormRequest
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
            'transaction_reference' => [
                'required',
                'string',
                Rule::exists('donations', 'transaction_reference')->whereNull('deleted_at'),
            ],
        ];
    }
}
