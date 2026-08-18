<?php

namespace App\Http\Controllers\Api\V1\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Resolves a unique slug for admin CRUD, preferring the submitted
 * value and falling back to a slugified title with a numeric suffix.
 */
trait HasSlug
{
    /**
     * @param  class-string<Model>  $model
     */
    protected function resolveSlug(string $model, ?string $requested, string $title, ?int $ignoreId = null): string
    {
        $base = $requested ?: Str::slug($title);
        $slug = $base;
        $suffix = 2;

        while ($model::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
