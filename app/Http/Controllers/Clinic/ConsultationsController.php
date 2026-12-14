<?php

namespace App\Http\Controllers\Clinic;

use App\Enums\ConsultationStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\ConsultationResource;
use App\Models\Consultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ConsultationsController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Consultation::class);

        $consultations = Consultation::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $query->where(function ($q) use ($search): void {
                    $q->where('reference', 'like', "%{$search}%")
                        ->orWhere('reason', 'like', "%{$search}%")
                        ->orWhere('diagnosis', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('facility_id'), fn ($query) => $query->where('facility_id', $request->integer('facility_id')))
            ->orderByDesc('consulted_at')
            ->paginate(15)
            ->withQueryString();

        $statsQuery = clone $consultations;

        $stats = [
            'total' => $statsQuery->count(),
            'inProgress' => (clone $statsQuery)->where('status', ConsultationStatus::EnCours->value)->count(),
            'completed' => (clone $statsQuery)->where('status', ConsultationStatus::Terminee->value)->count(),
            'urgent' => (clone $statsQuery)->where('status', ConsultationStatus::EnCours->value)->whereNotNull('diagnosis')->count(),
        ];

        return Inertia::render('clinic/consultations/index', [
            'consultations' => ConsultationResource::collection($consultations),
            'stats' => $stats,
            'filters' => $request->only(['search', 'status', 'facility_id']),
        ]);
    }

    public function show(Request $request, Consultation $consultation): Response
    {
        $this->authorize('view', $consultation);

        return Inertia::render('clinic/consultations/show', [
            'consultation' => new ConsultationResource($consultation),
        ]);
    }

    public function create(Request $request): Response
    {
        $this->authorize('create', Consultation::class);

        return Inertia::render('clinic/consultations/create');
    }

    public function edit(Request $request, Consultation $consultation): Response
    {
        $this->authorize('update', $consultation);

        return Inertia::render('clinic/consultations/edit', [
            'consultation' => new ConsultationResource($consultation),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Consultation::class);

        $consultation = Consultation::create($request->all());

        return response()->json(['data' => new ConsultationResource($consultation)], 201);
    }

    public function update(Request $request, Consultation $consultation): JsonResponse
    {
        $this->authorize('update', $consultation);

        $consultation->update($request->all());

        return response()->json(['data' => new ConsultationResource($consultation)]);
    }

    public function destroy(Request $request, Consultation $consultation): JsonResponse
    {
        $this->authorize('delete', $consultation);

        $consultation->delete();

        return response()->json([], 204);
    }
}
