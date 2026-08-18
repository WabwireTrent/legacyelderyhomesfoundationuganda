<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UpdateProfileRequest;
use App\Http\Resources\V1\DonationResource;
use App\Http\Resources\V1\UserResource;
use App\Http\Resources\V1\VolunteerApplicationResource;
use Illuminate\Http\JsonResponse;

class MeController extends Controller
{
    /**
     * Authenticated user profile.
     */
    public function index(): JsonResponse
    {
        return (new UserResource(request()->user()))->response();
    }

    /**
     * Update the authenticated profile.
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();

        $user->fill($request->safe()->except('password'));

        if ($request->filled('password')) {
            $user->password = $request->input('password');
        }

        $user->save();

        return (new UserResource($user->fresh()))->response();
    }

    /**
     * Donations made by the authenticated donor.
     */
    public function donations(): JsonResponse
    {
        $donations = request()->user()
            ->donations()
            ->with('impactProgram')
            ->latest()
            ->paginate(request()->integer('per_page', 10));

        return DonationResource::collection($donations)->response();
    }

    /**
     * Volunteer applications from the authenticated user.
     */
    public function applications(): JsonResponse
    {
        $applications = request()->user()
            ->volunteerApplications()
            ->latest()
            ->paginate(request()->integer('per_page', 10));

        return VolunteerApplicationResource::collection($applications)->response();
    }
}
