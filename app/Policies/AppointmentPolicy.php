<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('administrateur') || $user->hasAnyRole(['médecin', 'réceptionniste']);
    }

    public function view(User $user, Appointment $appointment): bool
    {
        return $user->hasRole('administrateur') || $user->facility_id === $appointment->facility_id;
    }

    public function update(User $user, Appointment $appointment): bool
    {
        return $this->view($user, $appointment);
    }
}
