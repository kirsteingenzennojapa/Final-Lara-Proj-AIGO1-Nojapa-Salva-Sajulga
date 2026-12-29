<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(Appointment::STATUSES)],
            'appointment_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $appointments = Appointment::query()
            ->with(['patient', 'doctor', 'user'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $terms = preg_split('/\s+/', trim($search), -1, PREG_SPLIT_NO_EMPTY);

                $query->where(function ($query) use ($search, $terms) {
                    $query->whereHas('patient', function ($patientQuery) use ($terms) {
                        foreach ($terms as $term) {
                            $patientQuery->where(function ($nameQuery) use ($term) {
                                $nameQuery->where('first_name', 'like', "%{$term}%")
                                    ->orWhere('last_name', 'like', "%{$term}%");
                            });
                        }
                    })->orWhereHas('doctor', function ($doctorQuery) use ($search, $terms) {
                        $doctorQuery->where('specialization', 'like', "%{$search}%")
                            ->orWhere(function ($nameQuery) use ($terms) {
                                foreach ($terms as $term) {
                                    $nameQuery->where(function ($partQuery) use ($term) {
                                        $partQuery->where('first_name', 'like', "%{$term}%")
                                            ->orWhere('last_name', 'like', "%{$term}%");
                                    });
                                }
                            });
                    })->orWhere('reason', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['appointment_date'] ?? null, fn ($query, $date) => $query->whereDate('appointment_date', $date))
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::query()->orderBy('first_name')->orderBy('last_name')->get();
        $doctors = Doctor::query()->where('status', 'active')
            ->orderBy('first_name')->orderBy('last_name')->get();

        return view('appointments.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => [
                'required',
                'integer',
                Rule::exists('doctors', 'id')->where('status', 'active'),
            ],
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:2000'],
        ]);

        $this->ensureFutureAppointment($validated);

        DB::transaction(function () use ($validated, $request) {
            $doctor = Doctor::query()->lockForUpdate()->findOrFail($validated['doctor_id']);

            if ($doctor->status !== 'active') {
                throw ValidationException::withMessages([
                    'doctor_id' => 'Select an active doctor for a new appointment.',
                ]);
            }

            $this->ensureSlotAvailable($validated);

            Appointment::create([
                ...$validated,
                'user_id' => $request->user()->id,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment scheduled successfully.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor', 'user']);

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor', 'user']);
        $patients = Patient::query()->orderBy('first_name')->orderBy('last_name')->get();
        $doctors = Doctor::query()
            ->where('status', 'active')
            ->orWhere('id', $appointment->doctor_id)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();
        $availableStatuses = array_merge(
            [$appointment->status],
            Appointment::STATUS_TRANSITIONS[$appointment->status] ?? []
        );

        return view('appointments.edit', compact('appointment', 'patients', 'doctors', 'availableStatuses'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:2000'],
            'status' => ['required', Rule::in(Appointment::STATUSES)],
        ]);

        DB::transaction(function () use ($validated, $appointment) {
            $lockedAppointment = Appointment::query()->lockForUpdate()->findOrFail($appointment->id);
            $slotChanged = $this->slotChanged($lockedAppointment, $validated);
            $allowedTransitions = Appointment::STATUS_TRANSITIONS[$lockedAppointment->status] ?? [];

            if (
                $validated['status'] !== $lockedAppointment->status
                && ! in_array($validated['status'], $allowedTransitions, true)
            ) {
                throw ValidationException::withMessages([
                    'status' => 'That appointment status change is not allowed.',
                ]);
            }

            if ($slotChanged && in_array($lockedAppointment->status, ['completed', 'cancelled'], true)) {
                throw ValidationException::withMessages([
                    'appointment_date' => 'Completed or cancelled appointments cannot be rescheduled.',
                ]);
            }

            if ($slotChanged) {
                $this->ensureFutureAppointment($validated);

                $doctor = Doctor::query()->lockForUpdate()->findOrFail($validated['doctor_id']);
                if ($doctor->status !== 'active') {
                    throw ValidationException::withMessages([
                        'doctor_id' => 'Select an active doctor when scheduling or rescheduling.',
                    ]);
                }

                $this->ensureSlotAvailable($validated, $lockedAppointment->id);
            }

            $lockedAppointment->update([
                'patient_id' => $validated['patient_id'],
                'doctor_id' => $validated['doctor_id'],
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'reason' => $validated['reason'],
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('appointments.show', $appointment)
            ->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        abort_unless(request()->user()->isAdmin(), 403);

        $appointment->delete();

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }

    private function slotChanged(Appointment $appointment, array $validated): bool
    {
        return (int) $validated['doctor_id'] !== $appointment->doctor_id
            || $validated['appointment_date'] !== $appointment->appointment_date->format('Y-m-d')
            || $validated['appointment_time'] !== $appointment->appointment_time->format('H:i');
    }

    private function ensureFutureAppointment(array $validated): void
    {
        $appointmentAt = Carbon::createFromFormat(
            '!Y-m-d H:i',
            "{$validated['appointment_date']} {$validated['appointment_time']}",
            config('app.timezone')
        );

        if ($appointmentAt->lessThanOrEqualTo(now(config('app.timezone')))) {
            throw ValidationException::withMessages([
                'appointment_date' => 'Choose an appointment date and time in the future.',
            ]);
        }
    }

    private function ensureSlotAvailable(array $validated, ?int $ignoreAppointmentId = null): void
    {
        $query = Appointment::query()
            ->where('doctor_id', $validated['doctor_id'])
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->whereTime('appointment_time', "{$validated['appointment_time']}:00")
            ->where('status', '!=', 'cancelled')
            ->when($ignoreAppointmentId, fn ($query) => $query->whereKeyNot($ignoreAppointmentId));

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'appointment_time' => 'This doctor already has an appointment at the selected time.',
            ]);
        }
    }
}
