<?php

use App\Models\Facility;
use App\Models\Medication;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\StockBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('renders the prescription list page', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');

    Prescription::factory()
        ->count(2)
        ->create(['facility_id' => $facility->id, 'prescriber_id' => $user->id]);

    $this->actingAs($user)
        ->get(route('clinic.prescriptions'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('clinic/prescriptions/index')
            ->has('prescriptions.data', 2));
});

it('renders the prescription detail page with reliable stock matching', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $prescriber = User::factory()->create(['facility_id' => $facility->id]);
    $prescriber->assignRole('médecin');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');

    $codeMedication = Medication::factory()->create([
        'facility_id' => $facility->id,
        'name' => 'Amoxicilline 500 mg',
        'code' => 'AMOX-500',
    ]);

    StockBatch::factory()->create([
        'facility_id' => $facility->id,
        'medication_id' => $codeMedication->id,
        'quantity_remaining' => 24,
    ]);

    $equivalentMedication = Medication::factory()->create([
        'facility_id' => $facility->id,
        'name' => 'Paracétamol 500 mg',
        'code' => null,
    ]);

    StockBatch::factory()->create([
        'facility_id' => $facility->id,
        'medication_id' => $equivalentMedication->id,
        'quantity_remaining' => 12,
    ]);

    $prescription = Prescription::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'prescriber_id' => $prescriber->id,
        'reference' => 'ORD-DETAIL-001',
        'diagnosis' => 'Hypertension',
    ]);

    PrescriptionItem::factory()->create([
        'prescription_id' => $prescription->id,
        'medication' => 'Traitement AMOX-500',
        'dosage' => '500 mg',
        'instructions' => 'Deux fois par jour',
        'quantity' => 20,
    ]);

    PrescriptionItem::factory()->create([
        'prescription_id' => $prescription->id,
        'medication' => 'Paracétamol 500 mg',
        'dosage' => '500 mg',
        'instructions' => 'Si douleur',
        'quantity' => 10,
    ]);

    $this->actingAs($user)
        ->get(route('clinic.prescriptions.show', $prescription))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('clinic/prescriptions/show')
            ->has('prescription.items', 2)
            ->has('medications', 2)
            ->where('prescription.items.0.matched_medication_id', $codeMedication->id)
            ->where('prescription.items.1.matched_medication_id', $equivalentMedication->id)
            ->where('prescription.reference', 'ORD-DETAIL-001'));
});

it('returns 404 for prescription details from another facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');

    $prescription = Prescription::factory()->create([
        'facility_id' => $otherFacility->id,
    ]);

    $this->actingAs($user)
        ->get(route('clinic.prescriptions.show', $prescription))
        ->assertNotFound();
});
