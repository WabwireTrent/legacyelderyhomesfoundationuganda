<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    /**
     * Aggregated stats and recent activity for the admin dashboard.
     */
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'stats' => $this->dashboard->stats(),
            'contact_series' => $this->dashboard->contactSeries(30),
            'recent' => $this->dashboard->recent(),
        ]);
    }
}
