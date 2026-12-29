@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-700 focus:ring-teal-700 disabled:bg-slate-50 disabled:text-slate-500']) }}>
