<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManagePatients($user);
    }

    public function view(User $user, Patient $patient): bool
    {
        return $this->canManagePatients($user) && ($user->hasRole('administrateur') || $user->facility_id === $patient->facility_id);
    }

    public function create(User $user): bool
    {
        return $this->canManagePatients($user) && ($user->hasRole('administrateur') || $user->facility_id !== null);
    }

    public function update(User $user, Patient $patient): bool
    {
        return $this->view($user, $patient);
    }

    public function delete(User $user, Patient $patient): bool
    {
        return $this->view($user, $patient);
    }

    private function canManagePatients(User $user): bool
    {
        return $user->hasRole('administrateur')
            || $user->hasAnyRole(['médecin', 'infirmier', 'réceptionniste', 'laborantin', 'pharmacien', 'caissier']);
    }
}
