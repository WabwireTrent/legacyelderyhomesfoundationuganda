<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\MenuResource;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;

class MenuController extends Controller
{
    /**
     * Public menus keyed by location.
     */
    public function index(): JsonResponse
    {
        $menus = Menu::query()
            ->where('is_active', true)
            ->with(['items' => fn ($q) => $q->where('is_active', true)->with('children')])
            ->get();

        return response()->json([
            'menus' => MenuResource::collection($menus)->response()->getData(true),
        ]);
    }

    /**
     * Public single menu by location (header, footer, footer_links).
     */
    public function show(string $location): JsonResponse
    {
        $menu = Menu::query()
            ->where('location', $location)
            ->where('is_active', true)
            ->with(['items' => fn ($q) => $q->where('is_active', true)->with('children')])
            ->firstOrFail();

        return (new MenuResource($menu))->response();
    }
}
