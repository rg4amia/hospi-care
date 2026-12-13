<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(5000, 150000);

        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'number' => 'FAC-INV-'.fake()->unique()->numberBetween(1000, 9999),
            'status' => 'Brouillon',
            'payment_mode' => fake()->randomElement(['Espèces', 'Mobile Money', 'Carte', 'Assurance']),
            'subtotal_amount' => $subtotal,
            'paid_amount' => 0,
            'balance_amount' => $subtotal,
            'issued_at' => now(),
            'paid_at' => null,
        ];
    }
}
