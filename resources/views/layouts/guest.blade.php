<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f5f5ff">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Cat Care Konsultasi' }}</title>

        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%236e56cf'/%3E%3Ctext x='16' y='22' text-anchor='middle' font-size='18' fill='white'%3E🐾%3C/text%3E%3C/svg%3E" />

        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#2a2a4a] antialiased">
        <div class="gt-bg" id="gtBg" aria-hidden="true">
            <canvas class="gt-bg__canvas"></canvas>
            <div class="gt-bg__veil"></div>
        </div>

        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
            <div class="mb-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass-strong hover:scale-[1.01] transition">
                    <x-application-logo class="w-8 h-8" />
                    <span class="font-bold text-base tracking-tight text-[#2a2a4a]">Cat Care Konsultasi</span>
                </a>
            </div>

            <main class="w-full sm:max-w-md px-6 py-7 glass-strong rounded-3xl">
                {{ $slot }}
            </main>
        </div>

        <script src="{{ asset('js/bg-tiles.js') }}" defer></script>
    </body>
</html>
