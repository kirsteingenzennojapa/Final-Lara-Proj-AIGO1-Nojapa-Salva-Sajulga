<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Patient Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Patient Information --}}
            <div class="mb-6 rounded-lg bg-white p-6 shadow-sm">

                <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">
                            {{ $patient->full_name }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            Patient ID: #{{ $patient->id }}
                        </p>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('patients.edit', $patient) }}"
                           class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                            Edit Patient
                        </a>

                        <a href="{{ route('patients.index') }}"
                           class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Back
                        </a>
                    </div>
                </div>

                <h4 class="mb-4 border-b pb-2 text-lg font-semibold text-gray-800">
                    Personal Information
                </h4>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                    <div>
                        <p class="text-sm text-gray-500">First Name</p>
                        <p class="font-medium text-gray-900">{{ $patient->first_name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Last Name</p>
                        <p class="font-medium text-gray-900">{{ $patient->last_name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Birth Date</p>
                        <p class="font-medium text-gray-900">
                            {{ $patient->birth_date->format('F d, Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Sex</p>
                        <p class="font-medium text-gray-900">{{ $patient->sex }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Contact Number</p>
                        <p class="font-medium text-gray-900">{{ $patient->contact_number }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Date Registered</p>
                        <p class="font-medium text-gray-900">
                            {{ $patient->created_at->format('F d, Y') }}
                        </p>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3">
                        <p class="text-sm text-gray-500">Address</p>
                        <p class="font-medium text-gray-900">{{ $patient->address }}</p>
                    </div>

                </div>
            </div>

            {{-- Appointment History --}}
            <div class="rounded-lg bg-white p-6 shadow-sm">

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Appointment History
                    </h3>
                    <p class="text-sm text-gray-500">
                        All appointments associated with this patient.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Appointment ID
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Doctor
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Date
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Time
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Status
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($patient->appointments as $appointment)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        #{{ $appointment->id }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        {{ $appointment->doctor?->full_name ?? 'Doctor unavailable' }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $appointment->appointment_date->format('M d, Y') }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $appointment->appointment_time }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium capitalize text-gray-700">
                                            {{ $appointment->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">
                                        This patient has no appointment records yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>