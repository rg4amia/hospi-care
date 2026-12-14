<?php

use App\Enums\AppointmentStatus;
use App\Enums\ConsultationStatus;
use App\Enums\HospitalizationStatus;
use App\Enums\PatientStatus;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\Hospitalization;
use App\Models\Patient;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

it('rejects unauthenticated analytics requests', function () {
    $this->getJson('/api/v1/analytics')->assertUnauthorized();
});

it('returns not found for analytics from another facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->syncRoles(['médecin']);
    Sanctum::actingAs($user);

    $this->getJson('/api/v1/analytics?facility_id='.$otherFacility->id)->assertNotFound();
});

it('forbids users without analytics access', function () {
    $facility = Facility::factory()->create();
    $user = User::factory()->create(['facility_id' => $facility->id]);
    Role::findOrCreate('patient');
    $user->syncRoles(['patient']);
    Sanctum::actingAs($user);

    $this->getJson('/api/v1/analytics')->assertForbidden();
});

it('validates analytics filters', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->syncRoles(['médecin']);
    Sanctum::actingAs($user);

    $this->getJson('/api/v1/analytics?period=year')->assertUnprocessable()->assertJsonValidationErrors(['period']);
});

it('returns structured analytics indicators for the authenticated facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    $user = User::factory()->create(['facility_id' => $facility->id]);
    Role::findOrCreate('médecin');
    $user->syncRoles(['médecin']);
    Sanctum::actingAs($user);

    $patient = Patient::factory()->create(['facility_id' => $facility->id, 'status' => PatientStatus::Actif]);
    $doctor = User::factory()->create(['facility_id' => $facility->id]);

    Consultation::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'status' => ConsultationStatus::Terminee,
    ]);

    Appointment::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'provider_id' => $doctor->id,
        'status' => AppointmentStatus::Termine,
    ]);

    Hospitalization::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'status' => HospitalizationStatus::EnCours,
    ]);

    Consultation::factory()->create([
        'facility_id' => $otherFacility->id,
        'patient_id' => Patient::factory()->create(['facility_id' => $otherFacility->id])->id,
        'doctor_id' => User::factory()->create(['facility_id' => $otherFacility->id])->id,
        'status' => ConsultationStatus::Terminee,
    ]);

    $response = $this->getJson('/api/v1/analytics');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'scope' => ['facility_id', 'period'],
                'indicators' => ['consultations', 'new_patients', 'occupancy_rate', 'satisfaction_rate'],
            ],
        ])
        ->assertJsonPath('data.scope.facility_id', $facility->id)
        ->assertJsonPath('data.indicators.consultations', 1)
        ->assertJsonPath('data.indicators.new_patients', 1)
        ->assertJsonPath('data.indicators.occupancy_rate', 100)
        ->assertJsonPath('data.indicators.satisfaction_rate', 100);
});
