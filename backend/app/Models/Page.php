<?php

namespace App\Models;

use App\Support\HasMediaConversions;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * CMS page rendered on the public site.
 */
#[Fillable(['slug', 'title', 'excerpt', 'body', 'template', 'is_published', 'published_at', 'sort_order', 'meta_title', 'meta_description', 'meta_keywords'])]
class Page extends Model implements HasMedia
{
    use HasFactory, HasMediaConversions, InteractsWithMedia, SoftDeletes {
        HasMediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('hero')->singleFile();
    }
}
