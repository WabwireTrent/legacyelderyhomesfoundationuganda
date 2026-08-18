<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\VolunteerApplicationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VolunteerReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('application')) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(VolunteerApplicationStatus::class)],
            'review_notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
