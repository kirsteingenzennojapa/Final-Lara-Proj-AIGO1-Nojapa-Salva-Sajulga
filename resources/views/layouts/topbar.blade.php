@php
    $pageTitle = match (true) {
        request()->routeIs('dashboard') => 'Dashboard',
        request()->routeIs('users.*') => 'User Management',
        request()->routeIs('profile.*') => 'My Profile',
        request()->routeIs('patients.*') => 'Patients',
        request()->routeIs('doctors.*') => 'Doctors',
        request()->routeIs('appointments.*') => 'Appointments',
        default => 'CAMS',
    };
    $initials = collect(explode(' ', auth()->user()->name))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<header class="sticky top-0 z-30 flex h-[76px] items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button"
                @click="if (window.matchMedia('(max-width: 1023px)').matches) { mobileSidebarOpen = !mobileSidebarOpen; sidebarCollapsed = false; } else { sidebarCollapsed = !sidebarCollapsed; }"
                class="rounded-md p-2 text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-700"
                aria-label="Toggle sidebar">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <h1 class="truncate text-base font-semibold text-slate-800 sm:text-lg">{{ $pageTitle }}</h1>
    </div>

    <div class="relative ml-3 shrink-0" x-data="{ profileOpen: false }" @keydown.escape.window="profileOpen = false">
        <button type="button" @click="profileOpen = !profileOpen" @click.outside="profileOpen = false"
                class="flex items-center gap-2 rounded-lg p-1.5 text-left transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-teal-700 sm:gap-3 sm:px-2"
                :aria-expanded="profileOpen.toString()" aria-haspopup="true">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-teal-50 text-sm font-semibold text-teal-800">{{ $initials }}</span>
            <span class="hidden min-w-0 sm:block">
                <span class="block max-w-40 truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                <span class="block text-xs text-slate-500">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Staff' }}</span>
            </span>
            <svg class="hidden h-4 w-4 text-slate-400 sm:block" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 011.06 0L10 11.19l3.72-3.72a.75.75 0 111.06 1.06l-4.25 4.25a.75.75 0 01-1.06 0L5.22 8.53a.75.75 0 010-1.06Z" clip-rule="evenodd"/></svg>
        </button>

        <div x-cloak x-show="profileOpen" x-transition
             class="absolute right-0 mt-2 w-56 rounded-lg border border-slate-200 bg-white py-2 shadow-lg">
            <div class="border-b border-slate-100 px-4 py-2">
                <p class="truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">My Profile</a>
        </div>
    </div>
</header>
