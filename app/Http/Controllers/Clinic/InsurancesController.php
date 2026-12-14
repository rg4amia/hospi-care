<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\InsuranceResource;
use App\Models\Insurance;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InsurancesController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Insurance::class);

        $items = Insurance::query()->latest()->paginate(15)->withQueryString();

        return Inertia::render('clinic/insurances/index', [
            'insurances' => InsuranceResource::collection($items),
            'filters' => $request->only([]),
        ]);
    }
}
