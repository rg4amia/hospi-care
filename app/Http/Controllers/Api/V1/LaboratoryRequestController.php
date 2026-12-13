<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreLaboratoryRequestRequest;
use App\Http\Requests\Api\V1\ValidateLaboratoryResultRequest;
use App\Http\Resources\LaboratoryRequestResource;
use App\Http\Resources\LaboratoryResultResource;
use App\Models\LaboratoryRequest;
use App\Models\LaboratoryResult;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class LaboratoryRequestController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $query = LaboratoryRequest::query();

        if ($user !== null && ! $user->hasRole('administrateur')) {
            $query->where('facility_id', $user->facility_id);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('exam_type', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return LaboratoryRequestResource::collection(
            $query->orderByDesc('requested_at')->paginate(15)->withQueryString()
        );
    }

    public function store(StoreLaboratoryRequestRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['facility_id'] = $request->user()?->facility_id;
        $data['requested_by_id'] = $request->user()?->id;
        $data['status'] = 'En cours';

        $laboratoryRequest = DB::transaction(fn () => LaboratoryRequest::create($data));

        return response()->json(['data' => new LaboratoryRequestResource($laboratoryRequest)], 201);
    }

    public function show(Request $request, LaboratoryRequest $laboratoryRequest): LaboratoryRequestResource
    {
        $this->abortIfCrossFacility($request, $laboratoryRequest);
        $this->authorize('view', $laboratoryRequest);

        return new LaboratoryRequestResource($laboratoryRequest);
    }

    public function validateResult(ValidateLaboratoryResultRequest $request, LaboratoryRequest $laboratoryRequest): LaboratoryResultResource
    {
        $this->abortIfCrossFacility($request, $laboratoryRequest);

        $result = DB::transaction(function () use ($request, $laboratoryRequest): LaboratoryResult {
            $data = $request->validated();

            $result = $laboratoryRequest->result()->updateOrCreate(
                ['laboratory_request_id' => $laboratoryRequest->id],
                [
                    'facility_id' => $laboratoryRequest->facility_id,
                    'recorded_by_id' => $request->user()?->id,
                    'result_text' => $data['result_text'],
                    'interpretation' => $data['interpretation'] ?? null,
                    'status' => 'Validé',
                    'recorded_at' => now(),
                    'validated_at' => $data['validated_at'] ?? now(),
                ]
            );

            $laboratoryRequest->update([
                'status' => 'Validé',
                'validated_at' => $data['validated_at'] ?? now(),
            ]);

            return $result;
        });

        return new LaboratoryResultResource($result);
    }

    private function abortIfCrossFacility(Request $request, LaboratoryRequest $laboratoryRequest): void
    {
        $user = $request->user();

        if ($user !== null && ! $user->hasRole('administrateur') && $user->facility_id !== $laboratoryRequest->facility_id) {
            abort(404);
        }
    }
}
