<?php

use App\Models\Facility;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

it('rejects unauthenticated payment requests', function () {
    $this->getJson('/api/v1/payments')->assertUnauthorized();
});

it('lists payments within the facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    $user = User::factory()->create(['facility_id' => $facility->id]);
    Role::findOrCreate('caissier');
    $user->assignRole('caissier');
    Sanctum::actingAs($user);

    $invoice = Invoice::factory()->create(['facility_id' => $facility->id, 'patient_id' => Patient::factory()->create(['facility_id' => $facility->id])->id]);
    Payment::factory()->create(['facility_id' => $facility->id, 'invoice_id' => $invoice->id, 'reference' => 'PAY-001']);
    Payment::factory()->create(['facility_id' => $otherFacility->id, 'invoice_id' => Invoice::factory()->create(['facility_id' => $otherFacility->id, 'patient_id' => Patient::factory()->create(['facility_id' => $otherFacility->id])->id])->id, 'reference' => 'PAY-002']);

    $this->getJson('/api/v1/payments?search=PAY-001')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.reference', 'PAY-001');
});

it('validates payment creation payload', function () {
    $user = User::factory()->create();
    Role::findOrCreate('caissier');
    $user->assignRole('caissier');
    Sanctum::actingAs($user);

    $this->postJson('/api/v1/payments', [])->assertUnprocessable()->assertJsonValidationErrors(['invoice_id', 'reference', 'method', 'amount']);
});

it('creates a payment and updates the invoice balance', function () {
    $facility = Facility::factory()->create();
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $user = User::factory()->create(['facility_id' => $facility->id]);
    Role::findOrCreate('caissier');
    $user->assignRole('caissier');
    Sanctum::actingAs($user);

    $invoice = Invoice::factory()->create(['facility_id' => $facility->id, 'patient_id' => $patient->id, 'subtotal_amount' => 20000, 'paid_amount' => 0, 'balance_amount' => 20000, 'status' => 'Émise']);

    $response = $this->postJson('/api/v1/payments', [
        'invoice_id' => $invoice->id,
        'reference' => 'PAY-100',
        'method' => 'Espèces',
        'amount' => 20000,
        'paid_at' => now()->toISOString(),
    ]);

    $response->assertCreated()->assertJsonPath('data.reference', 'PAY-100');
    $this->assertDatabaseHas('invoices', ['id' => $invoice->id, 'paid_amount' => 20000, 'balance_amount' => 0, 'status' => 'Payée']);
});
