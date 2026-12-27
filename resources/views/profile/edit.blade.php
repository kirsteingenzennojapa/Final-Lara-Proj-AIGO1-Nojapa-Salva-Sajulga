<x-app-layout>
<div class="mb-6">
    <h2 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">My Profile</h2>
    <p class="mt-2 text-sm text-slate-500">Manage your personal information and account security.</p>
</div>

<div class="w-full max-w-5xl space-y-5">
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        @include('profile.partials.update-profile-information-form', ['user' => auth()->user()])
    </section>
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        @include('profile.partials.update-password-form')
    </section>
</div>
</x-app-layout>
