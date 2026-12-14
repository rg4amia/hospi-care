<?php

namespace Tests\Feature\Seeders;

use App\Enums\PatientStatus;
use App\Models\Facility;
use App\Models\Patient;
use Database\Seeders\PatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_generates_one_thousand_ivoirian_patients(): void
    {
        Facility::factory()->create([
            'name' => 'Clinique Demo',
            'code' => 'FAC-DEMO',
        ]);

        $this->seed(PatientSeeder::class);

        $this->assertDatabaseCount('patients', 1000);

        $firstPatient = Patient::query()->orderBy('patient_number')->firstOrFail();

        $this->assertSame('PAT-CI-0001', $firstPatient->patient_number);
        $this->assertContains($firstPatient->first_name, [
            'Awa',
            'Aminata',
            'Aïcha',
            'Adjoua',
            'Fatou',
            'Kadiatou',
            'Mariam',
            'Nadia',
            'Nafi',
            'Zeinab',
            'Koffi',
            'Kouadio',
            'Yao',
            'Konan',
            'Bamba',
            'Mamadou',
            'Souleymane',
            'Ahou',
            'Sita',
            'Assana',
        ]);
        $this->assertSame('01'.'00000001', $firstPatient->phone);
        $this->assertContains($firstPatient->status, [
            PatientStatus::Actif,
            PatientStatus::AVerifier,
            PatientStatus::Inactif,
        ]);
    }
}
