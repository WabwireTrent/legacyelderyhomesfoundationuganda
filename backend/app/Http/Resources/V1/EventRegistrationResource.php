<?php

namespace App\Http\Resources\V1;

use App\Enums\EventRegistrationStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventRegistrationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'event_id' => $this->event_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'organization' => $this->organization,
            'notes' => $this->notes,
            'dietary_requirements' => $this->dietary_requirements,
            'status' => $this->status,
            'status_label' => EventRegistrationStatus::tryFrom($this->status)?->label(),
            'attended_at' => $this->attended_at,
            'created_at' => $this->created_at,
        ];
    }
}
