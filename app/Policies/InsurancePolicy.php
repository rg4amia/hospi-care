<?php

namespace App\Policies;

use App\Models\Insurance;
use App\Models\User;

class InsurancePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function view(User $user, Insurance $insurance): bool
    {
        return $this->canManage($user) && ($user->hasRole('administrateur') || $user->facility_id === $insurance->facility_id);
    }

    public function create(User $user): bool
    {
        return $this->canManage($user) && ($user->hasRole('administrateur') || $user->facility_id !== null);
    }

    public function update(User $user, Insurance $insurance): bool
    {
        return $this->view($user, $insurance);
    }

    private function canManage(User $user): bool
    {
        return $user->hasRole('administrateur') || $user->hasAnyRole(['caissier', 'réceptionniste', 'médecin']);
    }
}
