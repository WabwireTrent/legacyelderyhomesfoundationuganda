<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\MediaUploadRequest;
use App\Http\Requests\Api\V1\PartnerRequest;
use App\Http\Resources\V1\PartnerResource;
use App\Models\Partner;
use App\Services\MediaService;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function __construct(private readonly MediaService $media) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Partner::class);

        $partners = Partner::query()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', "%{$request->string('search')}%"))
            ->orderBy('sort_order')
            ->paginate($request->integer('per_page', 20));

        return PartnerResource::collection($partners)->response();
    }

    public function store(PartnerRequest $request): JsonResponse
    {
        $partner = Partner::query()->create($request->validated());

        return (new PartnerResource($partner->fresh()))->response()->setStatusCode(201);
    }

    public function show(Partner $partner): JsonResponse
    {
        $this->authorize('view', $partner);

        return (new PartnerResource($partner))->response();
    }

    public function update(PartnerRequest $request, Partner $partner): JsonResponse
    {
        $partner->update($request->validated());

        return (new PartnerResource($partner->fresh()))->response();
    }

    public function destroy(Partner $partner): JsonResponse
    {
        $this->authorize('delete', $partner);

        $partner->delete();

        return response()->json(['message' => 'Partner deleted.']);
    }

    public function uploadLogo(MediaUploadRequest $request, Partner $partner): JsonResponse
    {
        $this->authorize('update', $partner);

        $upload = $this->media->replace($partner, $request->file('file'), 'logo', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }
}
