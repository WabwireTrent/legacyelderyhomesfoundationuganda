<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('news.view');
    }

    public function view(User $user, Category $category): bool
    {
        return $user->can('news.view');
    }

    public function create(User $user): bool
    {
        return $user->can('news.create');
    }

    public function update(User $user, Category $category): bool
    {
        return $user->can('news.update');
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->can('news.delete');
    }
}
