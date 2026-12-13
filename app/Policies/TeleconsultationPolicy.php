<?php

namespace App\Policies;

use App\Models\Teleconsultation;
use App\Models\User;

class TeleconsultationPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function view(User $user, Teleconsultation $teleconsultation): bool
    {
        return $this->canManage($user) && ($user->hasRole('administrateur') || $user->facility_id === $teleconsultation->facility_id);
    }

    public function create(User $user): bool
    {
        return $this->canManage($user);
    }

    public function update(User $user, Teleconsultation $teleconsultation): bool
    {
        return $this->view($user, $teleconsultation);
    }

    private function canManage(User $user): bool
    {
        return $user->hasRole('administrateur') || $user->hasAnyRole(['médecin', 'infirmier', 'réceptionniste']);
    }
}
