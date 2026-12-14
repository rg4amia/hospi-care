<?php

use App\Enums\PrescriptionStatus;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('rejects unauthenticated requests', function () {
    $this->getJson('/api/v1/prescriptions')->assertUnauthorized();
});

it('lists prescriptions with search and status filters within the facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    $user = User::factory()->for($facility)->create();
    Sanctum::actingAs($user);

    $patient = Patient::factory()->for($facility)->create();
    Prescription::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'prescriber_id' => $user->id,
        'reference' => 'ORD-AAA',
        'diagnosis' => 'Hypertension',
        'status' => PrescriptionStatus::Validee,
    ]);

    Prescription::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'prescriber_id' => $user->id,
        'reference' => 'ORD-BBB',
        'diagnosis' => 'Douleur',
        'status' => PrescriptionStatus::ADélivrer,
    ]);

    Prescription::factory()->create([
        'facility_id' => $otherFacility->id,
        'patient_id' => Patient::factory()->for($otherFacility)->create()->id,
        'prescriber_id' => User::factory()->for($otherFacility)->create()->id,
        'reference' => 'ORD-CCC',
        'diagnosis' => 'Autre',
        'status' => PrescriptionStatus::Validee,
    ]);

    $response = $this->getJson('/api/v1/prescriptions?search=Hypertension&status=Valid%C3%A9e');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.reference', 'ORD-AAA');
});

it('validates prescription creation payload', function () {
    $user = User::factory()->create();
    Role::findOrCreate('médecin');
    $user->syncRoles(['médecin']);
    Sanctum::actingAs($user);

    $this->postJson('/api/v1/prescriptions', [
        'patient_id' => null,
        'prescriber_id' => null,
        'reference' => '',
        'items' => [],
    ])->assertUnprocessable()->assertJsonValidationErrors(['patient_id', 'prescriber_id', 'reference', 'items']);
});

it('creates a prescription with its lines and stores the authenticated facility', function () {
    $facility = Facility::factory()->create();
    $patient = Patient::factory()->for($facility)->create();
    $prescriber = User::factory()->for($facility)->create();
    $user = User::factory()->for($facility)->create();
    Role::findOrCreate('médecin');
    $user->syncRoles(['médecin']);
    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/prescriptions', [
        'patient_id' => $patient->id,
        'prescriber_id' => $prescriber->id,
        'reference' => 'ORD-100',
        'diagnosis' => 'Infection',
        'status' => PrescriptionStatus::Validee->value,
        'prescribed_at' => now()->toISOString(),
        'items' => [
            [
                'medication' => 'Amoxicilline',
                'dosage' => '500 mg',
                'instructions' => '3 fois par jour',
                'quantity' => 14,
            ],
        ],
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.reference', 'ORD-100')
        ->assertJsonCount(1, 'data.items');

    $this->assertDatabaseHas('prescriptions', [
        'reference' => 'ORD-100',
        'facility_id' => $facility->id,
    ]);

    $this->assertDatabaseHas('prescription_items', [
        'medication' => 'Amoxicilline',
        'quantity' => 14,
    ]);
});

it('returns not found for a prescription from another facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    $user = User::factory()->for($facility)->create();
    Sanctum::actingAs($user);

    $prescription = Prescription::factory()->for($otherFacility)->create();

    $this->getJson('/api/v1/prescriptions/'.$prescription->id)->assertNotFound();
});

it('forbids users without prescription role', function () {
    $facility = Facility::factory()->create();
    $user = User::factory()->for($facility)->create();
    Sanctum::actingAs($user);

    $this->postJson('/api/v1/prescriptions', [
        'patient_id' => Patient::factory()->for($facility)->create()->id,
        'prescriber_id' => $user->id,
        'reference' => 'ORD-200',
        'items' => [[
            'medication' => 'Paracétamol',
            'quantity' => 10,
        ]],
    ])->assertForbidden();
});

it('downloads a prescription as pdf from the clinic module', function () {
    $facility = Facility::factory()->create();
    $patient = Patient::factory()->for($facility)->create();
    $prescriber = User::factory()->for($facility)->create();
    $user = User::factory()->for($facility)->create();
    Role::findOrCreate('médecin');
    $user->syncRoles(['médecin']);
    Sanctum::actingAs($user);

    $prescription = Prescription::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'prescriber_id' => $prescriber->id,
        'reference' => 'ORD-PDF-001',
        'diagnosis' => 'Hypertension',
    ])->load('items');

    $response = $this->get(route('clinic.prescriptions.pdf', $prescription));

    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
});
