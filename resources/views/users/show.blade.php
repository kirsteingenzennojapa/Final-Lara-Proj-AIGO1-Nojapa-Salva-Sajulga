<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-bold text-slate-800">User Details</h1></x-slot>
    <div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <dl class="grid gap-4 text-sm sm:grid-cols-2"><div><dt class="text-slate-500">Name</dt><dd class="mt-1 font-medium">{{ $user->name }}</dd></div><div><dt class="text-slate-500">Email</dt><dd class="mt-1 font-medium">{{ $user->email }}</dd></div><div><dt class="text-slate-500">Role</dt><dd class="mt-1 font-medium">{{ ucfirst($user->role) }}</dd></div></dl>
        <div class="mt-6 flex gap-3"><a href="{{ route('users.edit', $user) }}" class="rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white">Edit</a><a href="{{ route('users.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm">Back</a></div>
    </div>
</x-app-layout>
