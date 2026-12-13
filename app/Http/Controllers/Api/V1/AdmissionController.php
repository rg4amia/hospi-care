<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreAdmissionRequest;
use App\Http\Requests\Api\V1\UpdateAdmissionRequest;
use App\Http\Resources\AdmissionResource;
use App\Models\Admission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class AdmissionController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Admission::query();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('service', 'like', "%{$search}%")
                    ->orWhere('room', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return AdmissionResource::collection(
            $query->orderByDesc('admitted_at')->paginate(15)->withQueryString()
        );
    }

    public function store(StoreAdmissionRequest $request): JsonResponse
    {
        $admission = DB::transaction(fn () => Admission::create($request->validated()));

        return response()->json(['data' => new AdmissionResource($admission)], 201);
    }

    public function show(Request $request, Admission $admission): AdmissionResource
    {
        if ($request->user() !== null && $request->user()->facility_id !== $admission->facility_id && ! $request->user()->hasRole('administrateur')) {
            abort(404);
        }

        $this->authorize('view', $admission);

        return new AdmissionResource($admission);
    }

    public function update(UpdateAdmissionRequest $request, Admission $admission): AdmissionResource
    {
        if ($request->user() !== null && $request->user()->facility_id !== $admission->facility_id && ! $request->user()->hasRole('administrateur')) {
            abort(404);
        }

        $this->authorize('update', $admission);

        $admission->update($request->validated());

        return new AdmissionResource($admission);
    }
}
