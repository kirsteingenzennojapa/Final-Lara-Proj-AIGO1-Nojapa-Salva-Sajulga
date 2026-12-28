
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Doctor Management
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if ($errors->has('delete'))
                <div class="mb-4 rounded-md bg-red-100 p-4 text-red-800">
                    {{ $errors->first('delete') }}
                </div>
            @endif

            <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <h3 class="text-lg font-semibold text-gray-800">
                    Registered Doctors
                </h3>

                <a href="{{ route('doctors.create') }}"
                   class="rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">
                    + Register Doctor
                </a>
            </div>

            {{-- Search and Status Filter --}}
            <div class="mb-6 rounded-lg bg-white p-4 shadow-sm">

                <form method="GET" action="{{ route('doctors.index') }}"
                      class="flex flex-wrap items-end gap-4">

                    <div class="min-w-64 flex-1">
                        <label for="search" class="block text-sm font-medium text-gray-700">
                            Search Doctors
                        </label>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ request('search') }}"
                            placeholder="Search name, specialization, or email..."
                            class="mt-1 w-full rounded-md border-gray-300 shadow-sm"
                        >
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">
                            Filter by Status
                        </label>

                        <select name="status" id="status"
                                class="mt-1 rounded-md border-gray-300 shadow-sm">
                            <option value="">All Statuses</option>

                            <option value="active" @selected(request('status') === 'active')>
                                Active
                            </option>

                            <option value="inactive" @selected(request('status') === 'inactive')>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <button type="submit"
                            class="rounded-md bg-gray-800 px-4 py-2 text-white hover:bg-gray-700">
                        Search / Filter
                    </button>

                    <a href="{{ route('doctors.index') }}"
                       class="rounded-md border px-4 py-2 text-gray-700 hover:bg-gray-100">
                        Reset
                    </a>
                </form>

                {{-- Live Search --}}
                <div class="mt-5 border-t pt-4">
                    <label for="doctorLiveSearch"
                           class="block text-sm font-medium text-gray-700">
                        Live Search
                    </label>

                    <input
                        type="text"
                        id="doctorLiveSearch"
                        placeholder="Type to instantly search the displayed doctors..."
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    <p class="mt-2 text-sm text-gray-500">
                        Instantly searches the doctors currently displayed in the table.
                    </p>
                </div>

            </div>

            {{-- Doctor Table --}}
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">

                    <table id="doctorTable" class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">
                                    ID
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">
                                    Doctor Name
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">
                                    Specialization
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">
                                    Contact
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">
                                    Email
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">
                                    Status
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">
                                    Appointments
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">

                            @forelse ($doctors as $doctor)
                                <tr>
                                    <td class="px-6 py-4 text-sm">
                                        {{ $doctor->id }}
                                    </td>

                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        {{ $doctor->full_name }}
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        {{ $doctor->specialization }}
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        {{ $doctor->contact_number }}
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        {{ $doctor->email }}
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        @if ($doctor->status === 'active')
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-green-800">
                                                Active
                                            </span>
                                        @else
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-red-800">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        {{ $doctor->appointments_count }}
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        <div class="flex flex-wrap gap-2">

                                            {{-- View --}}
                                            <a href="{{ route('doctors.show', $doctor) }}"
                                               class="text-blue-600 hover:underline">
                                                View
                                            </a>

                                            {{-- Edit --}}
                                            <a href="{{ route('doctors.edit', $doctor) }}"
                                               class="text-indigo-600 hover:underline">
                                                Edit
                                            </a>

                                            {{-- Delete (Admin Only) --}}
                                            @if (auth()->user()->isAdmin())
                                                <button
                                                    type="button"
                                                    onclick="openDoctorDeleteModal('{{ route('doctors.destroy', $doctor) }}')"
                                                    class="text-red-600 hover:underline">
                                                    Delete
                                                </button>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8"
                                        class="px-6 py-8 text-center text-gray-500">
                                        No doctors found.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-4">
                    {{ $doctors->links() }}
                </div>
            </div>

        </div>
    </div>

    {{-- Doctor Delete Confirmation Modal --}}
    <div id="doctorDeleteModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">

        <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-lg">

            <h3 class="text-lg font-semibold text-gray-900">
                Confirm Doctor Deletion
            </h3>

            <p class="mt-3 text-sm text-gray-600">
                Are you sure you want to delete this doctor?
                This action cannot be undone.
            </p>

            <div class="mt-6 flex justify-end gap-3">

                {{-- Cancel --}}
                <button
                    type="button"
                    onclick="closeDoctorDeleteModal()"
                    class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    Cancel
                </button>

                {{-- Confirm Delete --}}
                <form id="doctorDeleteForm" method="POST">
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
        // Doctor Live Search
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('doctorLiveSearch');
            const table = document.getElementById('doctorTable');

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

        // Open Doctor Delete Modal
        function openDoctorDeleteModal(url) {
            document.getElementById('doctorDeleteForm').action = url;

            const modal = document.getElementById('doctorDeleteModal');

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        // Close Doctor Delete Modal
        function closeDoctorDeleteModal() {
            const modal = document.getElementById('doctorDeleteModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

</x-app-layout>
