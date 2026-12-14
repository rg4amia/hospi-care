<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\PrescriptionResource;
use App\Models\Medication;
use App\Models\Prescription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

    public function show(Request $request, Prescription $prescription): Response
    {
        $this->authorize('view', $prescription);
        $this->abortIfCrossFacility($request, $prescription);

        $medications = Medication::query()
            ->where('facility_id', $prescription->facility_id)
            ->withSum('batches as available_stock', 'quantity_remaining')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'unit', 'strength'])
            ->map(fn (Medication $medication): array => [
                'id' => $medication->id,
                'name' => $medication->name,
                'code' => $medication->code,
                'unit' => $medication->unit,
                'strength' => $medication->strength,
                'available_stock' => (int) $medication->available_stock,
            ])
            ->all();

        $prescriptionData = (new PrescriptionResource($prescription->loadMissing(['patient', 'prescriber', 'items'])))->resolve($request);

        $prescriptionData['items'] = collect($prescriptionData['items'] ?? [])
            ->sortBy('id')
            ->values()
            ->map(function (array $item) use ($medications): array {
                $item['matched_medication_id'] = $this->matchMedicationId((string) $item['medication'], $medications);

                return $item;
            })
            ->all();

        return Inertia::render('clinic/prescriptions/show', [
            'prescription' => $prescriptionData,
            'medications' => $medications,
        ]);
    }

    public function pdf(Request $request, Prescription $prescription)
    {
        $this->authorize('view', $prescription);

        if ($request->user() !== null && ! $request->user()->hasRole('administrateur') && $request->user()->facility_id !== $prescription->facility_id) {
            abort(404);
        }

        $prescription->loadMissing(['patient', 'prescriber', 'items']);

        $pdf = Pdf::loadView('clinic.prescriptions.pdf', [
            'prescription' => $prescription,
        ]);

        return $pdf->download($prescription->reference.'.pdf');
    }

    private function abortIfCrossFacility(Request $request, Prescription $prescription): void
    {
        if ($request->user() !== null && ! $request->user()->hasRole('administrateur') && $request->user()->facility_id !== $prescription->facility_id) {
            abort(404);
        }
    }

    /**
     * @param  array<int, array{id: int, name: string, code?: string|null, strength?: string|null}>  $medications
     */
    private function matchMedicationId(string $itemMedication, array $medications): ?int
    {
        $normalizedItem = $this->normalizeMedicationValue($itemMedication);
        $compactItem = $this->compactMedicationValue($itemMedication);

        foreach ($medications as $medication) {
            $code = (string) ($medication['code'] ?? '');
            $normalizedCode = $this->normalizeMedicationValue($code);
            $compactCode = $this->compactMedicationValue($code);

            if ($compactCode !== '' && $compactItem === $compactCode) {
                return $medication['id'];
            }

            if ($normalizedCode !== '' && $normalizedItem === $normalizedCode) {
                return $medication['id'];
            }

            if ($compactCode !== '' && str_contains($compactItem, $compactCode)) {
                return $medication['id'];
            }

            if ($normalizedCode !== '' && str_contains($normalizedItem, $normalizedCode)) {
                return $medication['id'];
            }

            $name = (string) ($medication['name'] ?? '');
            $strength = (string) ($medication['strength'] ?? '');
            $equivalents = array_values(array_filter([
                $this->normalizeMedicationValue($name),
                $this->normalizeMedicationValue(trim($name.' '.$strength)),
                $this->compactMedicationValue($name),
                $this->compactMedicationValue(trim($name.' '.$strength)),
            ]));

            foreach ($equivalents as $equivalent) {
                if ($equivalent === '' || $normalizedItem === $equivalent || $compactItem === $equivalent) {
                    return $medication['id'];
                }

                if (str_contains($normalizedItem, $equivalent) || str_contains($equivalent, $normalizedItem)) {
                    return $medication['id'];
                }

                if (str_contains($compactItem, $equivalent) || str_contains($equivalent, $compactItem)) {
                    return $medication['id'];
                }
            }
        }

        return null;
    }

    private function normalizeMedicationValue(string $value): string
    {
        return Str::of($value)
            ->ascii()
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', ' ')
            ->squish()
            ->toString();
    }

    private function compactMedicationValue(string $value): string
    {
        return Str::of($value)
            ->ascii()
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '')
            ->toString();
    }
}
