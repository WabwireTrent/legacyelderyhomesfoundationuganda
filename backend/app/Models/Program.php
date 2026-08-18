<?php

namespace App\Models;

use App\Support\HasMediaConversions;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Flagship program with downloadable brochure and gallery imagery.
 */
#[Fillable(['slug', 'title', 'excerpt', 'description', 'objectives', 'activities', 'is_active', 'is_featured', 'sort_order', 'meta_title', 'meta_description', 'meta_keywords', 'published_at'])]
class Program extends Model implements HasMedia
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
            'objectives' => 'array',
            'activities' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'impact_program_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('brochure')->singleFile();
        $this->addMediaCollection('gallery');
    }
}
