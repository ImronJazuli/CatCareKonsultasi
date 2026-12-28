<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f5f5ff">
        <meta name="color-scheme" content="light dark">
        <script>
            try {
                var _ccScheme = localStorage.getItem('color-scheme');
                var _ccMeta = document.querySelector('meta[name="color-scheme"]');
                if (_ccMeta && (_ccScheme === 'dark' || _ccScheme === 'light')) _ccMeta.content = _ccScheme;
                var _ccIsDark = _ccScheme ? _ccScheme === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches;
                var _ccTheme = document.querySelector('meta[name="theme-color"]');
                if (_ccTheme) _ccTheme.content = _ccIsDark ? '#131215' : '#f5f5ff';
            } catch (e) {}
        </script>
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'BCR Petcare') }}</title>

        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%236e56cf'/%3E%3Ctext x='16' y='22' text-anchor='middle' font-size='18' fill='white'%3E🐾%3C/text%3E%3C/svg%3E" />

        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" href="{{ asset('css/motion-kit.css') }}">
        <script>
            if (matchMedia('(prefers-reduced-motion: no-preference)').matches) {
                document.documentElement.setAttribute('data-cc-live', '');
                if (typeof CSS !== 'undefined' && CSS.supports && CSS.supports('animation-timeline: view()')) {
                    document.documentElement.setAttribute('data-cc-timeline', '');
                }
            }
        </script>
        @stack('head')
    </head>
    <body class="font-sans antialiased text-[#232142]">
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

        <script src="{{ asset('js/motion-kit.js') }}" defer></script>
        <script>
            (() => {
                const metaScheme = document.querySelector('meta[name="color-scheme"]');
                const metaTheme = document.querySelector('meta[name="theme-color"]');
                const mqDark = matchMedia('(prefers-color-scheme: dark)');
                const mqReduce = matchMedia('(prefers-reduced-motion: reduce)');
                const getSystemScheme = () => (mqDark.matches ? 'dark' : 'light');
                const getRenderedScheme = () => {
                    const val = metaScheme?.content;
                    return (val === 'dark' || val === 'light') ? val : getSystemScheme();
                };
                const syncThemeMeta = () => {
                    if (metaTheme) metaTheme.content = getRenderedScheme() === 'dark' ? '#131215' : '#f5f5ff';
                };
                const applyTarget = (target) => {
                    try {
                        if (target === getSystemScheme()) {
                            localStorage.removeItem('color-scheme');
                            if (metaScheme) metaScheme.content = 'light dark';
                        } else {
                            localStorage.setItem('color-scheme', target);
                            if (metaScheme) metaScheme.content = target;
                        }
                    } catch (_) {
                        if (metaScheme) metaScheme.content = target;
                    }
                    syncThemeMeta();
                };
                document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const target = getRenderedScheme() === 'dark' ? 'light' : 'dark';
                        if (!document.startViewTransition || mqReduce.matches) {
                            applyTarget(target);
                            return;
                        }
                        const r = btn.getBoundingClientRect();
                        const x = r.left + r.width / 2;
                        const y = r.top + r.height / 2;
                        const end = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));
                        document
                            .startViewTransition(() => applyTarget(target))
                            .ready.then(() => {
                                document.documentElement.animate(
                                    { clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${end}px at ${x}px ${y}px)`] },
                                    { duration: 550, easing: 'cubic-bezier(.65,0,.35,1)', pseudoElement: '::view-transition-new(root)' }
                                );
                            })
                            .catch(() => {});
                    });
                });
                mqDark.addEventListener('change', syncThemeMeta);
                addEventListener('storage', (e) => {
                    if (e.key === 'color-scheme' && metaScheme) {
                        metaScheme.content = (e.newValue === 'dark' || e.newValue === 'light') ? e.newValue : 'light dark';
                        syncThemeMeta();
                    }
                });

                // Interactive Mascot Bounce & Sparkle Burst (matching landing page!)
                const BURST_COLORS = ['#8f79f5', '#f2b6df', '#8fd4c1', '#fcd34d', '#9ec2ff'];
                const burstAt = (el) => {
                    if (mqReduce.matches) return;
                    const r = el.getBoundingClientRect();
                    const cx = r.left + r.width / 2;
                    const cy = r.top + r.height / 2;
                    for (let i = 0; i < 8; i++) {
                        const dot = document.createElement('span');
                        dot.className = 'cc-burst-dot';
                        dot.style.left = `${cx}px`;
                        dot.style.top = `${cy}px`;
                        dot.style.background = BURST_COLORS[i % BURST_COLORS.length];
                        document.body.appendChild(dot);
                        const ang = (Math.PI * 2 * i) / 8 + (Math.random() - 0.5) * 0.35;
                        const dist = 34 + Math.random() * 26;
                        const dx = Math.cos(ang) * dist;
                        const dy = Math.sin(ang) * dist - 10;
                        dot.animate([
                            { transform: 'translate(-50%,-50%) scale(1)', opacity: 1 },
                            { transform: `translate(calc(-50% + ${dx}px), calc(-50% + ${dy}px)) scale(0.2)`, opacity: 0 },
                        ], { duration: 520, easing: 'cubic-bezier(.16,1,.3,1)' }).onfinish = () => dot.remove();
                    }
                };
                document.addEventListener('click', (e) => {
                    const m = e.target.closest?.('.cc-mascot');
                    if (!m || mqReduce.matches) return;
                    m.animate([
                        { transform: 'scale(1) rotate(0deg)' },
                        { transform: 'scale(1.18, 0.84) rotate(-8deg)' },
                        { transform: 'scale(0.92, 1.12) rotate(7deg)' },
                        { transform: 'scale(1.05, 0.96) rotate(-3deg)' },
                        { transform: 'scale(1) rotate(0deg)' },
                    ], { duration: 520, easing: 'cubic-bezier(.16,1,.3,1)' });
                    burstAt(m);
                });
            })();
        </script>
        @stack('scripts')
    </body>
</html>
