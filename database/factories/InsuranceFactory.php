<?php

namespace Database\Factories;

use App\Enums\InsuranceStatus;
use App\Models\Facility;
use App\Models\Insurance;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Insurance>
 */
class InsuranceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'provider_name' => fake()->company(),
            'policy_number' => fake()->unique()->bothify('POL-########'),
            'coverage_rate' => fake()->randomFloat(2, 10, 100),
            'estimated_amount' => fake()->optional()->randomFloat(2, 1000, 50000),
            'status' => fake()->randomElement(InsuranceStatus::cases()),
            'valid_from' => fake()->date(),
            'valid_until' => fake()->optional()->date(),
        ];
    }
}
