<?php

namespace App\Http\Resources\V1;

use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamMemberResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'position' => $this->position,
            'department' => $this->department,
            'bio' => $this->bio,
            'email' => $this->email,
            'phone' => $this->phone,
            'socials' => $this->socials,
            'is_board_member' => $this->is_board_member,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'photo' => Media::first($this->resource, 'photo'),
            'created_at' => $this->created_at,
        ];
    }
}
