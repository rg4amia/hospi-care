<?php

use App\Enums\HomeVisitStatus;
use App\Models\Facility;
use App\Models\HomeVisit;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('rejects unauthenticated home visit requests', function () {
    $this->getJson('/api/v1/home-visits')->assertUnauthorized();
});

it('returns not found for a home visit from another facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();

    Sanctum::actingAs(User::factory()->create(['facility_id' => $facility->id]));

    $homeVisit = HomeVisit::factory()->create([
        'facility_id' => $otherFacility->id,
        'patient_id' => Patient::factory()->create(['facility_id' => $otherFacility->id])->id,
        'doctor_id' => User::factory()->create(['facility_id' => $otherFacility->id])->id,
    ]);

    $this->getJson("/api/v1/home-visits/{$homeVisit->id}")->assertNotFound();
});

it('forbids unauthorized users', function () {
    $facility = Facility::factory()->create();
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $doctor = User::factory()->create(['facility_id' => $facility->id]);
    $homeVisit = HomeVisit::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
    ]);

    Sanctum::actingAs(User::factory()->create(['facility_id' => $facility->id]));

    $this->getJson("/api/v1/home-visits/{$homeVisit->id}")->assertForbidden();
});

it('validates home visit payloads', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $doctor = User::factory()->create(['facility_id' => $facility->id]);
    $doctor->assignRole('médecin');

    Sanctum::actingAs($doctor);

    $this->postJson('/api/v1/home-visits', [
        'patient_id' => 0,
        'doctor_id' => 0,
        'address' => '',
        'scheduled_at' => 'not-a-date',
    ])->assertUnprocessable()->assertJsonValidationErrors(['patient_id', 'doctor_id', 'address', 'scheduled_at']);
});

it('creates home visits', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $doctor = User::factory()->create(['facility_id' => $facility->id]);
    $doctor->assignRole('médecin');
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);

    Sanctum::actingAs($doctor);

    $payload = [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'address' => 'Rue 12, Dakar',
        'scheduled_at' => now()->addDay()->toDateTimeString(),
        'reason' => 'Suivi post-opératoire',
        'instructions' => 'Rendez-vous à domicile',
        'status' => HomeVisitStatus::Programmee->value,
    ];

    $response = $this->postJson('/api/v1/home-visits', $payload);

    $response->assertCreated()->assertJsonPath('data.address', 'Rue 12, Dakar');

    $this->assertDatabaseHas('home_visits', [
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'address' => 'Rue 12, Dakar',
    ]);
});

it('lists home visits with filters', function () {
    $facility = Facility::factory()->create();
    $user = User::factory()->create(['facility_id' => $facility->id]);
    Sanctum::actingAs($user);

    $patient = Patient::factory()->create(['facility_id' => $facility->id]);

    HomeVisit::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'doctor_id' => $user->id,
        'address' => 'Sacré-Cœur',
        'status' => HomeVisitStatus::Programmee,
    ]);

    $this->getJson('/api/v1/home-visits?search=Sacré&status='.HomeVisitStatus::Programmee->value)
        ->assertOk()
        ->assertJsonCount(1, 'data');
});
