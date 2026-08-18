<?php

namespace App\Console\Commands;

use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Console\Command;

class SyncPermissionsCommand extends Command
{
    protected $signature = 'app:sync-permissions';

    protected $description = 'Sync the RBAC permission matrix and roles (idempotent)';

    public function handle(RolesAndPermissionsSeeder $seeder): int
    {
        $seeder->run();

        $this->info('Roles and permissions synchronized.');

        return self::SUCCESS;
    }
}
