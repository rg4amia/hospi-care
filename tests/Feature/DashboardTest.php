<?php

use App\Models\Facility;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('dashboard')
        ->has('summary')
        ->has('reporting')
        ->has('filters')
        ->has('facilities')
    );
});

test('dashboard accepts period and facility filters', function () {
    $facility = Facility::factory()->create();
    $user = User::factory()->create(['facility_id' => $facility->id]);
    $this->actingAs($user);

    $this->get(route('dashboard', ['period' => '30d', 'facility_id' => $facility->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('filters.period', '30d')
            ->where('filters.facility_id', $facility->id)
        );
});
