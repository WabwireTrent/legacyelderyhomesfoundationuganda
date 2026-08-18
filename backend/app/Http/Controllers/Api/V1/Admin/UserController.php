<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UserStoreRequest;
use App\Http\Requests\Api\V1\UserUpdateRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->with('roles')
            ->when($request->filled('search'), fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$request->string('search')}%")
                ->orWhere('email', 'like', "%{$request->string('search')}%")))
            ->when($request->filled('role'), fn ($q) => $q->role($request->string('role')))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return UserResource::collection($users)->response();
    }

    public function store(UserStoreRequest $request): JsonResponse
    {
        $user = User::query()->create($request->safe()->except('roles'));

        $user->syncRoles($request->input('roles', []));

        return (new UserResource($user->fresh()->load('roles')))->response()->setStatusCode(201);
    }

    public function show(User $user): JsonResponse
    {
        $this->authorize('view', $user);

        return (new UserResource($user->load('roles')))->response();
    }

    public function update(UserUpdateRequest $request, User $user): JsonResponse
    {
        $user->update($request->safe()->except('roles'));

        if ($request->filled('roles')) {
            $user->syncRoles($request->input('roles'));
        }

        return (new UserResource($user->fresh()->load('roles')))->response();
    }

    public function destroy(User $user): JsonResponse
    {
        $this->authorize('delete', $user);

        $user->delete();

        return response()->json(['message' => 'User deleted.']);
    }
}
