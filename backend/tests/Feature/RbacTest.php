<?php

use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Permission;

it('seeds the full permission matrix idempotently', function () {
    (new RolesAndPermissionsSeeder)->run();
    (new RolesAndPermissionsSeeder)->run();

    expect(Permission::count())->toBe(42)
        ->and(Role::count())->toBe(6);
});

it('grants super_admin every permission', function () {
    seedRbac();
    $admin = userWithRole('super_admin');

    expect($admin->getAllPermissions())->toHaveCount(42)
        ->and($admin->hasPermissionTo('donations.view'))->toBeTrue()
        ->and($admin->hasPermissionTo('settings.update'))->toBeTrue();
});

it('scopes content managers away from financial permissions', function () {
    seedRbac();
    $editor = userWithRole('content_manager');

    expect($editor->hasPermissionTo('news.create'))->toBeTrue()
        ->and($editor->hasPermissionTo('media.upload'))->toBeTrue()
        ->and($editor->hasPermissionTo('donations.view'))->toBeFalse()
        ->and($editor->hasPermissionTo('volunteers.view'))->toBeFalse()
        ->and($editor->hasPermissionTo('settings.update'))->toBeFalse();
});

it('grants donation managers read access to donations and reports only', function () {
    seedRbac();
    $manager = userWithRole('donation_manager');

    expect($manager->hasPermissionTo('donations.view'))->toBeTrue()
        ->and($manager->hasPermissionTo('donations.export'))->toBeTrue()
        ->and($manager->hasPermissionTo('reports.view'))->toBeTrue()
        ->and($manager->hasPermissionTo('news.create'))->toBeFalse()
        ->and($manager->hasPermissionTo('users.view'))->toBeFalse();
});

it('creates the default super admin account', function () {
    seedRbac();
    (new AdminUserSeeder)->run();

    $admin = User::where('email', 'admin@legacyelderlyhomes.org')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->hasRole('super_admin'))->toBeTrue();
});
