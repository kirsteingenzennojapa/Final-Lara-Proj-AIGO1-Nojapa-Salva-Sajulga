<x-app-layout>
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800">Appointment Management</h1>
            <p class="mt-1 text-sm text-slate-500">Schedule and manage clinic appointments.</p>
        </div>
        <a href="{{ route('appointments.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">
            Schedule Appointment
        </a>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <form method="GET" action="{{ route('appointments.index') }}" class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <label for="search" class="block text-sm font-medium text-slate-700">Search appointments</label>
                <input id="search" name="search" type="search" value="{{ request('search') }}"
                       placeholder="Patient, doctor, specialization, or reason"
                       class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                <select id="status" name="status" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Appointment::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="appointment_date" class="block text-sm font-medium text-slate-700">Appointment date</label>
                <input id="appointment_date" name="appointment_date" type="date" value="{{ request('appointment_date') }}"
                       class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
            </div>
            <div class="flex flex-wrap items-center gap-2 sm:col-span-2 lg:col-span-4">
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Apply filters</button>
                <a href="{{ route('appointments.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>

        <div class="-mx-4 overflow-x-auto sm:mx-0">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Patient</th>
                        <th class="px-4 py-3">Doctor</th>
                        <th class="px-4 py-3">Date &amp; time</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Recorded by</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-500">#{{ $appointment->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-slate-800">{{ $appointment->patient->full_name }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">
                                <span class="block">{{ $appointment->doctor->full_name }}</span>
                                <span class="text-xs text-slate-500">{{ $appointment->doctor->specialization }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">
                                {{ $appointment->appointment_date->format('M d, Y') }}
                                <span class="block text-xs text-slate-500">{{ $appointment->appointment_time->format('g:i A') }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5"><x-status-badge :status="$appointment->status" /></td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">{{ $appointment->user->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('appointments.show', $appointment) }}" class="font-medium text-teal-700 hover:text-teal-900">View</a>
                                    <a href="{{ route('appointments.edit', $appointment) }}" class="font-medium text-blue-700 hover:text-blue-900">Edit</a>
                                    @if (auth()->user()->isAdmin())
                                        <button type="button"
                                                data-delete-url="{{ route('appointments.destroy', $appointment) }}"
                                                data-appointment-label="#{{ $appointment->id }} — {{ $appointment->patient->full_name }}"
                                                class="font-medium text-red-700 hover:text-red-900">
                                            Delete
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-sm text-slate-500">
                                No appointments match your filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $appointments->links() }}</div>
    </section>

    @if (auth()->user()->isAdmin())
        <dialog id="appointmentDeleteDialog" class="w-[calc(100%-2rem)] max-w-md rounded-xl p-0 shadow-2xl backdrop:bg-slate-950/50">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-slate-900">Confirm appointment deletion</h2>
                <p class="mt-2 text-sm text-slate-600">Delete <span id="appointmentDeleteLabel" class="font-medium"></span>? This action cannot be undone.</p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" id="cancelAppointmentDelete" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</button>
                    <form id="appointmentDeleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Confirm Delete</button>
                    </form>
                </div>
            </div>
        </dialog>
        <script>
            const appointmentDeleteDialog = document.getElementById('appointmentDeleteDialog');
            const appointmentDeleteForm = document.getElementById('appointmentDeleteForm');
            document.querySelectorAll('[data-delete-url]').forEach((button) => {
                button.addEventListener('click', () => {
                    appointmentDeleteForm.action = button.dataset.deleteUrl;
                    document.getElementById('appointmentDeleteLabel').textContent = button.dataset.appointmentLabel;
                    appointmentDeleteDialog.showModal();
                });
            });
            document.getElementById('cancelAppointmentDelete').addEventListener('click', () => appointmentDeleteDialog.close());
        </script>
    @endif
</x-app-layout>
