<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

it('registers a portal account and returns a token', function () {
    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Grace Nakato',
        'email' => 'grace@example.com',
        'phone' => '+256772000001',
        'country' => 'UG',
        'password' => 'secret-password',
        'password_confirmation' => 'secret-password',
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('user.email', 'grace@example.com')
        ->assertJsonPath('user.roles', [])
        ->assertJsonStructure(['user', 'token']);

    expect(User::where('email', 'grace@example.com')->exists())->toBeTrue();
});

it('rejects duplicate registration emails', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->postJson('/api/v1/auth/register', [
        'name' => 'Jane',
        'email' => 'taken@example.com',
        'password' => 'secret-password',
        'password_confirmation' => 'secret-password',
    ])->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

it('logs a user in and issues a token', function () {
    User::factory()->create([
        'email' => 'donor@example.com',
        'password' => 'secret-password',
    ]);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'donor@example.com',
        'password' => 'secret-password',
    ])->assertOk()
        ->assertJsonStructure(['user', 'token'])
        ->assertJsonPath('user.email', 'donor@example.com');
});

it('rejects wrong credentials', function () {
    User::factory()->create([
        'email' => 'donor@example.com',
        'password' => 'secret-password',
    ]);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'donor@example.com',
        'password' => 'wrong-password',
    ])->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

it('blocks deactivated accounts', function () {
    User::factory()->create([
        'email' => 'disabled@example.com',
        'password' => 'secret-password',
        'is_active' => false,
    ]);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'disabled@example.com',
        'password' => 'secret-password',
    ])->assertStatus(422);
});

it('returns the authenticated profile', function () {
    Sanctum::actingAs($user = User::factory()->create());

    $this->getJson('/api/v1/me')
        ->assertOk()
        ->assertJsonPath('data.email', $user->email)
        ->assertJsonMissingPath('data.password');
});

it('updates the authenticated profile', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->patchJson('/api/v1/me', [
        'name' => 'Updated Name',
        'phone' => '+256772000999',
    ])->assertOk()
        ->assertJsonPath('data.name', 'Updated Name')
        ->assertJsonPath('data.phone', '+256772000999');
});

it('updates the password when provided', function () {
    Sanctum::actingAs($user = User::factory()->create());

    $this->patchJson('/api/v1/me', [
        'password' => 'new-secret',
        'password_confirmation' => 'new-secret',
    ])->assertOk();

    expect(Hash::check('new-secret', $user->fresh()->password))->toBeTrue();
});

it('requires authentication for protected endpoints', function () {
    $this->getJson('/api/v1/me')->assertStatus(401);
    $this->getJson('/api/v1/admin/dashboard')->assertStatus(401);
});

it('logs out and revokes the token', function () {
    Sanctum::actingAs($user = User::factory()->create());

    $user->tokens()->delete();
    $token = $user->createToken('portal');
    $this->withToken($token->plainTextToken);

    $this->postJson('/api/v1/auth/logout')->assertOk();
});
