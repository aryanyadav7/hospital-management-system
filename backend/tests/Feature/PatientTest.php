<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Authenticate as an admin.
     */
    private function loginAsAdmin(): User
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin, 'sanctum');

        return $admin;
    }

    /**
     * Create a patient for testing.
     */
    private function createPatient(array $attributes = []): Patient
    {
        return Patient::create(array_merge([
            'patient_id' => 'PAT-000001',
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'phone' => '9876543210',
            'date_of_birth' => '1990-05-15',
            'gender' => 'male',
            'blood_group' => 'O+',
            'address' => 'New Delhi',
            'emergency_contact_name' => 'Jane Smith',
            'emergency_contact_phone' => '9876543211',
            'status' => true,
        ], $attributes));
    }

    /**
     * Test admin can list patients.
     */
    public function test_admin_can_list_patients(): void
    {
        $this->loginAsAdmin();

        $this->createPatient();

        $response = $this->getJson('/api/v1/patients');

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'name' => 'John Smith',
                'patient_id' => 'PAT-000001',
            ]);
    }

    /**
     * Test admin can create a patient.
     */
    public function test_admin_can_create_patient(): void
    {
        $this->loginAsAdmin();

        $response = $this->postJson('/api/v1/patients', [
            'name' => 'Sarah Williams',
            'email' => 'sarah@example.com',
            'phone' => '9876543212',
            'date_of_birth' => '1995-06-10',
            'gender' => 'female',
            'blood_group' => 'A+',
            'address' => 'Mumbai',
            'emergency_contact_name' => 'David Williams',
            'emergency_contact_phone' => '9876543213',
            'status' => true,
        ]);

        $response->assertCreated()
            ->assertJson([
                'success' => true,
                'message' => 'Patient registered successfully',
            ])
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'patient_id',
                    'name',
                    'email',
                    'phone',
                    'gender',
                    'blood_group',
                ],
            ]);

        $patient = Patient::where(
            'email',
            'sarah@example.com'
        )->firstOrFail();

        $this->assertSame(
            'PAT-' . str_pad((string) $patient->id, 6, '0', STR_PAD_LEFT),
            $patient->patient_id
        );

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'name' => 'Sarah Williams',
            'email' => 'sarah@example.com',
            'status' => true,
        ]);
    }

    /**
     * Test client-supplied patient ID is ignored.
     */
    public function test_patient_id_is_generated_instead_of_using_client_input(): void
    {
        $this->loginAsAdmin();

        $response = $this->postJson('/api/v1/patients', [
            'patient_id' => 'CUSTOM-12345',
            'name' => 'Michael Brown',
            'email' => 'michael@example.com',
            'phone' => '9876543214',
            'gender' => 'male',
        ]);

        $response->assertCreated();

        $patient = Patient::where(
            'email',
            'michael@example.com'
        )->firstOrFail();

        $this->assertNotSame('CUSTOM-12345', $patient->patient_id);

        $this->assertSame(
            'PAT-' . str_pad((string) $patient->id, 6, '0', STR_PAD_LEFT),
            $patient->patient_id
        );
    }

    /**
     * Test patient creation validation.
     */
    public function test_patient_creation_requires_valid_information(): void
    {
        $this->loginAsAdmin();

        $response = $this->postJson('/api/v1/patients', [
            'name' => '',
            'email' => 'invalid-email',
            'phone' => '',
            'date_of_birth' => '2099-01-01',
            'gender' => 'invalid',
            'blood_group' => 'XYZ',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'email',
                'phone',
                'date_of_birth',
                'gender',
                'blood_group',
            ]);
    }

    /**
     * Test admin can view patient details.
     */
    public function test_admin_can_view_patient(): void
    {
        $this->loginAsAdmin();

        $patient = $this->createPatient();

        $response = $this->getJson(
            "/api/v1/patients/{$patient->id}"
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $patient->id,
                    'patient_id' => 'PAT-000001',
                    'name' => 'John Smith',
                ],
            ]);
    }

    /**
     * Test admin can update a patient using PUT.
     */
    public function test_admin_can_update_patient_using_put(): void
    {
        $this->loginAsAdmin();

        $patient = $this->createPatient();

        $originalPatientId = $patient->patient_id;

        $response = $this->putJson(
            "/api/v1/patients/{$patient->id}",
            [
                'name' => 'Updated John Smith',
                'email' => 'updated@example.com',
                'phone' => '9876543215',
                'date_of_birth' => '1990-05-15',
                'gender' => 'male',
                'blood_group' => 'B+',
                'address' => 'Bangalore',
                'emergency_contact_name' => 'Updated Contact',
                'emergency_contact_phone' => '9876543216',
                'status' => false,
            ]
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Patient updated successfully',
            ]);

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'name' => 'Updated John Smith',
            'email' => 'updated@example.com',
            'blood_group' => 'B+',
            'status' => false,
            'patient_id' => $originalPatientId,
        ]);
    }

    /**
     * Test admin can partially update a patient using PATCH.
     */
    public function test_admin_can_partially_update_patient_using_patch(): void
    {
        $this->loginAsAdmin();

        $patient = $this->createPatient();

        $response = $this->patchJson(
            "/api/v1/patients/{$patient->id}",
            [
                'name' => 'Updated Patient Name',
                'phone' => '9876543217',
            ]
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Patient updated successfully',
            ]);

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'name' => 'Updated Patient Name',
            'phone' => '9876543217',
            'email' => 'john@example.com',
            'patient_id' => 'PAT-000001',
        ]);
    }

    /**
     * Test empty PATCH requests are rejected.
     */
    public function test_empty_patch_request_is_rejected(): void
    {
        $this->loginAsAdmin();

        $patient = $this->createPatient();

        $response = $this->patchJson(
            "/api/v1/patients/{$patient->id}",
            []
        );

        $response->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Please provide at least one field to update.',
            ]);
    }

    /**
     * Test patient ID cannot be changed during an update.
     */
    public function test_patient_id_remains_unchanged_during_update(): void
    {
        $this->loginAsAdmin();

        $patient = $this->createPatient();

        $response = $this->patchJson(
            "/api/v1/patients/{$patient->id}",
            [
                'name' => 'Updated Name',
                'patient_id' => 'CUSTOM-99999',
            ]
        );

        $response->assertOk();

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'patient_id' => 'PAT-000001',
            'name' => 'Updated Name',
        ]);
    }

    /**
     * Test admin can delete a patient.
     */
    public function test_admin_can_delete_patient(): void
    {
        $this->loginAsAdmin();

        $patient = $this->createPatient();

        $response = $this->deleteJson(
            "/api/v1/patients/{$patient->id}"
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Patient deleted successfully',
            ]);

        $this->assertDatabaseMissing('patients', [
            'id' => $patient->id,
        ]);
    }

    /**
     * Test unauthenticated users cannot access patients.
     */
    public function test_unauthenticated_user_cannot_access_patients(): void
    {
        $response = $this->getJson('/api/v1/patients');

        $response->assertUnauthorized();
    }

    /**
     * Test receptionist cannot access admin patient routes.
     */
    public function test_receptionist_cannot_access_patient_routes(): void
    {
        $receptionist = User::factory()->create([
            'role' => 'receptionist',
        ]);

        $this->actingAs($receptionist, 'sanctum');

        $response = $this->getJson('/api/v1/patients');

        $response->assertForbidden()
            ->assertJson([
                'success' => false,
                'message' => 'Unauthorized',
            ]);
    }

    
    /**
     * Test admin can search and filter patients.
     */
    public function test_admin_can_search_and_filter_patients(): void
    {
        $this->loginAsAdmin();

        $this->createPatient();

        $this->createPatient([
            'patient_id' => 'PAT-000002',
            'name' => 'Emily Brown',
            'email' => 'emily@example.com',
            'gender' => 'female',
            'blood_group' => 'A+',
        ]);

        $query = http_build_query([
            'search' => 'Emily',
            'gender' => 'female',
            'blood_group' => 'A+',
        ]);

        $response = $this->getJson(
            '/api/v1/patients?' . $query
        );

        $response->assertOk()
            ->assertJsonFragment([
                'name' => 'Emily Brown',
                'email' => 'emily@example.com',
            ])
            ->assertJsonMissing([
                'name' => 'John Smith',
            ]);
    }

}
