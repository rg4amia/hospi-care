<?php

namespace App\Policies;

use App\Models\LaboratoryRequest;
use App\Models\User;

class LaboratoryRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function view(User $user, LaboratoryRequest $laboratoryRequest): bool
    {
        return $this->canManage($user) && ($user->hasRole('administrateur') || $user->facility_id === $laboratoryRequest->facility_id);
    }

    public function create(User $user): bool
    {
        return $this->canManage($user) && ($user->hasRole('administrateur') || $user->facility_id !== null);
    }

    public function update(User $user, LaboratoryRequest $laboratoryRequest): bool
    {
        return $this->view($user, $laboratoryRequest);
    }

    public function validateResult(User $user, LaboratoryRequest $laboratoryRequest): bool
    {
        return $this->view($user, $laboratoryRequest) && $user->hasAnyRole(['laborantin', 'administrateur']);
    }

    private function canManage(User $user): bool
    {
        return $user->hasRole('administrateur')
            || $user->hasAnyRole(['médecin', 'infirmier', 'réceptionniste', 'laborantin']);
    }
}
