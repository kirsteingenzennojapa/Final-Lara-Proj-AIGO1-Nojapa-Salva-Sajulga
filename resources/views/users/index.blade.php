<x-app-layout>
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <h2 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">User Management</h2>
        <p class="mt-2 text-sm text-slate-500">Manage administrator and staff accounts.</p>
    </div>
    <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center gap-2 rounded-md bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2">
        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1Z"/></svg>
        Add User
    </a>
</div>

<form method="GET" class="mb-4 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
    <label class="relative min-w-0 flex-1">
        <span class="sr-only">Search name or email</span>
        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.5 3a5.5 5.5 0 103.48 9.76l3.63 3.63a.75.75 0 101.06-1.06l-3.63-3.63A5.5 5.5 0 008.5 3ZM4.5 8.5a4 4 0 118 0 4 4 0 01-8 0Z" clip-rule="evenodd"/></svg>
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
               class="w-full rounded-md border-slate-300 py-2 pl-9 pr-3 text-sm placeholder:text-slate-400 focus:border-teal-700 focus:ring-teal-700">
    </label>
    <label>
        <span class="sr-only">Filter by role</span>
        <select name="role" class="w-full rounded-md border-slate-300 py-2 pl-3 pr-9 text-sm text-slate-700 focus:border-teal-700 focus:ring-teal-700 sm:w-40">
            <option value="">All roles</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            <option value="staff" @selected(request('role') === 'staff')>Staff</option>
        </select>
    </label>
    <button type="submit" class="rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2">Filter</button>
    @if (request()->filled('search') || request()->filled('role'))
        <a href="{{ route('users.index') }}" class="text-center text-sm font-medium text-slate-500 hover:text-slate-800">Clear</a>
    @endif
</form>

<section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-5 py-3.5">Name</th>
                    <th scope="col" class="px-5 py-3.5">Email</th>
                    <th scope="col" class="px-5 py-3.5">Role</th>
                    <th scope="col" class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $user)
                    @php
                        $cannotDelete = $user->is(auth()->user())
                            || ($user->role === 'admin' && $adminCount <= 1)
                            || $user->appointments_count > 0;
                    @endphp
                    <tr class="transition-colors hover:bg-slate-50/70">
                        <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-800">{{ $user->name }}</td>
                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $user->email }}</td>
                        <td class="px-5 py-4"><x-status-badge :status="$user->role" /></td>
                        <td class="whitespace-nowrap px-5 py-4 text-right">
                            <a href="{{ route('users.show', $user) }}" class="mr-3 font-medium text-teal-700 hover:text-teal-900">View</a>
                            <a href="{{ route('users.edit', $user) }}" class="mr-3 font-medium text-blue-700 hover:text-blue-900">Edit</a>
                            @if ($cannotDelete)
                                <span class="cursor-not-allowed font-medium text-slate-400" title="This account cannot be deleted">Delete</span>
                            @else
                                <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('Delete this user account? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-14 text-center">
                            <p class="font-medium text-slate-700">No users found</p>
                            <p class="mt-1 text-sm text-slate-500">Try changing your search or role filter.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())
        <div class="border-t border-slate-200 px-5 py-4">{{ $users->links() }}</div>
    @endif
</section>
</x-app-layout>
