<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;

class ContactPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('communications.view');
    }

    public function view(User $user, Contact $contact): bool
    {
        return $user->can('communications.view');
    }

    public function update(User $user, Contact $contact): bool
    {
        return $user->can('communications.update');
    }
}
