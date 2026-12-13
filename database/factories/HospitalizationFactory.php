<?php

namespace Database\Factories;

use App\Enums\HospitalizationStatus;
use App\Models\Facility;
use App\Models\Hospitalization;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hospitalization>
 */
class HospitalizationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'doctor_id' => User::factory(),
            'service' => fake()->randomElement(['Médecine interne', 'Urgences', 'Chirurgie']),
            'status' => fake()->randomElement(HospitalizationStatus::cases()),
            'admitted_at' => fake()->dateTimeBetween('-3 days', 'now'),
            'discharged_at' => fake()->optional()->dateTimeBetween('now', '+2 days'),
        ];
    }
}
