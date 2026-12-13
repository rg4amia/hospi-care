<?php

use App\Enums\HospitalizationStatus;
use App\Models\Facility;
use App\Models\Hospitalization;
use App\Models\Patient;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('rejects unauthenticated hospitalization requests', function () {
    $this->getJson('/api/v1/hospitalizations')->assertUnauthorized();
});

it('lists hospitalizations with search and status filters within the facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();

    $user = User::factory()->create(['facility_id' => $facility->id]);
    Sanctum::actingAs($user);

    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    Hospitalization::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => $user->id,
        'service' => 'Médecine interne',
        'status' => HospitalizationStatus::EnCours,
    ]);

    Hospitalization::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => $user->id,
        'service' => 'Chirurgie',
        'status' => HospitalizationStatus::Terminee,
    ]);

    Hospitalization::factory()->create([
        'facility_id' => $otherFacility->id,
        'patient_id' => Patient::factory()->create(['facility_id' => $otherFacility->id])->id,
        'doctor_id' => User::factory()->create(['facility_id' => $otherFacility->id])->id,
        'service' => 'Autre service',
        'status' => HospitalizationStatus::EnCours,
    ]);

    $response = $this->getJson('/api/v1/hospitalizations?search=Médecine&status=En%20cours');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.service', 'Médecine interne');
});

it('validates hospitalization creation payload', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $this->postJson('/api/v1/hospitalizations', [
        'patient_id' => null,
        'doctor_id' => null,
        'service' => '',
        'status' => 'Invalide',
    ])->assertUnprocessable()->assertJsonValidationErrors(['patient_id', 'doctor_id', 'service', 'status']);
});

it('creates a hospitalization and stores the authenticated facility', function () {
    $facility = Facility::factory()->create();
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $doctor = User::factory()->create(['facility_id' => $facility->id]);
    $user = User::factory()->create(['facility_id' => $facility->id]);

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/hospitalizations', [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'service' => 'Médecine interne',
        'status' => HospitalizationStatus::EnCours->value,
        'admitted_at' => now()->toISOString(),
    ]);

    $response->assertCreated()->assertJsonPath('data.service', 'Médecine interne');

    $this->assertDatabaseHas('hospitalizations', [
        'service' => 'Médecine interne',
        'facility_id' => $facility->id,
    ]);
});

it('returns not found for a hospitalization from another facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();

    $user = User::factory()->create(['facility_id' => $facility->id]);
    $hospitalization = Hospitalization::factory()->create([
        'facility_id' => $otherFacility->id,
        'patient_id' => Patient::factory()->create(['facility_id' => $otherFacility->id])->id,
        'doctor_id' => User::factory()->create(['facility_id' => $otherFacility->id])->id,
    ]);

    Sanctum::actingAs($user);

    $this->getJson("/api/v1/hospitalizations/{$hospitalization->id}")->assertNotFound();
});

it('forbids users without role from updating a hospitalization they can access', function () {
    $facility = Facility::factory()->create();
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $hospitalization = Hospitalization::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => User::factory()->create(['facility_id' => $facility->id])->id,
    ]);

    $user = User::factory()->create(['facility_id' => $facility->id]);
    Sanctum::actingAs($user);

    $this->putJson("/api/v1/hospitalizations/{$hospitalization->id}", [
        'service' => 'Nouveau service',
    ])->assertForbidden();
});
