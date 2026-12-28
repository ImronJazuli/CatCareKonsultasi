<x-app-layout>
    <x-slot name="title">Reservasi Klinik — BCR Petcare</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3.5">
            <img src="{{ asset('images/mascots/Boba_CheckupCalm.svg') }}" alt="Boba" title="Klik Boba!" width="52" height="52" class="cc-mascot cc-mascot--alt w-[52px] h-[52px] object-contain shrink-0 hidden sm:block" />
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight" data-cc-motion="rise" data-cc-split="lines">
                    Reservasi Kunjungan Klinik
                </h1>
                <p class="text-sm text-[#55527a]">Jadwalkan kunjungan di {{ config('catcare.clinic_room_name', 'Ruang Pemeriksaan Klinik') }}, bayar DP, dan dapatkan QR Code check-in.</p>
            </div>
        </div>
        <x-selection-button variant="mint" :href="route('reservations.create')" class="shrink-0">
            Buat Reservasi
        </x-selection-button>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @if ($reservations instanceof \Illuminate\Contracts\Pagination\Paginator ? $reservations->isEmpty() : $reservations->isEmpty())
            <section class="cc-card p-10 text-center flex flex-col items-center gap-4">
                <div class="w-48 h-24 rounded-2xl bg-[#e9e5ff] border border-[#dcd8f5] flex items-end justify-center gap-1.5 p-2">
                    <img src="{{ asset('images/stickers/CatCarrier.svg') }}" alt="" width="40" height="40" class="cc-mascot w-10 h-10 object-contain self-center" aria-hidden="true" />
                    <img src="{{ asset('images/mascots/Mochi_Default.svg') }}" alt="Mochi" title="Klik Mochi!" width="68" height="68" class="cc-mascot w-[68px] h-[68px] object-contain" />
                    <img src="{{ asset('images/mascots/Boba_CheckupCalm.svg') }}" alt="Boba" title="Klik Boba!" width="64" height="64" class="cc-mascot cc-mascot--alt w-16 h-16 object-contain" />
                </div>
                <h2 class="text-lg font-bold text-[#232142]">Belum ada reservasi kunjungan klinik</h2>
                <p class="text-sm text-[#55527a] max-w-md mx-auto">
                    Pilih dokter hewan dan slot praktik tersedia. QR Code check-in otomatis diterbitkan setelah pembayaran DP terkonfirmasi.
                </p>
                <x-selection-button variant="mint" :href="route('reservations.create')">
                    Buat Reservasi Pertama
                </x-selection-button>
            </section>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5" data-cc-items=".rsv-card">
                @foreach ($reservations as $rsv)
                    @php
                        $badgeColor = match($rsv->status) {
                            \App\Models\Reservation::STATUS_CONFIRMED => 'bg-[#E4F6F0] text-[#134e4a]',
                            \App\Models\Reservation::STATUS_CHECKED_IN, \App\Models\Reservation::STATUS_IN_PROGRESS => 'bg-[#dbeafe] text-[#1e3a8a]',
                            \App\Models\Reservation::STATUS_COMPLETED => 'bg-[#e9e5ff] text-[#4c35b0]',
                            \App\Models\Reservation::STATUS_CANCELLED => 'bg-[#ffe4e6] text-[#881337]',
                            default => 'bg-[#fef3c7] text-[#92400e]',
                        };
                    @endphp
                    <article class="rsv-card cc-stagger cc-card {{ $rsv->canShowQr() ? 'border-[#8fd4c1]' : '' }} p-5 flex flex-col justify-between gap-4 hover:shadow-lg transition" data-cc-motion="card">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="font-bold text-[#4c35b0]">{{ $rsv->reservation_code }}</span>
                                <span class="px-2.5 py-0.5 rounded-full font-bold {{ $badgeColor }}">
                                    {{ $rsv->canShowQr() ? 'DP Lunas · QR Terbit' : $rsv->statusLabel() }}
                                </span>
                            </div>

                            <div class="flex items-center gap-3">
                                @php
                                    $rsvAvatar = $rsv->pet
                                        ? $rsv->pet->avatarUrl()
                                        : \App\Models\Pet::resolvePoolAvatar('Kucing', (string) $rsv->reservation_code, null, null, (int) $rsv->id)['url'];
                                @endphp
                                <img src="{{ $rsvAvatar }}" alt="{{ $rsv->pet?->name ?? 'Hewan' }}" width="48" height="48" loading="lazy" class="w-12 h-12 rounded-full object-cover border border-[#dcd8f5] shrink-0" />
                                <div class="min-w-0">
                                    <h2 class="text-base font-bold text-[#232142]">
                                        {{ $rsv->pet?->name ?? '-' }} ({{ $rsv->pet?->species ?? '-' }})
                                    </h2>
                                    <p class="text-xs text-[#55527a]">
                                        Dokter: <strong class="text-[#232142]">{{ $rsv->doctor?->name ?? 'Dokter Klinik' }}</strong>
                                    </p>
                                    <p class="text-xs text-[#55527a] mt-0.5">
                                        Jadwal: <strong class="text-[#232142] tabular-nums">{{ $rsv->scheduled_at?->format('d M Y, H:i') }} WIB</strong>
                                        &middot; {{ \App\Models\PracticeSchedule::singleRoomName() }}
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 rounded-2xl bg-[#f5f5ff] border border-[#e2dff4] p-3 text-xs">
                                <div>
                                    <span class="block text-[10px] text-[#55527a]">DP</span>
                                    <strong class="font-bold text-[#232142] tabular-nums">Rp {{ number_format($rsv->dp_amount, 0, ',', '.') }}</strong>
                                </div>
                                <div>
                                    <span class="block text-[10px] text-[#55527a]">Sisa Tagihan</span>
                                    <strong class="font-bold text-[#232142] tabular-nums">Rp {{ number_format($rsv->remainingBalance(), 0, ',', '.') }}</strong>
                                </div>
                                <div>
                                    <span class="block text-[10px] text-[#55527a]">QR Check-In</span>
                                    <strong class="font-bold {{ $rsv->canShowQr() ? 'text-[#0d9488]' : 'text-[#92400e]' }}">
                                        {{ $rsv->canShowQr() ? 'Aktif' : 'Belum Terbit' }}
                                    </strong>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-[#e8e5f6] flex items-center justify-between gap-2">
                            <span class="text-[11px] text-[#55527a]">
                                Diperbarui {{ ($rsv->status_updated_at ?? $rsv->updated_at)?->format('d M Y, H:i') }}
                            </span>
                            <a href="{{ route('reservations.show', $rsv) }}" class="btn-catcare text-xs px-4 py-2">
                                {{ $rsv->canShowQr() ? 'Lihat QR & Detail →' : 'Detail & Bayar DP →' }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($reservations instanceof \Illuminate\Contracts\Pagination\Paginator)
                <div>{{ $reservations->links() }}</div>
            @endif
        @endif
    </div>
</x-app-layout>
