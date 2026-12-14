<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePatientRequest;
use App\Http\Requests\Api\V1\UpdatePatientRequest;
use App\Http\Resources\PatientResource;
use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\HomeVisit;
use App\Models\Hospitalization;
use App\Models\Insurance;
use App\Models\Invoice;
use App\Models\LaboratoryRequest;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\PatientCardToken;
use App\Models\Prescription;
use App\Models\QueueTicket;
use App\Models\Teleconsultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PatientController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $patients = Patient::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('patient_number', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($user !== null && ! $user->hasRole('administrateur'), fn ($query) => $query->where('facility_id', $user->facility_id))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(15)
            ->withQueryString();

        $patients->getCollection()->transform(function (Patient $patient) use ($user): Patient {
            $patient->setAttribute('duplicate_candidates', $this->duplicateCandidatesFor($patient, $user?->facility_id));

            return $patient;
        });

        return PatientResource::collection($patients);
    }

    public function show(Request $request, Patient $patient): PatientResource
    {
        $this->abortIfCrossFacility($request, $patient);
        $this->authorize('view', $patient);

        $patient->setAttribute('duplicate_candidates', $this->duplicateCandidatesFor($patient, $request->user()?->facility_id));

        return new PatientResource($patient);
    }

    public function store(StorePatientRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['facility_id'] = $data['facility_id'] ?? $request->user()?->facility_id;

        $patient = Patient::create($data);
        $patient->setAttribute('duplicate_candidates', $this->duplicateCandidatesFor($patient, $request->user()?->facility_id));

        return response()->json(['data' => new PatientResource($patient)], 201);
    }

    public function update(UpdatePatientRequest $request, Patient $patient): PatientResource
    {
        $this->abortIfCrossFacility($request, $patient);
        $this->authorize('update', $patient);

        $patient->update($request->validated());
        $patient->setAttribute('duplicate_candidates', $this->duplicateCandidatesFor($patient, $request->user()?->facility_id));

        return new PatientResource($patient);
    }

    public function destroy(Request $request, Patient $patient): JsonResponse
    {
        $this->abortIfCrossFacility($request, $patient);
        $this->authorize('delete', $patient);

        $patient->delete();

        return response()->json(status: 204);
    }

    public function merge(Request $request, Patient $patient): JsonResponse
    {
        $this->abortIfCrossFacility($request, $patient);
        $this->authorize('update', $patient);

        $validated = $request->validate([
            'source_patient_id' => ['required', 'integer', 'exists:patients,id'],
        ]);

        $sourcePatient = Patient::query()->findOrFail($validated['source_patient_id']);

        if ($sourcePatient->id === $patient->id) {
            throw ValidationException::withMessages([
                'source_patient_id' => 'Le patient source doit être différent du patient cible.',
            ]);
        }

        $this->abortIfCrossFacility($request, $sourcePatient);

        if ($sourcePatient->facility_id !== $patient->facility_id) {
            abort(404);
        }

        $merged = DB::transaction(function () use ($patient, $sourcePatient): array {
            $merged = [
                'appointments' => Appointment::query()->where('patient_id', $sourcePatient->id)->count(),
                'queue_tickets' => QueueTicket::query()->where('patient_id', $sourcePatient->id)->count(),
                'consultations' => Consultation::query()->where('patient_id', $sourcePatient->id)->count(),
                'admissions' => Admission::query()->where('patient_id', $sourcePatient->id)->count(),
                'home_visits' => HomeVisit::query()->where('patient_id', $sourcePatient->id)->count(),
                'hospitalizations' => Hospitalization::query()->where('patient_id', $sourcePatient->id)->count(),
                'insurances' => Insurance::query()->where('patient_id', $sourcePatient->id)->count(),
                'invoices' => Invoice::query()->where('patient_id', $sourcePatient->id)->count(),
                'laboratory_requests' => LaboratoryRequest::query()->where('patient_id', $sourcePatient->id)->count(),
                'nursing_cares' => NursingCare::query()->where('patient_id', $sourcePatient->id)->count(),
                'prescriptions' => Prescription::query()->where('patient_id', $sourcePatient->id)->count(),
                'teleconsultations' => Teleconsultation::query()->where('patient_id', $sourcePatient->id)->count(),
                'card_tokens' => PatientCardToken::query()->where('patient_id', $sourcePatient->id)->count(),
            ];

            Appointment::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            QueueTicket::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            Consultation::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            Admission::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            HomeVisit::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            Hospitalization::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            Insurance::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            Invoice::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            LaboratoryRequest::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            NursingCare::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            Prescription::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            Teleconsultation::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);
            PatientCardToken::query()->where('patient_id', $sourcePatient->id)->update(['patient_id' => $patient->id]);

            $sourcePatient->delete();

            return $merged;
        });

        return response()->json([
            'data' => new PatientResource($patient->refresh()),
            'merged' => $merged,
        ]);
    }

    private function duplicateCandidatesFor(Patient $patient, ?int $facilityId): array
    {
        return Patient::query()
            ->whereKeyNot($patient->id)
            ->when($facilityId !== null, fn ($query) => $query->where('facility_id', $facilityId))
            ->where(function ($query) use ($patient): void {
                $query->where('patient_number', $patient->patient_number)
                    ->orWhere(function ($query) use ($patient): void {
                        $query->whereRaw('lower(first_name) = ?', [mb_strtolower($patient->first_name)])
                            ->whereRaw('lower(last_name) = ?', [mb_strtolower($patient->last_name)]);
                    })
                    ->orWhere(function ($query) use ($patient): void {
                        if ($patient->phone === null) {
                            $query->whereRaw('0 = 1');

                            return;
                        }

                        $query->where('phone', $patient->phone);
                    });
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->limit(5)
            ->get(['id', 'patient_number', 'first_name', 'last_name', 'phone'])
            ->map(fn (Patient $candidate): array => [
                'id' => $candidate->id,
                'patient_number' => $candidate->patient_number,
                'name' => trim($candidate->first_name.' '.$candidate->last_name),
                'phone' => $candidate->phone,
            ])
            ->all();
    }

    private function abortIfCrossFacility(Request $request, Patient $patient): void
    {
        $user = $request->user();

        if ($user !== null && ! $user->hasRole('administrateur') && $user->facility_id !== $patient->facility_id) {
            abort(404);
        }
    }
}
