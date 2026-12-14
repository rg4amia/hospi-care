<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

it('displays the administration page for the current facility', function () {
    Role::findOrCreate('administrateur');

    $user = User::factory()->create();
    $user->assignRole('administrateur');
    $facility = $user->facility;

    $facility->update([
        'opening_hours' => [
            ['day' => 'Lundi', 'opening_time' => '08:00', 'closing_time' => '17:00', 'is_closed' => false],
            ['day' => 'Dimanche', 'opening_time' => '00:00', 'closing_time' => '00:00', 'is_closed' => true],
        ],
        'holidays' => [
            ['date' => '2026-01-01', 'label' => "Jour de l'an"],
        ],
    ]);

    $this->actingAs($user)
        ->get(route('clinic.administration'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('clinic/administration')
            ->where('facility.code', $facility->code)
            ->where('facility.opening_hours.0.day', 'Lundi')
            ->where('facility.holidays.0.label', "Jour de l'an"),
        );
});

it('updates the current facility administration settings', function () {
    Role::findOrCreate('administrateur');

    $user = User::factory()->create();
    $user->assignRole('administrateur');

    $facility = $user->facility;

    $this->actingAs($user)
        ->put(route('clinic.administration.update', $facility), [
            'name' => $facility->name,
            'code' => $facility->code,
            'opening_hours' => [
                ['day' => 'Lundi', 'opening_time' => '07:30', 'closing_time' => '18:00', 'is_closed' => false],
                ['day' => 'Dimanche', 'opening_time' => '00:00', 'closing_time' => '00:00', 'is_closed' => true],
            ],
            'holidays_text' => "2026-01-01 | Jour de l'an\n2026-05-01 | Fête du travail",
        ])
        ->assertRedirect(route('clinic.administration'));

    $facility->refresh();

    expect($facility->opening_hours)->toHaveCount(2)
        ->and($facility->opening_hours[0]['opening_time'])->toBe('07:30')
        ->and($facility->holidays)->toHaveCount(2)
        ->and($facility->holidays[1]['label'])->toBe('Fête du travail');
});
