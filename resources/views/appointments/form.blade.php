<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="patient_id" class="block text-sm font-medium text-slate-700">Patient</label>
        <select id="patient_id" name="patient_id" required
                class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
            <option value="">Select a patient</option>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}" @selected((string) old('patient_id', $appointment?->patient_id) === (string) $patient->id)>
                    {{ $patient->full_name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('patient_id')" class="mt-2" />
    </div>

    <div>
        <label for="doctor_id" class="block text-sm font-medium text-slate-700">Doctor</label>
        <select id="doctor_id" name="doctor_id" required
                class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
            <option value="">Select a doctor</option>
            @foreach ($doctors as $doctor)
                <option value="{{ $doctor->id }}" @selected((string) old('doctor_id', $appointment?->doctor_id) === (string) $doctor->id)>
                    Dr. {{ $doctor->full_name }} — {{ $doctor->specialization }}{{ $doctor->status === 'inactive' ? ' (inactive; existing appointment)' : '' }}
                </option>
            @endforeach
        </select>
        @if ($doctors->where('status', 'active')->isEmpty())
            <p class="mt-2 text-sm text-amber-700">There are no active doctors available. Add or activate a doctor before scheduling.</p>
        @endif
        <x-input-error :messages="$errors->get('doctor_id')" class="mt-2" />
    </div>

    <div>
        <label for="appointment_date" class="block text-sm font-medium text-slate-700">Appointment date</label>
        <input id="appointment_date" name="appointment_date" type="date" required
               @unless ($appointment) min="{{ now(config('app.timezone'))->format('Y-m-d') }}" @endunless
               value="{{ old('appointment_date', $appointment?->appointment_date?->format('Y-m-d')) }}"
               class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
        <x-input-error :messages="$errors->get('appointment_date')" class="mt-2" />
    </div>

    <div>
        <label for="appointment_time" class="block text-sm font-medium text-slate-700">Appointment time</label>
        <input id="appointment_time" name="appointment_time" type="time" required
               value="{{ old('appointment_time', $appointment?->appointment_time?->format('H:i')) }}"
               class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
        <p id="appointmentTimeFeedback" class="mt-2 text-xs text-slate-500" aria-live="polite">Appointment times use the clinic's Asia/Manila timezone.</p>
        <x-input-error :messages="$errors->get('appointment_time')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <label for="reason" class="block text-sm font-medium text-slate-700">Reason for appointment</label>
        <textarea id="reason" name="reason" rows="4" maxlength="2000" required
                  class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600"
                  placeholder="Briefly describe the reason for this appointment">{{ old('reason', $appointment?->reason) }}</textarea>
        <x-input-error :messages="$errors->get('reason')" class="mt-2" />
    </div>

    @if ($appointment)
        <div class="sm:col-span-2">
            <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
            <select id="status" name="status" required
                    class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                @foreach ($availableStatuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $appointment->status) === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>
    @else
        <div class="sm:col-span-2">
            <p class="rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800">New appointments are created with <strong>Pending</strong> status.</p>
        </div>
    @endif
</div>

<div class="mt-7 flex flex-wrap items-center gap-3">
    <button type="submit" class="rounded-lg bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">
        {{ $appointment ? 'Save Changes' : 'Save Appointment' }}
    </button>
    <a href="{{ $appointment ? route('appointments.show', $appointment) : route('appointments.index') }}"
       class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
        Cancel
    </a>
</div>

<script>
    (() => {
        const dateInput = document.getElementById('appointment_date');
        const timeInput = document.getElementById('appointment_time');
        const feedback = document.getElementById('appointmentTimeFeedback');
        const isEditing = @json((bool) $appointment);
        const originalDate = @json($appointment?->appointment_date?->format('Y-m-d'));
        const originalTime = @json($appointment?->appointment_time?->format('H:i'));

        const clinicNow = () => {
            const parts = new Intl.DateTimeFormat('en-CA', {
                timeZone: 'Asia/Manila',
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                hourCycle: 'h23'
            }).formatToParts(new Date()).reduce((result, part) => {
                result[part.type] = part.value;
                return result;
            }, {});

            return {
                date: `${parts.year}-${parts.month}-${parts.day}`,
                time: `${parts.hour}:${parts.minute}`
            };
        };

        const updateAppointmentTimeFeedback = () => {
            const current = clinicNow();
            const sameDay = dateInput.value === current.date;
            timeInput.min = !isEditing && sameDay ? current.time : '';
            const isPast = dateInput.value && timeInput.value
                && `${dateInput.value}T${timeInput.value}` <= `${current.date}T${current.time}`;
            const unchangedHistoricalSlot = isEditing
                && dateInput.value === originalDate
                && timeInput.value === originalTime;

            feedback.textContent = isPast
                ? unchangedHistoricalSlot
                    ? 'This appointment is in the past. You can update its status without changing the scheduled time.'
                    : 'This date and time has passed. Select a future appointment time.'
                : 'Appointment times use the Asia/Manila timezone.';
            feedback.classList.toggle('text-red-700', Boolean(isPast));
            feedback.classList.toggle('text-slate-500', !isPast);
        };

        dateInput.addEventListener('input', updateAppointmentTimeFeedback);
        timeInput.addEventListener('input', updateAppointmentTimeFeedback);
        updateAppointmentTimeFeedback();
    })();
</script>
