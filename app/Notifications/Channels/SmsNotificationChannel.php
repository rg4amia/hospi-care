<?php

namespace App\Notifications\Channels;

use App\Models\User;
use App\Notifications\Contracts\NotificationChannel;
use App\Notifications\NotificationMessage;

class SmsNotificationChannel implements NotificationChannel
{
    public function send(User $recipient, NotificationMessage $message): void
    {
        // Placeholder for a future SMS provider integration.
        // Intentionally does nothing to avoid any real SMS call.
    }
}
