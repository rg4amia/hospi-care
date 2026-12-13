<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreTeleconsultationRequest;
use App\Http\Requests\Api\V1\UpdateTeleconsultationRequest;
use App\Http\Resources\TeleconsultationResource;
use App\Models\Teleconsultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TeleconsultationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Teleconsultation::query()->with(['patient', 'doctor']);

        if ($user = $request->user()) {
            if (! $user->hasRole('administrateur')) {
                $query->where('facility_id', $user->facility_id);
            }
        }

        return TeleconsultationResource::collection($query->orderByDesc('scheduled_at')->paginate(15)->withQueryString());
    }

    public function store(StoreTeleconsultationRequest $request): JsonResponse
    {
        $this->authorize('create', Teleconsultation::class);

        $data = $request->validated();
        $data['facility_id'] = $request->user()?->facility_id;

        $teleconsultation = DB::transaction(function () use ($data): Teleconsultation {
            $this->assertNoScheduleConflict($data['facility_id'], $data['doctor_id'], $data['scheduled_at'], null);

            return Teleconsultation::create($data);
        });

        return response()->json(['data' => new TeleconsultationResource($teleconsultation)], 201);
    }

    public function show(Request $request, Teleconsultation $teleconsultation): TeleconsultationResource
    {
        $this->abortIfCrossFacility($request, $teleconsultation);
        $this->authorize('view', $teleconsultation);

        return new TeleconsultationResource($teleconsultation);
    }

    public function update(UpdateTeleconsultationRequest $request, Teleconsultation $teleconsultation): TeleconsultationResource
    {
        $this->abortIfCrossFacility($request, $teleconsultation);
        $this->authorize('update', $teleconsultation);

        $data = $request->validated();
        $facilityId = $teleconsultation->facility_id;
        $doctorId = $data['doctor_id'] ?? $teleconsultation->doctor_id;
        $scheduledAt = $data['scheduled_at'] ?? $teleconsultation->scheduled_at;

        $this->assertNoScheduleConflict($facilityId, $doctorId, $scheduledAt, $teleconsultation->id);

        $teleconsultation->update($data);

        return new TeleconsultationResource($teleconsultation);
    }

    private function abortIfCrossFacility(Request $request, Teleconsultation $teleconsultation): void
    {
        $user = $request->user();

        if ($user !== null && ! $user->hasRole('administrateur') && $user->facility_id !== $teleconsultation->facility_id) {
            abort(404);
        }
    }

    private function assertNoScheduleConflict(int|string|null $facilityId, int $doctorId, mixed $scheduledAt, ?int $ignoreId): void
    {
        $start = Carbon::parse($scheduledAt);
        $end = $start->copy()->addMinutes(60);

        $conflict = Teleconsultation::query()
            ->where('facility_id', $facilityId)
            ->where('doctor_id', $doctorId)
            ->when($ignoreId !== null, fn ($q) => $q->whereKeyNot($ignoreId))
            ->where(function ($q) use ($start, $end): void {
                $q->whereBetween('scheduled_at', [$start, $end])
                    ->orWhere(function ($q) use ($start): void {
                        $q->where('scheduled_at', '<=', $start)->whereRaw('DATE_ADD(scheduled_at, INTERVAL duration_minutes MINUTE) > ?', [$start]);
                    });
            })
            ->exists();

        if ($conflict) {
            abort(422, 'Créneau déjà réservé.');
        }
    }
}
