<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeleconsultationResource;
use App\Models\Teleconsultation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TeleconsultationsController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Teleconsultation::class);

        $items = Teleconsultation::query()->latest()->paginate(15)->withQueryString();

        return Inertia::render('clinic/teleconsultations/index', [
            'teleconsultations' => TeleconsultationResource::collection($items),
            'filters' => $request->only([]),
        ]);
    }
}
