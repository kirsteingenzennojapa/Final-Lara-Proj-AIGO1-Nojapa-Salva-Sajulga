<div x-cloak x-show="mobileSidebarOpen" x-transition.opacity
     class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden"
     @click="mobileSidebarOpen = false" aria-hidden="true"></div>

<aside class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-slate-800 text-slate-200 shadow-xl transition-all duration-300 ease-in-out"
       :class="[
           sidebarCollapsed ? 'lg:w-20' : 'lg:w-64',
           mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
       ]"
       aria-label="Main navigation">
    <a href="{{ route('dashboard') }}" class="flex h-[76px] shrink-0 items-center gap-3 border-b border-slate-700 px-5">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-teal-700 text-white" aria-hidden="true">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"><path d="M10 3h4v7h7v4h-7v7h-4v-7H3v-4h7V3Z" fill="currentColor"/></svg>
        </span>
        <span x-show="!sidebarCollapsed" x-transition.opacity class="min-w-0">
            <span class="block text-lg font-bold leading-5 tracking-wide text-white">CAMS</span>
            <span class="mt-1 block whitespace-nowrap text-[10px] font-semibold tracking-[0.12em] text-slate-400">CLINIC MANAGEMENT</span>
        </span>
    </a>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5">
        <x-sidebar-link href="{{ route('dashboard') }}" label="Dashboard" icon="dashboard" :active="request()->routeIs('dashboard')" />
    <x-sidebar-link
    href="{{ route('patients.index') }}"
    label="Patients"
    icon="patients"
    :active="request()->routeIs('patients.*')"/>
<x-sidebar-link
    href="{{ route('doctors.index') }}"
    label="Doctors"
    icon="doctors"
    :active="request()->routeIs('doctors.*')"
/>
        <x-sidebar-link href="{{ route('appointments.index') }}" label="Appointments" icon="appointments" :active="request()->routeIs('appointments.*')" />
        @if (auth()->user()->isAdmin())
            <x-sidebar-link href="{{ route('users.index') }}" label="User Management" icon="users" :active="request()->routeIs('users.*')" />
        @endif
        <x-sidebar-link href="{{ route('profile.edit') }}" label="My Profile" icon="profile" :active="request()->routeIs('profile.*')" />
    </nav>

    <div class="shrink-0 border-t border-slate-700 p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-slate-300 transition-colors hover:bg-slate-700 hover:text-white"
                    :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : ''"
                    :title="sidebarCollapsed ? 'Logout' : ''">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h5a2 2 0 012 2v14a2 2 0 01-2 2h-5"/>
                </svg>
                <span x-show="!sidebarCollapsed" x-transition.opacity>Logout</span>
            </button>
        </form>
    </div>
</aside>
