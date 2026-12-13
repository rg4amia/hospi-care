<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'invoice_id' => Invoice::factory(),
            'reference' => 'PAY-'.fake()->unique()->numberBetween(1000, 9999),
            'method' => fake()->randomElement(['Espèces', 'Mobile Money', 'Carte', 'Assurance']),
            'amount' => fake()->numberBetween(1000, 100000),
            'transaction_reference' => fake()->optional()->bothify('TRX-######'),
            'paid_at' => now(),
        ];
    }
}
