<?php

namespace App\Notifications;

final class NotificationMessage
{
    public function __construct(
        public readonly string $subject,
        public readonly string $body,
        public readonly array $data = [],
    ) {
    }
}
