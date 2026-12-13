<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\InvoiceLine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InvoiceLine>
 */
class InvoiceLineFactory extends Factory
{
    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 5);
        $unitAmount = fake()->numberBetween(1000, 50000);

        return [
            'invoice_id' => Invoice::factory(),
            'label' => fake()->sentence(3),
            'quantity' => $quantity,
            'unit_amount' => $unitAmount,
            'total_amount' => $quantity * $unitAmount,
        ];
    }
}
