<?php

use App\Models\Facility;
use App\Models\Patient;
use App\Models\PatientCardToken;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

it('rejects unauthenticated patient card requests', function () {
    $patient = Patient::factory()->create();

    $this->getJson("/api/v1/patients/{$patient->id}/card")->assertUnauthorized();
});

it('returns the patient card token for the same facility', function () {
    Role::findOrCreate('médecin');

    $facility = Facility::factory()->create();
    $patient = Patient::factory()->for($facility)->create();
    PatientCardToken::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
    ]);
    $user = User::factory()->for($facility)->create();
    $user->syncRoles(['médecin']);

    Sanctum::actingAs($user);

    $this->getJson("/api/v1/patients/{$patient->id}/card")
        ->assertOk()
        ->assertJsonPath('data.patient_number', $patient->patient_number);
});

it('returns 404 for another facility patient card', function () {
    Role::findOrCreate('médecin');

    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    $patient = Patient::factory()->for($otherFacility)->create();
    $user = User::factory()->for($facility)->create();
    $user->syncRoles(['médecin']);

    Sanctum::actingAs($user);

    $this->getJson("/api/v1/patients/{$patient->id}/card")->assertNotFound();
});

it('forbids patient users from renewing patient cards', function () {
    Role::findOrCreate('patient');

    $facility = Facility::factory()->create();
    $patient = Patient::factory()->for($facility)->create();
    $user = User::factory()->for($facility)->create();
    $user->syncRoles(['patient']);

    Sanctum::actingAs($user);

    $this->postJson("/api/v1/patients/{$patient->id}/card")->assertForbidden();
});

it('creates a new patient card token', function () {
    Role::findOrCreate('médecin');

    $facility = Facility::factory()->create();
    $patient = Patient::factory()->for($facility)->create();
    $user = User::factory()->for($facility)->create();
    $user->syncRoles(['médecin']);

    Sanctum::actingAs($user);

    $this->postJson("/api/v1/patients/{$patient->id}/card")
        ->assertCreated()
        ->assertJsonPath('data.patient_id', $patient->id);

    $this->assertDatabaseCount('patient_card_tokens', 1);
});
