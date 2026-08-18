<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Active volunteer profile created after application approval.
 */
#[Fillable(['application_id', 'user_id', 'first_name', 'last_name', 'email', 'phone', 'country', 'skills', 'interests', 'availability', 'emergency_contact_name', 'emergency_contact_phone', 'status', 'joined_at'])]
class Volunteer extends Model
{
    use SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'interests' => 'array',
            'availability' => 'array',
            'joined_at' => 'date',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(VolunteerApplication::class, 'application_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
