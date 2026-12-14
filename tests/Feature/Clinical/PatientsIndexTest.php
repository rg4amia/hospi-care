<?php

use App\Enums\PatientStatus;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;

it('renders the patients clinic page with stats and paginated patients', function () {
    $facility = Facility::factory()->create();
    Role::findOrCreate('médecin');

    Patient::factory()->create([
        'facility_id' => $facility->id,
        'patient_number' => 'PAT-0001',
        'first_name' => 'Amina',
        'last_name' => 'Diallo',
        'birth_date' => '1990-01-01',
        'sex' => 'F',
        'status' => PatientStatus::Actif,
    ]);

    $user = User::factory()->create(['facility_id' => $facility->id]);
    $user->assignRole('médecin');

    $this->actingAs($user)
        ->get(route('clinic.patients'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('clinic/patients/index')
            ->has('patients.data', 1)
            ->where('patients.data.0.name', 'Amina Diallo')
            ->where('patients.data.0.patientNumber', 'PAT-0001')
            ->where('patients.data.0.birthDate', '1990-01-01')
            ->where('patients.data.0.gender', 'F')
            ->where('stats.total', 1)
            ->where('stats.active', 1)
            ->where('stats.waitingVerification', 0)
            ->where('stats.today', 1));
});
