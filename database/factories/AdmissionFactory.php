<?php

namespace Database\Factories;

use App\Models\Admission;
use App\Models\Facility;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Admission>
 */
class AdmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'service' => fake()->randomElement(['Consultation', 'Urgences', 'Maternité']),
            'room' => fake()->optional()->bothify('Chambre ##'),
            'status' => fake()->randomElement(['En attente', 'En cours', 'Terminée']),
            'admitted_at' => fake()->dateTimeBetween('-3 days', 'now'),
            'discharged_at' => fake()->optional()->dateTimeBetween('now', '+2 days'),
        ];
    }
}
