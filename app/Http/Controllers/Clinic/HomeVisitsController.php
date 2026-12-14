<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\HomeVisitResource;
use App\Models\HomeVisit;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeVisitsController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', HomeVisit::class);

        $items = HomeVisit::query()->latest()->paginate(15)->withQueryString();

        return Inertia::render('clinic/home-visits/index', [
            'homeVisits' => HomeVisitResource::collection($items),
            'filters' => $request->only([]),
        ]);
    }
}
