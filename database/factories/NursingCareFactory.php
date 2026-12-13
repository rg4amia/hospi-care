<?php

namespace Database\Factories;

use App\Enums\NursingCareStatus;
use App\Models\Admission;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NursingCare>
 */
class NursingCareFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'consultation_id' => Consultation::factory(),
            'admission_id' => Admission::factory(),
            'prescription_id' => Prescription::factory(),
            'reference' => 'NC-'.fake()->unique()->numberBetween(100000, 999999),
            'description' => fake()->sentence(),
            'status' => NursingCareStatus::Planifiee,
            'planned_at' => fake()->dateTimeBetween('-3 days', '+3 days'),
            'performed_at' => null,
        ];
    }
}
