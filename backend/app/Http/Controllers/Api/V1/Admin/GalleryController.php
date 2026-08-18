<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\Concerns\HasSlug;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\GalleryAlbumRequest;
use App\Http\Requests\Api\V1\GalleryMediaRequest;
use App\Http\Requests\Api\V1\MediaUploadRequest;
use App\Http\Resources\V1\GalleryAlbumResource;
use App\Http\Resources\V1\GalleryMediaResource;
use App\Models\GalleryAlbum;
use App\Models\GalleryMedia;
use App\Services\MediaService;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    use HasSlug;

    public function __construct(private readonly MediaService $media) {}

    public function albums(Request $request): JsonResponse
    {
        $this->authorize('viewAny', GalleryAlbum::class);

        $albums = GalleryAlbum::query()
            ->withCount('mediaItems')
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', "%{$request->string('search')}%"))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->boolean('status')))
            ->orderBy('sort_order')
            ->paginate($request->integer('per_page', 20));

        return GalleryAlbumResource::collection($albums)->response();
    }

    public function storeAlbum(GalleryAlbumRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->resolveSlug(GalleryAlbum::class, $data['slug'] ?? null, $data['name']);

        $album = GalleryAlbum::query()->create($data);

        return (new GalleryAlbumResource($album->fresh()))->response()->setStatusCode(201);
    }

    public function showAlbum(GalleryAlbum $album): JsonResponse
    {
        $this->authorize('view', $album);

        return (new GalleryAlbumResource($album->loadCount('mediaItems')))->response();
    }

    public function updateAlbum(GalleryAlbumRequest $request, GalleryAlbum $album): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['slug'])) {
            $data['slug'] = $this->resolveSlug(GalleryAlbum::class, $data['slug'], $data['name'], $album->id);
        }

        $album->update($data);

        return (new GalleryAlbumResource($album->fresh()->loadCount('mediaItems')))->response();
    }

    public function destroyAlbum(GalleryAlbum $album): JsonResponse
    {
        $this->authorize('delete', $album);

        $album->mediaItems()->delete();
        $album->delete();

        return response()->json(['message' => 'Album deleted.']);
    }

    public function uploadCover(MediaUploadRequest $request, GalleryAlbum $album): JsonResponse
    {
        $this->authorize('update', $album);

        $upload = $this->media->replace($album, $request->file('file'), 'cover', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }

    public function media(Request $request, GalleryAlbum $album): JsonResponse
    {
        $this->authorize('view', $album);

        $items = $album->mediaItems()
            ->orderBy('sort_order')
            ->paginate($request->integer('per_page', 20));

        return GalleryMediaResource::collection($items)->response();
    }

    public function storeMedia(GalleryMediaRequest $request): JsonResponse
    {
        $item = GalleryMedia::query()->create($request->validated());

        return (new GalleryMediaResource($item->fresh()))->response()->setStatusCode(201);
    }

    public function updateMedia(GalleryMediaRequest $request, GalleryMedia $gallery_media): JsonResponse
    {
        $gallery_media->update($request->validated());

        return (new GalleryMediaResource($gallery_media->fresh()))->response();
    }

    public function destroyMedia(GalleryMedia $gallery_media): JsonResponse
    {
        $this->authorize('delete', $gallery_media);

        $gallery_media->delete();

        return response()->json(['message' => 'Media item deleted.']);
    }

    public function uploadFile(MediaUploadRequest $request, GalleryMedia $gallery_media): JsonResponse
    {
        $this->authorize('update', $gallery_media);

        $upload = $this->media->attach($gallery_media, $request->file('file'), 'file', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }
}
