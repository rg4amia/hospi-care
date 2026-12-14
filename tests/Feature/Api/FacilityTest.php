<?php

use App\Models\Facility;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

it('rejects unauthenticated facility requests', function () {
    $response = $this->getJson('/api/v1/facilities');

    $response->assertUnauthorized();
});

it('returns the current facility for a non administrator user', function () {
    $facility = Facility::factory()->create([
        'name' => 'Centre Médical Demo',
        'code' => 'FAC-DEMO',
    ]);

    $otherFacility = Facility::factory()->create();

    $user = User::factory()->create([
        'facility_id' => $facility->id,
    ]);

    Sanctum::actingAs($user);

    $response = $this->getJson('/api/v1/facilities');

    $response
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.code', 'FAC-DEMO');

    expect($response->json('data.0.id'))->not->toBe($otherFacility->id);
});

it('validates facility creation payload', function () {
    Role::findOrCreate('administrateur');

    $user = User::factory()->create();
    $user->assignRole('administrateur');

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/facilities', [
        'name' => '',
        'code' => '',
        'opening_hours' => [
            ['day' => 'Lundi', 'opening_time' => '8h', 'closing_time' => '17:00'],
        ],
        'holidays' => [
            ['date' => 'not-a-date', 'label' => ''],
        ],
    ]);

    $response->assertUnprocessable()->assertJsonValidationErrors(['name', 'code', 'opening_hours.0.opening_time', 'holidays.0.date', 'holidays.0.label']);
});

it('creates a facility for an administrator and logs the activity', function () {
    Role::findOrCreate('administrateur');

    $user = User::factory()->create();
    $user->assignRole('administrateur');

    Sanctum::actingAs($user);

    $payload = [
        'name' => 'Clinique Amani',
        'code' => 'FAC-001',
        'address' => 'Abidjan',
        'phone' => '+22501020304',
        'email' => 'contact@amani.test',
        'is_active' => true,
    ];

    $response = $this->postJson('/api/v1/facilities', $payload);

    $response
        ->assertCreated()
        ->assertJsonPath('data.code', 'FAC-001');

    $this->assertDatabaseHas('facilities', [
        'code' => 'FAC-001',
        'name' => 'Clinique Amani',
    ]);

    $this->assertDatabaseHas('activity_log', [
        'log_name' => 'facility',
        'description' => 'created',
    ]);
});

it('forbids non administrators from updating a facility', function () {
    Role::findOrCreate('médecin');

    $facility = Facility::factory()->create();
    $user = User::factory()->create([
        'facility_id' => $facility->id,
    ]);
    $user->assignRole('médecin');

    Sanctum::actingAs($user);

    $response = $this->putJson("/api/v1/facilities/{$facility->id}", [
        'name' => 'Clinique Modifiée',
        'code' => $facility->code,
    ]);

    $response->assertForbidden();
});

it('returns not found when accessing another facility', function () {
    Role::findOrCreate('médecin');

    $facility = Facility::factory()->create();
    $otherFacility = Facility::factory()->create();
    $user = User::factory()->create([
        'facility_id' => $facility->id,
    ]);
    $user->assignRole('médecin');

    Sanctum::actingAs($user);

    $response = $this->getJson("/api/v1/facilities/{$otherFacility->id}");

    $response->assertNotFound();
});
