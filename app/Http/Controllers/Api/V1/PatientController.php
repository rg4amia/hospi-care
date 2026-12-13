<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePatientRequest;
use App\Http\Requests\Api\V1\UpdatePatientRequest;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $patients = Patient::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('patient_number', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($user !== null && ! $user->hasRole('administrateur'), fn ($query) => $query->where('facility_id', $user->facility_id))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(15)
            ->withQueryString();

        return PatientResource::collection($patients);
    }

    public function store(StorePatientRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $data['facility_id'] = $data['facility_id'] ?? $user?->facility_id;

        $patient = DB::transaction(fn (): Patient => Patient::create($data));

        return response()->json(['data' => new PatientResource($patient)], 201);
    }

    public function show(Request $request, Patient $patient): PatientResource
    {
        $this->abortIfCrossFacility($request, $patient);
        $this->authorize('view', $patient);

        return new PatientResource($patient);
    }

    public function update(UpdatePatientRequest $request, Patient $patient): PatientResource
    {
        $this->abortIfCrossFacility($request, $patient);
        $this->authorize('update', $patient);

        $patient->update($request->validated());

        return new PatientResource($patient);
    }

    public function destroy(Request $request, Patient $patient): JsonResponse
    {
        $this->abortIfCrossFacility($request, $patient);
        $this->authorize('delete', $patient);

        $patient->delete();

        return response()->json([], 204);
    }

    private function abortIfCrossFacility(Request $request, Patient $patient): void
    {
        $user = $request->user();

        if ($user !== null && ! $user->hasRole('administrateur') && $user->facility_id !== $patient->facility_id) {
            abort(404);
        }
    }
}
