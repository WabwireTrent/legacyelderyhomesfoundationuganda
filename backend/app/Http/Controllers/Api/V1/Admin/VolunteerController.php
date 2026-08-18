<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\VolunteerReviewRequest;
use App\Http\Resources\V1\VolunteerApplicationResource;
use App\Http\Resources\V1\VolunteerResource;
use App\Models\Volunteer;
use App\Models\VolunteerApplication;
use App\Services\CsvExporter;
use App\Services\VolunteerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VolunteerController extends Controller
{
    public function __construct(
        private readonly VolunteerService $volunteers,
        private readonly CsvExporter $csv,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', VolunteerApplication::class);

        $applications = VolunteerApplication::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('search'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->string('search')}%")
                    ->orWhere('last_name', 'like', "%{$request->string('search')}%")
                    ->orWhere('email', 'like', "%{$request->string('search')}%");
            }))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return VolunteerApplicationResource::collection($applications)->response();
    }

    public function show(VolunteerApplication $application): JsonResponse
    {
        $this->authorize('view', $application);

        return (new VolunteerApplicationResource($application->load(['applicant', 'reviewer'])))->response();
    }

    public function review(VolunteerReviewRequest $request, VolunteerApplication $application): JsonResponse
    {
        $application = $this->volunteers->review($application, $request->validated(), $request->user());

        return (new VolunteerApplicationResource($application->load('reviewer')))->response();
    }

    public function volunteers(Request $request): JsonResponse
    {
        $this->authorize('viewAny', VolunteerApplication::class);

        $volunteers = Volunteer::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('search'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->string('search')}%")
                    ->orWhere('last_name', 'like', "%{$request->string('search')}%")
                    ->orWhere('email', 'like', "%{$request->string('search')}%");
            }))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return VolunteerResource::collection($volunteers)->response();
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', VolunteerApplication::class);
        abort_unless($request->user()->can('volunteers.export'), 403);

        $applications = VolunteerApplication::query()->latest()->get();

        return $this->csv->download('volunteer-applications', $applications, [
            'ID' => 'id',
            'First Name' => 'first_name',
            'Last Name' => 'last_name',
            'Email' => 'email',
            'Phone' => 'phone',
            'Country' => 'country',
            'Status' => 'status',
            'Submitted At' => 'created_at',
        ]);
    }
}
