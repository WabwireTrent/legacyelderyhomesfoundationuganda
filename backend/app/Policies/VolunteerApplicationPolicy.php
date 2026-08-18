<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VolunteerApplication;

class VolunteerApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('volunteers.view');
    }

    public function view(User $user, VolunteerApplication $application): bool
    {
        return $user->can('volunteers.view');
    }

    public function update(User $user, VolunteerApplication $application): bool
    {
        return $user->can('volunteers.update');
    }
}
