<?php

namespace App\Http\Resources\V1;

use App\Enums\VolunteerApplicationStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VolunteerApplicationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'country' => $this->country,
            'date_of_birth' => $this->date_of_birth,
            'occupation' => $this->occupation,
            'skills' => $this->skills,
            'interests' => $this->interests,
            'availability' => $this->availability,
            'why_volunteer' => $this->why_volunteer,
            'emergency_contact_name' => $this->emergency_contact_name,
            'emergency_contact_phone' => $this->emergency_contact_phone,
            'status' => $this->status,
            'status_label' => VolunteerApplicationStatus::tryFrom($this->status)?->label(),
            'review_notes' => $this->review_notes,
            'reviewed_at' => $this->reviewed_at,
            'applicant' => new UserResource($this->whenLoaded('applicant')),
            'reviewer' => new UserResource($this->whenLoaded('reviewer')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
