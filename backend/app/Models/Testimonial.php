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
 * Beneficiary / community testimonial.
 */
#[Fillable(['author_name', 'role', 'organization', 'quote', 'rating', 'is_featured', 'is_active', 'sort_order'])]
class Testimonial extends Model implements HasMedia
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
            'rating' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')->singleFile();
    }
}
