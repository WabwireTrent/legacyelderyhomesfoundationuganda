<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', Setting::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'key' => ['required', 'string', 'max:255', Rule::unique('settings', 'key')->ignore($this->route('setting'))],
            'value' => ['nullable'],
            'group' => ['sometimes', 'string', 'max:255'],
            'type' => ['sometimes', Rule::in(['string', 'integer', 'boolean', 'json'])],
            'is_public' => ['sometimes', 'boolean'],
        ];
    }
}
