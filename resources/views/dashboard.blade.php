<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-slate-800">Dashboard</h1>
        <p class="text-sm text-slate-500">Clinic overview and appointment analytics</p>
    </x-slot>
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Total Patients</p><p class="mt-2 text-3xl font-bold text-teal-700">{{ $counts['patients'] }}</p></div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Active Doctors</p><p class="mt-2 text-3xl font-bold text-teal-700">{{ $counts['active_doctors'] }}</p></div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Today's Appointments</p><p class="mt-2 text-3xl font-bold text-teal-700">{{ $counts['today'] }}</p></div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Pending</p><p class="mt-2 text-3xl font-bold text-amber-600">{{ $counts['pending'] }}</p></div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Confirmed</p><p class="mt-2 text-3xl font-bold text-blue-600">{{ $counts['confirmed'] }}</p></div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Completed</p><p class="mt-2 text-3xl font-bold text-emerald-600">{{ $counts['completed'] }}</p></div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Cancelled</p><p class="mt-2 text-3xl font-bold text-red-600">{{ $counts['cancelled'] }}</p></div>
    </div>
    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <h2 class="mb-4 font-semibold text-slate-800">Recent Appointments</h2>
            @if ($recentAppointments->isEmpty())
                <div class="rounded-lg border border-dashed border-slate-300 py-10 text-center text-sm text-slate-500">No appointments have been recorded.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b text-slate-500"><tr><th class="py-3">Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
                        <tbody class="divide-y">
                        @foreach ($recentAppointments as $appointment)
                            <tr><td class="py-3 font-medium">{{ $appointment->patient->full_name }}</td><td>{{ $appointment->doctor->full_name }}</td><td>{{ $appointment->appointment_date->format('M d, Y') }}</td><td>{{ $appointment->appointment_time->format('h:i A') }}</td><td><span class="rounded-full bg-slate-100 px-2 py-1 text-xs">{{ ucfirst($appointment->status) }}</span></td></tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="mb-4 font-semibold text-slate-800">Appointment Status</h2>
            <canvas id="appointmentChart" height="220"></canvas>
        </section>
    </div>
    @vite('resources/js/app.js')
    <script>
        window.appointmentChartData = @json($chartData);
    </script>
</x-app-layout>
