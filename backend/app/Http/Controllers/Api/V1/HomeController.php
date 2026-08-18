<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\EventResource;
use App\Http\Resources\V1\NewsResource;
use App\Http\Resources\V1\PartnerResource;
use App\Http\Resources\V1\ProgramResource;
use App\Http\Resources\V1\ServiceResource;
use App\Http\Resources\V1\SettingResource;
use App\Http\Resources\V1\TestimonialResource;
use App\Models\Event;
use App\Models\News;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    /**
     * Aggregated data for the public homepage.
     */
    public function __invoke(): JsonResponse
    {
        $programs = Program::query()
            ->where('is_active', true)
            ->orderBy('is_featured', 'desc')
            ->orderBy('sort_order')
            ->limit(3)
            ->with('media')
            ->get();

        $news = News::query()
            ->where('is_published', true)
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(3)
            ->with('media')
            ->get();

        $events = Event::query()
            ->where('is_active', true)
            ->where('start_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->limit(3)
            ->with('media')
            ->get();

        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->orderBy('is_featured', 'desc')
            ->orderBy('sort_order')
            ->limit(6)
            ->with('media')
            ->get();

        $partners = Partner::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(12)
            ->with('media')
            ->get();

        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $settings = Setting::query()->where('is_public', true)->get();

        return response()->json([
            'programs' => ProgramResource::collection($programs)->response()->getData(true),
            'news' => NewsResource::collection($news)->response()->getData(true),
            'events' => EventResource::collection($events)->response()->getData(true),
            'testimonials' => TestimonialResource::collection($testimonials)->response()->getData(true),
            'partners' => PartnerResource::collection($partners)->response()->getData(true),
            'services' => ServiceResource::collection($services)->response()->getData(true),
            'settings' => SettingResource::collection($settings)->response()->getData(true),
        ]);
    }
}
