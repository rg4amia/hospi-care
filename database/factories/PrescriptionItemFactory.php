<?php

namespace Database\Factories;

use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PrescriptionItem>
 */
class PrescriptionItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'prescription_id' => Prescription::factory(),
            'medication' => fake()->words(2, true),
            'dosage' => fake()->optional()->word(),
            'instructions' => fake()->sentence(),
            'quantity' => fake()->numberBetween(1, 30),
        ];
    }
}
