<?php

use App\Models\User;

it('guests are redirected from the clinical entry page', function () {
    $response = $this->get(route('clinical.index'));

    $response->assertRedirect(route('login'));
});

it('authenticated users can visit the clinical entry page', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('clinical.index'));

    $response->assertOk();
});
