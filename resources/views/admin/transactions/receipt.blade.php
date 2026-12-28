<x-admin-layout>
  <x-slot name="title">Struk {{ $transaction->invoice_code }} — BCR Petcare</x-slot>

  <div class="max-w-xl mx-auto px-4 py-8 space-y-5">
    <div class="no-print cc-surface-lilac flex flex-wrap items-center justify-between gap-2.5 p-4">
      <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.pos.index') }}" class="m-btn-2"><span class="m-btn__label">+ Kasir Baru</span></a>
        <a href="{{ route('admin.transactions.index') }}" class="m-btn-2"><span class="m-btn__label">Riwayat</span></a>
        <a href="{{ route('admin.transactions.show', $transaction) }}" class="m-btn-2"><span class="m-btn__label">Detail</span></a>
      </div>
      <button type="button" onclick="window.print()" class="m-btn">
        <span class="m-btn__label">Cetak Struk</span>
      </button>
    </div>

    <article class="print-receipt cc-surface p-6 sm:p-7 text-[#232142] font-mono text-xs sm:text-[13px] leading-relaxed">
      <header class="text-center pb-4 border-b border-dashed border-[#8f89b8]">
        <h1 class="font-sans text-lg font-extrabold tracking-tight text-[#232142]">CAT CARE KONSULTASI</h1>
        <p class="text-[11px] text-[#55527a]">Klinik Skrining &amp; Pet Shop Kucing &amp; Anjing</p>
        <p class="text-[11px] text-[#55527a]">Struk Pembayaran Resmi</p>
      </header>

      <dl class="py-3 border-b border-dashed border-[#8f89b8] space-y-1 text-[12px]">
        <div class="flex justify-between gap-2">
          <dt class="text-[#55527a]">No. Invoice</dt>
          <dd class="font-bold tabular-nums">{{ $transaction->invoice_code }}</dd>
        </div>
        <div class="flex justify-between gap-2">
          <dt class="text-[#55527a]">Tanggal</dt>
          <dd class="tabular-nums">{{ $transaction->created_at?->format('d/m/Y H:i') }} WIB</dd>
        </div>
        <div class="flex justify-between gap-2">
          <dt class="text-[#55527a]">Kasir</dt>
          <dd>{{ $transaction->user?->name ?? '-' }}</dd>
        </div>
        <div class="flex justify-between gap-2">
          <dt class="text-[#55527a]">Pelanggan</dt>
          <dd>{{ $transaction->customer_name ?: 'Umum' }}</dd>
        </div>
        <div class="flex justify-between gap-2">
          <dt class="text-[#55527a]">Pembayaran</dt>
          <dd class="font-bold">{{ $transaction->payment_method }}</dd>
        </div>
      </dl>

      <div class="py-3 border-b border-dashed border-[#8f89b8] space-y-2">
        @foreach ($transaction->items as $item)
          <div>
            <div class="font-bold text-[#232142]">{{ $item->product_name }}</div>
            <div class="flex justify-between text-[12px] text-[#55527a] tabular-nums">
              <span>{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
              <span class="font-semibold text-[#232142]">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
          </div>
        @endforeach
      </div>

      <dl class="py-3 space-y-1.5 text-[12px] tabular-nums">
        <div class="flex justify-between text-sm font-extrabold text-[#232142]">
          <dt>TOTAL</dt>
          <dd>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</dd>
        </div>
        <div class="flex justify-between">
          <dt class="text-[#55527a]">BAYAR ({{ $transaction->payment_method }})</dt>
          <dd>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</dd>
        </div>
        <div class="flex justify-between font-bold">
          <dt>KEMBALIAN</dt>
          <dd>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</dd>
        </div>
      </dl>

      @if ($transaction->notes)
        <p class="pt-2 border-t border-dashed border-[#8f89b8] text-[11px] text-[#55527a]">
          Catatan: {{ $transaction->notes }}
        </p>
      @endif

      <footer class="pt-4 mt-2 border-t border-dashed border-[#8f89b8] text-center text-[11px] text-[#55527a]">
        <p class="font-semibold text-[#232142]">Terima kasih atas kunjungan Anda!</p>
        <p>Semoga anabul selalu sehat &amp; ceria.</p>
      </footer>
    </article>
  </div>
</x-admin-layout>
