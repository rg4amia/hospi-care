<?php

namespace Database\Seeders;

use App\Models\Admission;
use App\Models\Facility;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class AdmissionSeeder extends Seeder
{
    public function run(): void
    {
        $facility = Facility::query()->first() ?? Facility::factory()->create();
        $patient = Patient::query()->where('facility_id', $facility->id)->first() ?? Patient::factory()->create(['facility_id' => $facility->id]);

        Admission::factory()
            ->count(12)
            ->create([
                'facility_id' => $facility->id,
                'patient_id' => $patient->id,
            ]);
    }
}
