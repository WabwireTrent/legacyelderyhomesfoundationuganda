<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Orchestrates the full seed in dependency order.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            AdminUserSeeder::class,
            SettingsSeeder::class,
            CategoriesSeeder::class,
            MenuSeeder::class,
            PagesSeeder::class,
        ]);

        if (app()->environment('local', 'staging')) {
            $this->call([
                DemoContentSeeder::class,
            ]);
        }
    }
}
