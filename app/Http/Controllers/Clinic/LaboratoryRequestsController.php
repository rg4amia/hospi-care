<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\LaboratoryRequestResource;
use App\Models\LaboratoryRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LaboratoryRequestsController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', LaboratoryRequest::class);

        $items = LaboratoryRequest::query()
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('clinic/laboratory-requests/index', [
            'laboratoryRequests' => LaboratoryRequestResource::collection($items),
            'filters' => $request->only([]),
        ]);
    }
}
