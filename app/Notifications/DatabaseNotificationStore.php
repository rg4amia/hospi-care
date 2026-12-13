<?php

namespace App\Notifications;

use App\Models\User;
use App\Models\Notification;

class DatabaseNotificationStore implements NotificationStore
{
    public function create(User $recipient, string $channel, NotificationMessage $message): void
    {
        Notification::create([
            'user_id' => $recipient->id,
            'channel' => $channel,
            'subject' => $message->subject,
            'body' => $message->body,
            'data' => $message->data,
            'read_at' => null,
        ]);
    }
}
