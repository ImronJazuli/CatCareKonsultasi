<x-admin-layout>
  <x-slot name="title">Dashboard Kasir — Cat Care Konsultasi</x-slot>

  <x-slot name="header">
    <div class="flex items-start gap-3.5">
      <span class="m-shape mt-1" style="--m-shape-size: 26px; background: var(--color-5);" aria-hidden="true"></span>
      <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight">Dashboard Kasir Admin</h1>
        <p class="text-sm text-[#55527a]">Ringkasan penjualan hari ini, stok menipis, dan aktivitas transaksi terbaru.</p>
      </div>
    </div>
    <div class="flex flex-wrap gap-2.5">
      <a href="{{ route('admin.products.create') }}" class="m-btn-2"><span class="m-btn__label">+ Tambah Produk</span></a>
      <a href="{{ route('admin.pos.index') }}" class="m-btn"><span class="m-btn__label">Buka Kasir POS</span></a>
    </div>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <section aria-label="Ringkasan hari ini" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <div class="cc-surface-purple p-6 flex flex-col justify-between gap-4">
        <div class="flex items-center justify-between gap-2">
          <p class="text-xs font-semibold uppercase tracking-wider text-white/85">Penjualan Hari Ini</p>
          <span class="m-shape-2" style="--m-shape-size: 16px; background: var(--color-3);" aria-hidden="true"></span>
        </div>
        <p class="text-2xl sm:text-[1.75rem] font-extrabold text-white tabular-nums tracking-tight">
          Rp {{ number_format($todaySales, 0, ',', '.') }}
        </p>
        <p class="text-xs text-white/85">Tanggal {{ now()->format('d M Y') }}</p>
      </div>

      <div class="cc-surface-dark p-6 flex flex-col justify-between gap-4">
        <div class="flex items-center justify-between gap-2">
          <p class="text-xs font-semibold uppercase tracking-wider text-[#d8cffc]">Transaksi Hari Ini</p>
          <span class="m-shape-3" style="--m-shape-size: 16px; background: var(--color-6);" aria-hidden="true"></span>
        </div>
        <p class="text-2xl sm:text-[1.75rem] font-extrabold text-white tabular-nums tracking-tight">
          {{ $todayTransactionsCount }}
        </p>
        <p class="text-xs text-[#d8cffc]/90">Struk tercatat hari ini</p>
      </div>

      <div class="cc-surface-lilac p-6 flex flex-col justify-between gap-4">
        <div class="flex items-center justify-between gap-2">
          <p class="text-xs font-semibold uppercase tracking-wider text-[#55527a]">Stok Menipis (&le; {{ \App\Models\Product::LOW_STOCK_THRESHOLD }})</p>
          <span class="m-shape-5" style="--m-shape-size: 16px; background: var(--color-10);" aria-hidden="true"></span>
        </div>
        <p class="text-2xl sm:text-[1.75rem] font-extrabold {{ $lowStockProducts->isNotEmpty() ? 'text-[#be123c]' : 'text-[#15803d]' }} tabular-nums tracking-tight">
          {{ $lowStockProducts->count() }}
        </p>
        <p class="text-xs text-[#55527a]">Perlu restok segera</p>
      </div>

      <div class="cc-surface p-6 flex flex-col justify-between gap-4">
        <div class="flex items-center justify-between gap-2">
          <p class="text-xs font-semibold uppercase tracking-wider text-[#55527a]">Total Produk</p>
          <span class="m-shape-6" style="--m-shape-size: 16px; background: var(--color-9);" aria-hidden="true"></span>
        </div>
        <p class="text-2xl sm:text-[1.75rem] font-extrabold text-[#232142] tabular-nums tracking-tight">
          {{ $totalProductsCount }}
        </p>
        <p class="text-xs text-[#55527a]">Item terdaftar di katalog</p>
      </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <section class="lg:col-span-5 cc-surface p-6 flex flex-col gap-4">
        <div class="flex items-center justify-between gap-3">
          <div class="flex items-center gap-2.5">
            <span class="m-shape-5" style="--m-shape-size: 14px; background: var(--color-5);" aria-hidden="true"></span>
            <h2 id="low-stock-heading" class="text-lg font-bold text-[#232142]">Peringatan Stok Menipis</h2>
          </div>
          <a href="{{ route('admin.products.index', ['low_stock' => 1]) }}" class="m-link text-xs font-semibold text-[#4c35b0] shrink-0 whitespace-nowrap">
            Lihat semua
          </a>
        </div>

        @if ($lowStockProducts->isEmpty())
          <div class="rounded-2xl bg-[#dcfce7]/80 border border-[#86efac] p-4 text-sm text-[#14532d] font-medium">
            Semua stok produk saat ini dalam kondisi aman (di atas {{ \App\Models\Product::LOW_STOCK_THRESHOLD }} unit).
          </div>
        @else
          <div tabindex="0" role="region" aria-labelledby="low-stock-heading" class="cc-table-wrap">
            <table class="cc-table responsive-stack responsive-stack--compact text-sm">
              <thead>
                <tr>
                  <th>Produk</th>
                  <th>Stok</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($lowStockProducts as $item)
                  <tr>
                    <td data-label="Produk">
                      <div class="min-w-0">
                        <div class="font-semibold text-[#232142]">{{ $item->name }}</div>
                        <div class="text-xs text-[#55527a]">{{ $item->category }}</div>
                      </div>
                    </td>
                    <td data-label="Stok" class="tabular-nums">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $item->stock === 0 ? 'bg-[#fff1f2] text-[#9f1239] border border-[#fda4af]' : 'bg-[#fef3c7] text-[#92400e] border border-[#fcd34d]' }}">
                        {{ $item->stock }}
                      </span>
                    </td>
                    <td data-label="Aksi">
                      <a href="{{ route('admin.products.edit', $item) }}" class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-[#e9e5ff] text-[#4c35b0] hover:bg-[#d8cffc] transition">
                        Restok
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </section>

      <section class="lg:col-span-7 cc-surface p-6 flex flex-col gap-4">
        <div class="flex items-center justify-between gap-3">
          <div class="flex items-center gap-2.5">
            <span class="m-shape-2" style="--m-shape-size: 14px; background: var(--color-6);" aria-hidden="true"></span>
            <h2 id="recent-tx-heading" class="text-lg font-bold text-[#232142]">Transaksi Terbaru</h2>
          </div>
          <a href="{{ route('admin.transactions.index') }}" class="m-link text-xs font-semibold text-[#4c35b0] shrink-0 whitespace-nowrap">
            Semua riwayat
          </a>
        </div>

        @if ($recentTransactions->isEmpty())
          <div class="cc-surface-lilac p-6 text-center text-sm text-[#55527a]">
            Belum ada transaksi tercatat.
            <div class="mt-4">
              <a href="{{ route('admin.pos.index') }}" class="m-btn"><span class="m-btn__label">Buat Transaksi Pertama</span></a>
            </div>
          </div>
        @else
          <div tabindex="0" role="region" aria-labelledby="recent-tx-heading" class="cc-table-wrap">
            <table class="cc-table responsive-stack text-sm">
              <thead>
                <tr>
                  <th>Invoice</th>
                  <th>Metode</th>
                  <th>Total</th>
                  <th>Waktu</th>
                  <th>Struk</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($recentTransactions as $tx)
                  <tr>
                    <td data-label="Invoice" class="font-semibold text-[#232142] tabular-nums">
                      <a href="{{ route('admin.transactions.show', $tx) }}" class="m-link hover:text-[#6e56cf]">
                        {{ $tx->invoice_code }}
                      </a>
                    </td>
                    <td data-label="Metode">
                      <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#e9e5ff] text-[#4c35b0]">
                        {{ $tx->payment_method }}
                      </span>
                    </td>
                    <td data-label="Total" class="font-bold text-[#6e56cf] tabular-nums">
                      Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                    </td>
                    <td data-label="Waktu" class="text-xs text-[#55527a] tabular-nums">
                      {{ $tx->created_at?->format('d/m H:i') }}
                    </td>
                    <td data-label="Struk">
                      <a href="{{ route('admin.transactions.receipt', $tx) }}" class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-[#f5f5ff] border border-[#232142]/15 text-[#232142] hover:bg-[#e9e5ff] transition">
                        Struk
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </section>
    </div>
  </div>
</x-admin-layout>
