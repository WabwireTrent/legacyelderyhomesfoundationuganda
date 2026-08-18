<?php

namespace App\Http\Requests\Api\V1;

use App\Models\GalleryMedia;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GalleryMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $model = $this->route('gallery_media');

        return $model
            ? $this->user()?->can('update', $model) ?? false
            : $this->user()?->can('create', GalleryMedia::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'album_id' => ['nullable', 'integer', Rule::exists('gallery_albums', 'id')->whereNull('deleted_at')],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', Rule::in(['image', 'video'])],
            'is_featured' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
