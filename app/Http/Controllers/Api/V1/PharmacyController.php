<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\DispensePrescriptionRequest;
use App\Http\Requests\Api\V1\StoreMedicationRequest;
use App\Http\Requests\Api\V1\StoreStockMovementRequest;
use App\Http\Resources\PrescriptionResource;
use App\Models\Medication;
use App\Models\Prescription;
use App\Models\StockBatch;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PharmacyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Medication::query()->withCount(['batches as available_stock' => function ($query): void {
            $query->select(DB::raw('coalesce(sum(quantity_remaining), 0)'));
        }]);

        $user = $request->user();

        if ($user !== null && ! $user->hasRole('administrateur')) {
            $query->where('facility_id', $user->facility_id);
        }

        return response()->json([
            'data' => $query->orderBy('name')->get(),
        ]);
    }

    public function store(StoreMedicationRequest $request): JsonResponse
    {
        $medication = Medication::query()->create($request->validated());

        return response()->json([
            'data' => $medication,
        ], 201);
    }

    public function update(StoreMedicationRequest $request, Medication $medication): JsonResponse
    {
        $medication->update($request->validated());

        return response()->json([
            'data' => $medication->refresh(),
        ]);
    }

    public function destroy(Medication $medication): JsonResponse
    {
        $medication->delete();

        return response()->json(status: 204);
    }

    public function storeStockMovement(StoreStockMovementRequest $request): JsonResponse
    {
        $movement = DB::transaction(function () use ($request): StockMovement {
            $data = $request->validated();
            $facilityId = $request->user()?->facility_id ?? $data['facility_id'] ?? null;
            $batch = null;

            if (($data['type'] ?? null) === 'incoming') {
                $batch = StockBatch::query()->create([
                    'facility_id' => $facilityId,
                    'medication_id' => $data['medication_id'],
                    'batch_number' => $data['batch_number'],
                    'supplier_name' => $data['supplier_name'] ?? null,
                    'quantity_received' => $data['quantity'],
                    'quantity_remaining' => $data['quantity'],
                    'expires_at' => $data['expires_at'] ?? null,
                    'received_at' => $data['received_at'] ?? now(),
                ]);
            } elseif (($data['type'] ?? null) === 'dispense' && isset($data['stock_batch_id'])) {
                $batch = StockBatch::query()
                    ->where('facility_id', $facilityId)
                    ->findOrFail($data['stock_batch_id']);
                $batch->decrement('quantity_remaining', $data['quantity']);
            }

            return StockMovement::query()->create([
                'facility_id' => $facilityId,
                'medication_id' => $data['medication_id'],
                'stock_batch_id' => $batch?->id ?? ($data['stock_batch_id'] ?? null),
                'prescription_id' => $data['prescription_id'] ?? null,
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'reason' => $data['reason'] ?? null,
            ]);
        });

        return response()->json([
            'data' => $movement,
        ], 201);
    }

    public function dispense(DispensePrescriptionRequest $request, Prescription $prescription): JsonResponse
    {
        $data = $request->validated();

        $prescription->loadMissing('items');

        DB::transaction(function () use ($prescription, $data): void {
            foreach ($data['items'] as $item) {
                $batch = StockBatch::query()
                    ->where('facility_id', $prescription->facility_id)
                    ->where('medication_id', $item['medication_id'])
                    ->where('quantity_remaining', '>=', $item['quantity'])
                    ->orderByRaw('expires_at is null, expires_at asc')
                    ->firstOrFail();

                $batch->decrement('quantity_remaining', $item['quantity']);

                StockMovement::query()->create([
                    'facility_id' => $prescription->facility_id,
                    'medication_id' => $item['medication_id'],
                    'stock_batch_id' => $batch->id,
                    'prescription_id' => $prescription->id,
                    'type' => 'dispense',
                    'quantity' => $item['quantity'],
                    'reason' => $data['reason'] ?? 'Délivrance ordonnance',
                ]);
            }

            $prescription->forceFill([
                'status' => 'Délivrée',
                'delivered_at' => now(),
            ])->save();
        });

        return response()->json([
            'data' => new PrescriptionResource($prescription->refresh()->load('items')),
        ]);
    }
}
