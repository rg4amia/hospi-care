<?php

namespace Database\Factories;

use App\Enums\PatientStatus;
use App\Models\Facility;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    public function definition(): array
    {
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();

        return [
            'facility_id' => Facility::factory(),
            'patient_number' => 'PAT-'.fake()->unique()->numberBetween(1000, 9999),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => fake()->phoneNumber(),
            'birth_date' => fake()->dateTimeBetween('-80 years', '-18 years'),
            'sex' => fake()->randomElement(['F', 'M']),
            'status' => fake()->randomElement([PatientStatus::Actif, PatientStatus::AVerifier, PatientStatus::Inactif]),
        ];
    }
}
