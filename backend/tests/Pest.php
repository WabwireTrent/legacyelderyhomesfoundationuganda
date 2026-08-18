<?php

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->in('Feature');
uses(TestCase::class, RefreshDatabase::class)->in('Unit');

/**
 * Create (or fetch) a role and return a fresh user assigned to it.
 */
function userWithRole(string $roleName, array $attributes = []): User
{
    $role = Role::query()->firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

    $user = User::factory()->create($attributes);
    $user->assignRole($role);

    return $user;
}

/**
 * Seed the full permission matrix + roles (same as db:seed).
 */
function seedRbac(): void
{
    (new RolesAndPermissionsSeeder)->run();
}
