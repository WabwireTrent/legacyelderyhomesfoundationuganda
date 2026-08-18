<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\SettingRequest;
use App\Http\Resources\V1\SettingResource;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Setting::class);

        $settings = Setting::query()->orderBy('group')->orderBy('key')->get();

        return response()->json([
            'settings' => SettingResource::collection($settings)->response()->getData(true),
            'groups' => $settings->pluck('group')->unique()->values(),
        ]);
    }

    public function update(SettingRequest $request, Setting $setting): JsonResponse
    {
        $setting->update($request->validated());

        cache()->forget("setting.public.{$setting->key}");

        return (new SettingResource($setting->fresh()))->response();
    }

    /**
     * Upsert many settings in one request (CMS bulk save).
     */
    public function upsert(Request $request): JsonResponse
    {
        $this->authorize('update', Setting::class);

        $request->validate([
            'settings' => ['required', 'array'],
            'settings.*.key' => ['required', 'string', 'max:255'],
            'settings.*.value' => ['nullable'],
        ]);

        foreach ($request->input('settings') as $item) {
            $setting = Setting::query()->updateOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value']],
            );

            cache()->forget("setting.public.{$setting->key}");
        }

        return response()->json(['message' => 'Settings saved.']);
    }
}
