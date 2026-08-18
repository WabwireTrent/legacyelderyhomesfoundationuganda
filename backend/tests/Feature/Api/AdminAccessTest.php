<?php

use App\Models\Donation;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    seedRbac();
});

it('blocks unauthenticated visitors from the admin area', function () {
    $this->getJson('/api/v1/admin/dashboard')->assertStatus(401);
    $this->getJson('/api/v1/admin/programs')->assertStatus(401);
});

it('blocks users without permissions from admin endpoints', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/v1/admin/programs')->assertStatus(403);
    $this->getJson('/api/v1/admin/dashboard')->assertStatus(403);
});

it('lets super admins reach the dashboard', function () {
    Sanctum::actingAs(userWithRole('super_admin'));

    $this->getJson('/api/v1/admin/dashboard')
        ->assertOk()
        ->assertJsonStructure([
            'stats' => ['totals', 'donation_series'],
            'contact_series',
            'recent',
        ]);
});

it('lets a content manager create and manage programs but not users', function () {
    Sanctum::actingAs(userWithRole('content_manager'));

    $this->postJson('/api/v1/admin/programs', [
        'title' => 'Elder Nutrition',
        'excerpt' => 'Daily balanced meals for elders',
        'description' => 'A nutrition support program.',
    ])->assertStatus(201)
        ->assertJsonPath('data.slug', 'elder-nutrition')
        ->assertJsonPath('data.is_active', true);

    $this->getJson('/api/v1/admin/users')->assertStatus(403);
    $this->getJson('/api/v1/admin/donations')->assertStatus(403);
});

it('lets a donation manager read donations but not users', function () {
    Donation::factory()->create(['status' => 'pending']);

    Sanctum::actingAs(userWithRole('donation_manager'));

    $this->getJson('/api/v1/admin/donations')->assertOk()->assertJsonPath('meta.total', 1);
    $this->getJson('/api/v1/admin/users')->assertStatus(403);
    $this->postJson('/api/v1/admin/programs', [
        'title' => 'Not Allowed',
        'description' => 'No create permission.',
    ])->assertStatus(403);
});

it('lets a volunteer manager review applications', function () {
    Sanctum::actingAs(userWithRole('volunteer_manager'));

    $this->getJson('/api/v1/admin/volunteers/applications')->assertOk();
    $this->getJson('/api/v1/admin/donations')->assertStatus(403);
});

it('lets a communications manager read contacts but not finances', function () {
    Sanctum::actingAs(userWithRole('communications_manager'));

    $this->getJson('/api/v1/admin/contacts')->assertOk();
    $this->getJson('/api/v1/admin/donations')->assertStatus(403);
});

it('supports the full admin program CRUD lifecycle', function () {
    Sanctum::actingAs($admin = userWithRole('super_admin'));

    $create = $this->postJson('/api/v1/admin/programs', [
        'title' => 'Home Care Visits',
        'description' => 'Weekly in-home checkups.',
        'objectives' => ['Reduce isolation', 'Monitor health'],
    ])->assertStatus(201);

    $id = $create->json('data.id');

    $this->putJson("/api/v1/admin/programs/{$id}", [
        'title' => 'Home Care Visits',
        'description' => 'Updated description.',
        'is_featured' => true,
    ])->assertOk()
        ->assertJsonPath('data.is_featured', true)
        ->assertJsonPath('data.description', 'Updated description.');

    $this->getJson("/api/v1/admin/programs/{$id}")->assertOk()
        ->assertJsonPath('data.id', $id);

    $this->deleteJson("/api/v1/admin/programs/{$id}")->assertOk();

    expect(Program::find($id))->toBeNull()
        ->and(Program::withTrashed()->find($id))->not->toBeNull();
});

it('lets super admins create users with roles', function () {
    Sanctum::actingAs(userWithRole('super_admin'));

    $roleId = Role::where('name', 'content_manager')->first()->id;

    $this->postJson('/api/v1/admin/users', [
        'name' => 'Editor One',
        'email' => 'editor1@legacyelderlyhomes.org',
        'password' => 'secret-password',
        'roles' => [$roleId],
    ])->assertStatus(201)
        ->assertJsonPath('data.roles.0', 'content_manager');
});

it('prevents users from being deleted by non-super admins', function () {
    $target = User::factory()->create();

    Sanctum::actingAs(userWithRole('content_manager'));
    $this->deleteJson("/api/v1/admin/users/{$target->id}")->assertStatus(403);
});
