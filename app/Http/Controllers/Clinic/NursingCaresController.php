<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\NursingCareResource;
use App\Models\NursingCare;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NursingCaresController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', NursingCare::class);

        $items = NursingCare::query()->latest()->paginate(15)->withQueryString();

        return Inertia::render('clinic/nursing-cares/index', [
            'nursingCares' => NursingCareResource::collection($items),
            'filters' => $request->only([]),
        ]);
    }
}
