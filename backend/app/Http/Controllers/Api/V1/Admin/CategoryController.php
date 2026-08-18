<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\Concerns\HasSlug;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\CategoryRequest;
use App\Http\Resources\V1\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use HasSlug;

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Category::class);

        $categories = Category::query()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', "%{$request->string('search')}%"))
            ->orderBy('name')
            ->paginate($request->integer('per_page', 20));

        return CategoryResource::collection($categories)->response();
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->resolveSlug(Category::class, $data['slug'] ?? null, $data['name']);

        $category = Category::query()->create($data);

        return (new CategoryResource($category->fresh()))->response()->setStatusCode(201);
    }

    public function show(Category $category): JsonResponse
    {
        $this->authorize('view', $category);

        return (new CategoryResource($category))->response();
    }

    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['slug'])) {
            $data['slug'] = $this->resolveSlug(Category::class, $data['slug'], $data['name'], $category->id);
        }

        $category->update($data);

        return (new CategoryResource($category->fresh()))->response();
    }

    public function destroy(Category $category): JsonResponse
    {
        $this->authorize('delete', $category);

        $category->delete();

        return response()->json(['message' => 'Category deleted.']);
    }
}
