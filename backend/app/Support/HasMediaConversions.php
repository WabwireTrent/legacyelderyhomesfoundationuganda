<?php

namespace App\Support;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Shared image conversion setup for every model that stores imagery.
 * WebP output dramatically reduces bandwidth on Ugandan networks.
 */
trait HasMediaConversions
{
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('webp')
            ->format('webp')
            ->quality(82)
            ->nonQueued();

        $this->addMediaConversion('thumb')
            ->width(400)
            ->format('webp')
            ->nonQueued();
    }
}
