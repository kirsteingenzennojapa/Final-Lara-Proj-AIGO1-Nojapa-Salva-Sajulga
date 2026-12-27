<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold text-slate-800">Edit User</h1></x-slot>
    <div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
            @csrf @method('PATCH')
            @include('users.form', ['user' => $user])
            <div class="flex gap-3"><button class="rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white">Save Changes</button><a href="{{ route('users.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm">Cancel</a></div>
        </form>
    </div>
</x-app-layout>
