<?php

namespace App\Http\Controllers;

use App\Services\DashboardSummaryService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardSummaryService $dashboardSummaryService) {}

    public function __invoke(Request $request): Response
    {
        return Inertia::render('dashboard', $this->dashboardSummaryService->forRequest($request));
    }
}
