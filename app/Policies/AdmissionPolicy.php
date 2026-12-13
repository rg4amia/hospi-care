<?php

namespace App\Policies;

use App\Models\Admission;
use App\Models\User;

class AdmissionPolicy
{
    public function view(User $user, Admission $admission): bool
    {
        return $user->hasRole('administrateur') || $user->facility_id === $admission->facility_id;
    }

    public function update(User $user, Admission $admission): bool
    {
        return $this->view($user, $admission);
    }
}
