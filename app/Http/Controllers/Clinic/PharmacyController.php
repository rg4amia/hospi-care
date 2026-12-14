<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Models\Medication;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PharmacyController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Medication::class);

        $medications = Medication::query()->latest()->paginate(15)->withQueryString();

        return Inertia::render('clinic/pharmacy/index', [
            'medications' => $medications,
            'filters' => $request->only([]),
        ]);
    }
}
