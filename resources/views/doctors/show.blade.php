
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Doctor Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow-sm">

                <h3 class="mb-6 text-lg font-semibold">
                    Dr. {{ $doctor->full_name }}
                </h3>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <p class="text-sm text-gray-500">Specialization</p>
                        <p class="font-medium">{{ $doctor->specialization }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Contact Number</p>
                        <p class="font-medium">{{ $doctor->contact_number }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Email Address</p>
                        <p class="font-medium">{{ $doctor->email }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <p class="font-medium">{{ ucfirst($doctor->status) }}</p>
                    </div>
                </div>

                <hr class="my-6">

                <h4 class="mb-4 font-semibold">
                    Appointment History
                </h4>

                @forelse ($doctor->appointments as $appointment)
                    <div class="mb-3 rounded-md border p-4">
                        <p>
                            Patient:
                            {{ $appointment->patient->full_name ?? 'Unknown' }}
                        </p>
                        <p>
                            Date:
                            {{ $appointment->appointment_date->format('M d, Y') }}
                        </p>
                        <p>
                            Status:
                            {{ ucfirst($appointment->status) }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500">
                        No appointment records found for this doctor.
                    </p>
                @endforelse

                <div class="mt-6 flex gap-3">
                    <a href="{{ route('doctors.edit', $doctor) }}"
                       class="rounded-md bg-indigo-600 px-4 py-2 text-white">
                        Edit Doctor
                    </a>

                    <a href="{{ route('doctors.index') }}"
                       class="rounded-md border px-4 py-2">
                        Back to Doctors
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
