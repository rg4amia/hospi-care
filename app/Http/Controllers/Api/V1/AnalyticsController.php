<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\AnalyticsIndexRequest;
use App\Http\Resources\AnalyticsResource;
use App\Models\User;
use App\Services\AnalyticsService;

class AnalyticsController extends Controller
{
    public function __construct(private readonly AnalyticsService $analyticsService) {}

    public function index(AnalyticsIndexRequest $request): AnalyticsResource
    {
        $analytics = $this->analyticsService->forUser($request->user(), $request->validated());
        $this->authorize('viewAny', User::class);

        return new AnalyticsResource($analytics);
    }
}
