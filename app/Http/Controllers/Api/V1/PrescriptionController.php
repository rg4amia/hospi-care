<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePrescriptionRequest;
use App\Http\Requests\Api\V1\UpdatePrescriptionRequest;
use App\Http\Resources\PrescriptionResource;
use App\Models\Prescription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Prescription::query()->with('items');

        if ($request->user() !== null && ! $request->user()->hasRole('administrateur')) {
            $query->where('facility_id', $request->user()->facility_id);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('diagnosis', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return PrescriptionResource::collection($query->orderByDesc('prescribed_at')->paginate(15)->withQueryString());
    }

    public function store(StorePrescriptionRequest $request): JsonResponse
    {
        $data = $request->validated();
        $items = $data['items'];
        unset($data['items']);
        $data['facility_id'] = $request->user()?->facility_id;

        $prescription = DB::transaction(function () use ($data, $items): Prescription {
            $prescription = Prescription::create($data);
            $prescription->items()->createMany($items);

            return $prescription->load('items');
        });

        return response()->json(['data' => new PrescriptionResource($prescription)], 201);
    }

    public function show(Request $request, Prescription $prescription): PrescriptionResource
    {
        $this->abortIfCrossFacility($request, $prescription);
        $this->authorize('view', $prescription);

        return new PrescriptionResource($prescription->loadMissing('items'));
    }

    public function update(UpdatePrescriptionRequest $request, Prescription $prescription): PrescriptionResource
    {
        $this->abortIfCrossFacility($request, $prescription);
        $this->authorize('update', $prescription);

        $data = $request->validated();
        if (array_key_exists('items', $data)) {
            $items = $data['items'];
            unset($data['items']);
        }

        DB::transaction(function () use ($prescription, $data, $items ?? null): void {
            $prescription->update($data);

            if (isset($items)) {
                $prescription->items()->delete();
                $prescription->items()->createMany($items);
            }
        });

        return new PrescriptionResource($prescription->load('items'));
    }

    private function abortIfCrossFacility(Request $request, Prescription $prescription): void
    {
        $user = $request->user();

        if ($user !== null && ! $user->hasRole('administrateur') && $user->facility_id !== $prescription->facility_id) {
            abort(404);
        }
    }
}
