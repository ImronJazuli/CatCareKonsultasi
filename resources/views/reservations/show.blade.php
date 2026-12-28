<x-app-layout>
    <x-slot name="title">Detail {{ $reservation->reservation_code }} — BCR Petcare</x-slot>

    @if (!empty($midtransClientKey))
        @push('head')
            <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
        @endpush
    @endif

    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold text-[#6e56cf]">{{ $reservation->reservation_code }} · {{ \App\Models\PracticeSchedule::singleRoomName() }}</p>
            <h1 class="text-xl sm:text-2xl font-bold text-[#2a2a4a] tracking-tight">
                {{ $reservation->pet?->name ?? '-' }} ({{ $reservation->pet?->species ?? '-' }})
            </h1>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('reservations.index') }}" class="btn-catcare-ghost text-sm px-4 py-2">
                &larr; Daftar Reservasi
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @if (session('warning'))
            <div role="status" class="rounded-2xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm font-medium text-amber-900">
                {{ session('warning') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Informasi Utama & Pembayaran -->
            <div class="lg:col-span-2 space-y-6">
                <section class="glass-strong rounded-3xl p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-lg font-bold text-[#2a2a4a]">Status &amp; Jadwal Kunjungan</h2>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#e4dfff] text-[#4c35b0]">
                            {{ $reservation->statusLabel() }}
                        </span>
                    </div>

                    <dl class="grid grid-cols-2 sm:grid-cols-4 gap-3 rounded-2xl bg-white/80 border border-[#e0e0f0] p-4 text-xs">
                        <div>
                            <dt class="text-[#6c6c8a]">Dokter</dt>
                            <dd class="font-bold text-[#2a2a4a] mt-0.5">{{ $reservation->doctor?->name ?? 'Dokter Klinik' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#6c6c8a]">Jadwal</dt>
                            <dd class="font-bold text-[#2a2a4a] mt-0.5 tabular-nums">{{ $reservation->scheduled_at?->format('d M Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-[#6c6c8a]">Check-In Klinik</dt>
                            <dd class="font-bold text-[#2a2a4a] mt-0.5">{{ $reservation->attended_at?->format('d M Y, H:i') ?? 'Belum check-in' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#6c6c8a]">Diperbarui</dt>
                            <dd class="font-bold text-[#2a2a4a] mt-0.5">{{ ($reservation->status_updated_at ?? $reservation->updated_at)?->format('d M Y, H:i') }}</dd>
                        </div>
                    </dl>

                    @if ($reservation->complaint_summary)
                        <div class="rounded-2xl bg-white/75 border border-[#e0e0f0] p-4 text-sm text-[#2a2a4a]">
                            <span class="block text-xs font-bold text-[#59597a] mb-1">Keluhan / Catatan Reservasi</span>
                            {{ $reservation->complaint_summary }}
                        </div>
                    @endif

                    @if ($reservation->medicalRecords()->exists())
                        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex flex-wrap items-center justify-between gap-3">
                            <span class="text-xs font-semibold text-emerald-900">Rekam medis &amp; resep dokter untuk kunjungan ini sudah tersedia.</span>
                            <a href="{{ route('medical-records.show', $reservation->medicalRecords()->first()) }}" class="btn-catcare text-xs px-4 py-2">
                                Lihat Rekam Medis &rarr;
                            </a>
                        </div>
                    @endif
                </section>

                <section class="glass-strong rounded-3xl p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-bold text-[#2a2a4a]">Pembayaran DP &amp; Pelunasan</h2>
                            <p class="text-xs text-[#59597a]">Pembayaran diproses melalui Midtrans Snap Sandbox atau verifikasi manual Admin klinik.</p>
                        </div>
                        <div class="text-right text-xs">
                            <span class="block text-[#59597a]">Total Biaya Konsultasi</span>
                            <strong class="text-base font-extrabold text-[#2a2a4a] tabular-nums">Rp {{ number_format($reservation->total_fee, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Kartu DP -->
                        <div class="rounded-2xl bg-white/85 border border-[#d5d2ec] p-4 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-sm text-[#2a2a4a]">1. Uang Muka (DP)</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $reservation->hasPaidDp() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $reservation->hasPaidDp() ? 'Lunas' : ($dpPayment?->statusLabel() ?? 'Belum Bayar') }}
                                </span>
                            </div>
                            <p class="text-xl font-extrabold text-[#6e56cf] tabular-nums">
                                Rp {{ number_format($reservation->dp_amount, 0, ',', '.') }}
                            </p>
                            @if ($dpPayment)
                                <p class="text-[11px] text-[#59597a] font-mono">{{ $dpPayment->payment_code }}</p>
                            @endif

                            @if (! $reservation->hasPaidDp() && $reservation->status !== \App\Models\Reservation::STATUS_CANCELLED)
                                <form method="POST" action="{{ route('reservations.pay-dp', $reservation) }}">
                                    @csrf
                                    <button type="submit" class="btn-catcare w-full justify-center text-xs py-2.5">
                                        Bayar DP via Midtrans
                                    </button>
                                </form>
                                @if (session('snap_token') && !empty($midtransClientKey))
                                    <button type="button" id="openSnapPopupBtn" class="btn-catcare-ghost w-full justify-center text-xs py-2">
                                        Buka Popup Midtrans Snap
                                    </button>
                                @endif
                            @elseif ($reservation->dp_paid_at)
                                <p class="text-xs text-emerald-700 font-semibold">Dibayar pada {{ $reservation->dp_paid_at->format('d M Y, H:i') }} WIB</p>
                            @endif
                        </div>

                        <!-- Kartu Pelunasan -->
                        <div class="rounded-2xl bg-white/85 border border-[#d5d2ec] p-4 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-sm text-[#2a2a4a]">2. Pelunasan Sisa</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $reservation->hasPaidPelunasan() ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $reservation->hasPaidPelunasan() ? 'Lunas Penuh' : ($finalPayment?->statusLabel() ?? 'Menunggu') }}
                                </span>
                            </div>
                            <p class="text-xl font-extrabold text-[#2a2a4a] tabular-nums">
                                Rp {{ number_format($reservation->remainingBalance(), 0, ',', '.') }}
                            </p>
                            @if ($finalPayment)
                                <p class="text-[11px] text-[#59597a] font-mono">{{ $finalPayment->payment_code }}</p>
                            @endif

                            @if ($reservation->hasPaidDp() && $reservation->remainingBalance() > 0 && $reservation->status !== \App\Models\Reservation::STATUS_CANCELLED)
                                <form method="POST" action="{{ route('reservations.pay-final', $reservation) }}">
                                    @csrf
                                    <button type="submit" class="btn-catcare w-full justify-center text-xs py-2.5">
                                        Bayar Pelunasan via Midtrans
                                    </button>
                                </form>
                            @elseif ($reservation->hasPaidPelunasan())
                                <p class="text-xs text-emerald-700 font-semibold">Seluruh biaya konsultasi telah lunas.</p>
                            @else
                                <p class="text-xs text-[#59597a]">Terbuka setelah pembayaran DP terverifikasi.</p>
                            @endif
                        </div>
                    </div>

                    @if (!in_array($reservation->status, [\App\Models\Reservation::STATUS_CHECKED_IN, \App\Models\Reservation::STATUS_IN_PROGRESS, \App\Models\Reservation::STATUS_COMPLETED, \App\Models\Reservation::STATUS_CANCELLED], true))
                        <form method="POST" action="{{ route('reservations.cancel', $reservation) }}" class="pt-2 border-t border-[#e0e0f0] flex justify-end">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">
                                Batalkan Reservasi Ini
                            </button>
                        </form>
                    @endif
                </section>
            </div>

            <!-- Kartu QR Code Check-In (Light Lavender — Tanpa Biru Gelap! Hanya Terbit Setelah DP Lunas) -->
            <aside class="space-y-6">
                <section class="rounded-[26px] bg-[#e9e5ff] border-2 {{ $reservation->canShowQr() && $qrSvg ? 'border-[#8fd4c1]' : 'border-[#d8d3f2]' }} p-6 text-center space-y-4 shadow-sm">
                    <img src="{{ asset('images/stickers/QRCheckIn.svg') }}" alt="" width="44" height="44" class="cc-mascot w-11 h-11 object-contain mx-auto" aria-hidden="true" />
                    <h2 class="text-lg font-bold text-[#232142]">QR Code Check-In Klinik</h2>

                    @if ($reservation->canShowQr() && $qrSvg)
                        <div class="inline-block p-4 rounded-2xl bg-white border border-[#dcd8f5] shadow-sm">
                            <div class="w-48 h-48 mx-auto [&>svg]:w-full [&>svg]:h-full">
                                {!! $qrSvg !!}
                            </div>
                        </div>
                        <div class="space-y-1">
                            <span class="block text-xs text-[#55527a]">Kode Reservasi &amp; Token</span>
                            <code class="inline-block px-3 py-1 rounded-full bg-white border border-[#dcd8f5] text-[#4c35b0] text-xs font-mono font-bold select-all">
                                {{ $reservation->qr_token }}
                            </code>
                            <p class="text-[11px] text-[#55527a] pt-1 leading-relaxed">
                                Tunjukkan QR Code ini kepada Admin di klinik saat tiba untuk konfirmasi kehadiran.
                            </p>
                        </div>
                        <div class="pt-2">
                            <a href="{{ route('reservations.qr', $reservation) }}" target="_blank" rel="noopener" class="inline-flex items-center px-4 py-2 rounded-full bg-white border border-[#c8c2e8] text-[#232142] hover:border-[#6e56cf] text-xs font-bold transition shadow-sm">
                                Buka / Unduh SVG QR
                            </a>
                        </div>
                    @else
                        <div class="rounded-2xl bg-white/95 border border-dashed border-[#fcd34d] p-6 space-y-2">
                            <p class="text-sm font-bold text-[#92400e]">QR Code Belum Diterbitkan</p>
                            <p class="text-xs text-[#55527a] leading-relaxed">
                                Sesuai aturan klinik, QR Code check-in hanya terbit otomatis setelah pembayaran DP sebesar
                                <strong class="text-[#232142]">Rp {{ number_format($reservation->dp_amount, 0, ',', '.') }}</strong> terverifikasi Lunas.
                            </p>
                        </div>
                    @endif
                </section>
            </aside>
        </div>
    </div>

    @if (session('snap_token') && !empty($midtransClientKey))
        @push('scripts')
            <script>
                document.getElementById('openSnapPopupBtn')?.addEventListener('click', () => {
                    if (window.snap) {
                        window.snap.pay(@json(session('snap_token')));
                    }
                });
            </script>
        @endpush
    @endif
</x-app-layout>
