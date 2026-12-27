<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div><h1 class="text-xl font-bold text-slate-800">User Management</h1><p class="text-sm text-slate-500">Manage administrator and staff accounts</p></div>
            <a href="{{ route('users.create') }}" class="rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Add User</a>
        </div>
    </x-slot>
    <form method="GET" class="mb-5 flex flex-wrap gap-3">
        <input name="search" value="{{ request('search') }}" placeholder="Search name or email" class="rounded-md border-slate-300 text-sm">
        <select name="role" class="rounded-md border-slate-300 text-sm">
            <option value="">All roles</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            <option value="staff" @selected(request('role') === 'staff')>Staff</option>
        </select>
        <button class="rounded-md border border-slate-300 px-4 py-2 text-sm">Filter</button>
    </form>
    <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b bg-slate-50 text-slate-500"><tr><th class="px-5 py-3">Name</th><th>Email</th><th>Role</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y">
            @forelse ($users as $user)
                <tr><td class="px-5 py-4 font-medium">{{ $user->name }}</td><td>{{ $user->email }}</td><td><span class="rounded-full bg-slate-100 px-2 py-1 text-xs">{{ ucfirst($user->role) }}</span></td><td class="px-5 py-4 text-right"><a href="{{ route('users.show', $user) }}" class="mr-3 text-teal-700">View</a><a href="{{ route('users.edit', $user) }}" class="mr-3 text-blue-700">Edit</a><form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('Delete this user?')">@csrf @method('DELETE')<button class="text-red-700">Delete</button></form></td></tr>
            @empty
                <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">No users found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $users->links() }}</div>
</x-app-layout>
