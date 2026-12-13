<?php

namespace Database\Factories;

use App\Enums\QueueTicketStatus;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\QueueTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QueueTicket>
 */
class QueueTicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'issued_by_id' => User::factory(),
            'reference' => 'TKT-'.fake()->unique()->numerify('###'),
            'service' => fake()->randomElement(['Consultation', 'Laboratoire', 'Pharmacie']),
            'arrived_at' => fake()->dateTimeBetween('-2 hours', 'now'),
            'waiting_minutes' => fake()->numberBetween(0, 120),
            'status' => QueueTicketStatus::EnAttente,
        ];
    }
}
