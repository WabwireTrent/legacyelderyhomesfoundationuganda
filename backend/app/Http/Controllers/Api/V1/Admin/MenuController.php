<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\MenuItemRequest;
use App\Http\Requests\Api\V1\MenuRequest;
use App\Http\Resources\V1\MenuResource;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;

class MenuController extends Controller
{
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Menu::class);

        $menus = Menu::query()
            ->with('items')
            ->orderBy('location')
            ->get();

        return MenuResource::collection($menus)->response();
    }

    public function store(MenuRequest $request): JsonResponse
    {
        $menu = Menu::query()->create($request->validated());

        return (new MenuResource($menu->fresh()->load('items')))->response()->setStatusCode(201);
    }

    public function show(Menu $menu): JsonResponse
    {
        $this->authorize('view', $menu);

        return (new MenuResource($menu->load('items')))->response();
    }

    public function update(MenuRequest $request, Menu $menu): JsonResponse
    {
        $menu->update($request->validated());

        return (new MenuResource($menu->fresh()->load('items')))->response();
    }

    public function destroy(Menu $menu): JsonResponse
    {
        $this->authorize('update', $menu);

        $menu->items()->delete();
        $menu->delete();

        return response()->json(['message' => 'Menu deleted.']);
    }

    public function storeItem(MenuItemRequest $request): JsonResponse
    {
        $item = MenuItem::query()->create($request->validated());

        return (new MenuResource($item->fresh()->menu->load('items')))->response()->setStatusCode(201);
    }

    public function updateItem(MenuItemRequest $request, MenuItem $item): JsonResponse
    {
        $item->update($request->validated());

        return (new MenuResource($item->fresh()->menu->load('items')))->response();
    }

    public function destroyItem(MenuItem $item): JsonResponse
    {
        $this->authorize('update', $item->menu);

        $item->delete();

        return response()->json(['message' => 'Menu item deleted.']);
    }
}
