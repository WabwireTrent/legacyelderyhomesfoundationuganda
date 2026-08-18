<?php

namespace App\Support;

use Spatie\MediaLibrary\HasMedia;

/**
 * Normalizes media library output so the frontend always receives a
 * stable shape regardless of which model the file belongs to.
 */
class Media
{
    /**
     * URLs for the first item in a single-file collection, or null.
     *
     * @return array{id: int, name: string, url: string, full_url: string, size: int, mime_type: string}|null
     */
    public static function first(?HasMedia $model, string $collection): ?array
    {
        if (! $model) {
            return null;
        }

        return self::item($model->getFirstMedia($collection));
    }

    /**
     * URLs for every item in a multi-file collection.
     *
     * @return array<int, array{id: int, name: string, url: string, full_url: string, size: int, mime_type: string}>
     */
    public static function all(?HasMedia $model, string $collection): array
    {
        if (! $model) {
            return [];
        }

        return $model->getMedia($collection)
            ->map(fn ($media) => self::item($media))
            ->values()
            ->all();
    }

    /**
     * @return array{id: int, name: string, url: string, full_url: string, size: int, mime_type: string}|null
     */
    public static function item(?\Spatie\MediaLibrary\MediaCollections\Models\Media $media): ?array
    {
        if (! $media) {
            return null;
        }

        return [
            'id' => $media->id,
            'name' => $media->name,
            'url' => $media->getUrl(),
            'full_url' => $media->getFullUrl(),
            'size' => $media->size,
            'mime_type' => $media->mime_type,
        ];
    }
}
