<?php

use App\Enums\TeleconsultationStatus;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\Teleconsultation;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

it('rejects unauthenticated teleconsultation requests', function () {
    $this->getJson('/api/v1/teleconsultations')->assertUnauthorized();
});

it('returns not found for a teleconsultation from another facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();

    $user = User::factory()->create(['facility_id' => $facility->id]);
    Sanctum::actingAs($user);

    $teleconsultation = Teleconsultation::factory()->create([
        'facility_id' => $otherFacility->id,
        'patient_id' => Patient::factory()->create(['facility_id' => $otherFacility->id])->id,
        'doctor_id' => User::factory()->create(['facility_id' => $otherFacility->id])->id,
    ]);

    $this->getJson("/api/v1/teleconsultations/{$teleconsultation->id}")->assertNotFound();
});

it('forbids unauthorized users', function () {
    $facility = Facility::factory()->create();
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $doctor = User::factory()->create(['facility_id' => $facility->id]);
    $teleconsultation = Teleconsultation::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
    ]);

    $user = User::factory()->create(['facility_id' => $facility->id]);
    Sanctum::actingAs($user);

    $this->putJson("/api/v1/teleconsultations/{$teleconsultation->id}", [
        'reason' => 'Changement',
    ])->assertForbidden();
});

it('validates teleconsultation creation payload', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');
    Sanctum::actingAs($user);

    $this->postJson('/api/v1/teleconsultations', [
        'patient_id' => null,
        'doctor_id' => null,
        'scheduled_at' => 'pas une date',
        'duration_minutes' => 0,
        'channel' => '',
        'status' => 'Invalide',
    ])->assertUnprocessable()->assertJsonValidationErrors([
        'patient_id', 'doctor_id', 'scheduled_at', 'duration_minutes', 'channel', 'status',
    ]);
});

it('rejects a conflicting schedule', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $doctor = User::factory()->create(['facility_id' => $facility->id]);
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');
    Sanctum::actingAs($user);

    Teleconsultation::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'scheduled_at' => now()->addDay()->setTime(10, 0),
        'duration_minutes' => 30,
    ]);

    $this->postJson('/api/v1/teleconsultations', [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'scheduled_at' => now()->addDay()->setTime(10, 15)->toISOString(),
        'duration_minutes' => 30,
        'channel' => 'visioconférence',
        'meeting_url' => 'https://meet.test/session',
        'reason' => 'Suivi',
        'status' => TeleconsultationStatus::Planifiee->value,
    ])->assertUnprocessable();
});

it('creates a teleconsultation successfully', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $doctor = User::factory()->create(['facility_id' => $facility->id]);
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');
    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/teleconsultations', [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'scheduled_at' => now()->addDay()->setTime(12, 0)->toISOString(),
        'duration_minutes' => 30,
        'channel' => 'visioconférence',
        'meeting_url' => 'https://meet.test/session-1',
        'reason' => 'Suivi',
        'status' => TeleconsultationStatus::Planifiee->value,
    ]);

    $response->assertCreated()->assertJsonPath('data.channel', 'visioconférence');

    $this->assertDatabaseHas('teleconsultations', [
        'facility_id' => $facility->id,
        'channel' => 'visioconférence',
    ]);
});
