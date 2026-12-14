<?php

namespace App\Http\Controllers\Clinic;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentsController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Appointment::class);

        $appointmentQuery = Appointment::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $query->where(function ($q) use ($search): void {
                    $q->where('reference', 'like', "%{$search}%")
                        ->orWhere('specialty', 'like', "%{$search}%")
                        ->orWhere('reason', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('facility_id'), fn ($query) => $query->where('facility_id', $request->integer('facility_id')));

        $appointments = (clone $appointmentQuery)
            ->orderByDesc('scheduled_at')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => (clone $appointmentQuery)->count(),
            'confirmed' => (clone $appointmentQuery)->where('status', AppointmentStatus::Confirme->value)->count(),
            'pending' => (clone $appointmentQuery)->where('status', AppointmentStatus::EnAttente->value)->count(),
            'completed' => (clone $appointmentQuery)->where('status', AppointmentStatus::Termine->value)->count(),
        ];

        return Inertia::render('clinic/appointments/index', [
            'appointments' => AppointmentResource::collection($appointments),
            'stats' => $stats,
            'filters' => $request->only(['search', 'status', 'facility_id']),
        ]);
    }

    public function show(Request $request, Appointment $appointment): Response
    {
        $this->authorize('view', $appointment);

        return Inertia::render('clinic/appointments/show', [
            'appointment' => new AppointmentResource($appointment),
        ]);
    }

    public function create(Request $request): Response
    {
        $this->authorize('create', Appointment::class);

        return Inertia::render('clinic/appointments/create');
    }

    public function edit(Request $request, Appointment $appointment): Response
    {
        $this->authorize('update', $appointment);

        return Inertia::render('clinic/appointments/edit', [
            'appointment' => new AppointmentResource($appointment),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Appointment::class);

        $appointment = Appointment::create($request->all());

        return response()->json(['data' => new AppointmentResource($appointment)], 201);
    }

    public function update(Request $request, Appointment $appointment): JsonResponse
    {
        $this->authorize('update', $appointment);

        $appointment->update($request->all());

        return response()->json(['data' => new AppointmentResource($appointment)]);
    }

    public function destroy(Request $request, Appointment $appointment): JsonResponse
    {
        $this->authorize('delete', $appointment);

        $appointment->delete();

        return response()->json([], 204);
    }
}
