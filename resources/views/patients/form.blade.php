<div class="grid grid-cols-1 gap-6 md:grid-cols-2">

    {{-- First Name --}}
    <div>
        <label for="first_name" class="block text-sm font-medium text-gray-700">
            First Name
        </label>
        <input
            type="text"
            name="first_name"
            id="first_name"
            value="{{ old('first_name', $patient->first_name ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
        @error('first_name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Last Name --}}
    <div>
        <label for="last_name" class="block text-sm font-medium text-gray-700">
            Last Name
        </label>
        <input
            type="text"
            name="last_name"
            id="last_name"
            value="{{ old('last_name', $patient->last_name ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
        @error('last_name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Birth Date --}}
    <div>
        <label for="birth_date" class="block text-sm font-medium text-gray-700">
            Birth Date
        </label>
        <input
            type="date"
            name="birth_date"
            id="birth_date"
            value="{{ old('birth_date', isset($patient) ? $patient->birth_date->format('Y-m-d') : '') }}"
            max="{{ date('Y-m-d') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
        @error('birth_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Sex --}}
    <div>
        <label for="sex" class="block text-sm font-medium text-gray-700">
            Sex
        </label>
        <select
            name="sex"
            id="sex"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
            <option value="">Select sex</option>
            <option value="Male" @selected(old('sex', $patient->sex ?? '') === 'Male')>
                Male
            </option>
            <option value="Female" @selected(old('sex', $patient->sex ?? '') === 'Female')>
                Female
            </option>
            <option value="Other" @selected(old('sex', $patient->sex ?? '') === 'Other')>
                Other
            </option>
        </select>
        @error('sex')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Contact Number --}}
    <div>
        <label for="contact_number" class="block text-sm font-medium text-gray-700">
            Contact Number
        </label>
        <input
            type="text"
            name="contact_number"
            id="contact_number"
            value="{{ old('contact_number', $patient->contact_number ?? '') }}"
            maxlength="20"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
        @error('contact_number')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Address --}}
    <div class="md:col-span-2">
        <label for="address" class="block text-sm font-medium text-gray-700">
            Address
        </label>
        <textarea
            name="address"
            id="address"
            rows="3"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >{{ old('address', $patient->address ?? '') }}</textarea>
        @error('address')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="mt-6 flex items-center gap-3">
    <button
        type="submit"
        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
    >
        {{ $buttonText ?? 'Save Patient' }}
    </button>

    <a
        href="{{ route('patients.index') }}"
        class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
    >
        Cancel
    </a>
</div>