<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Register New Patient
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Patient Information
                    </h3>
                    <p class="text-sm text-gray-500">
                        Enter the patient's personal and contact information.
                    </p>
                </div>

                <form method="POST" action="{{ route('patients.store') }}">
                    @csrf

                    @include('patients.form', [
                        'buttonText' => 'Register Patient'
                    ])
                </form>

            </div>
        </div>
    </div>
</x-app-layout>