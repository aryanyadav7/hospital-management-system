<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Departments
        |--------------------------------------------------------------------------
        */

        $departmentData = [
            ['name' => 'Cardiology', 'description' => 'Heart and cardiovascular care.'],
            ['name' => 'Neurology', 'description' => 'Brain and nervous system care.'],
            ['name' => 'Orthopedics', 'description' => 'Bone, joint and muscle care.'],
            ['name' => 'Pediatrics', 'description' => 'Medical care for children.'],
            ['name' => 'Dermatology', 'description' => 'Skin, hair and nail care.'],
        ];

        $departments = [];

        foreach ($departmentData as $data) {
            $departments[] = Department::firstOrCreate(
                ['name' => $data['name']],
                [
                    'description' => $data['description'],
                    'status' => true,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Doctors
        |--------------------------------------------------------------------------
        */

        $doctorData = [
            [
                'name' => 'Dr. John Smith',
                'email' => 'john.smith@hms.com',
                'phone' => '9876500001',
                'department' => 0,
                'specialization' => 'Cardiology',
                'experience' => 12,
                'qualification' => 'MBBS, MD Cardiology',
                'gender' => 'male',
            ],
            [
                'name' => 'Dr. Sarah Williams',
                'email' => 'sarah.williams@hms.com',
                'phone' => '9876500002',
                'department' => 0,
                'specialization' => 'Interventional Cardiology',
                'experience' => 9,
                'qualification' => 'MBBS, DM Cardiology',
                'gender' => 'female',
            ],
            [
                'name' => 'Dr. Michael Brown',
                'email' => 'michael.brown@hms.com',
                'phone' => '9876500003',
                'department' => 1,
                'specialization' => 'Neurology',
                'experience' => 11,
                'qualification' => 'MBBS, MD Neurology',
                'gender' => 'male',
            ],
            [
                'name' => 'Dr. Emily Davis',
                'email' => 'emily.davis@hms.com',
                'phone' => '9876500004',
                'department' => 1,
                'specialization' => 'Clinical Neurology',
                'experience' => 7,
                'qualification' => 'MBBS, DM Neurology',
                'gender' => 'female',
            ],
            [
                'name' => 'Dr. David Wilson',
                'email' => 'david.wilson@hms.com',
                'phone' => '9876500005',
                'department' => 2,
                'specialization' => 'Orthopedic Surgery',
                'experience' => 14,
                'qualification' => 'MBBS, MS Orthopedics',
                'gender' => 'male',
            ],
            [
                'name' => 'Dr. Olivia Taylor',
                'email' => 'olivia.taylor@hms.com',
                'phone' => '9876500006',
                'department' => 2,
                'specialization' => 'Joint Replacement',
                'experience' => 8,
                'qualification' => 'MBBS, MS Orthopedics',
                'gender' => 'female',
            ],
            [
                'name' => 'Dr. James Anderson',
                'email' => 'james.anderson@hms.com',
                'phone' => '9876500007',
                'department' => 3,
                'specialization' => 'Pediatrics',
                'experience' => 10,
                'qualification' => 'MBBS, MD Pediatrics',
                'gender' => 'male',
            ],
            [
                'name' => 'Dr. Sophia Thomas',
                'email' => 'sophia.thomas@hms.com',
                'phone' => '9876500008',
                'department' => 3,
                'specialization' => 'Child Healthcare',
                'experience' => 6,
                'qualification' => 'MBBS, MD Pediatrics',
                'gender' => 'female',
            ],
            [
                'name' => 'Dr. Daniel White',
                'email' => 'daniel.white@hms.com',
                'phone' => '9876500009',
                'department' => 4,
                'specialization' => 'Dermatology',
                'experience' => 13,
                'qualification' => 'MBBS, MD Dermatology',
                'gender' => 'male',
            ],
            [
                'name' => 'Dr. Ava Martin',
                'email' => 'ava.martin@hms.com',
                'phone' => '9876500010',
                'department' => 4,
                'specialization' => 'Clinical Dermatology',
                'experience' => 5,
                'qualification' => 'MBBS, MD Dermatology',
                'gender' => 'female',
            ],
        ];

        $doctors = [];

        foreach ($doctorData as $data) {
            $departmentIndex = $data['department'];
            unset($data['department']);

            $doctors[] = Doctor::firstOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'department_id' => $departments[$departmentIndex]->id,
                    'date_of_birth' => '1985-05-15',
                    'address' => 'Ludhiana, Punjab',
                    'status' => true,
                ])
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Patients
        |--------------------------------------------------------------------------
        */

        $patientData = [
            ['name' => 'Aarav Sharma', 'gender' => 'male', 'blood_group' => 'A+'],
            ['name' => 'Priya Verma', 'gender' => 'female', 'blood_group' => 'B+'],
            ['name' => 'Rahul Singh', 'gender' => 'male', 'blood_group' => 'O+'],
            ['name' => 'Ananya Gupta', 'gender' => 'female', 'blood_group' => 'AB+'],
            ['name' => 'Rohan Mehta', 'gender' => 'male', 'blood_group' => 'O-'],
            ['name' => 'Isha Kapoor', 'gender' => 'female', 'blood_group' => 'A-'],
            ['name' => 'Vikram Patel', 'gender' => 'male', 'blood_group' => 'B-'],
            ['name' => 'Neha Malhotra', 'gender' => 'female', 'blood_group' => 'O+'],
            ['name' => 'Arjun Khanna', 'gender' => 'male', 'blood_group' => 'AB-'],
            ['name' => 'Meera Joshi', 'gender' => 'female', 'blood_group' => 'A+'],
            ['name' => 'Kabir Bansal', 'gender' => 'male', 'blood_group' => 'B+'],
            ['name' => 'Sanya Arora', 'gender' => 'female', 'blood_group' => 'O+'],
            ['name' => 'Aditya Rao', 'gender' => 'male', 'blood_group' => 'A+'],
            ['name' => 'Kavya Nair', 'gender' => 'female', 'blood_group' => 'AB+'],
            ['name' => 'Ishaan Das', 'gender' => 'male', 'blood_group' => 'B+'],
        ];

        $patients = [];

        foreach ($patientData as $index => $data) {
            $number = $index + 1;

            $patients[] = Patient::firstOrCreate(
                ['patient_id' => 'PAT-' . str_pad($number, 6, '0', STR_PAD_LEFT)],
                [
                    'name' => $data['name'],
                    'email' => 'patient' . $number . '@example.com',
                    'phone' => '987651' . str_pad($number, 4, '0', STR_PAD_LEFT),
                    'date_of_birth' => '199' . ($number % 10) . '-05-15',
                    'gender' => $data['gender'],
                    'blood_group' => $data['blood_group'],
                    'address' => 'Ludhiana, Punjab',
                    'emergency_contact_name' => 'Emergency Contact ' . $number,
                    'emergency_contact_phone' => '987652' . str_pad($number, 4, '0', STR_PAD_LEFT),
                    'status' => true,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Appointments
        |--------------------------------------------------------------------------
        |
        | Each entry contains:
        | patient index, doctor index, days from today, time, status.
        |
        */

        $appointmentData = [
            [0, 0, -10, '09:00:00', 'completed'],
            [1, 1, -9, '10:00:00', 'completed'],
            [2, 2, -8, '11:00:00', 'completed'],
            [3, 3, -7, '09:30:00', 'completed'],
            [4, 4, -6, '10:30:00', 'completed'],
            [5, 5, -5, '11:30:00', 'completed'],
            [6, 6, -4, '09:00:00', 'no_show'],
            [7, 7, -3, '10:00:00', 'cancelled'],
            [8, 8, -2, '11:00:00', 'completed'],
            [9, 9, -1, '09:30:00', 'completed'],
            [10, 0, 1, '10:00:00', 'scheduled'],
            [11, 1, 2, '11:00:00', 'confirmed'],
            [12, 2, 3, '09:00:00', 'scheduled'],
            [13, 3, 4, '10:30:00', 'confirmed'],
            [14, 4, 5, '11:30:00', 'scheduled'],
            [0, 5, 6, '09:00:00', 'scheduled'],
            [1, 6, 7, '10:00:00', 'confirmed'],
            [2, 7, 8, '11:00:00', 'scheduled'],
            [3, 8, 9, '09:30:00', 'scheduled'],
            [4, 9, 10, '10:30:00', 'confirmed'],
        ];

        foreach ($appointmentData as $index => $data) {
            [$patientIndex, $doctorIndex, $days, $time, $status] = $data;

            $doctor = $doctors[$doctorIndex];

            $date = Carbon::today()
                ->addDays($days)
                ->toDateString();

            Appointment::firstOrCreate(
                [
                    'doctor_id' => $doctor->id,
                    'appointment_date' => $date,
                    'appointment_time' => $time,
                ],
                [
                    'patient_id' => $patients[$patientIndex]->id,
                    'department_id' => $doctor->department_id,
                    'reason' => 'General consultation',
                    'notes' => 'Sample appointment created through database seeder.',
                    'status' => $status,
                ]
            );
        }

        $this->command->info('Sample HMS data seeded successfully.');
        $this->command->info('Departments: ' . count($departments));
        $this->command->info('Doctors: ' . count($doctors));
        $this->command->info('Patients: ' . count($patients));
        $this->command->info('Appointments: ' . count($appointmentData));
    }
}
