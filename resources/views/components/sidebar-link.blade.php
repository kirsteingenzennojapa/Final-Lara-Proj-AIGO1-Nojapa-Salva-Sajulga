@props([
    'href' => null,
    'label',
    'icon',
    'active' => false,
    'disabled' => false,
])

@php
    $iconPaths = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>',
        'patients' => '<path d="M16 20v-1.5a3.5 3.5 0 00-3.5-3.5h-5A3.5 3.5 0 004 18.5V20m6-8a4 4 0 100-8 4 4 0 000 8Zm7-3h5m-2.5-2.5v5"/>',
        'doctors' => '<path d="M8 3v4m8-4v4M5 8h14v11a2 2 0 01-2 2H7a2 2 0 01-2-2V8Zm7 4v6m-3-3h6"/>',
        'appointments' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m-13 4h3m-3 3h6"/>',
        'users' => '<path d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8Zm7-7.5a4 4 0 010 7.75M20 21v-2a4 4 0 00-3-3.87"/>',
        'profile' => '<circle cx="12" cy="8" r="4"/><path d="M5 21v-2a7 7 0 0114 0v2"/>',
    ];
@endphp

@if ($disabled)
    <div class="flex cursor-not-allowed items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium text-slate-400"
         :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : ''"
         :title="sidebarCollapsed ? '{{ $label }} — Coming soon' : 'Coming soon'">
        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            {!! $iconPaths[$icon] ?? $iconPaths['dashboard'] !!}
        </svg>
        <span x-show="!sidebarCollapsed" x-transition.opacity class="flex flex-1 items-center justify-between">
            <span>{{ $label }}</span><span class="text-[10px] font-normal text-slate-500">Soon</span>
        </span>
    </div>
@else
    <a href="{{ $href }}" @click="mobileSidebarOpen = false"
       @class([
           'flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors',
           'bg-teal-700 text-white shadow-sm' => $active,
           'text-slate-300 hover:bg-slate-700 hover:text-white' => ! $active,
       ])
       :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : ''"
       :title="sidebarCollapsed ? '{{ $label }}' : ''"
       @if ($active) aria-current="page" @endif>
        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            {!! $iconPaths[$icon] ?? $iconPaths['dashboard'] !!}
        </svg>
        <span x-show="!sidebarCollapsed" x-transition.opacity class="whitespace-nowrap">{{ $label }}</span>
    </a>
@endif
