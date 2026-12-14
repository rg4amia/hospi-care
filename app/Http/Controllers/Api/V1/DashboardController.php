<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnalyticsResource;
use App\Models\User;
use App\Services\DashboardSummaryService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardSummaryService $dashboardSummaryService) {}

    public function index(Request $request): AnalyticsResource
    {
        $this->authorize('viewAny', User::class);

        return new AnalyticsResource($this->dashboardSummaryService->forRequest($request));
    }
}
