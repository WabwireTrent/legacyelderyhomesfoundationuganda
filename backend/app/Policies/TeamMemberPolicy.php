<?php

namespace App\Policies;

use App\Models\TeamMember;
use App\Models\User;

class TeamMemberPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('pages.view');
    }

    public function view(User $user, TeamMember $teamMember): bool
    {
        return $user->can('pages.view');
    }

    public function create(User $user): bool
    {
        return $user->can('pages.create');
    }

    public function update(User $user, TeamMember $teamMember): bool
    {
        return $user->can('pages.update');
    }

    public function delete(User $user, TeamMember $teamMember): bool
    {
        return $user->can('pages.delete');
    }
}
