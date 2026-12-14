<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\PrescriptionResource;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PrescriptionsController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Prescription::class);

        $items = Prescription::query()->latest()->paginate(15)->withQueryString();

        return Inertia::render('clinic/prescriptions/index', [
            'prescriptions' => PrescriptionResource::collection($items),
            'filters' => $request->only([]),
        ]);
    }
}
