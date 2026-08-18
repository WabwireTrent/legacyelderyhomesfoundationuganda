<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\MediaUploadRequest;
use App\Http\Requests\Api\V1\TeamMemberRequest;
use App\Http\Resources\V1\TeamMemberResource;
use App\Models\TeamMember;
use App\Services\MediaService;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function __construct(private readonly MediaService $media) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', TeamMember::class);

        $members = TeamMember::query()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', "%{$request->string('search')}%"))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->boolean('status')))
            ->orderBy('sort_order')
            ->paginate($request->integer('per_page', 20));

        return TeamMemberResource::collection($members)->response();
    }

    public function store(TeamMemberRequest $request): JsonResponse
    {
        $member = TeamMember::query()->create($request->validated());

        return (new TeamMemberResource($member->fresh()))->response()->setStatusCode(201);
    }

    public function show(TeamMember $team_member): JsonResponse
    {
        $this->authorize('view', $team_member);

        return (new TeamMemberResource($team_member))->response();
    }

    public function update(TeamMemberRequest $request, TeamMember $team_member): JsonResponse
    {
        $team_member->update($request->validated());

        return (new TeamMemberResource($team_member->fresh()))->response();
    }

    public function destroy(TeamMember $team_member): JsonResponse
    {
        $this->authorize('delete', $team_member);

        $team_member->delete();

        return response()->json(['message' => 'Team member deleted.']);
    }

    public function uploadPhoto(MediaUploadRequest $request, TeamMember $team_member): JsonResponse
    {
        $this->authorize('update', $team_member);

        $upload = $this->media->replace($team_member, $request->file('file'), 'photo', $request->string('kind'));

        return response()->json(Media::item($upload), 201);
    }
}
