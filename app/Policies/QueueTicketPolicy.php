<?php

namespace App\Policies;

use App\Models\QueueTicket;
use App\Models\User;

class QueueTicketPolicy
{
    public function view(User $user, QueueTicket $queueTicket): bool
    {
        return $user->hasRole('administrateur') || $user->facility_id === $queueTicket->facility_id;
    }

    public function update(User $user, QueueTicket $queueTicket): bool
    {
        return $this->view($user, $queueTicket);
    }
}
