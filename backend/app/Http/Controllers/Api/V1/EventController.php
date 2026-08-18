<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\EventResource;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Public list of upcoming active events.
     */
    public function index(Request $request): JsonResponse
    {
        $events = Event::query()
            ->where('is_active', true)
            ->where('start_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->with('media')
            ->paginate($request->integer('per_page', 12));

        return EventResource::collection($events)->response();
    }

    /**
     * Public single event by slug.
     */
    public function show(string $slug): JsonResponse
    {
        $event = Event::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with('media')
            ->firstOrFail();

        return (new EventResource($event))->response();
    }
}
