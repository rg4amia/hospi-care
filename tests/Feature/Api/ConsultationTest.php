<?php

use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('rejects unauthenticated consultation requests', function () {
    $this->getJson('/api/v1/consultations')->assertUnauthorized();
});

it('lists consultations with search and status filters within the facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();

    $user = User::factory()->create(['facility_id' => $facility->id]);
    Sanctum::actingAs($user);

    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    Consultation::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => $user->id,
        'reference' => 'CONS-AAA',
        'reason' => 'Douleur abdominale',
        'diagnosis' => 'Gastrite',
        'status' => ConsultationStatus::EnCours,
    ]);

    Consultation::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => $user->id,
        'reference' => 'CONS-BBB',
        'reason' => 'Contrôle annuel',
        'diagnosis' => 'RAS',
        'status' => ConsultationStatus::Terminee,
    ]);

    Consultation::factory()->create([
        'facility_id' => $otherFacility->id,
        'patient_id' => Patient::factory()->create(['facility_id' => $otherFacility->id])->id,
        'doctor_id' => User::factory()->create(['facility_id' => $otherFacility->id])->id,
        'reference' => 'CONS-CCC',
        'reason' => 'Autre clinique',
        'diagnosis' => 'Autre',
        'status' => ConsultationStatus::EnCours,
    ]);

    $response = $this->getJson('/api/v1/consultations?search=Douleur&status=En%20cours');

    $response->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.reference', 'CONS-AAA');
});

it('validates consultation creation payload', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/consultations', [
        'patient_id' => null,
        'doctor_id' => null,
        'reference' => '',
        'reason' => '',
        'status' => 'Invalide',
    ]);

    $response->assertUnprocessable()->assertJsonValidationErrors(['patient_id', 'doctor_id', 'reference', 'reason', 'status']);
});

it('creates a consultation and always stores the authenticated facility', function () {
    $facility = Facility::factory()->create();
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $doctor = User::factory()->create(['facility_id' => $facility->id]);
    $user = User::factory()->create(['facility_id' => $facility->id]);

    Sanctum::actingAs($user);

    $payload = [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'reference' => 'CONS-100',
        'reason' => 'Suivi',
        'vital_signs' => 'TA 120/80',
        'diagnosis' => 'Aucune anomalie',
        'status' => ConsultationStatus::EnCours->value,
        'consulted_at' => now()->toISOString(),
    ];

    $response = $this->postJson('/api/v1/consultations', $payload);

    $response->assertCreated()->assertJsonPath('data.reference', 'CONS-100');

    $this->assertDatabaseHas('consultations', [
        'reference' => 'CONS-100',
        'facility_id' => $facility->id,
    ]);
});

it('returns not found for a consultation from another facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();

    $user = User::factory()->create(['facility_id' => $facility->id]);
    $otherDoctor = User::factory()->create(['facility_id' => $otherFacility->id]);
    $otherPatient = Patient::factory()->create(['facility_id' => $otherFacility->id]);
    $consultation = Consultation::factory()->create([
        'facility_id' => $otherFacility->id,
        'patient_id' => $otherPatient->id,
        'doctor_id' => $otherDoctor->id,
    ]);

    Sanctum::actingAs($user);

    $this->getJson("/api/v1/consultations/{$consultation->id}")->assertNotFound();
});

it('forbids users without role from updating a consultation they can access', function () {
    $facility = Facility::factory()->create();
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $consultation = Consultation::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => User::factory()->create(['facility_id' => $facility->id])->id,
    ]);

    $user = User::factory()->create(['facility_id' => $facility->id]);
    Sanctum::actingAs($user);

    $this->putJson("/api/v1/consultations/{$consultation->id}", [
        'reason' => 'Nouvelle raison',
    ])->assertForbidden();
});
