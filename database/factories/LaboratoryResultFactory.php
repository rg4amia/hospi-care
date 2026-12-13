<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\LaboratoryRequest;
use App\Models\LaboratoryResult;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LaboratoryResult>
 */
class LaboratoryResultFactory extends Factory
{
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'laboratory_request_id' => LaboratoryRequest::factory(),
            'recorded_by_id' => User::factory(),
            'result_text' => fake()->sentence(),
            'interpretation' => fake()->optional()->sentence(),
            'status' => 'En cours',
            'recorded_at' => fake()->dateTimeBetween('-2 days', 'now'),
            'validated_at' => null,
        ];
    }
}
