<?php

namespace App\Policies;

use App\Models\NewsletterSubscriber;
use App\Models\User;

class NewsletterSubscriberPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('communications.view');
    }

    public function view(User $user, NewsletterSubscriber $subscriber): bool
    {
        return $user->can('communications.view');
    }

    public function update(User $user, NewsletterSubscriber $subscriber): bool
    {
        return $user->can('communications.update');
    }
}
