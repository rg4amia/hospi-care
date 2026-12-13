<?php

namespace App\Policies;

use App\Models\Notification;
use App\Models\User;

class NotificationPolicy
{
    public function view(User $user, Notification $notification): bool
    {
        return $user->hasRole('administrateur') || $user->id === $notification->user_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('administrateur');
    }
}
