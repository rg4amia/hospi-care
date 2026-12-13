<?php

namespace App\Policies;

use App\Models\HomeVisit;
use App\Models\User;

class HomeVisitPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function view(User $user, HomeVisit $homeVisit): bool
    {
        return $this->canManage($user) && ($user->hasRole('administrateur') || $user->facility_id === $homeVisit->facility_id);
    }

    public function create(User $user): bool
    {
        return $this->canManage($user) && ($user->hasRole('administrateur') || $user->facility_id !== null);
    }

    public function update(User $user, HomeVisit $homeVisit): bool
    {
        return $this->view($user, $homeVisit);
    }

    private function canManage(User $user): bool
    {
        return $user->hasRole('administrateur') || $user->hasAnyRole(['médecin', 'infirmier', 'réceptionniste']);
    }
}
