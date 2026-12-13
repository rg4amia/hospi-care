<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('renders the pharmacy module for authenticated users', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('clinic.pharmacy'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('clinic/module')
            ->where('module', 'pharmacy')
        );
});

it('redirects guests away from the pharmacy module', function () {
    $this->get(route('clinic.pharmacy'))
        ->assertRedirect(route('login'));
});
