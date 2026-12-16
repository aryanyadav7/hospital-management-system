<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
// use Illuminate\Support\Facades\DB;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    private function loginAsAdmin(): User
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin, 'sanctum');

        return $admin;
    }

    private function createDepartment(): Department
    {
        return Department::create([
            'name' => 'Cardiology',
            'description' => 'Heart department',
            'status' => true,
        ]);
    }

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

    private function createPatient(): Patient
    {
        return Patient::create([
            'patient_id' => 'PAT-000001',
            'name' => 'John Smith',
            'email' => 'patient@example.com',
            'phone' => '9876543210',
            'date_of_birth' => '1990-05-15',
            'gender' => 'male',
            'blood_group' => 'O+',
            'address' => 'New Delhi',
            'emergency_contact_name' => 'Jane Smith',
            'emergency_contact_phone' => '9876543211',
            'status' => true,
        ]);
    }

    private function createAppointment(
        Patient $patient,
        Doctor $doctor,
        Department $department,
        array $attributes = []
    ): Appointment {
        return Appointment::create(array_merge([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'department_id' => $department->id,
            'appointment_date' => today()->addDay()->toDateString(),
            'appointment_time' => '09:00',
            'reason' => 'Regular checkup',
            'notes' => 'Test appointment',
            'status' => 'scheduled',
        ], $attributes));
    }

    private function appointmentPayload(
        Patient $patient,
        Doctor $doctor,
        Department $department,
        array $attributes = []
    ): array {
        return array_merge([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'department_id' => $department->id,
            'appointment_date' => today()->addDay()->toDateString(),
            'appointment_time' => '09:00',
            'reason' => 'Regular checkup',
            'notes' => 'Test appointment',
            'status' => 'scheduled',
        ], $attributes);
    }

    public function test_admin_can_list_appointments(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $this->createAppointment($patient, $doctor, $department);

        $response = $this->getJson('/api/v1/appointments');

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'reason' => 'Regular checkup',
            ]);
    }

    public function test_admin_can_create_appointment_with_generated_number(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $response = $this->postJson(
            '/api/v1/appointments',
            $this->appointmentPayload($patient, $doctor, $department)
        );

        $response->assertCreated()
            ->assertJson([
                'success' => true,
                'message' => 'Appointment created successfully.',
            ])
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'appointment_number',
                    'patient_id',
                    'doctor_id',
                    'department_id',
                    'appointment_date',
                    'appointment_time',
                    'status',
                ],
            ]);

        $appointment = Appointment::firstOrFail();

        $this->assertSame(
            'APT-' . str_pad(
                (string) $appointment->id,
                6,
                '0',
                STR_PAD_LEFT
            ),
            $appointment->appointment_number
        );

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'department_id' => $department->id,
            'status' => 'scheduled',
        ]);
    }

    public function test_appointment_number_is_generated_instead_of_using_client_input(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $payload = $this->appointmentPayload(
            $patient,
            $doctor,
            $department,
            ['appointment_number' => 'CUSTOM-12345']
        );

        $response = $this->postJson('/api/v1/appointments', $payload);

        $response->assertCreated();

        $appointment = Appointment::firstOrFail();

        $this->assertNotSame(
            'CUSTOM-12345',
            $appointment->appointment_number
        );

        $this->assertSame(
            'APT-' . str_pad(
                (string) $appointment->id,
                6,
                '0',
                STR_PAD_LEFT
            ),
            $appointment->appointment_number
        );
    }

    public function test_appointment_creation_requires_valid_information(): void
    {
        $this->loginAsAdmin();

        $response = $this->postJson('/api/v1/appointments', [
            'patient_id' => 9999,
            'doctor_id' => 9999,
            'department_id' => 9999,
            'appointment_date' => 'invalid-date',
            'appointment_time' => 'invalid-time',
            'reason' => str_repeat('a', 2001),
            'status' => 'invalid-status',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'patient_id',
                'doctor_id',
                'department_id',
                'appointment_date',
                'appointment_time',
                'reason',
                'status',
            ]);
    }

    public function test_appointment_cannot_use_a_department_that_does_not_belong_to_the_doctor(): void
    {
        $this->loginAsAdmin();

        $doctorDepartment = $this->createDepartment();

        $otherDepartment = Department::create([
            'name' => 'Neurology',
            'description' => 'Nervous system department',
            'status' => true,
        ]);

        $doctor = $this->createDoctor($doctorDepartment);
        $patient = $this->createPatient();

        $response = $this->postJson(
            '/api/v1/appointments',
            $this->appointmentPayload(
                $patient,
                $doctor,
                $otherDepartment
            )
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'department_id',
            ]);
    }

    public function test_admin_can_view_appointment_with_related_details(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $appointment = $this->createAppointment(
            $patient,
            $doctor,
            $department
        );

        $response = $this->getJson(
            "/api/v1/appointments/{$appointment->id}"
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $appointment->id,
                    'appointment_number' => $appointment->appointment_number,
                    'patient' => [
                        'id' => $patient->id,
                        'name' => 'John Smith',
                    ],
                    'doctor' => [
                        'id' => $doctor->id,
                        'name' => 'Dr. John Smith',
                    ],
                    'department' => [
                        'id' => $department->id,
                        'name' => 'Cardiology',
                    ],
                ],
            ]);
    }

    public function test_admin_can_update_appointment_using_put(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $appointment = $this->createAppointment(
            $patient,
            $doctor,
            $department
        );

        $response = $this->putJson(
            "/api/v1/appointments/{$appointment->id}",
            $this->appointmentPayload(
                $patient,
                $doctor,
                $department,
                [
                    'appointment_date' => today()->addDays(2)->toDateString(),
                    'appointment_time' => '10:00',
                    'reason' => 'Updated consultation',
                    'status' => 'confirmed',
                ]
            )
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Appointment updated successfully.',
            ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'appointment_time' => '10:00',
            'reason' => 'Updated consultation',
            'status' => 'confirmed',
        ]);
    }

    public function test_admin_can_partially_update_appointment_using_patch(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $appointment = $this->createAppointment(
            $patient,
            $doctor,
            $department
        );

        $response = $this->patchJson(
            "/api/v1/appointments/{$appointment->id}",
            [
                'reason' => 'Updated appointment reason',
                'notes' => 'Updated notes',
            ]
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Appointment updated successfully.',
            ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'reason' => 'Updated appointment reason',
            'notes' => 'Updated notes',
            'status' => 'scheduled',
        ]);
    }

    
    public function test_empty_patch_request_is_rejected(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $appointment = $this->createAppointment(
            $patient,
            $doctor,
            $department
        );

        $response = $this->patchJson(
            "/api/v1/appointments/{$appointment->id}",
            []
        );

        $response->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'The given data was invalid.',
            ])
            ->assertJsonValidationErrors([
                'request',
            ]);
    }


    public function test_doctor_cannot_have_two_active_appointments_at_the_same_time(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $this->createAppointment($patient, $doctor, $department);

        $secondPatient = Patient::create([
            'patient_id' => 'PAT-000002',
            'name' => 'Emily Brown',
            'email' => 'emily@example.com',
            'phone' => '9876543212',
            'date_of_birth' => '1995-06-10',
            'gender' => 'female',
            'blood_group' => 'A+',
            'address' => 'Mumbai',
            'status' => true,
        ]);

        $response = $this->postJson(
            '/api/v1/appointments',
            $this->appointmentPayload(
                $secondPatient,
                $doctor,
                $department
            )
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'appointment_time',
            ]);

        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_cancelled_appointment_releases_doctor_time_slot(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $this->createAppointment(
            $patient,
            $doctor,
            $department,
            ['status' => 'cancelled']
        );

        $response = $this->postJson(
            '/api/v1/appointments',
            $this->appointmentPayload($patient, $doctor, $department)
        );

        $response->assertCreated();

        $this->assertDatabaseCount('appointments', 2);
    }

    public function test_appointment_can_be_updated_without_conflicting_with_its_own_slot(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $appointment = $this->createAppointment(
            $patient,
            $doctor,
            $department
        );

        $response = $this->patchJson(
            "/api/v1/appointments/{$appointment->id}",
            ['reason' => 'Updated reason']
        );

        $response->assertOk();

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'reason' => 'Updated reason',
        ]);
    }

    public function test_appointment_cannot_be_updated_to_an_occupied_slot(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $firstAppointment = $this->createAppointment(
            $patient,
            $doctor,
            $department
        );

        $secondAppointment = $this->createAppointment(
            $patient,
            $doctor,
            $department,
            [
                'appointment_date' => today()->addDays(2)->toDateString(),
                'appointment_time' => '10:00',
            ]
        );

        $response = $this->patchJson(
            "/api/v1/appointments/{$secondAppointment->id}",
            [
                'appointment_date' => $firstAppointment->appointment_date->toDateString(),
                'appointment_time' => '09:00',
            ]
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'appointment_time',
            ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $secondAppointment->id,
            'appointment_time' => '10:00',
        ]);
    }

    public function test_admin_can_cancel_appointment_without_deleting_record(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $appointment = $this->createAppointment(
            $patient,
            $doctor,
            $department
        );

        $response = $this->deleteJson(
            "/api/v1/appointments/{$appointment->id}"
        );

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Appointment cancelled successfully.',
            ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_unauthenticated_user_cannot_access_appointments(): void
    {
        $response = $this->getJson('/api/v1/appointments');

        $response->assertUnauthorized();
    }

    public function test_receptionist_cannot_access_admin_appointment_routes(): void
    {
        $receptionist = User::factory()->create([
            'role' => 'receptionist',
        ]);

        $this->actingAs($receptionist, 'sanctum');

        $response = $this->getJson('/api/v1/appointments');

        $response->assertForbidden()
            ->assertJson([
                'success' => false,
                'message' => 'Unauthorized',
            ]);
    }

    public function test_admin_can_search_and_filter_appointments(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $this->createAppointment(
            $patient,
            $doctor,
            $department
        );

        $this->createAppointment(
            $patient,
            $doctor,
            $department,
            [
                'appointment_date' => today()->addDays(2)->toDateString(),
                'appointment_time' => '10:00',
                'reason' => 'Follow-up consultation',
                'status' => 'confirmed',
            ]
        );

        // dump([
        //     'raw_database_dates' => DB::table('appointments')
        //         ->select('id', 'appointment_date', 'reason', 'status')
        //         ->get()
        //         ->toArray(),

        //     'direct_date_query' => DB::table('appointments')
        //         ->where('appointment_date', today()->addDays(2)->toDateString())
        //         ->get()
        //         ->toArray(),

        //     'eloquent_date_query' => Appointment::where(
        //         'appointment_date',
        //         today()->addDays(2)->toDateString()
        //     )->count(),
        // ]);

        $response = $this->getJson(
            '/api/v1/appointments?' . http_build_query([
                'search' => 'Follow-up',
                'status' => 'confirmed',
                'doctor_id' => $doctor->id,
                'department_id' => $department->id,
                'patient_id' => $patient->id,
                'date' => today()->addDays(2)->toDateString(),
            ])
        );

        $response->assertOk()
            ->assertJsonFragment([
                'reason' => 'Follow-up consultation',
                'status' => 'confirmed',
            ])
            ->assertJsonMissing([
                'reason' => 'Regular checkup',
            ]);
    }

    public function test_admin_can_view_todays_appointments(): void
    {
        $this->loginAsAdmin();

        $department = $this->createDepartment();
        $doctor = $this->createDoctor($department);
        $patient = $this->createPatient();

        $this->createAppointment(
            $patient,
            $doctor,
            $department,
            [
                'appointment_date' => today()->toDateString(),
            ]
        );

        // dump([
        //     'today_string' => today()->toDateString(),

        //     'raw_database_dates' => DB::table('appointments')
        //         ->select('id', 'appointment_date', 'reason')
        //         ->get()
        //         ->toArray(),

        //     'direct_today_query' => DB::table('appointments')
        //         ->where('appointment_date', today()->toDateString())
        //         ->get()
        //         ->toArray(),

        //     'eloquent_today_query' => Appointment::where(
        //         'appointment_date',
        //         today()->toDateString()
        //     )->count(),
        // ]);

        $response = $this->getJson('/api/v1/appointments/today');

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'reason' => 'Regular checkup',
            ]);
    }
}
