<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\PatientCardToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PatientCardTokenController extends Controller
{
    public function show(Request $request, Patient $patient): JsonResponse
    {
        $this->ensureFacilityAccess($request, $patient);
        $this->authorize('view', $patient);

        $token = $patient->cardToken()->whereNull('revoked_at')->first();

        return response()->json([
            'data' => [
                'patient_id' => $patient->id,
                'patient_number' => $patient->patient_number,
                'token' => $token?->token_hash,
                'revoked_at' => $token?->revoked_at?->toIso8601String(),
                'expires_at' => $token?->expires_at?->toIso8601String(),
            ],
        ]);
    }

    public function store(Request $request, Patient $patient): JsonResponse
    {
        $this->ensureFacilityAccess($request, $patient);
        $this->authorize('update', $patient);

        $payload = DB::transaction(function () use ($patient): PatientCardToken {
            $patient->cardToken()->whereNull('revoked_at')->update(['revoked_at' => Carbon::now()]);

            return PatientCardToken::create([
                'facility_id' => $patient->facility_id,
                'patient_id' => $patient->id,
                'token_hash' => hash('sha256', Str::random(64)),
                'expires_at' => Carbon::now()->addYear(),
            ]);
        });

        return response()->json([
            'data' => [
                'patient_id' => $patient->id,
                'token' => $payload->token_hash,
                'revoked_at' => $payload->revoked_at?->toIso8601String(),
                'expires_at' => $payload->expires_at?->toIso8601String(),
            ],
        ], 201);
    }

    public function destroy(Request $request, Patient $patient): JsonResponse
    {
        $this->ensureFacilityAccess($request, $patient);
        $this->authorize('update', $patient);

        $token = $patient->cardToken()->whereNull('revoked_at')->firstOrFail();
        $token->update(['revoked_at' => Carbon::now()]);

        return response()->json(null, 204);
    }

    private function ensureFacilityAccess(Request $request, Patient $patient): void
    {
        $user = $request->user();

        if ($user !== null && $user->facility_id !== $patient->facility_id && ! $user->hasRole('administrateur')) {
            abort(404);
        }
    }
}
