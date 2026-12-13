<?php

use App\Enums\PrescriptionStatus;
use App\Models\Facility;
use App\Models\Medication;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\StockBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('returns 401 for guests on pharmacy stock endpoints', function () {
    $this->getJson('/api/v1/medications')->assertUnauthorized();
    $this->postJson('/api/v1/medications', [])->assertUnauthorized();
    $this->postJson('/api/v1/stock-movements', [])->assertUnauthorized();
});

it('returns 403 for users without facility on pharmacy stock creation', function () {
    Sanctum::actingAs(User::factory()->create(['facility_id' => null]));

    $this->postJson('/api/v1/medications', [
        'name' => 'Amoxicilline',
        'reorder_level' => 5,
    ])->assertForbidden();

    $this->postJson('/api/v1/stock-movements', [
        'medication_id' => 1,
        'type' => 'incoming',
        'quantity' => 10,
        'batch_number' => 'LOT-1',
    ])->assertForbidden();
});

it('validates medication and stock movement payloads', function () {
    $facility = Facility::factory()->create();
    Sanctum::actingAs(User::factory()->for($facility)->create());

    $this->postJson('/api/v1/medications', [
        'code' => 'MED-1',
        'reorder_level' => -1,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'reorder_level']);

    $this->postJson('/api/v1/stock-movements', [
        'medication_id' => Medication::factory()->create(['facility_id' => $facility->id])->id,
        'type' => 'incoming',
        'quantity' => 0,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['batch_number', 'quantity']);
});

it('isolates medication listing by facility and returns 404 for cross-facility prescription dispensing', function () {
    $facilityA = Facility::factory()->create();
    $facilityB = Facility::factory()->create();
    $user = User::factory()->for($facilityA)->create();
    Sanctum::actingAs($user);

    $medicationA = Medication::factory()->create(['facility_id' => $facilityA->id, 'name' => 'A']);
    $medicationB = Medication::factory()->create(['facility_id' => $facilityB->id, 'name' => 'B']);

    $this->getJson('/api/v1/medications')->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $medicationA->id);

    $patient = Patient::factory()->for($facilityB)->create();
    $prescription = Prescription::factory()->create([
        'facility_id' => $facilityB->id,
        'patient_id' => $patient->id,
        'prescriber_id' => $user->id,
        'status' => PrescriptionStatus::Validee,
    ]);

    $this->postJson('/api/v1/prescriptions/'.$prescription->id.'/dispense', [
        'items' => [['medication_id' => $medicationB->id, 'quantity' => 1]],
    ])->assertNotFound();
});

it('creates stock entries and dispenses prescriptions', function () {
    $facility = Facility::factory()->create();
    $user = User::factory()->for($facility)->create();
    Sanctum::actingAs($user);

    $medication = Medication::create([
        'facility_id' => $facility->id,
        'name' => 'Amoxicilline 500 mg',
        'code' => 'MED-00001',
        'unit' => 'boîte',
        'strength' => '500 mg',
        'reorder_level' => 5,
    ]);

    $batch = StockBatch::create([
        'facility_id' => $facility->id,
        'medication_id' => $medication->id,
        'batch_number' => 'LOT-001',
        'supplier_name' => 'Pharma SARL',
        'quantity_received' => 100,
        'quantity_remaining' => 100,
        'expires_at' => now()->addMonths(12),
        'received_at' => now(),
    ]);

    $patient = Patient::factory()->for($facility)->create();
    $prescription = Prescription::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'prescriber_id' => $user->id,
        'status' => PrescriptionStatus::Validee,
    ]);

    $this->postJson('/api/v1/medications', [
        'facility_id' => $facility->id,
        'name' => 'Paracétamol 500 mg',
        'reorder_level' => 10,
    ])->assertCreated();

    $this->postJson('/api/v1/stock-movements', [
        'facility_id' => $facility->id,
        'medication_id' => $medication->id,
        'stock_batch_id' => $batch->id,
        'type' => 'adjustment',
        'quantity' => 1,
        'reason' => 'Inventaire',
    ])->assertCreated();

    $this->postJson('/api/v1/prescriptions/'.$prescription->id.'/dispense', [
        'items' => [
            ['medication_id' => $medication->id, 'quantity' => 2],
        ],
    ])
        ->assertOk()
        ->assertJsonPath('data.delivered_at', fn ($value) => $value !== null)
        ->assertJsonPath('data.status', 'Délivrée');

    $this->assertDatabaseHas('stock_movements', [
        'facility_id' => $facility->id,
        'medication_id' => $medication->id,
        'stock_batch_id' => $batch->id,
        'prescription_id' => $prescription->id,
        'type' => 'dispense',
        'quantity' => 2,
    ]);

    $this->assertDatabaseHas('stock_batches', [
        'id' => $batch->id,
        'quantity_remaining' => 98,
    ]);
});
