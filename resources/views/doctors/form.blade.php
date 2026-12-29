
@csrf

<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="first_name" value="First Name" />
        <x-text-input
            id="first_name"
            name="first_name"
            type="text"
            class="mt-1 block w-full"
            :value="old('first_name', $doctor->first_name ?? '')"
            required
        />
        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="last_name" value="Last Name" />
        <x-text-input
            id="last_name"
            name="last_name"
            type="text"
            class="mt-1 block w-full"
            :value="old('last_name', $doctor->last_name ?? '')"
            required
        />
        <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="specialization" value="Specialization" />
        <x-text-input
            id="specialization"
            name="specialization"
            type="text"
            class="mt-1 block w-full"
            :value="old('specialization', $doctor->specialization ?? '')"
            required
        />
        <x-input-error :messages="$errors->get('specialization')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="contact_number" value="Contact Number" />
        <x-text-input
            id="contact_number"
            name="contact_number"
            type="text"
            class="mt-1 block w-full"
            :value="old('contact_number', $doctor->contact_number ?? '')"
            required
        />
        <x-input-error :messages="$errors->get('contact_number')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Email Address" />
        <x-text-input
            id="email"
            name="email"
            type="email"
            class="mt-1 block w-full"
            :value="old('email', $doctor->email ?? '')"
            required
        />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select
            id="status"
            name="status"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
            required
        >
            <option value="active" @selected(old('status', $doctor->status ?? 'active') === 'active')>
                Active
            </option>
            <option value="inactive" @selected(old('status', $doctor->status ?? 'active') === 'inactive')>
                Inactive
            </option>
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div>

<div class="mt-6 flex items-center gap-4">
    <x-primary-button>{{ $buttonText }}</x-primary-button>

    <a href="{{ route('doctors.index') }}"
       class="text-sm text-gray-600 hover:text-gray-900">
        Cancel
    </a>
</div>
