<x-admin-layout>
  <x-slot name="title">Detail Transaksi {{ $transaction->invoice_code }} — BCR Petcare</x-slot>

  <x-slot name="header">
    <div class="flex items-start gap-3.5">
      <span class="m-shape-5 mt-1" style="--m-shape-size: 22px; background: var(--color-5);" aria-hidden="true"></span>
      <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight tabular-nums">{{ $transaction->invoice_code }}</h1>
        <p class="text-sm text-[#55527a]">Dicatat pada {{ $transaction->created_at?->format('d M Y, H:i:s') }} WIB</p>
      </div>
    </div>
    <div class="flex flex-wrap gap-2.5">
      <a href="{{ route('admin.transactions.index') }}" class="m-btn-2"><span class="m-btn__label">Kembali</span></a>
      <a href="{{ route('admin.transactions.receipt', $transaction) }}" class="m-btn"><span class="m-btn__label">Lihat &amp; Cetak Struk</span></a>
    </div>
  </x-slot>

  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <section class="cc-surface-dark p-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-sm">
      <div>
        <p class="text-xs text-[#d8cffc] font-semibold uppercase tracking-wider">Kasir</p>
        <p class="mt-1 font-bold text-white">{{ $transaction->user?->name ?? '-' }}</p>
      </div>
      <div>
        <p class="text-xs text-[#d8cffc] font-semibold uppercase tracking-wider">Pembeli</p>
        <p class="mt-1 font-bold text-white">{{ $transaction->customer_name ?: 'Umum' }}</p>
      </div>
      <div>
        <p class="text-xs text-[#d8cffc] font-semibold uppercase tracking-wider">Metode Bayar</p>
        <p class="mt-1 font-bold text-[#9ec2ff]">{{ $transaction->payment_method }}</p>
      </div>
      <div>
        <p class="text-xs text-[#d8cffc] font-semibold uppercase tracking-wider">Catatan</p>
        <p class="mt-1 text-white/90">{{ $transaction->notes ?: '-' }}</p>
      </div>
    </section>

    <section class="cc-surface p-6 space-y-5">
      <div class="flex items-center gap-2.5">
        <span class="m-shape-2" style="--m-shape-size: 14px; background: var(--color-5);" aria-hidden="true"></span>
        <h2 id="tx-items-heading" class="text-lg font-bold text-[#232142]">Rincian Produk</h2>
      </div>

      <div tabindex="0" role="region" aria-labelledby="tx-items-heading" class="cc-table-wrap">
        <table class="cc-table responsive-stack text-sm">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Harga Satuan</th>
              <th>Qty</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($transaction->items as $item)
              <tr>
                <td data-label="Produk" class="font-semibold text-[#232142]">
                  {{ $item->product_name }}
                </td>
                <td data-label="Harga" class="tabular-nums">
                  Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                </td>
                <td data-label="Qty" class="tabular-nums">
                  {{ $item->quantity }}
                </td>
                <td data-label="Subtotal" class="font-bold text-[#232142] tabular-nums">
                  Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="ml-auto max-w-sm cc-surface-lilac p-5 space-y-2 text-sm">
        <div class="flex justify-between">
          <span class="text-[#55527a]">Total Belanja</span>
          <span class="font-extrabold text-[#232142] tabular-nums">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-[#55527a]">Dibayar ({{ $transaction->payment_method }})</span>
          <span class="font-semibold text-[#232142] tabular-nums">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
        </div>
        <div class="pt-2 border-t border-[#232142]/15 flex justify-between">
          <span class="font-semibold text-[#232142]">Kembalian</span>
          <span class="font-extrabold text-[#15803d] tabular-nums">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>
      </div>
    </section>
  </div>
</x-admin-layout>
