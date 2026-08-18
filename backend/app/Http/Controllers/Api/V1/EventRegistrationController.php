<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\EventRegistrationRequest;
use App\Http\Resources\V1\EventRegistrationResource;
use App\Models\EventRegistration;
use Illuminate\Http\JsonResponse;

class EventRegistrationController extends Controller
{
    /**
     * Register for a public event.
     */
    public function store(EventRegistrationRequest $request): JsonResponse
    {
        $registration = EventRegistration::query()->create($request->validated());

        return (new EventRegistrationResource($registration->fresh()))->response()->setStatusCode(201);
    }
}
