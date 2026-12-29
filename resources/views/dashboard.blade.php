<x-app-layout>
<div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
    <div>
        <div class="flex flex-wrap items-center gap-2">
            <h2 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                Welcome, {{ auth()->user()->name }}
            </h2>
            <x-status-badge :status="auth()->user()->isAdmin() ? 'Administrator' : 'Staff'" />
        </div>
        <p class="mt-2 text-sm text-slate-500">Here's an overview of your clinic operations.</p>
    </div>
</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
    <x-stat-card label="Total Patients" :value="$counts['patients']" tone="teal">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 20v-1.5a3.5 3.5 0 00-3.5-3.5h-5A3.5 3.5 0 004 18.5V20m6-8a4 4 0 100-8 4 4 0 000 8Zm7-3h5m-2.5-2.5v5"/></svg>
    </x-stat-card>
    <x-stat-card label="Active Doctors" :value="$counts['active_doctors']" tone="blue">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 3v4m8-4v4M5 8h14v11a2 2 0 01-2 2H7a2 2 0 01-2-2V8Zm7 4v6m-3-3h6"/></svg>
    </x-stat-card>
    <x-stat-card label="Today's Appointments" :value="$counts['today']" tone="teal">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m4 4h3m-1.5-1.5v3"/></svg>
    </x-stat-card>
</div>

<div class="mt-4 grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 sm:grid-cols-4">
    <x-stat-card label="Pending" :value="$counts['pending']" tone="amber">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
    </x-stat-card>
    <x-stat-card label="Confirmed" :value="$counts['confirmed']" tone="blue">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
    </x-stat-card>
    <x-stat-card label="Completed" :value="$counts['completed']" tone="green">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 7 10 17l-5-5"/><path d="M21 12a9 9 0 1 1-5.3-8.2"/></svg>
    </x-stat-card>
    <x-stat-card label="Cancelled" :value="$counts['cancelled']" tone="red">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/></svg>
    </x-stat-card>
</div>

<div class="mt-6 grid gap-5 xl:grid-cols-2">
    <section class="min-w-0 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div>
            <h3 class="text-base font-semibold text-slate-800">Appointment Overview</h3>
            <p class="mt-1 text-sm text-slate-500">Appointments by current status</p>
        </div>
        <div class="mt-5 grid items-center gap-5 sm:grid-cols-[minmax(0,1fr)_180px]">
            <div class="relative mx-auto h-56 w-full max-w-xs">
                <canvas id="appointmentChart" aria-label="Appointment status distribution doughnut chart" role="img"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-3 text-sm sm:grid-cols-1">
                @foreach ([
                    'pending' => ['Pending', 'bg-amber-500'],
                    'confirmed' => ['Confirmed', 'bg-blue-600'],
                    'completed' => ['Completed', 'bg-green-500'],
                    'cancelled' => ['Cancelled', 'bg-red-500'],
                ] as $key => [$label, $dot])
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex items-center gap-2 text-slate-600"><span class="h-2.5 w-2.5 rounded-full {{ $dot }}"></span>{{ $label }}</span>
                        <span class="font-semibold text-slate-800">{{ $chartData[$key] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="min-w-0 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-5">
            <h3 class="text-base font-semibold text-slate-800">Recent Appointments</h3>
            <p class="mt-1 text-sm text-slate-500">Latest appointments recorded in the system</p>
        </div>
        @if ($recentAppointments->isEmpty())
            <div class="flex min-h-48 flex-col items-center justify-center rounded-lg border border-dashed border-slate-200 px-4 text-center">
                <svg class="mb-3 h-9 w-9 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                <p class="text-sm font-medium text-slate-700">No appointments yet</p>
                <p class="mt-1 text-xs text-slate-500">Appointments will appear here when recorded.</p>
            </div>
        @else
            <div class="-mx-5 overflow-x-auto sm:mx-0">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-y border-slate-100 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-3 sm:px-3">Patient</th><th class="px-4 py-3">Doctor</th><th class="px-5 py-3 sm:px-3">Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                    @foreach ($recentAppointments as $appointment)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-800 sm:px-3">{{ $appointment->patient->full_name }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">{{ $appointment->doctor->full_name }}</td>
                            <td class="px-5 py-3.5 sm:px-3"><x-status-badge :status="$appointment->status" /></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>

<script>
    window.appointmentChartData = @json($chartData);
</script>
</x-app-layout>
