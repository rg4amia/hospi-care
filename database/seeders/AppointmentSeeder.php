<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $facility = Facility::query()->first() ?? Facility::factory()->create();
        $patient = Patient::query()->where('facility_id', $facility->id)->first() ?? Patient::factory()->create(['facility_id' => $facility->id]);
        $provider = User::query()->where('facility_id', $facility->id)->first() ?? User::factory()->create(['facility_id' => $facility->id]);

        Appointment::factory()
            ->count(20)
            ->create([
                'facility_id' => $facility->id,
                'patient_id' => $patient->id,
                'provider_id' => $provider->id,
            ]);
    }
}
