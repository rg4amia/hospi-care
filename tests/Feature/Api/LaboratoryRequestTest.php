<?php

namespace Tests\Feature\Api;

use App\Models\Facility;
use App\Models\LaboratoryRequest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LaboratoryRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_requests_are_rejected(): void
    {
        $this->getJson('/api/v1/laboratory-requests')->assertUnauthorized();
    }

    public function test_index_and_search_are_scoped_to_facility(): void
    {
        $facility = Facility::factory()->create();
        $otherFacility = Facility::factory()->create();
        $user = User::factory()->create(['facility_id' => $facility->id]);
        Role::findOrCreate('laborantin');
        $user->assignRole('laborantin');

        $patient = Patient::factory()->create(['facility_id' => $facility->id]);
        $otherPatient = Patient::factory()->create(['facility_id' => $otherFacility->id]);

        LaboratoryRequest::factory()->create([
            'facility_id' => $facility->id,
            'patient_id' => $patient->id,
            'reference' => 'LAB-1001',
            'exam_type' => 'NFS',
            'status' => 'En cours',
        ]);

        LaboratoryRequest::factory()->create([
            'facility_id' => $otherFacility->id,
            'patient_id' => $otherPatient->id,
            'reference' => 'LAB-2002',
            'exam_type' => 'CRP',
            'status' => 'Validé',
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/laboratory-requests?search=LAB-1001')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.reference', 'LAB-1001');
    }

    public function test_cross_facility_access_returns_404(): void
    {
        $facility = Facility::factory()->create();
        $otherFacility = Facility::factory()->create();
        $user = User::factory()->create(['facility_id' => $facility->id]);
        Role::findOrCreate('laborantin');
        $user->assignRole('laborantin');

        $request = LaboratoryRequest::factory()->create(['facility_id' => $otherFacility->id]);

        Sanctum::actingAs($user);

        $this->getJson("/api/v1/laboratory-requests/{$request->id}")->assertNotFound();
    }

    public function test_forbidden_role_cannot_create_request(): void
    {
        $facility = Facility::factory()->create();
        $user = User::factory()->create(['facility_id' => $facility->id]);
        Role::findOrCreate('caissier');
        $user->assignRole('caissier');

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/laboratory-requests', [
            'patient_id' => Patient::factory()->create(['facility_id' => $facility->id])->id,
            'reference' => 'LAB-3003',
            'exam_type' => 'NFS',
        ])->assertForbidden();
    }

    public function test_create_request_validates_and_persists(): void
    {
        $facility = Facility::factory()->create();
        $user = User::factory()->create(['facility_id' => $facility->id]);
        Role::findOrCreate('médecin');
        $user->assignRole('médecin');
        $patient = Patient::factory()->create(['facility_id' => $facility->id]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/laboratory-requests', [
            'patient_id' => $patient->id,
            'reference' => 'LAB-4004',
            'exam_type' => 'Glycémie',
        ])->assertCreated()
          ->assertJsonPath('data.reference', 'LAB-4004')
          ->assertJsonPath('data.status', 'En cours');

        $this->assertDatabaseHas('laboratory_requests', [
            'reference' => 'LAB-4004',
            'status' => 'En cours',
            'facility_id' => $facility->id,
        ]);
    }

    public function test_validate_result_sets_validated_status(): void
    {
        $facility = Facility::factory()->create();
        $user = User::factory()->create(['facility_id' => $facility->id]);
        Role::findOrCreate('laborantin');
        $user->assignRole('laborantin');
        $patient = Patient::factory()->create(['facility_id' => $facility->id]);
        $request = LaboratoryRequest::factory()->create([
            'facility_id' => $facility->id,
            'patient_id' => $patient->id,
            'status' => 'En cours',
        ]);

        Sanctum::actingAs($user);

        $this->postJson("/api/v1/laboratory-requests/{$request->id}/result", [
            'result_text' => 'Résultat normal',
            'interpretation' => 'Validé',
        ])->assertCreated()
          ->assertJsonPath('data.status', 'Validé');

        $this->assertDatabaseHas('laboratory_requests', [
            'id' => $request->id,
            'status' => 'Validé',
        ]);

        $this->assertDatabaseHas('laboratory_results', [
            'laboratory_request_id' => $request->id,
            'status' => 'Validé',
        ]);
    }

    public function test_create_request_requires_validation(): void
    {
        $facility = Facility::factory()->create();
        $user = User::factory()->create(['facility_id' => $facility->id]);
        Role::findOrCreate('médecin');
        $user->assignRole('médecin');

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/laboratory-requests', [
            'reference' => 'LAB-5005',
        ])->assertUnprocessable();
    }
}
