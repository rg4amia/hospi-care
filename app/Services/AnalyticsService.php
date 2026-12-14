<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Enums\ConsultationStatus;
use App\Enums\HospitalizationStatus;
use App\Enums\PatientStatus;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\Hospitalization;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class AnalyticsService
{
    public function forUser(User $user, array $filters = []): array
    {
        $facilityId = $filters['facility_id'] ?? $user->facility_id;
        $period = $filters['period'] ?? 'month';

        $isAdmin = $user->hasRole('administrateur');

        if (! $isAdmin && $facilityId !== null && (int) $facilityId !== (int) $user->facility_id) {
            abort(404);
        }

        if (! $isAdmin) {
            $facilityId = $user->facility_id;
        }

        if ($facilityId === null && ! $isAdmin) {
            abort(404);
        }

        $facilityExists = $facilityId === null ? true : Facility::query()->whereKey($facilityId)->exists();
        if ($facilityId !== null && ! $facilityExists) {
            abort(404);
        }

        return [
            'scope' => [
                'facility_id' => $facilityId,
                'period' => $period,
            ],
            'indicators' => [
                'consultations' => $this->countConsultations($facilityId),
                'new_patients' => $this->countNewPatients($facilityId),
                'occupancy_rate' => $this->occupancyRate($facilityId),
                'satisfaction_rate' => $this->satisfactionRate($facilityId),
            ],
        ];
    }

    private function countConsultations(int|string|null $facilityId): int
    {
        return $this->baseQuery(Consultation::query(), $facilityId)->where('status', ConsultationStatus::Terminee)->count();
    }

    private function countNewPatients(int|string|null $facilityId): int
    {
        return $this->baseQuery(Patient::query(), $facilityId)
            ->where('status', PatientStatus::Actif)
            ->count();
    }

    private function occupancyRate(int|string|null $facilityId): float
    {
        $totalHospitalizations = $this->baseQuery(Hospitalization::query(), $facilityId)->count();
        if ($totalHospitalizations === 0) {
            return 0.0;
        }

        $active = $this->baseQuery(Hospitalization::query(), $facilityId)->where('status', HospitalizationStatus::EnCours)->count();

        return (float) round(($active / $totalHospitalizations) * 100, 1);
    }

    private function satisfactionRate(int|string|null $facilityId): float
    {
        $totalAppointments = $this->baseQuery(Appointment::query(), $facilityId)->count();
        if ($totalAppointments === 0) {
            return 0.0;
        }

        $satisfied = $this->baseQuery(Appointment::query(), $facilityId)
            ->where('status', AppointmentStatus::Termine)
            ->count();

        return round(($satisfied / $totalAppointments) * 100, 1);
    }

    private function baseQuery(Builder $query, int|string|null $facilityId): Builder
    {
        return $facilityId === null ? $query : $query->where('facility_id', $facilityId);
    }
}
