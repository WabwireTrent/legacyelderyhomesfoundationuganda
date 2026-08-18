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
 * Institutional partner.
 */
#[Fillable(['name', 'website', 'description', 'is_active', 'sort_order'])]
class Partner extends Model implements HasMedia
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
            'is_active' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->singleFile();
    }
}
