<?php

namespace App\Policies;

use App\Models\Consultation;
use App\Models\User;

class ConsultationPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManageConsultations($user);
    }

    public function view(User $user, Consultation $consultation): bool
    {
        return $this->canManageConsultations($user) && ($user->facility_id === $consultation->facility_id || $user->hasRole('administrateur'));
    }

    public function create(User $user): bool
    {
        return $this->canManageConsultations($user) && ($user->facility_id !== null || $user->hasRole('administrateur'));
    }

    public function update(User $user, Consultation $consultation): bool
    {
        return $this->view($user, $consultation);
    }

    private function canManageConsultations(User $user): bool
    {
        return $user->hasRole('administrateur')
            || $user->hasAnyRole(['médecin', 'infirmier', 'réceptionniste', 'laborantin', 'pharmacien', 'caissier']);
    }
}
