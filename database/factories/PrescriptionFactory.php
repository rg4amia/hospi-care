<?php

namespace Database\Factories;

use App\Enums\PrescriptionStatus;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prescription>
 */
class PrescriptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'prescriber_id' => User::factory(),
            'reference' => 'ORD-'.fake()->unique()->numberBetween(100000, 999999),
            'diagnosis' => fake()->sentence(),
            'status' => PrescriptionStatus::Validee,
            'prescribed_at' => fake()->dateTimeBetween('-7 days', 'now'),
            'validated_at' => fake()->dateTimeBetween('-7 days', 'now'),
            'ready_at' => null,
            'delivered_at' => null,
        ];
    }
}
