<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\MediaUploadRequest;
use App\Models\Page;
use App\Services\MediaService;
use App\Support\Media;
use Illuminate\Http\JsonResponse;

class MediaController extends Controller
{
    public function __construct(private readonly MediaService $media) {}

    /**
     * Upload a standalone media file and report its normalized shape.
     */
    public function store(MediaUploadRequest $request): JsonResponse
    {
        $model = new Page;

        $upload = $this->media->attach($model, $request->file('file'), 'hero', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }
}
