<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\HospitalizationResource;
use App\Models\Hospitalization;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HospitalizationsController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Hospitalization::class);

        $items = Hospitalization::query()->latest()->paginate(15)->withQueryString();

        return Inertia::render('clinic/hospitalizations/index', [
            'hospitalizations' => HospitalizationResource::collection($items),
            'filters' => $request->only([]),
        ]);
    }
}
