<?php

namespace App\Http\Resources\V1;

use App\Enums\ContactStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => $this->status,
            'status_label' => ContactStatus::tryFrom($this->status)?->label(),
            'reply_notes' => $this->reply_notes,
            'replied_at' => $this->replied_at,
            'replier' => $this->whenLoaded('replier', fn () => [
                'id' => $this->replier->id,
                'name' => $this->replier->name,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
