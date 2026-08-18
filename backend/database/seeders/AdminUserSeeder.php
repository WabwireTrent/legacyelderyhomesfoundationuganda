<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Default super admin and a demo content manager. The super admin
     * is created idempotently so `db:seed` can be re-run safely.
     */
    public function run(): void
    {
        $superAdmin = User::query()->firstOrCreate(
            ['email' => 'admin@legacyelderlyhomes.org'],
            [
                'name' => 'Foundation Administrator',
                'phone' => '+256 772 000 001',
                'country' => 'UG',
                'password' => Hash::make('ChangeMe!2026'),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $superAdmin->syncRoles(['super_admin']);

        $contentManager = User::query()->firstOrCreate(
            ['email' => 'editor@legacyelderlyhomes.org'],
            [
                'name' => 'Content Editor',
                'phone' => '+256 772 000 002',
                'country' => 'UG',
                'password' => Hash::make('ChangeMe!2026'),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        $contentManager->syncRoles(['content_manager']);
    }
}
