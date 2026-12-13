<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManageInvoices($user);
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $user->hasRole('administrateur') || ($this->canManageInvoices($user) && $user->facility_id === $invoice->facility_id);
    }

    public function create(User $user): bool
    {
        return $this->canManageInvoices($user) && ($user->hasRole('administrateur') || $user->facility_id !== null);
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $this->view($user, $invoice);
    }

    private function canManageInvoices(User $user): bool
    {
        return $user->hasRole('administrateur')
            || $user->hasAnyRole(['caissier', 'réceptionniste', 'médecin', 'infirmier']);
    }
}
