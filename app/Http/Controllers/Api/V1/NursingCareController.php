<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreNursingCareRequest;
use App\Http\Requests\Api\V1\UpdateNursingCareRequest;
use App\Http\Resources\NursingCareResource;
use App\Models\NursingCare;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class NursingCareController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = NursingCare::query()->with(['patient', 'consultation', 'admission', 'prescription']);

        if ($request->user() !== null && ! $request->user()->hasRole('administrateur')) {
            $query->where('facility_id', $request->user()->facility_id);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return NursingCareResource::collection($query->orderByDesc('planned_at')->paginate(15)->withQueryString());
    }

    public function store(StoreNursingCareRequest $request): JsonResponse
    {
        $this->authorize('create', NursingCare::class);

        $data = $request->validated();
        $data['facility_id'] = $request->user()?->facility_id;

        $nursingCare = DB::transaction(fn () => NursingCare::create($data));

        return response()->json(['data' => new NursingCareResource($nursingCare)], 201);
    }

    public function show(Request $request, NursingCare $nursingCare): NursingCareResource
    {
        $this->abortIfCrossFacility($request, $nursingCare);
        $this->authorize('view', $nursingCare);

        return new NursingCareResource($nursingCare);
    }

    public function update(UpdateNursingCareRequest $request, NursingCare $nursingCare): NursingCareResource
    {
        $this->abortIfCrossFacility($request, $nursingCare);
        $this->authorize('update', $nursingCare);

        $nursingCare->update($request->validated());

        return new NursingCareResource($nursingCare);
    }

    private function abortIfCrossFacility(Request $request, NursingCare $nursingCare): void
    {
        $user = $request->user();

        if ($user !== null && ! $user->hasRole('administrateur') && $user->facility_id !== $nursingCare->facility_id) {
            abort(404);
        }
    }
}
