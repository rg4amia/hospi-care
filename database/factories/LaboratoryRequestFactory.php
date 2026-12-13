<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\LaboratoryRequest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LaboratoryRequest>
 */
class LaboratoryRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'requested_by_id' => User::factory(),
            'reference' => 'LAB-'.fake()->unique()->numberBetween(1000, 9999),
            'exam_type' => fake()->randomElement(['NFS', 'Glycémie', 'CRP']),
            'priority' => fake()->randomElement(['Normale', 'Urgente']),
            'status' => 'En cours',
            'notes' => fake()->optional()->sentence(),
            'requested_at' => fake()->dateTimeBetween('-3 days', 'now'),
            'validated_at' => null,
        ];
    }
}
