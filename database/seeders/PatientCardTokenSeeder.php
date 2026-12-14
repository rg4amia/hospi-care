<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\PatientCardToken;
use Illuminate\Database\Seeder;

class PatientCardTokenSeeder extends Seeder
{
    public function run(): void
    {
        Patient::query()->take(50)->get()->each(function (Patient $patient): void {
            PatientCardToken::factory()->create([
                'facility_id' => $patient->facility_id,
                'patient_id' => $patient->id,
            ]);
        });
    }
}
