<?php

namespace Database\Factories;

use App\Enums\HomeVisitStatus;
use App\Models\Facility;
use App\Models\HomeVisit;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HomeVisit>
 */
class HomeVisitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'doctor_id' => User::factory(),
            'address' => fake()->address(),
            'scheduled_at' => fake()->dateTimeBetween('now', '+30 days'),
            'reason' => fake()->sentence(),
            'instructions' => fake()->optional()->sentence(),
            'status' => fake()->randomElement(HomeVisitStatus::cases()),
        ];
    }
}
