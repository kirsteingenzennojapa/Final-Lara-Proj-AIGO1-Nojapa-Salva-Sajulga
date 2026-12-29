@props(['status'])

@php
    $classes = [
        'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'confirmed' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'completed' => 'bg-green-50 text-green-700 ring-green-200',
        'cancelled' => 'bg-red-50 text-red-700 ring-red-200',
        'admin' => 'bg-teal-50 text-teal-800 ring-teal-200',
        'staff' => 'bg-blue-50 text-blue-700 ring-blue-200',
    ];
    $normalizedStatus = strtolower($status);
@endphp

<span @class([
    'inline-flex whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset',
    $classes[$normalizedStatus] ?? 'bg-slate-100 text-slate-700 ring-slate-200',
])>{{ $status }}</span>
