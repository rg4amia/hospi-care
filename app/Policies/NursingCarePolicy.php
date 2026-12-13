<?php

namespace App\Policies;

use App\Models\NursingCare;
use App\Models\User;

class NursingCarePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManageNursingCare($user);
    }

    public function view(User $user, NursingCare $nursingCare): bool
    {
        return $this->canManageNursingCare($user) && ($user->hasRole('administrateur') || $user->facility_id === $nursingCare->facility_id);
    }

    public function create(User $user): bool
    {
        return $this->canManageNursingCare($user) && ($user->hasRole('administrateur') || $user->facility_id !== null);
    }

    public function update(User $user, NursingCare $nursingCare): bool
    {
        return $this->view($user, $nursingCare);
    }

    private function canManageNursingCare(User $user): bool
    {
        return $user->hasRole('administrateur')
            || $user->hasAnyRole(['infirmier', 'médecin']);
    }
}
