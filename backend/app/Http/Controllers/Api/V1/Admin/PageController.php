<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\Concerns\HasSlug;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\MediaUploadRequest;
use App\Http\Requests\Api\V1\PageRequest;
use App\Http\Resources\V1\PageResource;
use App\Models\Page;
use App\Services\MediaService;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    use HasSlug;

    public function __construct(private readonly MediaService $media) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Page::class);

        $pages = Page::query()
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', "%{$request->string('search')}%"))
            ->orderBy('sort_order')
            ->paginate($request->integer('per_page', 20));

        return PageResource::collection($pages)->response();
    }

    public function store(PageRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->resolveSlug(Page::class, $data['slug'] ?? null, $data['title']);

        $page = Page::query()->create($data);

        return (new PageResource($page->fresh()))->response()->setStatusCode(201);
    }

    public function show(Page $page): JsonResponse
    {
        $this->authorize('view', $page);

        return (new PageResource($page))->response();
    }

    public function update(PageRequest $request, Page $page): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['slug'])) {
            $data['slug'] = $this->resolveSlug(Page::class, $data['slug'], $data['title'], $page->id);
        }

        $page->update($data);

        return (new PageResource($page->fresh()))->response();
    }

    public function destroy(Page $page): JsonResponse
    {
        $this->authorize('delete', $page);

        $page->delete();

        return response()->json(['message' => 'Page deleted.']);
    }

    public function uploadHero(MediaUploadRequest $request, Page $page): JsonResponse
    {
        $this->authorize('update', $page);

        $upload = $this->media->replace($page, $request->file('file'), 'hero', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }
}
