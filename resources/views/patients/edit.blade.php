<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Patient Information
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Update Patient: {{ $patient->full_name }}
                    </h3>
                    <p class="text-sm text-gray-500">
                        Modify the patient's information below.
                    </p>
                </div>

                <form method="POST" action="{{ route('patients.update', $patient) }}">
                    @csrf
                    @method('PUT')

                    @include('patients.form', [
                        'patient' => $patient,
                        'buttonText' => 'Update Patient'
                    ])
                </form>

            </div>
        </div>
    </div>
</x-app-layout>