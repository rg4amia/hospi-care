<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\PrescriptionResource;
use App\Models\Medication;
use App\Models\Prescription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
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

        return Inertia::render('clinic/prescriptions/show', [
            'prescription' => (new PrescriptionResource($prescription->loadMissing(['patient', 'prescriber', 'items'])))->resolve($request),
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
}
