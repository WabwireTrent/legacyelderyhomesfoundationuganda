<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Spatie\Permission\Models\Role as SpatieRole;

/**
 * RBAC role (Spatie Permission).
 */
#[Fillable(['name', 'guard_name'])]
class Role extends SpatieRole {}
