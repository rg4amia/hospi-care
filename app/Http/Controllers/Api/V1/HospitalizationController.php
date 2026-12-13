<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreHospitalizationRequest;
use App\Http\Requests\Api\V1\UpdateHospitalizationRequest;
use App\Http\Resources\HospitalizationResource;
use App\Models\Hospitalization;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class HospitalizationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Hospitalization::query();

        if ($request->user() !== null && ! $request->user()->hasRole('administrateur')) {
            $query->where('facility_id', $request->user()->facility_id);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('service', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return HospitalizationResource::collection(
            $query->orderByDesc('admitted_at')->paginate(15)->withQueryString()
        );
    }

    public function store(StoreHospitalizationRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['facility_id'] = $request->user()?->facility_id;

        $hospitalization = DB::transaction(fn () => Hospitalization::create($data));

        return response()->json(['data' => new HospitalizationResource($hospitalization)], 201);
    }

    public function show(Request $request, Hospitalization $hospitalization): HospitalizationResource
    {
        $this->abortIfCrossFacility($request, $hospitalization);
        $this->authorize('view', $hospitalization);

        return new HospitalizationResource($hospitalization);
    }

    public function update(UpdateHospitalizationRequest $request, Hospitalization $hospitalization): HospitalizationResource
    {
        $this->abortIfCrossFacility($request, $hospitalization);
        $this->authorize('update', $hospitalization);

        $hospitalization->update($request->validated());

        return new HospitalizationResource($hospitalization);
    }

    private function abortIfCrossFacility(Request $request, Hospitalization $hospitalization): void
    {
        $user = $request->user();

        if ($user !== null && ! $user->hasRole('administrateur') && $user->facility_id !== $hospitalization->facility_id) {
            abort(404);
        }
    }
}
