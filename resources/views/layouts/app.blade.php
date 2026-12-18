<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f5f5ff">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Cat Care Konsultasi') }}</title>

        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%236e56cf'/%3E%3Ctext x='16' y='22' text-anchor='middle' font-size='18' fill='white'%3E🐾%3C/text%3E%3C/svg%3E" />

        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="font-sans antialiased text-[#2a2a4a]">
        <div class="gt-bg" id="gtBg" aria-hidden="true">
            <canvas class="gt-bg__canvas"></canvas>
            <div class="gt-bg__veil"></div>
        </div>

        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="app-navbar no-print max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                    <div class="glass-strong rounded-2xl px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1">
                @if (session('success') || session('error') || session('status'))
                    <div class="no-print max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                        @if (session('success'))
                            <div role="status" class="rounded-2xl px-4 py-3 text-sm font-medium bg-emerald-50/95 text-emerald-900 border border-emerald-200 shadow-sm flex items-center justify-between gap-2">
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif
                        @if (session('error'))
                            <div role="alert" class="rounded-2xl px-4 py-3 text-sm font-medium bg-rose-50/95 text-rose-900 border border-rose-200 shadow-sm">
                                {{ session('error') }}
                            </div>
                        @endif
                        @if (session('status'))
                            <div role="status" class="rounded-2xl px-4 py-3 text-sm font-medium bg-[#e4dfff]/90 text-[#3c2b8a] border border-[#c7bdf8] shadow-sm">
                                {{ session('status') }}
                            </div>
                        @endif
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>

        <script src="{{ asset('js/bg-tiles.js') }}" defer></script>
        @stack('scripts')
    </body>
</html>
