<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Patient;
use App\Models\QueueTicket;
use App\Models\User;
use Illuminate\Database\Seeder;

class QueueTicketSeeder extends Seeder
{
    public function run(): void
    {
        $facility = Facility::query()->first() ?? Facility::factory()->create();
        $patient = Patient::query()->where('facility_id', $facility->id)->first() ?? Patient::factory()->create(['facility_id' => $facility->id]);
        $issuer = User::query()->where('facility_id', $facility->id)->first() ?? User::factory()->create(['facility_id' => $facility->id]);

        QueueTicket::factory()
            ->count(25)
            ->create([
                'facility_id' => $facility->id,
                'patient_id' => $patient->id,
                'issued_by_id' => $issuer->id,
            ]);
    }
}
