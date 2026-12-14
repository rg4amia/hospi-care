<?php

use App\Enums\InsuranceStatus;
use App\Models\Facility;
use App\Models\Insurance;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('rejects unauthenticated insurance requests', function () {
    $this->getJson('/api/v1/insurances')->assertUnauthorized();
});

it('returns not found for an insurance from another facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();

    Sanctum::actingAs(User::factory()->create(['facility_id' => $facility->id]));

    $insurance = Insurance::factory()->create([
        'facility_id' => $otherFacility->id,
        'patient_id' => Patient::factory()->create(['facility_id' => $otherFacility->id])->id,
    ]);

    $this->getJson("/api/v1/insurances/{$insurance->id}")->assertNotFound();
});

it('forbids unauthorized users', function () {
    $facility = Facility::factory()->create();
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $insurance = Insurance::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
    ]);

    Sanctum::actingAs(User::factory()->create(['facility_id' => $facility->id]));

    $this->getJson("/api/v1/insurances/{$insurance->id}")->assertForbidden();
});

it('validates insurance payloads', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('caissier');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('caissier');

    Sanctum::actingAs($user);

    $this->postJson('/api/v1/insurances', [
        'patient_id' => 0,
        'provider_name' => '',
        'policy_number' => '',
        'coverage_rate' => 120,
    ])->assertUnprocessable()->assertJsonValidationErrors(['patient_id', 'provider_name', 'policy_number', 'coverage_rate']);
});

it('creates insurances', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('caissier');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('caissier');
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);

    Sanctum::actingAs($user);

    $payload = [
        'patient_id' => $patient->id,
        'provider_name' => 'Axa Assurance',
        'policy_number' => 'POL-2026-0001',
        'coverage_rate' => 80,
        'estimated_amount' => 15000,
        'status' => InsuranceStatus::Validee->value,
        'valid_from' => now()->toDateString(),
        'valid_until' => now()->addYear()->toDateString(),
    ];

    $response = $this->postJson('/api/v1/insurances', $payload);

    $response->assertCreated()->assertJsonPath('data.provider_name', 'Axa Assurance');

    $this->assertDatabaseHas('insurances', [
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'provider_name' => 'Axa Assurance',
        'policy_number' => 'POL-2026-0001',
    ]);
});

it('lists insurances with filters', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('caissier');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('caissier');
    Sanctum::actingAs($user);

    $patient = Patient::factory()->create(['facility_id' => $facility->id]);

    Insurance::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'provider_name' => 'Sonatel Care',
        'policy_number' => 'POL-SEARCH-1',
        'status' => InsuranceStatus::Validee,
    ]);

    $this->getJson('/api/v1/insurances?search=Sonatel&status='.InsuranceStatus::Validee->value)
        ->assertOk()
        ->assertJsonCount(1, 'data');
});
