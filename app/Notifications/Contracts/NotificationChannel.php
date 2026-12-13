<?php

namespace App\Notifications\Contracts;

use App\Models\User;
use App\Notifications\NotificationMessage;

interface NotificationChannel
{
    public function send(User $recipient, NotificationMessage $message): void;
}
