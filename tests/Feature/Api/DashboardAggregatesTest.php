<?php

use App\Models\Appointment;
use App\Models\Facility;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Prescription;
use App\Models\QueueTicket;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

it('rejects unauthenticated dashboard aggregate requests', function () {
    $this->getJson('/api/v1/dashboard')->assertUnauthorized();
});

it('returns dashboard aggregates for the authenticated user', function () {
    $facility = Facility::factory()->create();
    $user = User::factory()->create(['facility_id' => $facility->id]);
    Role::findOrCreate('médecin');
    $user->syncRoles(['médecin']);
    Sanctum::actingAs($user);

    Appointment::factory()->create([
        'facility_id' => $facility->id,
    ]);
    QueueTicket::factory()->create([
        'facility_id' => $facility->id,
    ]);
    Prescription::factory()->create([
        'facility_id' => $facility->id,
    ]);
    Invoice::factory()->create([
        'facility_id' => $facility->id,
    ]);
    Payment::factory()->create([
        'facility_id' => $facility->id,
    ]);
    Notification::factory()->create([
        'user_id' => $user->id,
    ]);

    $this->getJson('/api/v1/dashboard')
        ->assertOk()
        ->assertJsonPath('data.filters.facility_id', $facility->id)
        ->assertJsonPath('data.summary.appointments', 1)
        ->assertJsonPath('data.summary.queue_waiting', 1)
        ->assertJsonPath('data.summary.laboratory_results', 1)
        ->assertJsonPath('data.summary.invoices', 1)
        ->assertJsonPath('data.summary.payments', 1)
        ->assertJsonPath('data.summary.notifications', 1)
        ->assertJsonStructure([
            'data' => [
                'filters',
                'facilities',
                'summary',
                'reporting' => [
                    'queue',
                    'alerts',
                ],
            ],
        ]);
});
