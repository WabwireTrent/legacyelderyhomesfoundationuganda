<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

/**
 * Volunteer application submission (inbox item).
 */
#[Fillable(['user_id', 'first_name', 'last_name', 'email', 'phone', 'country', 'date_of_birth', 'occupation', 'skills', 'interests', 'availability', 'why_volunteer', 'emergency_contact_name', 'emergency_contact_phone', 'status', 'reviewed_by', 'review_notes', 'reviewed_at'])]
class VolunteerApplication extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'skills' => 'array',
            'interests' => 'array',
            'availability' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
