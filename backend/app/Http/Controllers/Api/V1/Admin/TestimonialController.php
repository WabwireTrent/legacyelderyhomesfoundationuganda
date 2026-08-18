<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\MediaUploadRequest;
use App\Http\Requests\Api\V1\TestimonialRequest;
use App\Http\Resources\V1\TestimonialResource;
use App\Models\Testimonial;
use App\Services\MediaService;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function __construct(private readonly MediaService $media) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Testimonial::class);

        $testimonials = Testimonial::query()
            ->when($request->filled('search'), fn ($q) => $q->where('author_name', 'like', "%{$request->string('search')}%"))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->boolean('status')))
            ->orderBy('sort_order')
            ->paginate($request->integer('per_page', 20));

        return TestimonialResource::collection($testimonials)->response();
    }

    public function store(TestimonialRequest $request): JsonResponse
    {
        $testimonial = Testimonial::query()->create($request->validated());

        return (new TestimonialResource($testimonial->fresh()))->response()->setStatusCode(201);
    }

    public function show(Testimonial $testimonial): JsonResponse
    {
        $this->authorize('view', $testimonial);

        return (new TestimonialResource($testimonial))->response();
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): JsonResponse
    {
        $testimonial->update($request->validated());

        return (new TestimonialResource($testimonial->fresh()))->response();
    }

    public function destroy(Testimonial $testimonial): JsonResponse
    {
        $this->authorize('delete', $testimonial);

        $testimonial->delete();

        return response()->json(['message' => 'Testimonial deleted.']);
    }

    public function uploadPhoto(MediaUploadRequest $request, Testimonial $testimonial): JsonResponse
    {
        $this->authorize('update', $testimonial);

        $upload = $this->media->replace($testimonial, $request->file('file'), 'photo', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }
}
