<x-app-layout>
    <div class="mb-6">
        <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-teal-700 hover:text-teal-900">&larr; Appointments</a>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-800">Schedule Appointment</h1>
        <p class="mt-1 text-sm text-slate-500">Select a patient, an active doctor, and an available time.</p>
    </div>

    <section class="max-w-4xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <form method="POST" action="{{ route('appointments.store') }}">
            @csrf
            @include('appointments.form', ['appointment' => null, 'availableStatuses' => []])
        </form>
    </section>
</x-app-layout>
