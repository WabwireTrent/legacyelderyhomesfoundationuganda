<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ProgramResource;
use App\Models\Program;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    /**
     * Public list of active programs.
     */
    public function index(Request $request): JsonResponse
    {
        $programs = Program::query()
            ->where('is_active', true)
            ->orderBy('is_featured', 'desc')
            ->orderBy('sort_order')
            ->with('media')
            ->paginate($request->integer('per_page', 12));

        return ProgramResource::collection($programs)->response();
    }

    /**
     * Public single program by slug.
     */
    public function show(string $slug): JsonResponse
    {
        $program = Program::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with('media')
            ->firstOrFail();

        return (new ProgramResource($program))->response();
    }
}
