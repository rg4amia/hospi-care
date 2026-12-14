<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class PrescriptionSeeder extends Seeder
{
    public function run(): void
    {
        $facility = Facility::query()->first() ?? Facility::factory()->create();
        $patient = Patient::query()->where('facility_id', $facility->id)->first() ?? Patient::factory()->create(['facility_id' => $facility->id]);
        $prescriber = User::query()->where('facility_id', $facility->id)->first() ?? User::factory()->create(['facility_id' => $facility->id]);

        Prescription::factory()
            ->count(10)
            ->has(PrescriptionItem::factory()->count(2), 'items')
            ->create([
                'facility_id' => $facility->id,
                'patient_id' => $patient->id,
                'prescriber_id' => $prescriber->id,
            ]);
    }
}
