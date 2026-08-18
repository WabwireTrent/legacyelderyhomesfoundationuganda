<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\Concerns\HasSlug;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\MediaUploadRequest;
use App\Http\Requests\Api\V1\ProgramRequest;
use App\Http\Resources\V1\ProgramResource;
use App\Models\Program;
use App\Services\MediaService;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    use HasSlug;

    public function __construct(private readonly MediaService $media) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Program::class);

        $programs = Program::query()
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', "%{$request->string('search')}%"))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->boolean('status')))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return ProgramResource::collection($programs)->response();
    }

    public function store(ProgramRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->resolveSlug(Program::class, $data['slug'] ?? null, $data['title']);

        $program = Program::query()->create($data);

        return (new ProgramResource($program->fresh()))->response()->setStatusCode(201);
    }

    public function show(Program $program): JsonResponse
    {
        $this->authorize('view', $program);

        return (new ProgramResource($program))->response();
    }

    public function update(ProgramRequest $request, Program $program): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['slug'])) {
            $data['slug'] = $this->resolveSlug(Program::class, $data['slug'], $data['title'], $program->id);
        }

        $program->update($data);

        return (new ProgramResource($program->fresh()))->response();
    }

    public function destroy(Program $program): JsonResponse
    {
        $this->authorize('delete', $program);

        $program->delete();

        return response()->json(['message' => 'Program deleted.']);
    }

    public function uploadCover(MediaUploadRequest $request, Program $program): JsonResponse
    {
        $this->authorize('update', $program);

        $upload = $this->media->replace($program, $request->file('file'), 'cover', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }

    public function uploadBrochure(MediaUploadRequest $request, Program $program): JsonResponse
    {
        $this->authorize('update', $program);

        $upload = $this->media->replace($program, $request->file('file'), 'brochure', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }

    public function uploadGallery(MediaUploadRequest $request, Program $program): JsonResponse
    {
        $this->authorize('update', $program);

        $upload = $this->media->attach($program, $request->file('file'), 'gallery', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }
}
