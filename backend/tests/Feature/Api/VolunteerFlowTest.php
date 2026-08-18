<?php

use App\Enums\VolunteerApplicationStatus;
use App\Models\Volunteer;
use App\Models\VolunteerApplication;
use App\Notifications\VolunteerApplicationUpdated;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    seedRbac();
});

it('accepts a volunteer application from the public site', function () {
    $this->postJson('/api/v1/volunteer-applications', [
        'first_name' => 'John',
        'last_name' => 'Ochieng',
        'email' => 'john@example.com',
        'phone' => '+256772000123',
        'country' => 'UG',
        'date_of_birth' => now()->subYears(25)->toDateString(),
        'occupation' => 'Teacher',
        'skills' => ['First Aid', 'Counseling'],
        'availability' => ['Weekends'],
        'why_volunteer' => 'I want to give back.',
    ])->assertStatus(201)
        ->assertJsonPath('data.status', 'new')
        ->assertJsonPath('data.first_name', 'John');

    expect(VolunteerApplication::where('email', 'john@example.com')->exists())->toBeTrue();
});

it('rejects applicants younger than 18', function () {
    $this->postJson('/api/v1/volunteer-applications', [
        'first_name' => 'Teen',
        'last_name' => 'Test',
        'email' => 'teen@example.com',
        'date_of_birth' => now()->subYears(16)->toDateString(),
    ])->assertStatus(422)
        ->assertJsonValidationErrors('date_of_birth');
});

it('requires an email', function () {
    $this->postJson('/api/v1/volunteer-applications', [
        'first_name' => 'John',
        'last_name' => 'Ochieng',
        'date_of_birth' => now()->subYears(25)->toDateString(),
    ])->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

it('lets a manager approve an application and create the volunteer record', function () {
    Notification::fake();

    $manager = userWithRole('volunteer_manager');
    Sanctum::actingAs($manager);

    $application = VolunteerApplication::factory()->create(['status' => 'new']);

    $this->putJson("/api/v1/admin/volunteers/applications/{$application->id}/review", [
        'status' => 'approved',
        'review_notes' => 'Great fit.',
    ])->assertOk()
        ->assertJsonPath('data.status', 'approved')
        ->assertJsonPath('data.review_notes', 'Great fit.');

    expect($application->fresh()->status)->toBe(VolunteerApplicationStatus::Approved->value)
        ->and(Volunteer::where('application_id', $application->id)->exists())->toBeTrue()
        ->and(Volunteer::where('application_id', $application->id)->first()->status)->toBe('active');

    Notification::assertSentTo($application, VolunteerApplicationUpdated::class);
});

it('does not create a volunteer record on rejection', function () {
    $manager = userWithRole('volunteer_manager');
    Sanctum::actingAs($manager);

    $application = VolunteerApplication::factory()->create(['status' => 'new']);

    $this->putJson("/api/v1/admin/volunteers/applications/{$application->id}/review", [
        'status' => 'rejected',
        'review_notes' => 'No longer needed.',
    ])->assertOk()
        ->assertJsonPath('data.status', 'rejected');

    expect(Volunteer::where('application_id', $application->id)->count())->toBe(0);
});

it('blocks staff without volunteer permissions from reviewing', function () {
    $donationManager = userWithRole('donation_manager');
    Sanctum::actingAs($donationManager);

    $application = VolunteerApplication::factory()->create(['status' => 'new']);

    $this->putJson("/api/v1/admin/volunteers/applications/{$application->id}/review", [
        'status' => 'approved',
    ])->assertStatus(403);
});

it('lists applications with status filtering for managers', function () {
    $manager = userWithRole('volunteer_manager');
    Sanctum::actingAs($manager);

    VolunteerApplication::factory()->count(2)->create(['status' => 'new']);
    VolunteerApplication::factory()->create(['status' => 'approved']);

    $this->getJson('/api/v1/admin/volunteers/applications')
        ->assertOk()
        ->assertJsonPath('meta.total', 3);

    $this->getJson('/api/v1/admin/volunteers/applications?status=approved')
        ->assertOk()
        ->assertJsonPath('meta.total', 1);
});
