<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

dataset('clinic modules', [
    'patients', 'patient-card', 'appointments', 'queue',
    'consultations', 'laboratory', 'prescriptions', 'hospitalization',
    'telemedicine', 'home-visits', 'billing', 'patient-portal',
    'analytics', 'administration', 'notifications',
]);

it('redirects guests to the login page', function (string $module) {
    $this->get(route("clinic.{$module}"))
        ->assertRedirect(route('login'));
})->with('clinic modules');

it('renders the module page for authenticated users', function (string $module) {
    $this->actingAs(User::factory()->create())
        ->get(route("clinic.{$module}"))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('clinic/module')
            ->where('module', $module));
})->with('clinic modules');
