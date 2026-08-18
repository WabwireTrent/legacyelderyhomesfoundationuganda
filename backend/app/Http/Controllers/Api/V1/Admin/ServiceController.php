<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\Concerns\HasSlug;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ServiceRequest;
use App\Http\Resources\V1\ServiceResource;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use HasSlug;

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Service::class);

        $services = Service::query()
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', "%{$request->string('search')}%"))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->boolean('status')))
            ->orderBy('sort_order')
            ->paginate($request->integer('per_page', 20));

        return ServiceResource::collection($services)->response();
    }

    public function store(ServiceRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->resolveSlug(Service::class, $data['slug'] ?? null, $data['title']);

        $service = Service::query()->create($data);

        return (new ServiceResource($service->fresh()))->response()->setStatusCode(201);
    }

    public function show(Service $service): JsonResponse
    {
        $this->authorize('view', $service);

        return (new ServiceResource($service))->response();
    }

    public function update(ServiceRequest $request, Service $service): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['slug'])) {
            $data['slug'] = $this->resolveSlug(Service::class, $data['slug'], $data['title'], $service->id);
        }

        $service->update($data);

        return (new ServiceResource($service->fresh()))->response();
    }

    public function destroy(Service $service): JsonResponse
    {
        $this->authorize('delete', $service);

        $service->delete();

        return response()->json(['message' => 'Service deleted.']);
    }
}
