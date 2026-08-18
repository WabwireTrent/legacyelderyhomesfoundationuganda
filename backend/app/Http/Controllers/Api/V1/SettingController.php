<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\SettingResource;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    /**
     * Public settings, grouped by their group key.
     */
    public function index(): JsonResponse
    {
        $settings = Setting::query()->where('is_public', true)->get();

        $grouped = $settings->groupBy('group')->map(
            fn ($items) => $items->mapWithKeys(fn (Setting $setting) => [
                $setting->key => $setting->typedValue(),
            ]),
        );

        return response()->json([
            'settings' => SettingResource::collection($settings)->response()->getData(true),
            'grouped' => $grouped,
        ]);
    }
}
