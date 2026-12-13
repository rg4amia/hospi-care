<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'provider_id' => User::factory(),
            'reference' => 'RDV-'.fake()->unique()->numberBetween(100000, 999999),
            'specialty' => fake()->randomElement(['Médecine générale', 'Cardiologie', 'Pédiatrie']),
            'scheduled_at' => fake()->dateTimeBetween('now', '+30 days'),
            'status' => AppointmentStatus::EnAttente,
            'reason' => fake()->sentence(),
        ];
    }
}
