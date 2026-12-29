<x-app-layout>
    <div class="mb-6">
        <a href="{{ route('appointments.show', $appointment) }}" class="text-sm font-medium text-teal-700 hover:text-teal-900">&larr; Appointment details</a>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-800">Edit Appointment #{{ $appointment->id }}</h1>
        <p class="mt-1 text-sm text-slate-500">Update appointment information or make an allowed status change.</p>
    </div>

    <section class="max-w-4xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <form method="POST" action="{{ route('appointments.update', $appointment) }}">
            @csrf
            @method('PUT')
            @include('appointments.form', compact('appointment', 'availableStatuses'))
        </form>
    </section>
</x-app-layout>
