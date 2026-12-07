<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorTest extends TestCase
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
     * Create a department for testing.
     */
    private function createDepartment(): Department
    {
        return Department::create([
            'name' => 'Cardiology',
            'description' => 'Heart department',
            'status' => true,
        ]);
    }

    /**
     * Create a doctor for testing.
     */
    private function createDoctor(Department $department): Doctor
    {
        return Doctor::create([
            'department_id' => $department->id,
            'name' => 'Dr. John Smith',
            'email' => 'john@example.com',
            'phone' => '9876543210',
            'specialization' => 'Cardiology',
            'experience' => 10,
            'qualification' => 'MBBS, MD',
            'gender' => 'male',
            'date_of_birth' => '1985-05-15',
            'address' => 'New Delhi',
            'status' => true,
        ]);
    }

    /**
     * Test admin can list doctors.
     */
    public function test_admin_can_list_doctors(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();

        $this->createDoctor($department);

        $response = $this->getJson('/api/v1/doctors');

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'name' => 'Dr. John Smith',
                'email' => 'john@example.com',
            ]);
    }

    /**
     * Test admin can create a doctor.
     */
    public function test_admin_can_create_doctor(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();

        $response = $this->postJson('/api/v1/doctors', [
            'department_id' => $department->id,
            'name' => 'Dr. Sarah Williams',
            'email' => 'sarah@example.com',
            'phone' => '9876543211',
            'specialization' => 'Neurology',
            'experience' => 8,
            'qualification' => 'MBBS, MD',
            'gender' => 'female',
            'date_of_birth' => '1990-06-10',
            'address' => 'Mumbai',
            'status' => true,
        ]);

        $response->assertCreated()
            ->assertJson([
                'success' => true,
                'message' => 'Doctor created successfully',
            ])
            ->assertJsonFragment([
                'name' => 'Dr. Sarah Williams',
                'email' => 'sarah@example.com',
            ]);

        $this->assertDatabaseHas('doctors', [
            'department_id' => $department->id,
            'name' => 'Dr. Sarah Williams',
            'email' => 'sarah@example.com',
            'status' => true,
        ]);
    }

    /**
     * Test doctor creation validation.
     */
    public function test_doctor_creation_requires_valid_information(): void
    {
        $this->loginAsAdmin();

        $response = $this->postJson('/api/v1/doctors', [
            'department_id' => 9999,
            'name' => '',
            'email' => 'invalid-email',
            'phone' => '',
            'specialization' => '',
            'experience' => -1,
            'qualification' => '',
            'gender' => 'invalid',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'department_id',
                'name',
                'email',
                'phone',
                'specialization',
                'experience',
                'qualification',
                'gender',
            ]);
    }

    /**
     * Test admin can view a doctor with department details.
     */
    public function test_admin_can_view_doctor_with_department(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();

        $doctor = $this->createDoctor($department);

        $response = $this->getJson(
            "/api/v1/doctors/{$doctor->id}"
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $doctor->id,
                    'name' => 'Dr. John Smith',
                    'department' => [
                        'id' => $department->id,
                        'name' => 'Cardiology',
                    ],
                ],
            ]);
    }

    /**
     * Test admin can update a doctor using PUT.
     */
    public function test_admin_can_update_doctor_using_put(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();

        $doctor = $this->createDoctor($department);

        $response = $this->putJson(
            "/api/v1/doctors/{$doctor->id}",
            [
                'department_id' => $department->id,
                'name' => 'Dr. Updated Smith',
                'email' => 'updated@example.com',
                'phone' => '9876543212',
                'specialization' => 'Neurology',
                'experience' => 12,
                'qualification' => 'MBBS, DM',
                'gender' => 'male',
                'date_of_birth' => '1985-05-15',
                'address' => 'Bangalore',
                'status' => false,
            ]
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Doctor updated successfully',
            ]);

        $this->assertDatabaseHas('doctors', [
            'id' => $doctor->id,
            'name' => 'Dr. Updated Smith',
            'email' => 'updated@example.com',
            'specialization' => 'Neurology',
            'experience' => 12,
            'status' => false,
        ]);
    }

    /**
     * Test admin can partially update a doctor using PATCH.
     */
    public function test_admin_can_partially_update_doctor_using_patch(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();

        $doctor = $this->createDoctor($department);

        $response = $this->patchJson(
            "/api/v1/doctors/{$doctor->id}",
            [
                'name' => 'Dr. Updated John',
                'experience' => 15,
            ]
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Doctor updated successfully',
            ]);

        $this->assertDatabaseHas('doctors', [
            'id' => $doctor->id,
            'name' => 'Dr. Updated John',
            'experience' => 15,
            'email' => 'john@example.com',
            'specialization' => 'Cardiology',
        ]);
    }

    /**
     * Test empty PATCH requests are rejected.
     */
    public function test_empty_patch_request_is_rejected(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();

        $doctor = $this->createDoctor($department);

        $response = $this->patchJson(
            "/api/v1/doctors/{$doctor->id}",
            []
        );

        $response->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Please provide at least one field to update.',
            ]);
    }

    /**
     * Test admin can delete a doctor.
     */
    public function test_admin_can_delete_doctor(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();

        $doctor = $this->createDoctor($department);

        $response = $this->deleteJson(
            "/api/v1/doctors/{$doctor->id}"
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Doctor deleted successfully',
            ]);

        $this->assertDatabaseMissing('doctors', [
            'id' => $doctor->id,
        ]);
    }

    /**
     * Test unauthenticated users cannot access doctors.
     */
    public function test_unauthenticated_user_cannot_access_doctors(): void
    {
        $response = $this->getJson('/api/v1/doctors');

        $response->assertUnauthorized();
    }

    /**
     * Test receptionist cannot access admin doctor routes.
     */
    public function test_receptionist_cannot_access_doctor_routes(): void
    {
        $receptionist = User::factory()->create([
            'role' => 'receptionist',
        ]);

        $this->actingAs($receptionist, 'sanctum');

        $response = $this->getJson('/api/v1/doctors');

        $response->assertForbidden()
            ->assertJson([
                'success' => false,
                'message' => 'Unauthorized',
            ]);
    }

    /**
     * Test doctor search and department filtering.
     */
    public function test_admin_can_search_and_filter_doctors(): void
    {
        $this->loginAsAdmin();

        $cardiology = $this->createDepartment();

        $neurology = Department::create([
            'name' => 'Neurology',
            'description' => 'Nervous system department',
            'status' => true,
        ]);

        $this->createDoctor($cardiology);

        Doctor::create([
            'department_id' => $neurology->id,
            'name' => 'Dr. Emily Brown',
            'email' => 'emily@example.com',
            'phone' => '9876543213',
            'specialization' => 'Neurology',
            'experience' => 7,
            'qualification' => 'MBBS, MD',
            'gender' => 'female',
            'status' => true,
        ]);

        $response = $this->getJson(
            '/api/v1/doctors?search=Emily&department_id=' . $neurology->id
        );

        $response->assertOk()
            ->assertJsonFragment([
                'name' => 'Dr. Emily Brown',
                'email' => 'emily@example.com',
            ])
            ->assertJsonMissing([
                'name' => 'Dr. John Smith',
            ]);
    }
}
