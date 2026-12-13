<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\Medication;
use App\Models\Prescription;
use App\Models\StockBatch;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'medication_id' => Medication::factory(),
            'stock_batch_id' => StockBatch::factory(),
            'prescription_id' => Prescription::factory(),
            'type' => fake()->randomElement(['incoming', 'dispense', 'adjustment']),
            'quantity' => fake()->numberBetween(1, 20),
            'reason' => fake()->sentence(),
        ];
    }
}
