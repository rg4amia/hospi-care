<?php

namespace Tests\Feature\Api;

use App\Models\Facility;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_unauthorized(): void
    {
        $this->getJson('/api/v1/notifications')->assertUnauthorized();
    }

    public function test_validation_errors_on_store(): void
    {
        $user = User::factory()->create();
        Role::findOrCreate('administrateur');
        $user->syncRoles(['administrateur']);
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/notifications', [
            'recipient_id' => 'bad',
            'subject' => '',
            'body' => '',
            'channels' => ['database', 'push'],
        ])->assertUnprocessable()->assertJsonValidationErrors(['recipient_id', 'subject', 'body', 'channels.1']);
    }

    public function test_non_authorized_role_gets_403(): void
    {
        $user = User::factory()->create();
        Role::findOrCreate('patient');
        $user->syncRoles(['patient']);
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/notifications', [
            'recipient_id' => $user->id,
            'subject' => 'Test',
            'body' => 'Body',
        ])->assertForbidden();
    }

    public function test_cross_user_notification_returns_404(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        Sanctum::actingAs($user);

        $notification = Notification::factory()->for($other)->create();

        $this->getJson('/api/v1/notifications/'.$notification->id)->assertNotFound();
    }

    public function test_can_create_list_and_show_notifications_without_sms_provider_call(): void
    {
        $facility = Facility::factory()->create();
        $sender = User::factory()->for($facility)->create();
        $recipient = User::factory()->for($facility)->create();
        Role::findOrCreate('administrateur');
        $sender->syncRoles(['administrateur']);
        Sanctum::actingAs($sender);

        $create = $this->postJson('/api/v1/notifications', [
            'recipient_id' => $recipient->id,
            'subject' => 'Bienvenue',
            'body' => 'Votre dossier est prêt.',
            'channels' => ['database', 'email', 'sms'],
            'data' => ['type' => 'welcome'],
        ]);

        $create->assertCreated();

        $this->assertDatabaseCount('notifications', 2);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $recipient->id,
            'channel' => 'database',
            'subject' => 'Bienvenue',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $recipient->id,
            'channel' => 'email',
            'subject' => 'Bienvenue',
        ]);

        $list = $this->getJson('/api/v1/notifications');
        $list->assertOk()->assertJsonStructure(['data', 'links', 'meta']);

        $notification = Notification::query()->where('user_id', $recipient->id)->where('channel', 'database')->firstOrFail();
        $this->getJson('/api/v1/notifications/'.$notification->id)
            ->assertOk()
            ->assertJsonPath('data.subject', 'Bienvenue');
    }
}
