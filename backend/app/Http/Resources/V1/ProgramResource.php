<?php

namespace App\Http\Resources\V1;

use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgramResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'description' => $this->description,
            'objectives' => $this->objectives,
            'activities' => $this->activities,
            'is_active' => $this->is_active,
            'is_featured' => $this->is_featured,
            'sort_order' => $this->sort_order,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'published_at' => $this->published_at,
            'cover' => Media::first($this->resource, 'cover'),
            'brochure' => Media::first($this->resource, 'brochure'),
            'gallery' => Media::all($this->resource, 'gallery'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
