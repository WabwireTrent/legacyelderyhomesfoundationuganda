<?php

namespace App\Http\Requests\Api\V1;

use App\Models\GalleryAlbum;
use Illuminate\Foundation\Http\FormRequest;

class GalleryAlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        $model = $this->route('album');

        return $model
            ? $this->user()?->can('update', $model) ?? false
            : $this->user()?->can('create', GalleryAlbum::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'alpha_dash', 'max:255', 'unique:gallery_albums,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
