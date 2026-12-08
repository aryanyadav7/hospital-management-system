<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'gender' => ['sometimes', 'in:male,female,other'],
            'blood_group' => [
                'sometimes',
                'nullable',
                'in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            ],
            'status' => ['sometimes', 'boolean'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Patient::query();

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('patient_id', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (isset($validated['gender'])) {
            $query->where('gender', $validated['gender']);
        }

        if (isset($validated['blood_group'])) {
            $query->where('blood_group', $validated['blood_group']);
        }

        if (isset($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $perPage = $validated['per_page'] ?? 5;

        $patients = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $patients,
        ]);
    }


    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:patients,email'],
            'phone' => ['required', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['required', 'in:male,female,other'],
            'blood_group' => [
                'nullable',
                'in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            ],
            'address' => ['nullable', 'string'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
            'status' => ['sometimes', 'boolean'],
        ]);

        // Never accept a patient ID supplied by the client.
        unset($validated['patient_id']);

        $patient = Patient::create([
            ...$validated,
            'patient_id' => null,
            'status' => $validated['status'] ?? true,
        ]);

        // Generate a readable ID from the database primary key.
        $patient->patient_id = 'PAT-' . str_pad(
            (string) $patient->id,
            6,
            '0',
            STR_PAD_LEFT
        );

        $patient->save();

        return response()->json([
            'success' => true,
            'message' => 'Patient registered successfully',
            'data' => $patient,
        ], 201);
    }

    public function show(Patient $patient): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $patient,
        ]);
    }

    public function update(Request $request, Patient $patient): JsonResponse
    {
        $isPatch = $request->isMethod('patch');

        $required = $isPatch ? 'sometimes' : 'required';

        $validated = $request->validate([
            'name' => [$required, 'string', 'max:255'],
            'email' => [
                $isPatch ? 'sometimes' : 'required',
                'nullable',
                'email',
                'max:255',
                Rule::unique('patients', 'email')->ignore($patient->id),
            ],
            'phone' => [$required, 'string', 'max:20'],
            'date_of_birth' => [
                'sometimes',
                'nullable',
                'date',
                'before:today',
            ],
            'gender' => [$required, 'in:male,female,other'],
            'blood_group' => [
                'sometimes',
                'nullable',
                'in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            ],
            'address' => ['sometimes', 'nullable', 'string'],
            'emergency_contact_name' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],
            'emergency_contact_phone' => [
                'sometimes',
                'nullable',
                'string',
                'max:20',
            ],
            'status' => ['sometimes', 'boolean'],
        ]);

        if (empty($validated)) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide at least one field to update.',
            ], 422);
        }

        // Keep patient_id immutable during updates.
        unset($validated['patient_id']);

        $patient->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Patient updated successfully',
            'data' => $patient->fresh(),
        ]);
    }

    public function destroy(Patient $patient): JsonResponse
    {
        $patient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Patient deleted successfully',
        ]);
    }
}
