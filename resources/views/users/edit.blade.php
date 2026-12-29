<x-app-layout>
<div class="mb-6">
    <h2 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">Edit User</h2>
    <p class="mt-2 text-sm text-slate-500">Update the name, email, role, or password for {{ $user->name }}.</p>
</div>
<section class="max-w-3xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
    <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
        @csrf
        @method('PATCH')
        @include('users.form', ['user' => $user])
        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('users.index') }}" class="inline-flex justify-center rounded-md border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
            <button type="submit" class="inline-flex justify-center rounded-md bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2">Save Changes</button>
        </div>
    </form>
</section>
</x-app-layout>
