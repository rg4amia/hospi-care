<?php

namespace Database\Seeders;

use App\Enums\ConsultationStatus;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConsultationSeeder extends Seeder
{
    public function run(): void
    {
        $facility = Facility::query()->first() ?? Facility::factory()->create();
        $patient = Patient::query()->where('facility_id', $facility->id)->first() ?? Patient::factory()->create(['facility_id' => $facility->id]);
        $doctor = User::query()->where('facility_id', $facility->id)->first() ?? User::factory()->create(['facility_id' => $facility->id]);
        $appointment = Appointment::query()->where('facility_id', $facility->id)->first() ?? Appointment::factory()->create([
            'facility_id' => $facility->id,
            'patient_id' => $patient->id,
            'provider_id' => $doctor->id,
        ]);

        Consultation::factory()
            ->count(15)
            ->create([
                'facility_id' => $facility->id,
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_id' => $appointment->id,
                'status' => ConsultationStatus::Terminee,
            ]);
    }
}
