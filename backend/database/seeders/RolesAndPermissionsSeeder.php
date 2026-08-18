<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Permission matrix grouped by module. Role names map 1:1 to the
     * admin UI and the `role` middleware alias.
     */
    public const PERMISSIONS = [
        'users' => ['view', 'create', 'update', 'delete'],
        'programs' => ['view', 'create', 'update', 'delete'],
        'services' => ['view', 'create', 'update', 'delete'],
        'news' => ['view', 'create', 'update', 'delete'],
        'events' => ['view', 'create', 'update', 'delete'],
        'pages' => ['view', 'create', 'update', 'delete'],
        'menus' => ['view', 'update'],
        'media' => ['view', 'upload', 'delete'],
        'volunteers' => ['view', 'update', 'export'],
        'donations' => ['view', 'update', 'export'],
        'communications' => ['view', 'update', 'manage'],
        'reports' => ['view', 'export'],
        'settings' => ['view', 'update'],
    ];

    public const ROLES = [
        'super_admin' => '*',
        'admin' => '*',
        'content_manager' => [
            'programs', 'services', 'news', 'events', 'pages', 'menus', 'media',
        ],
        'volunteer_manager' => ['volunteers', 'reports'],
        'donation_manager' => ['donations', 'reports'],
        'communications_manager' => ['communications', 'news.view', 'events.view'],
    ];

    /**
     * Seed or sync the permission matrix. Safe to run repeatedly.
     */
    public function run(): void
    {
        $this->syncPermissions();
        $this->syncRoles();
    }

    protected function syncPermissions(): void
    {
        $guard = config('auth.defaults.guard');

        foreach (self::PERMISSIONS as $module => $actions) {
            foreach ($actions as $action) {
                Permission::query()->updateOrCreate([
                    'name' => "{$module}.{$action}",
                    'guard_name' => $guard,
                ]);
            }
        }
    }

    protected function syncRoles(): void
    {
        $guard = config('auth.defaults.guard');
        $allPermissions = Permission::pluck('name')->all();

        foreach (self::ROLES as $roleName => $definition) {
            /** @var Role $role */
            $role = Role::query()->updateOrCreate([
                'name' => $roleName,
                'guard_name' => $guard,
            ]);

            $role->syncPermissions($definition === '*' ? $allPermissions : $this->expandModules((array) $definition));
        }
    }

    /**
     * Expand module names into their permission strings, keeping
     * any fully-qualified "module.action" entries as-is.
     *
     * @param  array<int, string>  $modules
     * @return array<int, string>
     */
    protected function expandModules(array $modules): array
    {
        $expanded = [];

        foreach ($modules as $entry) {
            if (str_contains($entry, '.')) {
                $expanded[] = $entry;

                continue;
            }

            foreach (self::PERMISSIONS[$entry] ?? [] as $action) {
                $expanded[] = "{$entry}.{$action}";
            }
        }

        return $expanded;
    }
}
