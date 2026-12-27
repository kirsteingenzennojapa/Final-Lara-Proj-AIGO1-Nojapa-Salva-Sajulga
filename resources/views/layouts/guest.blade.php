<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center bg-slate-50 px-4 py-10">
            <a href="/" class="mb-6 flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-700 text-2xl font-bold text-white">+</span>
                <span>
                    <span class="block text-xl font-bold text-slate-800">CAMS</span>
                    <span class="block text-xs text-slate-500">Clinic Appointment Management System</span>
                </span>
            </a>
            <div class="w-full max-w-md rounded-xl border border-slate-200 bg-white px-6 py-7 shadow-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
