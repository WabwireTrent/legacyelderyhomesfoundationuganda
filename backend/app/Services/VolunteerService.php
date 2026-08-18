<?php

namespace App\Services;

use App\Enums\VolunteerApplicationStatus;
use App\Enums\VolunteerStatus;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\VolunteerApplication;
use App\Notifications\VolunteerApplicationUpdated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VolunteerService
{
    /**
     * Store a new application from the public multi-step form.
     *
     * @param  array<string, mixed>  $data
     */
    public function apply(array $data, ?User $user = null): VolunteerApplication
    {
        $application = VolunteerApplication::query()->create(array_merge($data, [
            'user_id' => $user?->id,
            'status' => VolunteerApplicationStatus::New->value,
        ]));

        Log::info('Volunteer application received', ['application' => $application->id]);

        return $application;
    }

    /**
     * Advance an application through the review workflow. Approving
     * creates the active Volunteer record.
     *
     * @param  array{status?: string, review_notes?: ?string}  $data
     */
    public function review(VolunteerApplication $application, array $data, ?User $reviewer = null): VolunteerApplication
    {
        $status = VolunteerApplicationStatus::from($data['status']);

        return DB::transaction(function () use ($application, $status, $data, $reviewer) {
            $application->forceFill([
                'status' => $status->value,
                'reviewed_by' => $reviewer?->id ?? $application->reviewed_by,
                'review_notes' => $data['review_notes'] ?? $application->review_notes,
                'reviewed_at' => now(),
            ])->save();

            if ($status === VolunteerApplicationStatus::Approved) {
                $this->activate($application);
            }

            $application->notify(new VolunteerApplicationUpdated($application));

            return $application;
        });
    }

    /**
     * Create the active volunteer profile from an approved application.
     */
    public function activate(VolunteerApplication $application): Volunteer
    {
        return Volunteer::query()->updateOrCreate(
            ['application_id' => $application->id],
            [
                'user_id' => $application->user_id,
                'first_name' => $application->first_name,
                'last_name' => $application->last_name,
                'email' => $application->email,
                'phone' => $application->phone,
                'country' => $application->country,
                'skills' => $application->skills,
                'interests' => $application->interests,
                'availability' => $application->availability,
                'emergency_contact_name' => $application->emergency_contact_name,
                'emergency_contact_phone' => $application->emergency_contact_phone,
                'status' => VolunteerStatus::Active->value,
                'joined_at' => now()->toDateString(),
            ],
        );
    }
}
