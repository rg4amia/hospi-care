<?php

use App\Models\Facility;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

it('rejects unauthenticated invoice requests', function () {
    $this->getJson('/api/v1/invoices')->assertUnauthorized();
});

it('lists invoices with search and status filters within the facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    $user = User::factory()->create(['facility_id' => $facility->id]);
    Role::findOrCreate('caissier');
    $user->assignRole('caissier');
    Sanctum::actingAs($user);

    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    Invoice::factory()->create(['facility_id' => $facility->id, 'patient_id' => $patient->id, 'number' => 'INV-001', 'status' => 'Brouillon']);
    Invoice::factory()->create(['facility_id' => $facility->id, 'patient_id' => $patient->id, 'number' => 'INV-002', 'status' => 'Payée']);
    Invoice::factory()->create(['facility_id' => $otherFacility->id, 'patient_id' => Patient::factory()->create(['facility_id' => $otherFacility->id])->id, 'number' => 'INV-003', 'status' => 'Brouillon']);

    $response = $this->getJson('/api/v1/invoices?search=INV-001&status=Brouillon');

    $response->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.number', 'INV-001');
});

it('validates invoice creation payload', function () {
    $user = User::factory()->create();
    Role::findOrCreate('caissier');
    $user->assignRole('caissier');
    Sanctum::actingAs($user);

    $this->postJson('/api/v1/invoices', [])->assertUnprocessable()->assertJsonValidationErrors(['patient_id', 'number', 'status', 'payment_mode', 'subtotal_amount', 'lines']);
});

it('creates an invoice with lines and keeps FCFA amounts', function () {
    $facility = Facility::factory()->create();
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $user = User::factory()->create(['facility_id' => $facility->id]);
    Role::findOrCreate('caissier');
    $user->assignRole('caissier');
    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/invoices', [
        'patient_id' => $patient->id,
        'number' => 'INV-100',
        'status' => 'Émise',
        'payment_mode' => 'Espèces',
        'subtotal_amount' => 15000,
        'issued_at' => now()->toISOString(),
        'lines' => [
            ['label' => 'Consultation générale', 'quantity' => 1, 'unit_amount' => 10000],
            ['label' => 'Médicaments', 'quantity' => 1, 'unit_amount' => 5000],
        ],
    ]);

    $response->assertCreated()->assertJsonPath('data.number', 'INV-100')->assertJsonPath('data.balance_amount', 15000);
    $this->assertDatabaseHas('invoice_lines', ['label' => 'Consultation générale', 'total_amount' => 10000]);
});

it('returns not found for an invoice from another facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    $user = User::factory()->create(['facility_id' => $facility->id]);
    Role::findOrCreate('caissier');
    $user->assignRole('caissier');
    Sanctum::actingAs($user);

    $invoice = Invoice::factory()->create(['facility_id' => $otherFacility->id, 'patient_id' => Patient::factory()->create(['facility_id' => $otherFacility->id])->id]);

    $this->getJson("/api/v1/invoices/{$invoice->id}")->assertNotFound();
});
