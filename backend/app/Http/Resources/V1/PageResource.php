<?php

namespace App\Http\Resources\V1;

use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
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
            'body' => $this->body,
            'template' => $this->template,
            'is_published' => $this->is_published,
            'published_at' => $this->published_at,
            'sort_order' => $this->sort_order,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'hero' => Media::first($this->resource, 'hero'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
