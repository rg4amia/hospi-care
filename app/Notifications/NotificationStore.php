<?php

namespace App\Notifications;

use App\Models\User;

interface NotificationStore
{
    public function create(User $recipient, string $channel, NotificationMessage $message): void;
}
