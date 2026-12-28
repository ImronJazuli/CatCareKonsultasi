<header id="admin-nav" class="no-print">
  <div class="nav__bar">
    <a href="{{ route('admin.dashboard') }}"
       class="nav__logo"
       aria-label="BCR Petcare Admin, kembali ke beranda panel">
      <span class="nav__mark" aria-hidden="true">
        <x-application-logo />
      </span>
      <span class="nav__word" aria-hidden="true">
        BCR Petcare
        <span>{{ Auth::user()->isAdmin() ? 'admin panel' : 'kasir panel' }}</span>
      </span>
    </a>

    <nav class="nav__menu" aria-label="Navigasi admin">
      @if (Auth::user()->canAccessAdminWorkspace())
        <a href="{{ route('admin.dashboard') }}"
           @if (request()->routeIs('admin.dashboard') || request()->routeIs('admin.index')) aria-current="page" @endif
           class="m-link-2">
          Dashboard
        </a>
        @if (Auth::user()->canAccessKasir())
          <a href="{{ route('admin.pos.index') }}"
             @if (request()->routeIs('admin.pos.*')) aria-current="page" @endif
             class="m-link-2">
            Kasir POS
          </a>
        @endif
        <a href="{{ route('admin.products.index') }}"
           @if (request()->routeIs('admin.products.*')) aria-current="page" @endif
           class="m-link-2">
          {{ Auth::user()->isAdmin() ? 'Produk' : 'Katalog Stok' }}
        </a>
        @if (Auth::user()->canAccessKasir())
          <a href="{{ route('admin.transactions.index') }}"
             @if (request()->routeIs('admin.transactions.*')) aria-current="page" @endif
             class="m-link-2">
            Riwayat
          </a>
        @endif
        @if (Auth::user()->isAdmin())
          <a href="{{ route('admin.users.index') }}"
             @if (request()->routeIs('admin.users.*')) aria-current="page" @endif
             class="m-link-2">
            Pengguna
          </a>
        @endif
      @endif
      <a href="{{ route('chat.index') }}"
         @if (request()->routeIs('chat.*')) aria-current="page" @endif
         class="m-link-2">
        Konsultasi AI
      </a>
    </nav>

    <div class="nav__right">
      <span class="nav__role">
        {{ Auth::user()->roleLabel() }}
      </span>

      <x-dropdown align="right" width="48">
        <x-slot name="trigger">
          <button type="button"
                  class="inline-flex items-center gap-1.5 min-h-[40px] px-3.5 rounded-full text-sm font-semibold text-[#232142] bg-white/95 border border-[#232142]/15 hover:border-[#6e56cf] transition shadow-sm">
            <span class="max-w-[140px] truncate">{{ Auth::user()->name }}</span>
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

    <button class="nav__toggle" id="admin-nav-open" type="button" aria-expanded="false" aria-controls="admin-nav-drawer">
      <span class="nav__bars" aria-hidden="true"><i></i><i></i></span>
      <span>Menu</span>
    </button>
  </div>
</header>

<dialog class="nav-drawer no-print" id="admin-nav-drawer" aria-label="Menu navigasi admin">
  <div class="nav-drawer__scroller">
    <nav class="nav-drawer__sheet" aria-label="Navigasi seluler admin">
      <div class="nav-drawer__top">
        <div>
          <div class="font-bold text-lg tracking-tight">BCR Petcare</div>
          <div class="text-xs text-white/85">{{ Auth::user()->name }} &middot; {{ Auth::user()->roleLabel() }}</div>
        </div>
        <button class="nav-drawer__close" id="admin-nav-close" type="button" aria-label="Tutup menu" autofocus>Tutup</button>
      </div>

      <div class="nav-drawer__links">
        @if (Auth::user()->canAccessAdminWorkspace())
          <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard') || request()->routeIs('admin.index')) aria-current="page" @endif>Dashboard</a>
          @if (Auth::user()->canAccessKasir())
            <a href="{{ route('admin.pos.index') }}" @if (request()->routeIs('admin.pos.*')) aria-current="page" @endif>Kasir POS</a>
          @endif
          <a href="{{ route('admin.products.index') }}" @if (request()->routeIs('admin.products.*')) aria-current="page" @endif>{{ Auth::user()->isAdmin() ? 'Kelola Produk' : 'Katalog Stok' }}</a>
          @if (Auth::user()->canAccessKasir())
            <a href="{{ route('admin.transactions.index') }}" @if (request()->routeIs('admin.transactions.*')) aria-current="page" @endif>Riwayat Transaksi</a>
          @endif
          @if (Auth::user()->isAdmin())
            <a href="{{ route('admin.users.index') }}" @if (request()->routeIs('admin.users.*')) aria-current="page" @endif>Kelola Pengguna</a>
          @endif
        @endif
        <a href="{{ route('chat.index') }}" @if (request()->routeIs('chat.*')) aria-current="page" @endif>Konsultasi AI</a>
        <a href="{{ route('home') }}">Halaman Depan</a>
        <a href="{{ route('profile.edit') }}">Profil Akun</a>
      </div>

      <div class="nav-drawer__footer">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="m-btn-3 w-full" style="background: #ffffff; color: #232142;">
            <span class="m-btn__label">Keluar</span>
          </button>
        </form>
      </div>
    </nav>
  </div>
</dialog>

@push('scripts')
<script>
(() => {
  const drawer = document.getElementById('admin-nav-drawer');
  const openBtn = document.getElementById('admin-nav-open');
  const closeBtn = document.getElementById('admin-nav-close');
  const scroller = drawer?.querySelector('.nav-drawer__scroller');
  const sheet = drawer?.querySelector('.nav-drawer__sheet');
  if (!drawer || !openBtn || !closeBtn || !scroller || !sheet) return;

  let isOpening = false;
  async function openDrawer() {
    isOpening = true;
    drawer.showModal();
    if (!CSS.supports('scroll-initial-target', 'nearest')) {
      scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'instant' });
      await new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r)));
    }
    scroller.scrollTo({ left: 0, behavior: 'auto' });
    isOpening = false;
  }
  function closeDrawer() {
    if (!drawer.open) return;
    scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'auto' });
  }
  const threshold = Math.max(0.01, 1 / Math.max(window.innerWidth, 320));
  const observer = new IntersectionObserver((entries) => {
    const entry = entries.at(-1);
    if (!entry) return;
    if (entry.intersectionRatio < threshold && !isOpening && drawer.open) {
      drawer.close();
      openBtn.setAttribute('aria-expanded', 'false');
    }
    if (entry.intersectionRatio >= 0.99) {
      openBtn.setAttribute('aria-expanded', 'true');
    }
  }, { root: drawer, threshold: [threshold, 0.99] });
  observer.observe(sheet);

  if (!CSS.supports('animation-timeline: scroll()')) {
    scroller.addEventListener('scroll', () => {
      const ratio = Math.max(0, Math.min(1, 1 - scroller.scrollLeft / Math.max(1, sheet.offsetWidth)));
      drawer.style.setProperty('--drawer-backdrop', String(ratio));
    }, { passive: true });
  }

  openBtn.addEventListener('click', openDrawer);
  closeBtn.addEventListener('click', closeDrawer);
  sheet.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeDrawer));
  drawer.addEventListener('click', (event) => { if (!sheet.contains(event.target)) closeDrawer(); });
  drawer.addEventListener('cancel', (event) => {
    if (event.cancelable) {
      event.preventDefault();
      closeDrawer();
    }
  });
  drawer.addEventListener('close', () => openBtn.setAttribute('aria-expanded', 'false'));
})();
</script>
@endpush
