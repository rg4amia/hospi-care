<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\Medication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Medication>
 */
class MedicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'name' => fake()->unique()->words(2, true),
            'code' => 'MED-'.fake()->unique()->numerify('#####'),
            'unit' => 'comprimé',
            'strength' => fake()->randomElement(['250 mg', '500 mg', '1 g']),
            'reorder_level' => fake()->numberBetween(5, 30),
        ];
    }
}
