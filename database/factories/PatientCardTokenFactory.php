<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\Patient;
use App\Models\PatientCardToken;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @extends Factory<PatientCardToken>
 */
class PatientCardTokenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'patient_id' => Patient::factory(),
            'token_hash' => hash('sha256', Str::random(64)),
            'revoked_at' => null,
            'expires_at' => Carbon::now()->addYear(),
        ];
    }
}
