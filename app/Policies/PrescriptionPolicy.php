<?php

namespace App\Policies;

use App\Models\Prescription;
use App\Models\User;

class PrescriptionPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManagePrescriptions($user);
    }

    public function view(User $user, Prescription $prescription): bool
    {
        return $this->canManagePrescriptions($user) && ($user->hasRole('administrateur') || $user->facility_id === $prescription->facility_id);
    }

    public function create(User $user): bool
    {
        return $this->canManagePrescriptions($user) && ($user->hasRole('administrateur') || $user->facility_id !== null);
    }

    public function update(User $user, Prescription $prescription): bool
    {
        return $this->view($user, $prescription);
    }

    private function canManagePrescriptions(User $user): bool
    {
        return $user->hasRole('administrateur')
            || $user->hasAnyRole(['médecin', 'infirmier', 'pharmacien']);
    }
}
