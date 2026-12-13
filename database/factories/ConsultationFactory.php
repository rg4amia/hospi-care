<?php

namespace Database\Factories;

use App\Enums\ConsultationStatus;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Consultation>
 */
class ConsultationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'doctor_id' => User::factory(),
            'appointment_id' => Appointment::factory(),
            'reference' => 'CONS-'.fake()->unique()->numberBetween(100, 999),
            'reason' => fake()->sentence(),
            'vital_signs' => fake()->paragraph(),
            'diagnosis' => fake()->sentence(),
            'status' => fake()->randomElement(ConsultationStatus::cases()),
            'consulted_at' => fake()->dateTimeBetween('-7 days', 'now'),
        ];
    }
}
