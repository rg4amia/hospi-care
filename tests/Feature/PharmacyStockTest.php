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
