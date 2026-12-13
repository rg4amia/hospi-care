<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManagePayments($user);
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->hasRole('administrateur') || ($this->canManagePayments($user) && $user->facility_id === $payment->facility_id);
    }

    public function create(User $user): bool
    {
        return $this->canManagePayments($user) && ($user->hasRole('administrateur') || $user->facility_id !== null);
    }

    public function update(User $user, Payment $payment): bool
    {
        return $this->view($user, $payment);
    }

    private function canManagePayments(User $user): bool
    {
        return $user->hasRole('administrateur')
            || $user->hasAnyRole(['caissier', 'réceptionniste', 'médecin', 'infirmier']);
    }
}
