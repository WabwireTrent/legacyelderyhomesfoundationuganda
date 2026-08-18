<?php

namespace App\Http\Resources\V1;

use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryMediaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'album_id' => $this->album_id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'is_featured' => $this->is_featured,
            'sort_order' => $this->sort_order,
            'file' => Media::first($this->resource, 'file'),
            'created_at' => $this->created_at,
        ];
    }
}
