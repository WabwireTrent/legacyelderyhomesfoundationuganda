<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CategoryResource;
use App\Http\Resources\V1\NewsResource;
use App\Models\Category;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Public list of published news.
     */
    public function index(Request $request): JsonResponse
    {
        $news = News::query()
            ->where('is_published', true)
            ->where('published_at', '<=', now())
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->string('category'))))
            ->latest('published_at')
            ->with(['media', 'category'])
            ->paginate($request->integer('per_page', 9));

        return NewsResource::collection($news)->response();
    }

    /**
     * Public single article by slug.
     */
    public function show(string $slug): JsonResponse
    {
        $news = News::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->where('published_at', '<=', now())
            ->with(['media', 'author', 'category'])
            ->firstOrFail();

        return (new NewsResource($news))->response();
    }

    /**
     * Public news categories.
     */
    public function categories(): JsonResponse
    {
        $categories = Category::query()->where('is_active', true)->get();

        return CategoryResource::collection($categories)->response();
    }
}
