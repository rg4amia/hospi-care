<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdmissionResource;
use App\Models\Admission;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdmissionsController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Admission::class);

        $admissions = Admission::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $query->where('service', 'like', "%{$search}%")
                    ->orWhere('room', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('clinic/admissions/index', [
            'admissions' => AdmissionResource::collection($admissions),
            'filters' => $request->only(['search']),
        ]);
    }
}
