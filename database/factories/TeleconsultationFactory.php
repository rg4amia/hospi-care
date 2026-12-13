<?php

namespace Database\Factories;

use App\Enums\TeleconsultationStatus;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\Teleconsultation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Teleconsultation>
 */
class TeleconsultationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'doctor_id' => User::factory(),
            'scheduled_at' => fake()->dateTimeBetween('now', '+30 days'),
            'duration_minutes' => fake()->randomElement([15, 20, 30, 45, 60]),
            'channel' => fake()->randomElement(['visioconférence', 'téléphone']),
            'meeting_url' => fake()->url(),
            'reason' => fake()->sentence(),
            'status' => TeleconsultationStatus::Planifiee,
        ];
    }
}
