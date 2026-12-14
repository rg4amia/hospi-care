<?php

namespace Tests\Feature\Seeders;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\Notification;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\PatientCardToken;
use App\Models\Prescription;
use App\Models\QueueTicket;
use App\Models\Teleconsultation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_seeds_the_full_demo_dataset(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('facilities', 2);
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('patients', 1000);
        $this->assertDatabaseCount('appointments', 20);
        $this->assertDatabaseCount('consultations', 15);
        $this->assertDatabaseCount('admissions', 12);
        $this->assertDatabaseCount('queue_tickets', 25);
        $this->assertDatabaseCount('teleconsultations', 8);
        $this->assertDatabaseCount('prescriptions', 10);
        $this->assertDatabaseCount('patient_card_tokens', 50);
        $this->assertDatabaseCount('nursing_cares', 10);
        $this->assertDatabaseCount('notifications', 6);

        $this->assertTrue(Facility::query()->where('code', 'FAC-DEMO')->exists());
        $this->assertTrue(User::query()->where('email', 'admin@medicore.test')->exists());
        $this->assertTrue(Patient::query()->where('patient_number', 'PAT-CI-0001')->exists());
        $this->assertTrue(Appointment::query()->exists());
        $this->assertTrue(Consultation::query()->exists());
        $this->assertTrue(Admission::query()->exists());
        $this->assertTrue(QueueTicket::query()->exists());
        $this->assertTrue(Teleconsultation::query()->exists());
        $this->assertTrue(Prescription::query()->exists());
        $this->assertTrue(PatientCardToken::query()->exists());
        $this->assertTrue(NursingCare::query()->exists());
        $this->assertTrue(Notification::query()->exists());
    }
}
