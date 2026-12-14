<?php

use App\Enums\NursingCareStatus;
use App\Models\Admission;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('rejects unauthenticated nursing requests', function () {
    $this->getJson('/api/v1/nursing-cares')->assertUnauthorized();
});

it('lists nursing cares with search and status filters within the facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    $user = User::factory()->for($facility)->create();
    Sanctum::actingAs($user);

    $patient = Patient::factory()->for($facility)->create();
    $consultation = Consultation::factory()->for($facility)->create(['patient_id' => $patient->id, 'doctor_id' => $user->id]);
    $admission = Admission::factory()->for($facility)->create(['patient_id' => $patient->id]);
    $prescription = Prescription::factory()->for($facility)->create(['patient_id' => $patient->id, 'prescriber_id' => $user->id]);

    NursingCare::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'consultation_id' => $consultation->id,
        'admission_id' => $admission->id,
        'prescription_id' => $prescription->id,
        'reference' => 'NC-AAA',
        'description' => 'Pansement simple',
        'status' => NursingCareStatus::EnCours,
    ]);

    NursingCare::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'reference' => 'NC-BBB',
        'description' => 'Surveillance',
        'status' => NursingCareStatus::Terminee,
    ]);

    NursingCare::factory()->create([
        'facility_id' => $otherFacility->id,
        'patient_id' => Patient::factory()->for($otherFacility)->create()->id,
        'reference' => 'NC-CCC',
        'description' => 'Autre établissement',
        'status' => NursingCareStatus::EnCours,
    ]);

    $response = $this->getJson('/api/v1/nursing-cares?search=Pansement&status=En%20cours');

    $response->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.reference', 'NC-AAA');
});

it('validates nursing care creation payload', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('infirmier');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('infirmier');
    Sanctum::actingAs($user);

    $this->postJson('/api/v1/nursing-cares', [
        'patient_id' => null,
        'reference' => '',
        'description' => '',
        'status' => 'Invalide',
    ])->assertUnprocessable()->assertJsonValidationErrors(['patient_id', 'reference', 'description', 'status']);
});

it('creates a nursing care and stores the authenticated facility', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('infirmier');
    $patient = Patient::factory()->for($facility)->create();
    $consultation = Consultation::factory()->for($facility)->create(['patient_id' => $patient->id, 'doctor_id' => User::factory()->for($facility)->create()->id]);
    $admission = Admission::factory()->for($facility)->create(['patient_id' => $patient->id]);
    $prescriber = User::factory()->for($facility)->create();
    $prescription = Prescription::factory()->for($facility)->create(['patient_id' => $patient->id, 'prescriber_id' => $prescriber->id]);
    $user = User::factory()->for($facility)->create();
    $user->assignRole('infirmier');

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/nursing-cares', [
        'patient_id' => $patient->id,
        'consultation_id' => $consultation->id,
        'admission_id' => $admission->id,
        'prescription_id' => $prescription->id,
        'reference' => 'NC-100',
        'description' => 'Injection IM',
        'status' => NursingCareStatus::Planifiee->value,
        'planned_at' => now()->toISOString(),
    ]);

    $response->assertCreated()->assertJsonPath('data.reference', 'NC-100');

    $this->assertDatabaseHas('nursing_cares', [
        'reference' => 'NC-100',
        'facility_id' => $facility->id,
    ]);
});

it('returns not found for a nursing care from another facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    $user = User::factory()->for($facility)->create();
    Sanctum::actingAs($user);

    $nursingCare = NursingCare::factory()->for($otherFacility)->create();

    $this->getJson('/api/v1/nursing-cares/'.$nursingCare->id)->assertNotFound();
});

it('forbids users without nursing role', function () {
    $facility = Facility::factory()->create();
    $user = User::factory()->for($facility)->create();
    Sanctum::actingAs($user);

    $this->postJson('/api/v1/nursing-cares', [
        'patient_id' => Patient::factory()->for($facility)->create()->id,
        'reference' => 'NC-200',
        'description' => 'Soins',
        'status' => NursingCareStatus::Planifiee->value,
    ])->assertForbidden();
});
