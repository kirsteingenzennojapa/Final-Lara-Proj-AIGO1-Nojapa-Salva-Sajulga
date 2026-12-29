<x-app-layout>
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-teal-700 hover:text-teal-900">&larr; Appointments</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-800">Appointment #{{ $appointment->id }}</h1>
            <p class="mt-1 text-sm text-slate-500">Appointment details and recording information.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('appointments.edit', $appointment) }}" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Edit Appointment</a>
        </div>
    </div>

    <div class="grid gap-5 xl:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-base font-semibold text-slate-800">Appointment</h2>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Date</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $appointment->appointment_date->format('F d, Y') }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Time</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $appointment->appointment_time->format('g:i A') }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Status</dt><dd class="mt-1"><x-status-badge :status="$appointment->status" /></dd></div>
                <div class="sm:col-span-2"><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Reason</dt><dd class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ $appointment->reason }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Created</dt><dd class="mt-1 text-sm text-slate-700">{{ $appointment->created_at->format('M d, Y g:i A') }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Last updated</dt><dd class="mt-1 text-sm text-slate-700">{{ $appointment->updated_at->format('M d, Y g:i A') }}</dd></div>
            </dl>
        </section>

        <div class="grid gap-5">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-semibold text-slate-800">Patient</h2>
                <dl class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Name</dt><dd class="mt-1 text-sm font-medium text-slate-800">{{ $appointment->patient->full_name }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Patient ID</dt><dd class="mt-1 text-sm text-slate-700">#{{ $appointment->patient->id }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Contact</dt><dd class="mt-1 text-sm text-slate-700">{{ $appointment->patient->contact_number }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Address</dt><dd class="mt-1 text-sm text-slate-700">{{ $appointment->patient->address }}</dd></div>
                </dl>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-base font-semibold text-slate-800">Doctor</h2>
                <dl class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Name</dt><dd class="mt-1 text-sm font-medium text-slate-800">Dr. {{ $appointment->doctor->full_name }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Specialization</dt><dd class="mt-1 text-sm text-slate-700">{{ $appointment->doctor->specialization }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Contact</dt><dd class="mt-1 text-sm text-slate-700">{{ $appointment->doctor->contact_number }}</dd></div>
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Recorded by</dt><dd class="mt-1 text-sm text-slate-700">{{ $appointment->user->name }}</dd></div>
                </dl>
            </section>
        </div>
    </div>
</x-app-layout>
