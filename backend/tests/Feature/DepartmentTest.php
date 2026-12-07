<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentTest extends TestCase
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
     * Test admin can list departments.
     */
    public function test_admin_can_list_departments(): void
    {
        $this->loginAsAdmin();

        Department::create([
            'name' => 'Cardiology',
            'description' => 'Heart department',
        ]);

        Department::create([
            'name' => 'Neurology',
            'description' => 'Nervous system department',
        ]);

        $response = $this->getJson('/api/v1/departments');

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'name' => 'Cardiology',
            ])
            ->assertJsonFragment([
                'name' => 'Neurology',
            ]);
    }

    /**
     * Test admin can create a department.
     */
    public function test_admin_can_create_department(): void
    {
        $this->loginAsAdmin();

        $response = $this->postJson('/api/v1/departments', [
            'name' => 'Cardiology',
            'description' => 'Heart department',
            'status' => true,
        ]);

        $response->assertCreated()
            ->assertJson([
                'success' => true,
                'message' => 'Department created successfully',
            ])
            ->assertJsonFragment([
                'name' => 'Cardiology',
                'description' => 'Heart department',
            ]);

        $this->assertDatabaseHas('departments', [
            'name' => 'Cardiology',
            'description' => 'Heart department',
            'status' => true,
        ]);
    }

    /**
     * Test department creation validation.
     */
    public function test_department_creation_requires_name(): void
    {
        $this->loginAsAdmin();

        $response = $this->postJson('/api/v1/departments', [
            'name' => '',
            'description' => 'Test description',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    /**
     * Test admin can view a department.
     */
    public function test_admin_can_view_department(): void
    {
        $this->loginAsAdmin();

        $department = Department::create([
            'name' => 'Dermatology',
            'description' => 'Skin department',
        ]);

        $response = $this->getJson(
            "/api/v1/departments/{$department->id}"
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $department->id,
                    'name' => 'Dermatology',
                ],
            ]);
    }

    /**
     * Test admin can update a department using PUT.
     */
    public function test_admin_can_update_department_using_put(): void
    {
        $this->loginAsAdmin();

        $department = Department::create([
            'name' => 'Old Department',
            'description' => 'Old description',
            'status' => true,
        ]);

        $response = $this->putJson(
            "/api/v1/departments/{$department->id}",
            [
                'name' => 'Updated Department',
                'description' => 'Updated description',
                'status' => false,
            ]
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Department updated successfully',
            ]);

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'Updated Department',
            'description' => 'Updated description',
            'status' => false,
        ]);
    }

    /**
     * Test admin can partially update a department using PATCH.
     */
    public function test_admin_can_partially_update_department_using_patch(): void
    {
        $this->loginAsAdmin();

        $department = Department::create([
            'name' => 'Old Department',
            'description' => 'Original description',
            'status' => true,
        ]);

        $response = $this->patchJson(
            "/api/v1/departments/{$department->id}",
            [
                'name' => 'New Department',
            ]
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Department updated successfully',
            ]);

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'New Department',
            'description' => 'Original description',
            'status' => true,
        ]);
    }

    /**
     * Test empty PATCH requests are rejected.
     */
    public function test_empty_patch_request_is_rejected(): void
    {
        $this->loginAsAdmin();

        $department = Department::create([
            'name' => 'Cardiology',
        ]);

        $response = $this->patchJson(
            "/api/v1/departments/{$department->id}",
            []
        );

        $response->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Please provide at least one field to update.',
            ]);
    }

    /**
     * Test admin can delete a department.
     */
    public function test_admin_can_delete_department(): void
    {
        $this->loginAsAdmin();

        $department = Department::create([
            'name' => 'Temporary Department',
        ]);

        $response = $this->deleteJson(
            "/api/v1/departments/{$department->id}"
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Department deleted successfully',
            ]);

        $this->assertDatabaseMissing('departments', [
            'id' => $department->id,
        ]);
    }

    /**
     * Test unauthenticated users cannot access departments.
     */
    public function test_unauthenticated_user_cannot_access_departments(): void
    {
        $response = $this->getJson('/api/v1/departments');

        $response->assertUnauthorized();
    }

    /**
     * Test receptionist cannot access admin department routes.
     */
    public function test_receptionist_cannot_access_department_routes(): void
    {
        $receptionist = User::factory()->create([
            'role' => 'receptionist',
        ]);

        $this->actingAs($receptionist, 'sanctum');

        $response = $this->getJson('/api/v1/departments');

        $response->assertForbidden()
            ->assertJson([
                'success' => false,
                'message' => 'Unauthorized',
            ]);
    }
}
