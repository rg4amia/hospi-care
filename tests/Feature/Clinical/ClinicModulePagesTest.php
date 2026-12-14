<?php

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\QueueTicket;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;

it('redirects guests to the login page', function () {
    $this->get(route('clinic.patients'))
        ->assertRedirect(route('login'));
});

it('returns 403 for authenticated users without a clinic role', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('clinic.patients'))
        ->assertForbidden();
});

it('returns 404 when the resource belongs to another facility', function () {
    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $patient = Patient::factory()->create(['facility_id' => $otherFacility->id]);

    $this->actingAs($user)
        ->get(route('clinic.patients.show', $patient))
        ->assertNotFound();
});

it('renders the patients clinic page with expected inertia data', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    Patient::factory()->create(['facility_id' => $facility->id, 'patient_number' => 'PAT-0001']);
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');

    $this->actingAs($user)
        ->get(route('clinic.patients'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('clinic/patients/index')
            ->has('patients.data', 1));
});

it('renders the patients create page', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');

    $this->actingAs($user)
        ->get(route('clinic.patients.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('clinic/patients/create'));
});

it('creates a patient from the clinic module flow', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');

    $payload = [
        'patient_number' => 'PAT-9001',
        'first_name' => 'Amina',
        'last_name' => 'Diallo',
        'phone' => '0102030405',
        'status' => 'Actif',
    ];

    $this->actingAs($user)
        ->postJson(route('api.v1.patients.store'), $payload)
        ->assertCreated()
        ->assertJsonPath('data.patient_number', 'PAT-9001')
        ->assertJsonPath('data.facility_id', $facility->id);

    $this->assertDatabaseHas('patients', [
        'patient_number' => 'PAT-9001',
        'facility_id' => $facility->id,
    ]);
});

it('creates an appointment from the clinic module flow', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $provider = User::factory()->create(['facility_id' => $facility->id]);
    $provider->assignRole('médecin');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');

    $payload = [
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'provider_id' => $provider->id,
        'reference' => 'RDV-900001',
        'specialty' => 'Médecine générale',
        'scheduled_at' => now()->addDay()->toISOString(),
        'status' => 'En attente',
        'reason' => 'Contrôle de routine',
    ];

    $this->actingAs($user)
        ->postJson(route('api.v1.appointments.store'), $payload)
        ->assertCreated()
        ->assertJsonPath('data.reference', 'RDV-900001')
        ->assertJsonPath('data.facility_id', $facility->id);

    $this->assertDatabaseHas('appointments', [
        'reference' => 'RDV-900001',
        'facility_id' => $facility->id,
    ]);
});

it('renders the appointments clinic page with expected inertia data', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    $patient = Patient::factory()->create(['facility_id' => $facility->id]);
    $provider = User::factory()->create(['facility_id' => $facility->id]);
    $provider->assignRole('médecin');
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');

    Appointment::factory()->create([
        'facility_id' => $facility->id,
        'patient_id' => $patient->id,
        'provider_id' => $provider->id,
    ]);

    $this->actingAs($user)
        ->get(route('clinic.appointments'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('clinic/appointments/index')
            ->has('appointments'));
});

it('renders the consultations clinic page with expected inertia data', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    Consultation::factory()->create(['facility_id' => $facility->id]);
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');

    $this->actingAs($user)
        ->get(route('clinic.consultations'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('clinic/consultations/index')
            ->has('consultations'));
});

it('renders the queue display page with expected inertia data', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');
    QueueTicket::factory()->create(['facility_id' => $facility->id]);
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');

    $this->actingAs($user)
        ->get(route('clinic.queue.display'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('clinic/queue/display')
            ->has('tickets'));
});
