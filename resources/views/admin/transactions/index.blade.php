<x-admin-layout>
  <x-slot name="title">Riwayat Transaksi — Cat Care Konsultasi</x-slot>

  <x-slot name="header">
    <div class="flex items-start gap-3.5">
      <span class="m-shape-2 mt-1" style="--m-shape-size: 22px; background: var(--color-5);" aria-hidden="true"></span>
      <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight">Riwayat Transaksi Kasir</h1>
        <p class="text-sm text-[#55527a]">Telusuri nota penjualan, detail item, dan cetak ulang struk.</p>
      </div>
    </div>
    <a href="{{ route('admin.pos.index') }}" class="m-btn"><span class="m-btn__label">+ Transaksi Baru</span></a>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <section class="cc-surface-lilac p-4 sm:p-5">
      <search>
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
          <div class="sm:col-span-5">
            <label for="search" class="block text-xs font-semibold text-[#232142] mb-1">Cari Invoice / Pembeli</label>
            <input type="search" id="search" name="search" value="{{ $search }}"
                   placeholder="Kode invoice CC-... atau nama pembeli"
                   class="cc-input" />
          </div>

          <div class="sm:col-span-3">
            <label for="payment_method" class="block text-xs font-semibold text-[#232142] mb-1">Metode Bayar</label>
            <select id="payment_method" name="payment_method" class="cc-input">
              <option value="">Semua Metode</option>
              @foreach ($paymentMethods as $method)
                <option value="{{ $method }}" @selected($paymentMethod === $method)>{{ $method }}</option>
              @endforeach
            </select>
          </div>

          <div class="sm:col-span-2">
            <label for="date" class="block text-xs font-semibold text-[#232142] mb-1">Tanggal</label>
            <input type="date" id="date" name="date" value="{{ $date }}" class="cc-input" />
          </div>

          <div class="sm:col-span-2 flex gap-2">
            <button type="submit" class="m-btn flex-1"><span class="m-btn__label">Filter</span></button>
            @if ($search !== '' || $paymentMethod !== '' || $date !== '')
              <a href="{{ route('admin.transactions.index') }}" class="m-btn-2"><span class="m-btn__label">Reset</span></a>
            @endif
          </div>
        </form>
      </search>
    </section>

    <section class="cc-surface p-4 sm:p-6 space-y-4">
      <h2 id="tx-table-heading" class="sr-only">Daftar Riwayat Transaksi</h2>

      @if ($transactions->isEmpty())
        <div class="cc-surface-lilac p-8 text-center text-sm text-[#55527a]">
          Belum ada transaksi yang sesuai filter.
        </div>
      @else
        <div tabindex="0" role="region" aria-labelledby="tx-table-heading" class="cc-table-wrap">
          <table class="cc-table responsive-stack text-sm">
            <thead>
              <tr>
                <th>Kode Invoice</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Pembeli</th>
                <th>Metode</th>
                <th>Total</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($transactions as $tx)
                <tr>
                  <td data-label="Invoice" class="font-bold text-[#232142] tabular-nums">
                    {{ $tx->invoice_code }}
                  </td>
                  <td data-label="Tanggal" class="text-xs text-[#55527a] tabular-nums">
                    {{ $tx->created_at?->format('d M Y, H:i') }}
                  </td>
                  <td data-label="Kasir">
                    {{ $tx->user?->name ?? '-' }}
                  </td>
                  <td data-label="Pembeli">
                    {{ $tx->customer_name ?: 'Umum' }}
                  </td>
                  <td data-label="Metode">
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#e9e5ff] text-[#4c35b0]">
                      {{ $tx->payment_method }}
                    </span>
                  </td>
                  <td data-label="Total" class="font-bold text-[#6e56cf] tabular-nums">
                    Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                  </td>
                  <td data-label="Aksi">
                    <div class="inline-flex items-center gap-2">
                      <a href="{{ route('admin.transactions.show', $tx) }}"
                         class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#e9e5ff] text-[#4c35b0] hover:bg-[#d8cffc] transition">
                        Detail
                      </a>
                      <a href="{{ route('admin.transactions.receipt', $tx) }}"
                         class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#f5f5ff] border border-[#232142]/15 text-[#232142] hover:bg-[#e9e5ff] transition">
                        Struk
                      </a>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="pt-2">
          {{ $transactions->links('vendor.pagination.catcare') }}
        </div>
      @endif
    </section>
  </div>
</x-admin-layout>
