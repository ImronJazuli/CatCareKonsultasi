<header class="app-navbar no-print sticky top-0 z-40 pt-3 px-4 sm:px-6 lg:px-8">
    <nav x-data="{ open: false }" aria-label="Navigasi utama" class="max-w-7xl mx-auto glass-strong rounded-full px-4 sm:px-5 py-2">
        <div class="flex items-center justify-between gap-3 min-h-[46px]">
            <div class="flex items-center gap-3 sm:gap-5 min-w-0">
                <a href="{{ Auth::user()->isDokter() ? route('dokter.index') : (Auth::user()->canAccessAdminWorkspace() ? route('admin.dashboard') : route('dashboard')) }}"
                   class="inline-flex items-center gap-2 shrink-0 font-bold text-[#2a2a4a] tracking-tight">
                    <x-application-logo class="w-8 h-8" />
                    <span class="text-sm sm:text-base truncate">Cat Care</span>
                </a>

                <ul class="hidden md:flex items-center gap-1.5 list-none">
                    @if (Auth::user()->canAccessAdminWorkspace())
                        <li>
                            <a href="{{ route('admin.dashboard') }}"
                               @if (request()->routeIs('admin.dashboard') || request()->routeIs('admin.index')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium text-[#2a2a4a] border border-transparent hover:bg-[#e4dfff]/70 transition">
                                Dashboard
                            </a>
                        </li>
                        @if (Auth::user()->canAccessKasir())
                            <li>
                                <a href="{{ route('admin.pos.index') }}"
                                   @if (request()->routeIs('admin.pos.*')) aria-current="page" @endif
                                   class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium text-[#2a2a4a] border border-transparent hover:bg-[#e4dfff]/70 transition">
                                    Kasir POS
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('admin.products.index') }}"
                               @if (request()->routeIs('admin.products.*')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium text-[#2a2a4a] border border-transparent hover:bg-[#e4dfff]/70 transition">
                                {{ Auth::user()->isAdmin() ? 'Produk' : 'Katalog Stok' }}
                            </a>
                        </li>
                        @if (Auth::user()->canAccessKasir())
                            <li>
                                <a href="{{ route('admin.transactions.index') }}"
                                   @if (request()->routeIs('admin.transactions.*')) aria-current="page" @endif
                                   class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium text-[#2a2a4a] border border-transparent hover:bg-[#e4dfff]/70 transition">
                                    Riwayat
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->isAdmin())
                            <li>
                                <a href="{{ route('admin.users.index') }}"
                                   @if (request()->routeIs('admin.users.*')) aria-current="page" @endif
                                   class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium text-[#2a2a4a] border border-transparent hover:bg-[#e4dfff]/70 transition">
                                    Pengguna
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->canAccessDokter())
                            <li>
                                <a href="{{ route('dokter.index') }}"
                                   @if (request()->routeIs('dokter.*')) aria-current="page" @endif
                                   class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium text-[#2a2a4a] border border-transparent hover:bg-[#e4dfff]/70 transition">
                                    Panel Dokter
                                </a>
                            </li>
                        @endif
                    @elseif (Auth::user()->isDokter())
                        <li>
                            <a href="{{ route('dokter.index') }}"
                               @if (request()->routeIs('dokter.*')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium text-[#2a2a4a] border border-transparent hover:bg-[#e4dfff]/70 transition">
                                Panel Dokter
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('dashboard') }}"
                               @if (request()->routeIs('dashboard')) aria-current="page" @endif
                               class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium text-[#2a2a4a] border border-transparent hover:bg-[#e4dfff]/70 transition">
                                Beranda
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('chat.index') }}"
                           @if (request()->routeIs('chat.*')) aria-current="page" @endif
                           class="nav-pill inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-medium text-[#2a2a4a] border border-transparent hover:bg-[#e4dfff]/70 transition">
                            Konsultasi AI
                        </a>
                    </li>
                </ul>
            </div>

            <div class="hidden md:flex items-center gap-2.5 shrink-0">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ Auth::user()->canAccessAdminWorkspace() || Auth::user()->isDokter() ? 'bg-[#6e56cf] text-white' : 'bg-[#e4dfff] text-[#4c35b0]' }}">
                    {{ Auth::user()->roleLabel() }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold text-[#2a2a4a] bg-white/75 border border-[#d5d2ec] hover:border-[#6e56cf] transition">
                            <span class="max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-[#6c6c8a]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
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

            <div class="flex md:hidden items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ Auth::user()->canAccessAdminWorkspace() || Auth::user()->isDokter() ? 'bg-[#6e56cf] text-white' : 'bg-[#e4dfff] text-[#4c35b0]' }}">
                    {{ Auth::user()->roleLabel() }}
                </span>
                <button type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-nav-panel"
                        aria-label="Buka menu navigasi"
                        class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/75 border border-[#d5d2ec] text-[#2a2a4a] hover:bg-[#e4dfff]">
                    <svg class="w-5 h-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-nav-panel" x-show="open" x-cloak class="md:hidden mt-3 pt-3 pb-2 border-t border-[#e0e0f0] space-y-1.5">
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
