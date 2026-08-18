<?php

namespace App\Http\Resources\V1;

use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'author_name' => $this->author_name,
            'role' => $this->role,
            'organization' => $this->organization,
            'quote' => $this->quote,
            'rating' => $this->rating,
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'photo' => Media::first($this->resource, 'photo'),
            'created_at' => $this->created_at,
        ];
    }
}
