<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\VolunteerApplicationRequest;
use App\Http\Resources\V1\VolunteerApplicationResource;
use App\Services\VolunteerService;
use Illuminate\Http\JsonResponse;

class VolunteerApplicationController extends Controller
{
    public function __construct(private readonly VolunteerService $volunteers) {}

    /**
     * Submit a volunteer application from the public site.
     */
    public function store(VolunteerApplicationRequest $request): JsonResponse
    {
        $application = $this->volunteers->apply(
            $request->validated(),
            $request->user(),
        );

        return (new VolunteerApplicationResource($application))->response()->setStatusCode(201);
    }
}
