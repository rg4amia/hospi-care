<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Patient;
use App\Models\Teleconsultation;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeleconsultationSeeder extends Seeder
{
    public function run(): void
    {
        $facility = Facility::query()->first() ?? Facility::factory()->create();
        $patient = Patient::query()->where('facility_id', $facility->id)->first() ?? Patient::factory()->create(['facility_id' => $facility->id]);
        $doctor = User::query()->where('facility_id', $facility->id)->first() ?? User::factory()->create(['facility_id' => $facility->id]);

        Teleconsultation::factory()
            ->count(8)
            ->create([
                'facility_id' => $facility->id,
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
            ]);
    }
}
