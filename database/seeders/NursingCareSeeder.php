<?php

namespace Database\Seeders;

use App\Models\Admission;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Database\Seeder;

class NursingCareSeeder extends Seeder
{
    public function run(): void
    {
        $facility = Facility::query()->first() ?? Facility::factory()->create();
        $patient = Patient::query()->where('facility_id', $facility->id)->first() ?? Patient::factory()->create(['facility_id' => $facility->id]);
        $consultation = Consultation::query()->where('facility_id', $facility->id)->first();
        $admission = Admission::query()->where('facility_id', $facility->id)->first();
        $prescription = Prescription::query()->where('facility_id', $facility->id)->first();

        NursingCare::factory()
            ->count(10)
            ->create([
                'facility_id' => $facility->id,
                'patient_id' => $patient->id,
                'consultation_id' => $consultation?->id,
                'admission_id' => $admission?->id,
                'prescription_id' => $prescription?->id,
            ]);
    }
}
