<?php

namespace App\Policies;

use App\Models\Facility;
use App\Models\User;

class FacilityPolicy
{
    public function view(User $user, Facility $facility): bool
    {
        return $user->facility_id === $facility->id || $user->hasRole('administrateur');
    }

    public function update(User $user, Facility $facility): bool
    {
        return $user->hasRole('administrateur') && $this->view($user, $facility);
    }
}
