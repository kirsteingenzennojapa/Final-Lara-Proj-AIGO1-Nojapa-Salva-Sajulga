<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    /**
     * Display all patients with search and pagination.
     */
    public function index()
    {
        $patients = Patient::query()
            ->withCount('appointments')
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('contact_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', compact('patients'));
    }

    /**
     * Show the patient registration form.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Save a new patient.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'sex' => ['required', 'string', Rule::in(['Male', 'Female', 'Other'])],
            'contact_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
        ]);

        Patient::create($validated);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient registered successfully.');
    }

    /**
     * Display patient information.
     */
    public function show(Patient $patient)
    {
        $patient->load('appointments.doctor');

        return view('patients.show', compact('patient'));
    }

    /**
     * Show the patient editing form.
     */
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    /**
     * Update patient information.
     */
    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'sex' => ['required', 'string', Rule::in(['Male', 'Female', 'Other'])],
            'contact_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
        ]);

        $patient->update($validated);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient information updated successfully.');
    }

    /**
     * Delete a patient. Admin access only.
     */
    public function destroy(Patient $patient)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        if ($patient->appointments()->exists()) {
            return back()->withErrors([
                'delete' => 'This patient cannot be deleted because appointment records reference this patient.',
            ]);
        }

        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient deleted successfully.');
    }
}
