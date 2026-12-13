<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\Medication;
use App\Models\StockBatch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockBatch>
 */
class StockBatchFactory extends Factory
{
    public function definition(): array
    {
        $receivedAt = fake()->dateTimeBetween('-30 days', '-1 day');

        return [
            'facility_id' => Facility::factory(),
            'medication_id' => Medication::factory(),
            'batch_number' => 'LOT-'.fake()->unique()->numerify('#####'),
            'supplier_name' => fake()->company(),
            'quantity_received' => fake()->numberBetween(50, 500),
            'quantity_remaining' => fake()->numberBetween(10, 400),
            'expires_at' => fake()->dateTimeBetween('+30 days', '+18 months'),
            'received_at' => $receivedAt,
        ];
    }
}
