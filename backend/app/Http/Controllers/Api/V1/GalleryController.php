<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\GalleryAlbumResource;
use App\Http\Resources\V1\GalleryMediaResource;
use App\Models\GalleryAlbum;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Public list of active albums.
     */
    public function albums(Request $request): JsonResponse
    {
        $albums = GalleryAlbum::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with('media')
            ->withCount('mediaItems')
            ->paginate($request->integer('per_page', 12));

        return GalleryAlbumResource::collection($albums)->response();
    }

    /**
     * Public single album with its media items.
     */
    public function show(string $slug): JsonResponse
    {
        $album = GalleryAlbum::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with(['media', 'mediaItems' => fn ($q) => $q->orderBy('sort_order')->with('media')])
            ->firstOrFail();

        return response()->json([
            'album' => (new GalleryAlbumResource($album))->response()->getData(true),
            'media' => GalleryMediaResource::collection($album->mediaItems)->response()->getData(true),
        ]);
    }
}
