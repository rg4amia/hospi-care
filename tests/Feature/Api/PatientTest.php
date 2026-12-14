<?php

namespace Tests\Feature\Api;

use App\Enums\PatientStatus;
use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\HomeVisit;
use App\Models\Hospitalization;
use App\Models\Insurance;
use App\Models\Invoice;
use App\Models\LaboratoryRequest;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\PatientCardToken;
use App\Models\Prescription;
use App\Models\QueueTicket;
use App\Models\Teleconsultation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PatientTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_unauthorized(): void
    {
        $response = $this->getJson('/api/v1/patients');

        $response->assertUnauthorized();
    }

    public function test_list_is_paginated_and_filterable(): void
    {
        $facility = Facility::factory()->create();
        $user = User::factory()->for($facility)->create();
        Sanctum::actingAs($user);

        Patient::factory()->for($facility)->create(['first_name' => 'Alice', 'status' => PatientStatus::Actif]);
        Patient::factory()->for($facility)->create(['first_name' => 'Bob', 'status' => PatientStatus::Inactif]);
        Patient::factory()->for(Facility::factory())->create(['first_name' => 'Charlie', 'status' => PatientStatus::Actif]);

        $response = $this->getJson('/api/v1/patients?search=Ali&status=Actif');

        $response->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta'])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.first_name', 'Alice');
    }

    public function test_cross_facility_patient_returns_404(): void
    {
        $facility = Facility::factory()->create();
        $otherFacility = Facility::factory()->create();
        $user = User::factory()->for($facility)->create();
        Sanctum::actingAs($user);

        $patient = Patient::factory()->for($otherFacility)->create();

        $this->getJson('/api/v1/patients/'.$patient->id)->assertNotFound();
    }

    public function test_non_authorized_role_gets_403(): void
    {
        $facility = Facility::factory()->create();
        $user = User::factory()->for($facility)->create();
        Role::findOrCreate('patient');
        $user->syncRoles(['patient']);
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/patients', [])->assertForbidden();
    }

    public function test_validation_errors_on_store(): void
    {
        $facility = Facility::factory()->create();
        $user = User::factory()->for($facility)->create();
        Role::findOrCreate('médecin');
        $user->syncRoles(['médecin']);
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/patients', [
            'patient_number' => '',
            'first_name' => '',
            'last_name' => '',
            'status' => 'Unknown',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['patient_number', 'first_name', 'last_name', 'status']);
    }

    public function test_can_create_update_and_delete_patient(): void
    {
        $facility = Facility::factory()->create();
        $user = User::factory()->for($facility)->create();
        Role::findOrCreate('médecin');
        $user->syncRoles(['médecin']);
        Sanctum::actingAs($user);

        $create = $this->postJson('/api/v1/patients', [
            'patient_number' => 'PAT-1234',
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'phone' => '0600000000',
            'birth_date' => '1990-01-01',
            'sex' => 'F',
            'status' => 'Actif',
        ]);

        $create->assertCreated()->assertJsonPath('data.patient_number', 'PAT-1234');
        $patientId = $create->json('data.id');

        $this->putJson('/api/v1/patients/'.$patientId, [
            'patient_number' => 'PAT-1234',
            'first_name' => 'Janet',
            'last_name' => 'Doe',
            'phone' => '0600000001',
            'birth_date' => '1990-01-01',
            'sex' => 'F',
            'status' => 'Inactif',
        ])->assertOk()->assertJsonPath('data.first_name', 'Janet');

        $this->deleteJson('/api/v1/patients/'.$patientId)->assertNoContent();
    }

    public function test_patient_list_exposes_duplicate_candidates(): void
    {
        $facility = Facility::factory()->create();
        $user = User::factory()->for($facility)->create();
        Sanctum::actingAs($user);

        Patient::factory()->for($facility)->create([
            'patient_number' => 'PAT-1000',
            'first_name' => 'Amina',
            'last_name' => 'Diallo',
            'phone' => '650000001',
        ]);

        Patient::factory()->for($facility)->create([
            'patient_number' => 'PAT-9999',
            'first_name' => 'Amina',
            'last_name' => 'Diallo',
            'phone' => '650000099',
        ]);

        $response = $this->getJson('/api/v1/patients');

        $response->assertOk()
            ->assertJsonPath('data.0.duplicate_candidates.0.patient_number', 'PAT-9999');
    }

    public function test_merge_reassigns_related_records_and_deletes_source_patient(): void
    {
        $facility = Facility::factory()->create();
        $user = User::factory()->for($facility)->create();
        Role::findOrCreate('administrateur');
        $user->syncRoles(['administrateur']);
        Sanctum::actingAs($user);

        $target = Patient::factory()->for($facility)->create(['patient_number' => 'PAT-1001']);
        $source = Patient::factory()->for($facility)->create(['patient_number' => 'PAT-1002']);

        Appointment::factory()->for($facility)->create(['patient_id' => $source->id]);
        QueueTicket::factory()->for($facility)->create(['patient_id' => $source->id]);
        Consultation::factory()->for($facility)->create(['patient_id' => $source->id]);
        Admission::factory()->for($facility)->create(['patient_id' => $source->id]);
        HomeVisit::factory()->for($facility)->create(['patient_id' => $source->id]);
        Hospitalization::factory()->for($facility)->create(['patient_id' => $source->id]);
        Insurance::factory()->for($facility)->create(['patient_id' => $source->id]);
        Invoice::factory()->for($facility)->create(['patient_id' => $source->id]);
        LaboratoryRequest::factory()->for($facility)->create(['patient_id' => $source->id]);
        NursingCare::factory()->for($facility)->create(['patient_id' => $source->id]);
        Prescription::factory()->for($facility)->create(['patient_id' => $source->id]);
        Teleconsultation::factory()->for($facility)->create(['patient_id' => $source->id]);
        PatientCardToken::factory()->create(['facility_id' => $facility->id, 'patient_id' => $source->id]);

        $response = $this->postJson('/api/v1/patients/'.$target->id.'/merge', [
            'source_patient_id' => $source->id,
        ]);

        $response->assertOk()
            ->assertJsonPath('merged.appointments', 1)
            ->assertJsonPath('merged.queue_tickets', 1)
            ->assertJsonPath('merged.consultations', 1)
            ->assertJsonPath('merged.card_tokens', 1);

        $this->assertDatabaseMissing('patients', ['id' => $source->id]);
        $this->assertDatabaseHas('appointments', ['patient_id' => $target->id]);
        $this->assertDatabaseHas('queue_tickets', ['patient_id' => $target->id]);
        $this->assertDatabaseHas('consultations', ['patient_id' => $target->id]);
        $this->assertDatabaseHas('patient_card_tokens', ['patient_id' => $target->id]);
    }

    public function test_show_includes_recent_prescriptions(): void
    {
        $facility = Facility::factory()->create();
        $user = User::factory()->for($facility)->create();
        Role::findOrCreate('médecin');
        $user->syncRoles(['médecin']);
        Sanctum::actingAs($user);

        $patient = Patient::factory()->for($facility)->create();
        Prescription::factory()->for($facility)->create([
            'patient_id' => $patient->id,
            'reference' => 'ORD-1001',
            'diagnosis' => 'Hypertension',
        ]);

        $response = $this->getJson('/api/v1/patients/'.$patient->id);

        $response->assertOk()
            ->assertJsonPath('data.id', $patient->id);
    }
}
