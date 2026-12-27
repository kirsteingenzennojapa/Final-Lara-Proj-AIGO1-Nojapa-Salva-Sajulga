<x-app-layout>
<div class="mb-6">
    <h2 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">User Details</h2>
    <p class="mt-2 text-sm text-slate-500">Account information and assigned access level.</p>
</div>
<section class="max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
    <div class="flex items-center gap-4 border-b border-slate-100 pb-6">
        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-teal-50 text-lg font-semibold text-teal-800">
            {{ collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') }}
        </span>
        <div class="min-w-0">
            <h3 class="truncate text-lg font-semibold text-slate-800">{{ $user->name }}</h3>
            <p class="truncate text-sm text-slate-500">{{ $user->email }}</p>
        </div>
    </div>
    <dl class="grid gap-5 py-6 sm:grid-cols-2">
        <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Name</dt><dd class="mt-1.5 text-sm font-medium text-slate-800">{{ $user->name }}</dd></div>
        <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</dt><dd class="mt-1.5 break-all text-sm font-medium text-slate-800">{{ $user->email }}</dd></div>
        <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Role</dt><dd class="mt-2"><x-status-badge :status="$user->role" /></dd></div>
        <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Account created</dt><dd class="mt-1.5 text-sm font-medium text-slate-800">{{ $user->created_at->format('M d, Y') }}</dd></div>
    </dl>
    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
        <a href="{{ route('users.index') }}" class="inline-flex justify-center rounded-md border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Back to Users</a>
        <a href="{{ route('users.edit', $user) }}" class="inline-flex justify-center rounded-md bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Edit User</a>
    </div>
</section>
</x-app-layout>
