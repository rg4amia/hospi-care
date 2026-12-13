<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreFacilityRequest;
use App\Http\Requests\Api\V1\UpdateFacilityRequest;
use App\Http\Resources\FacilityResource;
use App\Models\Facility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class FacilityController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $facilities = Facility::query()
            ->when($user !== null && ! $user->hasRole('administrateur'), function ($query) use ($user): void {
                $query->whereKey($user->facility_id);
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return FacilityResource::collection($facilities);
    }

    public function store(StoreFacilityRequest $request): JsonResponse
    {
        $facility = DB::transaction(function () use ($request): Facility {
            return Facility::create($request->validated());
        });

        return response()->json(['data' => new FacilityResource($facility)], 201);
    }

    public function show(Request $request, Facility $facility): FacilityResource
    {
        if ($request->user() !== null && $request->user()->facility_id !== $facility->id && ! $request->user()->hasRole('administrateur')) {
            abort(404);
        }

        $this->authorize('view', $facility);

        return new FacilityResource($facility);
    }

    public function update(UpdateFacilityRequest $request, Facility $facility): FacilityResource
    {
        if ($request->user() !== null && $request->user()->facility_id !== $facility->id && ! $request->user()->hasRole('administrateur')) {
            abort(404);
        }

        $this->authorize('update', $facility);

        $facility->update($request->validated());

        return new FacilityResource($facility);
    }
}
