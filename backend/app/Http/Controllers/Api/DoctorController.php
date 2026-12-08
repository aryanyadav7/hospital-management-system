<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'department_id' => ['sometimes', 'integer', 'exists:departments,id'],
            'status' => ['sometimes', 'boolean'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Doctor::with('department');

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('specialization', 'like', "%{$search}%")
                    ->orWhere('qualification', 'like', "%{$search}%");
            });
        }

        if (isset($validated['department_id'])) {
            $query->where('department_id', $validated['department_id']);
        }

        if (isset($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $perPage = $validated['per_page'] ?? 5;

        $doctors = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $doctors,
        ]);
    }


    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:doctors,email'],
            'phone' => ['required', 'string', 'max:20'],
            'specialization' => ['required', 'string', 'max:255'],
            'experience' => ['required', 'integer', 'min:0'],
            'qualification' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'status' => ['sometimes', 'boolean'],
        ]);

        $doctor = Doctor::create([
            'department_id' => $validated['department_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'specialization' => $validated['specialization'],
            'experience' => $validated['experience'],
            'qualification' => $validated['qualification'],
            'gender' => $validated['gender'],
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'] ?? true,
        ]);

        $doctor->load('department');

        return response()->json([
            'success' => true,
            'message' => 'Doctor created successfully',
            'data' => $doctor,
        ], 201);
    }

    public function show(Doctor $doctor): JsonResponse
    {
        $doctor->load('department');

        return response()->json([
            'success' => true,
            'data' => $doctor,
        ]);
    }

    public function update(Request $request, Doctor $doctor): JsonResponse
    {
        $isPatch = $request->isMethod('patch');

        $required = $isPatch ? 'sometimes' : 'required';

        $validated = $request->validate([
            'department_id' => [$required, 'exists:departments,id'],
            'name' => [$required, 'string', 'max:255'],
            'email' => [
                $required,
                'email',
                'unique:doctors,email,' . $doctor->id,
            ],
            'phone' => [$required, 'string', 'max:20'],
            'specialization' => [$required, 'string', 'max:255'],
            'experience' => [$required, 'integer', 'min:0'],
            'qualification' => [$required, 'string', 'max:255'],
            'gender' => [$required, 'string', 'in:male,female,other'],
            'date_of_birth' => ['sometimes', 'nullable', 'date'],
            'address' => ['sometimes', 'nullable', 'string'],
            'status' => ['sometimes', 'boolean'],
        ]);

        if (empty($validated)) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide at least one field to update.',
            ], 422);
        }

        if (isset($validated['department_id'])) {
            $departmentId = $validated['department_id'];
        } else {
            $departmentId = $doctor->department_id;
        }

        if ((int) $departmentId !== (int) $doctor->department_id) {
            // The doctor can be reassigned to another existing department.
            // The exists rule above validates the supplied department.
        }

        if ($isPatch) {
            $doctor->fill($validated);
        } else {
            $doctor->fill([
                'department_id' => $validated['department_id'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'specialization' => $validated['specialization'],
                'experience' => $validated['experience'],
                'qualification' => $validated['qualification'],
                'gender' => $validated['gender'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'address' => $validated['address'] ?? null,
                'status' => $validated['status'] ?? $doctor->status,
            ]);
        }

        $doctor->save();
        $doctor->load('department');

        return response()->json([
            'success' => true,
            'message' => 'Doctor updated successfully',
            'data' => $doctor,
        ]);
    }

    public function destroy(Doctor $doctor): JsonResponse
    {
        $doctor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Doctor deleted successfully',
        ]);
    }
}
