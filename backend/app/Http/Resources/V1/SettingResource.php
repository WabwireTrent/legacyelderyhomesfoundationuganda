<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'key' => $this->key,
            'value' => $this->when($request->user()?->can('settings.view'), $this->typedValue()),
            'group' => $this->group,
            'type' => $this->type,
            'is_public' => $this->is_public,
        ];
    }
}
