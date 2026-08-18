<?php

namespace App\Policies;

use App\Models\GalleryAlbum;
use App\Models\User;

class GalleryAlbumPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('media.view');
    }

    public function view(User $user, GalleryAlbum $album): bool
    {
        return $user->can('media.view');
    }

    public function create(User $user): bool
    {
        return $user->can('media.upload');
    }

    public function update(User $user, GalleryAlbum $album): bool
    {
        return $user->can('media.upload');
    }

    public function delete(User $user, GalleryAlbum $album): bool
    {
        return $user->can('media.delete');
    }
}
