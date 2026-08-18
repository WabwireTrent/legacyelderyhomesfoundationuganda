<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\Concerns\HasSlug;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\MediaUploadRequest;
use App\Http\Requests\Api\V1\NewsRequest;
use App\Http\Resources\V1\NewsResource;
use App\Models\News;
use App\Services\MediaService;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    use HasSlug;

    public function __construct(private readonly MediaService $media) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', News::class);

        $articles = News::query()
            ->with('category')
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', "%{$request->string('search')}%"))
            ->when($request->filled('status'), fn ($q) => $q->where('is_published', $request->boolean('status')))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return NewsResource::collection($articles)->response();
    }

    public function store(NewsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->resolveSlug(News::class, $data['slug'] ?? null, $data['title']);

        $article = News::query()->create([
            ...$data,
            'user_id' => $request->user()->id,
        ]);

        return (new NewsResource($article->fresh()->load('category')))->response()->setStatusCode(201);
    }

    public function show(News $news): JsonResponse
    {
        $this->authorize('view', $news);

        return (new NewsResource($news->load('category')))->response();
    }

    public function update(NewsRequest $request, News $news): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['slug'])) {
            $data['slug'] = $this->resolveSlug(News::class, $data['slug'], $data['title'], $news->id);
        }

        $news->update($data);

        return (new NewsResource($news->fresh()->load('category')))->response();
    }

    public function destroy(News $news): JsonResponse
    {
        $this->authorize('delete', $news);

        $news->delete();

        return response()->json(['message' => 'News deleted.']);
    }

    public function uploadCover(MediaUploadRequest $request, News $news): JsonResponse
    {
        $this->authorize('update', $news);

        $upload = $this->media->replace($news, $request->file('file'), 'cover', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }

    public function uploadGallery(MediaUploadRequest $request, News $news): JsonResponse
    {
        $this->authorize('update', $news);

        $upload = $this->media->attach($news, $request->file('file'), 'gallery', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }
}
