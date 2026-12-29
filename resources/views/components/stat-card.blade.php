@props(['label', 'value', 'icon', 'tone' => 'teal'])

@php
    $tones = [
        'teal' => ['icon' => 'bg-teal-50 text-teal-700', 'value' => 'text-teal-800'],
        'amber' => ['icon' => 'bg-amber-50 text-amber-600', 'value' => 'text-amber-700'],
        'blue' => ['icon' => 'bg-blue-50 text-blue-700', 'value' => 'text-blue-700'],
        'green' => ['icon' => 'bg-green-50 text-green-700', 'value' => 'text-green-700'],
        'red' => ['icon' => 'bg-red-50 text-red-600', 'value' => 'text-red-700'],
    ];
    $toneClasses = $tones[$tone] ?? $tones['teal'];
@endphp

<section class="flex min-w-0 items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
    <div class="min-w-0">
        <p class="truncate text-sm font-medium text-slate-500">{{ $label }}</p>
        <p class="mt-2 text-2xl font-bold {{ $toneClasses['value'] }} sm:text-3xl">{{ $value }}</p>
    </div>
    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg {{ $toneClasses['icon'] }}">
        {{ $slot }}
    </span>
</section>
