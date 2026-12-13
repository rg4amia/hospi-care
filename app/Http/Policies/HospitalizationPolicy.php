<?php

namespace App\Http\Policies;

use App\Models\Hospitalization;
use App\Models\User;

class HospitalizationPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManageHospitalizations($user);
    }

    public function view(User $user, Hospitalization $hospitalization): bool
    {
        return $this->canManageHospitalizations($user) && ($user->hasRole('administrateur') || $user->facility_id === $hospitalization->facility_id);
    }

    public function create(User $user): bool
    {
        return $this->canManageHospitalizations($user) && ($user->hasRole('administrateur') || $user->facility_id !== null);
    }

    public function update(User $user, Hospitalization $hospitalization): bool
    {
        return $this->view($user, $hospitalization);
    }

    private function canManageHospitalizations(User $user): bool
    {
        return $user->hasRole('administrateur')
            || $user->hasAnyRole(['médecin', 'infirmier', 'réceptionniste']);
    }
}
