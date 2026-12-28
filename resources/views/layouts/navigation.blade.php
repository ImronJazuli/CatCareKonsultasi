<header class="app-navbar no-print sticky top-0 z-40 pt-3 px-4 sm:px-6 lg:px-8">
    <nav x-data="{ open: false }" aria-label="Navigasi utama" class="max-w-7xl mx-auto bg-white/95 backdrop-blur-md border border-[#dcd8f5] shadow-[0_8px_28px_rgba(35,33,66,0.06)] rounded-full px-3 sm:px-4 py-2">
        <div class="flex items-center justify-between gap-3 min-h-[44px]">
            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                <a href="{{ Auth::user()->isDokter() ? route('dokter.index') : (Auth::user()->canAccessAdminWorkspace() ? route('admin.dashboard') : route('dashboard')) }}"
                   class="inline-flex items-center gap-2 shrink-0 font-bold text-[#232142] tracking-tight">
                    <span class="w-8 h-8 rounded-full bg-[#6e56cf] text-white text-xs font-extrabold grid place-items-center shadow-sm" aria-hidden="true">BP</span>
                    <span class="text-sm sm:text-base truncate">BCR Petcare</span>
                </a>

                <ul class="hidden lg:flex items-center gap-1 list-none">
                    @if (Auth::user()->canAccessAdminWorkspace())
                        <li>
                            <a href="{{ route('admin.dashboard') }}"
                               @if (request()->routeIs('admin.dashboard') || request()->routeIs('admin.index')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                Dashboard
                            </a>
                        </li>
                        @if (Auth::user()->canAccessKasir())
                            <li>
                                <a href="{{ route('admin.pos.index') }}"
                                   @if (request()->routeIs('admin.pos.*')) aria-current="page" @endif
                                   class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                    Kasir POS
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('admin.products.index') }}"
                               @if (request()->routeIs('admin.products.*')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                {{ Auth::user()->isAdmin() ? 'Produk' : 'Katalog Stok' }}
                            </a>
                        </li>
                        @if (Auth::user()->canAccessKasir())
                            <li>
                                <a href="{{ route('admin.transactions.index') }}"
                                   @if (request()->routeIs('admin.transactions.*')) aria-current="page" @endif
                                   class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                    Riwayat
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->isAdmin())
                            <li>
                                <a href="{{ route('admin.users.index') }}"
                                   @if (request()->routeIs('admin.users.*')) aria-current="page" @endif
                                   class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                    Pengguna
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->canAccessDokter())
                            <li>
                                <a href="{{ route('dokter.index') }}"
                                   @if (request()->routeIs('dokter.*')) aria-current="page" @endif
                                   class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                    Panel Dokter
                                </a>
                            </li>
                        @endif
                    @elseif (Auth::user()->isDokter())
                        <li>
                            <a href="{{ route('dokter.index') }}"
                               @if (request()->routeIs('dokter.*')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                Panel Dokter
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('dashboard') }}"
                               @if (request()->routeIs('dashboard')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('pets.index') }}"
                               @if (request()->routeIs('pets.*')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                Hewan Saya
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('consultations.index') }}"
                               @if (request()->routeIs('consultations.*')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                Konsultasi Dokter
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reservations.index') }}"
                               @if (request()->routeIs('reservations.*')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                Reservasi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('medical-records.index') }}"
                               @if (request()->routeIs('medical-records.*')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                Rekam Medis
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('products.catalog') }}"
                               @if (request()->routeIs('products.*')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                                Produk
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('chat.index') }}"
                           @if (request()->routeIs('chat.*')) aria-current="page" @endif
                           class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-[13px] font-medium text-[#55527a] border border-transparent hover:bg-[#e9e5ff]/80 hover:text-[#232142] transition">
                            Konsultasi AI
                        </a>
                    </li>
                </ul>
            </div>

            <div class="hidden lg:flex items-center gap-2 shrink-0">
                <button type="button" class="theme-toggle" data-theme-toggle aria-label="Ganti tema terang atau gelap">
                    <span class="theme-toggle__opt theme-toggle__opt--dark">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                        <span class="sr-only">Aktifkan mode gelap</span>
                    </span>
                    <span class="theme-toggle__opt theme-toggle__opt--light">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                        <span class="sr-only">Aktifkan mode terang</span>
                    </span>
                </button>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold {{ Auth::user()->canAccessAdminWorkspace() || Auth::user()->isDokter() ? 'bg-[#6e56cf] text-white' : 'bg-[#e9e5ff] text-[#4c35b0]' }}">
                    {{ Auth::user()->roleLabel() }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[13px] font-semibold text-[#232142] bg-[#f5f5ff] border border-[#d8d3f2] hover:border-[#6e56cf] transition">
                            <span class="max-w-[130px] truncate">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-[#55527a]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('home')">
                            Halaman Depan
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil Akun
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex lg:hidden items-center gap-2">
                <button type="button" class="theme-toggle" data-theme-toggle aria-label="Ganti tema terang atau gelap">
                    <span class="theme-toggle__opt theme-toggle__opt--dark">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    </span>
                    <span class="theme-toggle__opt theme-toggle__opt--light">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                    </span>
                </button>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ Auth::user()->canAccessAdminWorkspace() || Auth::user()->isDokter() ? 'bg-[#6e56cf] text-white' : 'bg-[#e9e5ff] text-[#4c35b0]' }}">
                    {{ Auth::user()->roleLabel() }}
                </span>
                <button type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-nav-panel"
                        aria-label="Buka menu navigasi"
                        class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#f5f5ff] border border-[#d8d3f2] text-[#232142] hover:bg-[#e9e5ff]">
                    <svg class="w-5 h-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-nav-panel" x-show="open" x-cloak class="lg:hidden mt-3 pt-3 pb-2 px-1 border-t border-[#e0e0f0] space-y-1">
            @if (Auth::user()->canAccessAdminWorkspace())
                <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard') || request()->routeIs('admin.index')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Dashboard</a>
                @if (Auth::user()->canAccessKasir())
                    <a href="{{ route('admin.pos.index') }}" @if (request()->routeIs('admin.pos.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Kasir POS</a>
                @endif
                <a href="{{ route('admin.products.index') }}" @if (request()->routeIs('admin.products.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">{{ Auth::user()->isAdmin() ? 'Produk' : 'Katalog Stok' }}</a>
                @if (Auth::user()->canAccessKasir())
                    <a href="{{ route('admin.transactions.index') }}" @if (request()->routeIs('admin.transactions.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Riwayat Transaksi</a>
                @endif
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" @if (request()->routeIs('admin.users.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Pengguna</a>
                @endif
                @if (Auth::user()->canAccessDokter())
                    <a href="{{ route('dokter.index') }}" @if (request()->routeIs('dokter.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Panel Dokter</a>
                @endif
            @elseif (Auth::user()->isDokter())
                <a href="{{ route('dokter.index') }}" @if (request()->routeIs('dokter.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Panel Dokter</a>
            @else
                <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Beranda</a>
                <a href="{{ route('pets.index') }}" @if (request()->routeIs('pets.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Hewan Saya</a>
                <a href="{{ route('consultations.index') }}" @if (request()->routeIs('consultations.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Konsultasi Dokter</a>
                <a href="{{ route('reservations.index') }}" @if (request()->routeIs('reservations.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Reservasi Klinik</a>
                <a href="{{ route('medical-records.index') }}" @if (request()->routeIs('medical-records.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Rekam Medis</a>
                <a href="{{ route('products.catalog') }}" @if (request()->routeIs('products.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Produk &amp; Stok</a>
            @endif
            <a href="{{ route('chat.index') }}" @if (request()->routeIs('chat.*')) aria-current="page" @endif class="nav-pill block px-3.5 py-2 rounded-xl text-sm font-medium">Konsultasi AI</a>

            <div class="pt-2 mt-2 border-t border-[#e0e0f0] space-y-1">
                <div class="px-3.5 py-1">
                    <div class="text-sm font-semibold text-[#2a2a4a]">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-[#6c6c8a]">{{ Auth::user()->email }}</div>
                </div>
                <a href="{{ route('profile.edit') }}" class="block px-3.5 py-2 rounded-xl text-sm font-medium hover:bg-[#e4dfff]/50">Profil Akun</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3.5 py-2 rounded-xl text-sm font-semibold text-[#e11d48] hover:bg-rose-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>
</header>
