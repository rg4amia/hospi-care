<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreConsultationRequest;
use App\Http\Requests\Api\V1\UpdateConsultationRequest;
use App\Http\Resources\ConsultationResource;
use App\Models\Consultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class ConsultationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Consultation::query()->with(['patient', 'doctor', 'appointment']);

        if ($user !== null && ! $user->hasRole('administrateur')) {
            $query->where('facility_id', $user->facility_id);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('reason', 'like', "%{$search}%")
                    ->orWhere('diagnosis', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return ConsultationResource::collection($query->orderByDesc('consulted_at')->paginate(15)->withQueryString());
    }

    public function store(StoreConsultationRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['facility_id'] = $request->user()?->facility_id;

        $consultation = DB::transaction(fn () => Consultation::create($data));

        return response()->json(['data' => new ConsultationResource($consultation)], 201);
    }

    public function show(Request $request, Consultation $consultation): ConsultationResource
    {
        $this->abortIfCrossFacility($request, $consultation);
        $this->authorize('view', $consultation);

        return new ConsultationResource($consultation);
    }

    public function update(UpdateConsultationRequest $request, Consultation $consultation): ConsultationResource
    {
        $this->abortIfCrossFacility($request, $consultation);
        $this->authorize('update', $consultation);

        $consultation->update($request->validated());

        return new ConsultationResource($consultation);
    }

    private function abortIfCrossFacility(Request $request, Consultation $consultation): void
    {
        $user = $request->user();

        if ($user !== null && ! $user->hasRole('administrateur') && $user->facility_id !== $consultation->facility_id) {
            abort(404);
        }
    }
}
