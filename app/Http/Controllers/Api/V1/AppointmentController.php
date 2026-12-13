<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreAppointmentRequest;
use App\Http\Requests\Api\V1\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Appointment::query();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%")
                    ->orWhere('reason', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return AppointmentResource::collection(
            $query->orderByDesc('scheduled_at')->paginate(15)->withQueryString()
        );
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $appointment = DB::transaction(fn () => Appointment::create($request->validated()));

        return response()->json(['data' => new AppointmentResource($appointment)], 201);
    }

    public function show(Request $request, Appointment $appointment): AppointmentResource
    {
        if ($request->user() !== null && $request->user()->facility_id !== $appointment->facility_id && ! $request->user()->hasRole('administrateur')) {
            abort(404);
        }

        $this->authorize('view', $appointment);

        return new AppointmentResource($appointment);
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): AppointmentResource
    {
        if ($request->user() !== null && $request->user()->facility_id !== $appointment->facility_id && ! $request->user()->hasRole('administrateur')) {
            abort(404);
        }

        $this->authorize('update', $appointment);

        $appointment->update($request->validated());

        return new AppointmentResource($appointment);
    }
}
