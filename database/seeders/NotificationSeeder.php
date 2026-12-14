<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->take(2)->get();

        if ($users->isEmpty()) {
            return;
        }

        foreach ($users as $user) {
            Notification::factory()
                ->count(3)
                ->create([
                    'user_id' => $user->id,
                ]);
        }
    }
}
