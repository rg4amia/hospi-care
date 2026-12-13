<?php

namespace App\Policies;

use App\Models\Medication;
use App\Models\User;

class MedicationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Medication $medication): bool
    {
        return $user->hasRole('administrateur') || $user->facility_id === $medication->facility_id;
    }

    public function create(User $user): bool
    {
        return $user->facility_id !== null || $user->hasRole('administrateur');
    }

    public function update(User $user, Medication $medication): bool
    {
        return $this->view($user, $medication);
    }

    public function delete(User $user, Medication $medication): bool
    {
        return $this->view($user, $medication);
    }

    public function restore(User $user, Medication $medication): bool
    {
        return $this->view($user, $medication);
    }

    public function forceDelete(User $user, Medication $medication): bool
    {
        return $user->hasRole('administrateur');
    }
}
