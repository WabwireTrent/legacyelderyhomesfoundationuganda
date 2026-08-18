<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\Concerns\HasSlug;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\EventRequest;
use App\Http\Requests\Api\V1\MediaUploadRequest;
use App\Http\Resources\V1\EventRegistrationResource;
use App\Http\Resources\V1\EventResource;
use App\Models\Event;
use App\Services\MediaService;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    use HasSlug;

    public function __construct(private readonly MediaService $media) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Event::class);

        $events = Event::query()
            ->withCount('registrations')
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', "%{$request->string('search')}%"))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->boolean('status')))
            ->latest('start_date')
            ->paginate($request->integer('per_page', 20));

        return EventResource::collection($events)->response();
    }

    public function store(EventRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->resolveSlug(Event::class, $data['slug'] ?? null, $data['title']);

        $event = Event::query()->create($data);

        return (new EventResource($event->fresh()))->response()->setStatusCode(201);
    }

    public function show(Event $event): JsonResponse
    {
        $this->authorize('view', $event);

        return (new EventResource($event->loadCount('registrations')))->response();
    }

    public function update(EventRequest $request, Event $event): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['slug'])) {
            $data['slug'] = $this->resolveSlug(Event::class, $data['slug'], $data['title'], $event->id);
        }

        $event->update($data);

        return (new EventResource($event->fresh()->loadCount('registrations')))->response();
    }

    public function destroy(Event $event): JsonResponse
    {
        $this->authorize('delete', $event);

        $event->delete();

        return response()->json(['message' => 'Event deleted.']);
    }

    public function uploadCover(MediaUploadRequest $request, Event $event): JsonResponse
    {
        $this->authorize('update', $event);

        $upload = $this->media->replace($event, $request->file('file'), 'cover', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }

    public function registrations(Request $request, Event $event): JsonResponse
    {
        $this->authorize('view', $event);

        $registrations = $event->registrations()->latest()->paginate($request->integer('per_page', 20));

        return EventRegistrationResource::collection($registrations)->response();
    }
}
