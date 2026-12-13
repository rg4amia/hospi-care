<?php

namespace App\Notifications\Channels;

use App\Models\User;
use App\Notifications\Contracts\NotificationChannel;
use App\Notifications\NotificationMessage;
use App\Notifications\NotificationStore;

class EmailNotificationChannel implements NotificationChannel
{
    public function __construct(private readonly NotificationStore $store)
    {
    }

    public function send(User $recipient, NotificationMessage $message): void
    {
        $this->store->create($recipient, 'email', $message);
    }
}
