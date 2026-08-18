<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use InvalidArgumentException;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaService
{
    /**
     * Allowed MIME types per media collection kind.
     */
    private const ALLOWED = [
        'image' => ['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif'],
        'document' => ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'video' => ['video/mp4', 'video/webm'],
    ];

    private const MAX_SIZE_KB = 10240; // 10 MB

    /**
     * Validate then attach an upload to a media collection.
     *
     * @param  'image'|'document'|'video'  $kind
     */
    public function attach(HasMedia $model, UploadedFile $file, string $collection, string $kind): Media
    {
        $this->assertAllowed($file, $kind);

        return $model
            ->addMedia($file)
            ->toMediaCollection($collection);
    }

    /**
     * Replace the single-file collection, deleting the previous file.
     */
    public function replace(HasMedia $model, UploadedFile $file, string $collection, string $kind): Media
    {
        $this->assertAllowed($file, $kind);

        $model->clearMediaCollection($collection);

        return $model
            ->addMedia($file)
            ->toMediaCollection($collection);
    }

    protected function assertAllowed(UploadedFile $file, string $kind): void
    {
        if (! $this->isAllowed($file, $kind)) {
            throw new InvalidArgumentException('Invalid file type for collection kind '.$kind.'.');
        }
    }

    protected function isAllowed(UploadedFile $file, string $kind): bool
    {
        return in_array($file->getMimeType(), self::ALLOWED[$kind] ?? [], true)
            && $file->getSize() <= self::MAX_SIZE_KB * 1024;
    }
}
