
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Patient Management
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if ($errors->has('delete'))
                <div class="mb-4 rounded-md bg-red-100 p-4 text-red-700">
                    {{ $errors->first('delete') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Page Heading --}}
                <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Registered Patients
                        </h3>
                        <p class="text-sm text-gray-500">
                            Manage patient records and personal information.
                        </p>
                    </div>

                    <a href="{{ route('patients.create') }}"
                       class="rounded-md bg-indigo-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-indigo-700">
                        + Register Patient
                    </a>
                </div>

                {{-- Live Search --}}
                <div class="mb-6">
                    <input
                        type="text"
                        id="patientSearch"
                        placeholder="Search patients by name or contact number..."
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    <p class="mt-2 text-sm text-gray-500">
                        Type to search patient records.
                    </p>
                </div>

                {{-- Patient Table --}}
                <div class="overflow-x-auto">
                    <table id="patientTable" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Patient ID
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Patient Name
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Birth Date
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Sex
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Contact Number
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                    Appointments
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-500">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($patients as $patient)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">
                                        #{{ $patient->id }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">
                                        {{ $patient->full_name }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">
                                        {{ $patient->birth_date->format('M d, Y') }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">
                                        {{ $patient->sex }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">
                                        {{ $patient->contact_number }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">
                                        {{ $patient->appointments_count }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3 text-center text-sm">
                                        <div class="flex justify-center gap-3">

                                            {{-- View --}}
                                            <a href="{{ route('patients.show', $patient) }}"
                                               class="text-blue-600 hover:text-blue-800">
                                                View
                                            </a>

                                            {{-- Edit --}}
                                            <a href="{{ route('patients.edit', $patient) }}"
                                               class="text-indigo-600 hover:text-indigo-800">
                                                Edit
                                            </a>

                                            {{-- Delete (Admin Only) --}}
                                            @if (auth()->user()->isAdmin())
                                                <button
                                                    type="button"
                                                    onclick="openDeleteModal('{{ route('patients.destroy', $patient) }}')"
                                                    class="text-red-600 hover:text-red-800">
                                                    Delete
                                                </button>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">
                                        No patient records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $patients->links() }}
                </div>

            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div id="deleteModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">

        <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-lg">

            <h3 class="text-lg font-semibold text-gray-900">
                Confirm Patient Deletion
            </h3>

            <p class="mt-3 text-sm text-gray-600">
                Are you sure you want to delete this patient?
                This action cannot be undone.
            </p>

            <div class="mt-6 flex justify-end gap-3">

                {{-- Cancel Button --}}
                <button
                    type="button"
                    onclick="closeDeleteModal()"
                    class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    Cancel
                </button>

                {{-- Confirm Delete Form --}}
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                        Yes, Delete
                    </button>
                </form>

            </div>
        </div>
    </div>

    {{-- JavaScript --}}
    <script>
        // Patient Live Search
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('patientSearch');
            const table = document.getElementById('patientTable');

            searchInput.addEventListener('input', function () {
                const searchValue = this.value.toLowerCase();
                const rows = table.querySelectorAll('tbody tr');

                rows.forEach(function (row) {
                    const rowText = row.textContent.toLowerCase();

                    row.style.display = rowText.includes(searchValue)
                        ? ''
                        : 'none';
                });
            });
        });

        // Open Delete Modal
        function openDeleteModal(url) {
            document.getElementById('deleteForm').action = url;

            const modal = document.getElementById('deleteModal');

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        // Close Delete Modal
        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

</x-app-layout>
