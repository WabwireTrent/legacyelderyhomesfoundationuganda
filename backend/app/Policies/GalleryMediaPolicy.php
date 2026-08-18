<?php

namespace App\Policies;

use App\Models\GalleryMedia;
use App\Models\User;

class GalleryMediaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('media.view');
    }

    public function view(User $user, GalleryMedia $galleryMedia): bool
    {
        return $user->can('media.view');
    }

    public function create(User $user): bool
    {
        return $user->can('media.upload');
    }

    public function update(User $user, GalleryMedia $galleryMedia): bool
    {
        return $user->can('media.upload');
    }

    public function delete(User $user, GalleryMedia $galleryMedia): bool
    {
        return $user->can('media.delete');
    }
}
