<x-app-layout>
    <x-slot name="title">Beranda — BCR Petcare</x-slot>

    @php
        $userPets = $pets ?? collect();
        $hasPets = $userPets->isNotEmpty();
        $firstName = \Illuminate\Support\Str::of(Auth::user()->name)->before(' ')->toString();
        $petNamesSummary = $userPets->take(2)->pluck('name')->implode(' & ');
        if ($userPets->count() > 2) {
            $petNamesSummary .= ' +' . ($userPets->count() - 2);
        }
        $activeRes = $activeReservation ?? null;
        $latestCon = $latestConsultation ?? ($consultations ?? collect())->first();
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-7">
        @if (! $hasPets)
            {{-- STATE B: PELANGGAN BARU (0 HEWAN TERDAFTAR — KARTU AJAKAN RINGAN) --}}
            <section aria-labelledby="onboarding-pet-heading"
                     class="rounded-[28px] bg-white border-2 border-[#6e56cf] p-5 sm:p-7 shadow-[0_14px_36px_rgba(110,86,207,0.11)] flex flex-col lg:flex-row items-center gap-6 lg:gap-8">
                <div class="w-full sm:w-[224px] h-[148px] rounded-[22px] bg-[#e9e5ff] border border-[#dcd8f5] flex items-end justify-center gap-1 p-3 shrink-0 overflow-hidden relative">
                    <img src="{{ asset('images/stickers/Sparkle.svg') }}" alt="" width="24" height="24" class="cc-mascot w-6 h-6 object-contain absolute top-2.5 left-3 opacity-90" aria-hidden="true" />
                    <img src="{{ asset('images/mascots/Mochi_HappyAnswer.svg') }}" alt="Mochi — Maskot kucing BCR Petcare" title="Klik Mochi!" width="96" height="96" class="cc-mascot w-24 h-24 object-contain" />
                    <img src="{{ asset('images/mascots/Boba_HappyWag.svg') }}" alt="Boba — Maskot anjing BCR Petcare" title="Klik Boba!" width="88" height="88" class="cc-mascot cc-mascot--alt w-[88px] h-[88px] object-contain" />
                </div>

                <div class="flex-1 text-center lg:text-left space-y-2.5">
                    <h1 id="onboarding-pet-heading" class="text-2xl sm:text-[28px] font-bold text-[#232142] tracking-tight leading-tight">
                        Tambahkan profil kucing atau anjing pertamamu
                    </h1>
                    <p class="text-sm text-[#55527a] leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        Supaya saat masuk <span class="font-semibold text-[#4c35b0]">/chat</span> atau membuat reservasi klinik kamu tidak perlu mengisi ulang nama, ras, umur, berat, dan riwayat vaksin hewanmu.
                    </p>
                </div>

                <div class="shrink-0">
                    <x-selection-button variant="amber" :href="route('pets.index')">
                        + Tambah Hewan
                    </x-selection-button>
                </div>
            </section>

            {{-- 2 Starter Cards (Light Lavender & White — tanpa biru gelap!) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5" data-cc-items=".dash-starter">
                <section class="dash-starter cc-stagger rounded-3xl bg-[#e9e5ff] border border-[#dcd8f5] p-6 flex flex-col justify-between gap-4 shadow-sm" data-cc-motion="card">
                    <div class="space-y-2">
                        <h2 class="text-lg sm:text-xl font-bold text-[#232142]">Langsung butuh skrining cepat?</h2>
                        <p class="text-sm text-[#55527a] leading-relaxed">
                            Kamu tetap bisa memulai konsultasi awal dengan Mochi sekarang walau profil hewan belum diisi.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <span class="text-xs font-semibold text-[#55527a] tabular-nums">
                            Riwayat chat: <strong class="text-[#232142]">{{ $recentMessagesCount }}</strong> pesan
                        </span>
                        <a href="{{ route('chat.index') }}" class="btn-catcare text-xs px-5 py-2.5">
                            Buka Ruang Chat AI &rarr;
                        </a>
                    </div>
                </section>

                <section class="dash-starter cc-stagger rounded-3xl bg-white border border-[#dcd8f5] p-6 flex flex-col justify-between gap-4 shadow-sm" data-cc-motion="card">
                    <div class="space-y-2">
                        <h2 class="text-lg sm:text-xl font-bold text-[#232142]">Jelajahi perlengkapan kucing &amp; anjing</h2>
                        <p class="text-sm text-[#55527a] leading-relaxed">
                            Lihat koleksi makanan dan aksesoris tersedia dengan foto studio serta status stok langsung di gerai.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <span class="text-xs font-semibold text-[#55527a] tabular-nums">
                            Katalog aktif: <strong class="text-[#232142]">{{ $featuredProducts->count() }}+</strong> produk
                        </span>
                        <a href="{{ route('products.catalog') }}" class="inline-flex items-center px-5 min-h-[42px] rounded-full bg-[#e9e5ff] text-[#4c35b0] hover:bg-[#d8cffc] text-xs font-bold transition">
                            Lihat Produk Gerai &rarr;
                        </a>
                    </div>
                </section>
            </div>
        @else
            {{-- STATE A: PELANGGAN AKTIF (HERO GREETING LIGHT LAVENDER — TANPA BIRU GELAP!) --}}
            <section class="cc-hero-lavender p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="space-y-3.5 text-center md:text-left max-w-2xl">
                    <h1 class="text-2xl sm:text-[32px] font-bold text-[#232142] tracking-tight leading-tight" data-cc-motion="rise" data-cc-split="lines">
                        Halo {{ $firstName }}, bagaimana kabar {{ $petNamesSummary }} hari ini?
                    </h1>
                    <p class="text-sm sm:text-[15px] text-[#55527a] leading-relaxed">
                        Skrining keluhan awal dalam 1 menit, pantau jadwal {{ config('catcare.clinic_room_name', 'Ruang Pemeriksaan Klinik') }}, atau tunjukkan QR kehadiran setelah DP terverifikasi.
                    </p>
                    <div class="pt-1 flex flex-wrap items-center justify-center md:justify-start gap-3">
                        <x-selection-button variant="pink" :href="route('chat.index')">
                            Mulai Skrining AI
                        </x-selection-button>
                        <a href="{{ route('reservations.create') }}"
                           class="inline-flex items-center justify-center min-h-[46px] px-5 rounded-[14px] bg-white border border-[#c8c2e8] text-[#232142] text-sm font-semibold hover:border-[#6e56cf] hover:text-[#4c35b0] transition shadow-sm">
                            Buat Reservasi
                        </a>
                    </div>
                </div>

                <div class="relative flex items-end justify-center gap-1 shrink-0 pt-2">
                    <img src="{{ asset('images/stickers/Burst.svg') }}" alt="" width="28" height="28" class="cc-mascot w-7 h-7 object-contain absolute -top-1 left-2 opacity-90" aria-hidden="true" />
                    <img src="{{ asset('images/stickers/Sparkle.svg') }}" alt="" width="22" height="22" class="cc-mascot cc-mascot--alt w-5 h-5 object-contain absolute top-2 right-1 opacity-90" aria-hidden="true" />
                    <img src="{{ asset('images/mascots/Mochi_HappyAnswer.svg') }}" alt="Mochi — Maskot kucing BCR Petcare" title="Halo, aku Mochi! Klik aku." width="124" height="124" class="cc-mascot w-24 sm:w-[124px] h-auto object-contain" />
                    <img src="{{ asset('images/mascots/Boba_HappyWag.svg') }}" alt="Boba — Maskot anjing BCR Petcare" title="Woof, aku Boba! Klik aku." width="104" height="104" class="cc-mascot cc-mascot--alt w-20 sm:w-[104px] h-auto object-contain" />
                </div>
            </section>

            {{-- 3 Quick Action Cards --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5" data-cc-items=".dash-quick">
                {{-- Card 1: Reservasi & QR Aktif --}}
                <section class="dash-quick cc-stagger cc-card {{ $activeRes && $activeRes->canShowQr() ? 'border-[#8fd4c1]' : '' }} p-5 flex flex-col justify-between gap-4" data-cc-motion="card">
                    @if ($activeRes)
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $activeRes->canShowQr() ? 'bg-[#E4F6F0] text-[#134e4a]' : 'bg-[#fef3c7] text-[#92400e]' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $activeRes->canShowQr() ? 'bg-[#0d9488]' : 'bg-amber-500' }}" aria-hidden="true"></span>
                                    {{ $activeRes->canShowQr() ? 'QR Siap Dipindai' : 'Menunggu DP' }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold tabular-nums {{ $activeRes->hasPaidDp() ? 'text-[#0d9488]' : 'text-[#92400e]' }}">
                                    <img src="{{ asset('images/stickers/' . ($activeRes->canShowQr() ? 'QRCheckIn.svg' : 'CatCarrier.svg')) }}" alt="" width="24" height="24" class="cc-mascot w-6 h-6 object-contain" aria-hidden="true" />
                                    {{ $activeRes->hasPaidDp() ? 'DP Lunas' : 'Belum DP' }}
                                </span>
                            </div>
                            <h2 class="text-base font-bold text-[#232142]">
                                Kunjungan {{ $activeRes->pet?->name ?? 'Hewan' }} &middot; {{ $activeRes->scheduled_at?->format('d M H:i') }}
                            </h2>
                            <p class="text-xs text-[#55527a] leading-relaxed">
                                {{ $activeRes->doctor?->name ?? 'Dokter Klinik' }} &middot; {{ $activeRes->reservation_code }}<br />
                                Sisa pelunasan: <strong class="text-[#232142] tabular-nums">Rp {{ number_format($activeRes->remainingBalance(), 0, ',', '.') }}</strong>
                            </p>
                        </div>
                        <a href="{{ route('reservations.show', $activeRes) }}" class="btn-catcare text-xs px-4 py-2 self-start">
                            {{ $activeRes->canShowQr() ? 'Tampilkan QR Code →' : 'Detail & Bayar DP →' }}
                        </a>
                    @else
                        <div class="space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-base font-bold text-[#232142]">Belum ada jadwal aktif</h2>
                                <img src="{{ asset('images/stickers/CatCarrier.svg') }}" alt="" width="36" height="36" class="cc-mascot w-9 h-9 object-contain shrink-0" aria-hidden="true" />
                            </div>
                            <p class="text-xs text-[#55527a] leading-relaxed">
                                Pesan slot di {{ config('catcare.clinic_room_name', 'Ruang Pemeriksaan Klinik') }}. QR Code check-in terbit otomatis setelah DP terverifikasi.
                            </p>
                        </div>
                        <a href="{{ route('reservations.create') }}" class="btn-catcare text-xs px-4 py-2 self-start">
                            Buat Reservasi &rarr;
                        </a>
                    @endif
                </section>

                {{-- Card 2: Hewan Saya --}}
                <section class="dash-quick cc-stagger cc-card p-5 flex flex-col justify-between gap-4" data-cc-motion="card">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-base font-bold text-[#232142]">Hewan Saya ({{ $userPets->count() }} Terdaftar)</h2>
                            <img src="{{ asset('images/stickers/VaccineBook.svg') }}" alt="" width="32" height="32" class="cc-mascot cc-mascot--alt w-8 h-8 object-contain shrink-0" aria-hidden="true" />
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach ($userPets->take(2) as $pet)
                                @php $thumbImg = $pet->avatarUrl(); @endphp
                                <div class="flex items-center gap-2.5 rounded-2xl bg-[#f5f5ff] border border-[#e2dff4] p-2">
                                    <img src="{{ $thumbImg }}" alt="{{ $pet->name }} ({{ $pet->species }})" width="42" height="42" class="w-10 h-10 rounded-xl object-cover shrink-0" />
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-[#232142] truncate">{{ $pet->name }}</p>
                                        <p class="text-[11px] text-[#55527a] truncate">{{ $pet->species }} &middot; {{ $pet->displayAge() }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <a href="{{ route('pets.index') }}" class="text-xs font-bold text-[#6e56cf] hover:underline self-start">
                        Kelola profil &amp; riwayat vaksin &rarr;
                    </a>
                </section>

                {{-- Card 3: Skrining / Konsultasi Terakhir --}}
                <section class="dash-quick cc-stagger cc-card p-5 flex flex-col justify-between gap-4" data-cc-motion="card">
                    @if ($latestCon)
                        @php
                            $urgBadge = match($latestCon->urgency) {
                                'DARURAT' => 'bg-[#ffe4e6] text-[#881337]',
                                'SEGERA' => 'bg-[#fef3c7] text-[#92400e]',
                                default => 'bg-[#E4F6F0] text-[#134e4a]',
                            };
                        @endphp
                        <div class="space-y-2.5">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $urgBadge }}">
                                {{ $latestCon->urgency }} &middot; {{ ucfirst($latestCon->status) }}
                            </span>
                            <h2 class="text-base font-bold text-[#232142] line-clamp-1">
                                {{ $latestCon->pet_name }}: {{ \Illuminate\Support\Str::words($latestCon->complaint, 5, '...') }}
                            </h2>
                            <p class="text-xs text-[#55527a] leading-relaxed">
                                {{ $latestCon->doctor?->name ?? 'Menunggu dokter jaga' }} &middot; {{ $latestCon->messages->count() }} pesan diskusi tersimpan.
                            </p>
                        </div>
                        <a href="{{ route('consultations.show', $latestCon) }}" class="text-xs font-bold text-[#6e56cf] hover:underline self-start">
                            Lanjutkan percakapan &rarr;
                        </a>
                    @else
                        <div class="space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-base font-bold text-[#232142]">Skrining &amp; Konsultasi Dokter</h2>
                                <img src="{{ asset('images/stickers/SymptomCamera.svg') }}" alt="" width="32" height="32" class="cc-mascot w-8 h-8 object-contain shrink-0" aria-hidden="true" />
                            </div>
                            <p class="text-xs text-[#55527a] leading-relaxed">
                                Riwayat chat tersimpan: <strong class="text-[#232142] tabular-nums">{{ $recentMessagesCount }}</strong> pesan. Hasil AI bukan pengganti diagnosis dokter hewan.
                            </p>
                        </div>
                        <a href="{{ route('chat.index') }}" class="text-xs font-bold text-[#6e56cf] hover:underline self-start">
                            Buka ruang chat AI &rarr;
                        </a>
                    @endif
                </section>
            </div>
        @endif

        {{-- Rekomendasi Perlengkapan Gerai (Sinkron Tegal Mentari 4:3 Cards) --}}
        @if ($featuredProducts->isNotEmpty())
            <section class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/stickers/FoodBowl.svg') }}" alt="" width="38" height="38" class="cc-mascot w-9 h-9 object-contain shrink-0 hidden sm:block" aria-hidden="true" />
                        <div>
                            <h2 class="text-lg font-bold text-[#232142]">Rekomendasi Perlengkapan Gerai</h2>
                            <p class="text-xs sm:text-sm text-[#55527a]">Makanan &amp; aksesoris kucing maupun anjing dengan stok langsung di gerai.</p>
                        </div>
                    </div>
                    <a href="{{ route('products.catalog') }}" class="inline-flex items-center px-4 py-2 rounded-full text-xs font-bold bg-[#e9e5ff] text-[#4c35b0] hover:bg-[#d8cffc] transition shrink-0">
                        Lihat Semua Katalog &rarr;
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" data-cc-items=".dash-prod">
                    @foreach ($featuredProducts as $product)
                        @php $photo = $product->photoUrl(); @endphp
                        <a href="{{ route('products.catalog.show', $product) }}"
                           class="dash-prod cc-stagger group rounded-[20px] bg-white border border-[#dcd8f5] overflow-hidden flex flex-col hover:-translate-y-0.5 hover:shadow-md transition"
                           data-cc-motion="card">
                            <div class="aspect-[4/3] p-1.5" style="background: {{ $product->frameToneColor() }};">
                                @if ($photo)
                                    <img src="{{ $photo }}" alt="{{ $product->name }}" width="320" height="240" loading="lazy" class="w-full h-full object-cover rounded-[13px] bg-[#f5f5ff]" />
                                @else
                                    <div class="w-full h-full rounded-[13px] bg-[#f5f5ff] grid place-items-center text-xs font-semibold text-[#55527a]">{{ $product->category }}</div>
                                @endif
                            </div>
                            <div class="p-3.5 flex flex-col gap-1 flex-1">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#6e56cf]">{{ $product->category }}</span>
                                <h3 class="text-[13.5px] font-bold text-[#232142] leading-snug group-hover:text-[#6e56cf] transition">{{ $product->name }}</h3>
                                <div class="mt-auto pt-2 flex items-center justify-between gap-2 text-xs">
                                    <span class="font-extrabold text-[15px] text-[#232142] tabular-nums">{{ $product->formattedPrice() }}</span>
                                    <span class="px-2 py-0.5 rounded-full font-semibold tabular-nums {{ $product->stock <= \App\Models\Product::LOW_STOCK_THRESHOLD ? 'bg-[#fef3c7] text-[#92400e]' : 'bg-[#E4F6F0] text-[#134e4a]' }}">
                                        Stok {{ $product->stock }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Jadwal Praktik Klinik (1 Ruang Utama) --}}
        @if (($practiceSchedules ?? collect())->isNotEmpty())
            <section class="cc-card p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/mascots/Boba_CheckupCalm.svg') }}" alt="Boba Dokter" title="Klik Boba!" width="48" height="48" class="cc-mascot cc-mascot--alt w-12 h-12 object-contain shrink-0 hidden sm:block" />
                        <div>
                            <h2 class="text-lg font-bold text-[#232142]">Jadwal Praktik Klinik ({{ config('catcare.clinic_room_name', 'Ruang Pemeriksaan Klinik') }})</h2>
                            <p class="text-xs sm:text-sm text-[#55527a]">Klinik beroperasi pada 1 ruang pemeriksaan utama dengan jadwal dokter bergilir tanpa bentrok.</p>
                        </div>
                    </div>
                    <a href="{{ route('reservations.create') }}" class="btn-catcare text-xs px-4 py-2 shrink-0">
                        + Buat Reservasi Klinik
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3" data-cc-items=".dash-sched-item">
                    @foreach ($practiceSchedules->groupBy('day_of_week') as $dayNumber => $daySlots)
                        <div class="dash-sched-item cc-stagger rounded-2xl bg-[#f5f5ff] border border-[#e2dff4] p-3.5 space-y-2" data-cc-motion="card">
                            <span class="inline-block text-xs font-bold text-[#4c35b0] bg-[#e9e5ff] px-2.5 py-0.5 rounded-full">
                                {{ \App\Models\PracticeSchedule::DAYS[$dayNumber] ?? "Hari {$dayNumber}" }}
                            </span>
                            <ul class="space-y-1.5 text-xs text-[#232142]">
                                @foreach ($daySlots as $slot)
                                    <li class="flex flex-col">
                                        <span class="font-semibold truncate">{{ $slot->doctor?->name ?? 'Dokter Praktik' }}</span>
                                        <span class="text-[#55527a] tabular-nums">{{ $slot->timeRangeLabel() }} &middot; Kuota {{ $slot->quota }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Form Ajukan Konsultasi ke Dokter Hewan (Preserved Exact Fields & Routes!) --}}
        <section class="cc-card p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/mascots/Mochi_CuriousTilt.svg') }}" alt="Mochi" title="Klik Mochi!" width="48" height="48" class="cc-mascot w-12 h-12 object-contain shrink-0 hidden sm:block" />
                    <div>
                        <h2 class="text-lg font-bold text-[#232142]">Jadwalkan Konsultasi ke Dokter Hewan</h2>
                        <p class="text-xs sm:text-sm text-[#55527a]">Kirim keluhan hewan kesayangan Anda agar langsung masuk ke antrian evaluasi dokter.</p>
                    </div>
                </div>
                @if ($hasPets)
                    <label class="flex items-center gap-2 text-xs font-semibold text-[#55527a]">
                        <span>Isi otomatis dari hewan:</span>
                        <select id="quickPetPicker" class="rounded-full border-[#d4ceee] bg-white text-xs text-[#232142] py-1.5 pl-3 pr-8 focus:border-[#6e56cf] focus:ring-[#6e56cf]">
                            <option value="">-- Pilih hewan terdaftar --</option>
                            @foreach ($userPets as $pet)
                                <option value="{{ $pet->id }}"
                                        data-name="{{ $pet->name }}"
                                        data-species="{{ $pet->species }}"
                                        data-age="{{ $pet->displayAge() }}">
                                    {{ $pet->name }} ({{ $pet->species }})
                                </option>
                            @endforeach
                        </select>
                    </label>
                @endif
            </div>

            <form method="POST" action="{{ route('consultations.request') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                @csrf
                <input type="hidden" id="consult_pet_id" name="pet_id" value="" />
                <label class="block">
                    <span class="block text-xs font-semibold text-[#55527a] mb-1">Nama Hewan</span>
                    <input type="text" id="consult_pet_name" name="pet_name" required maxlength="80" placeholder="Misal: Mochi" class="w-full rounded-2xl border-[#d4ceee] bg-[#f8f8ff] text-sm text-[#232142] focus:border-[#6e56cf] focus:ring-[#6e56cf]" />
                </label>
                <label class="block">
                    <span class="block text-xs font-semibold text-[#55527a] mb-1">Jenis Hewan</span>
                    <select id="consult_pet_type" name="pet_type" class="w-full rounded-2xl border-[#d4ceee] bg-[#f8f8ff] text-sm text-[#232142] focus:border-[#6e56cf] focus:ring-[#6e56cf]">
                        <option value="Kucing">Kucing</option>
                        <option value="Anjing">Anjing</option>
                    </select>
                </label>
                <label class="block">
                    <span class="block text-xs font-semibold text-[#55527a] mb-1">Perkiraan Urgensi</span>
                    <select name="urgency" class="w-full rounded-2xl border-[#d4ceee] bg-[#f8f8ff] text-sm text-[#232142] focus:border-[#6e56cf] focus:ring-[#6e56cf]">
                        <option value="PANTAU">Pantau (Ringan)</option>
                        <option value="SEGERA">Segera (&le; 24 jam)</option>
                        <option value="DARURAT">Darurat</option>
                    </select>
                </label>
                <label class="block">
                    <span class="block text-xs font-semibold text-[#55527a] mb-1">Usia Hewan (Opsional)</span>
                    <input type="text" id="consult_pet_age" name="pet_age" maxlength="60" placeholder="Misal: 2 tahun" class="w-full rounded-2xl border-[#d4ceee] bg-[#f8f8ff] text-sm text-[#232142] focus:border-[#6e56cf] focus:ring-[#6e56cf]" />
                </label>
                <label class="block sm:col-span-2 lg:col-span-3">
                    <span class="block text-xs font-semibold text-[#55527a] mb-1">Keluhan Singkat</span>
                    <input type="text" name="complaint" required maxlength="2000" placeholder="Ceritakan gejala yang dialami hewan..." class="w-full rounded-2xl border-[#d4ceee] bg-[#f8f8ff] text-sm text-[#232142] focus:border-[#6e56cf] focus:ring-[#6e56cf]" />
                </label>
                <div class="flex items-end">
                    <button type="submit" class="btn-catcare w-full justify-center">Kirim ke Dokter</button>
                </div>
            </form>

            @if (($consultations ?? collect())->isNotEmpty())
                <div class="pt-4 border-t border-[#e8e5f6] space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-[#232142]">Riwayat Pengajuan Dokter Anda</h3>
                        <a href="{{ route('consultations.index') }}" class="text-xs font-bold text-[#6e56cf] hover:underline">Lihat semua &rarr;</a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach ($consultations as $item)
                            <div class="rounded-2xl bg-[#f8f8ff] border border-[#e2dff4] p-4 space-y-2">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-bold text-[#232142]">{{ $item->queue_code }} &middot; {{ $item->pet_name }} ({{ $item->pet_type }})</span>
                                    <span class="px-2.5 py-0.5 rounded-full font-semibold bg-[#e9e5ff] text-[#4c35b0]">{{ ucfirst($item->status) }}</span>
                                </div>
                                <p class="text-xs text-[#55527a] line-clamp-2">{{ $item->complaint }}</p>
                                @if ($item->doctor_notes)
                                    <div class="rounded-xl bg-white border border-[#dcd8f5] p-2.5 text-xs text-[#232142]">
                                        <span class="font-semibold block text-[#4c35b0]">Catatan {{ $item->doctor?->name ?? 'Dokter' }}:</span>
                                        {{ $item->doctor_notes }}
                                        @if ($item->recommendedProduct)
                                            <span class="block mt-1 font-semibold text-[#134e4a]">Saran produk: {{ $item->recommendedProduct->name }} @if($item->recommended_dosage) ({{ $item->recommended_dosage }}) @endif</span>
                                        @endif
                                    </div>
                                @endif
                                <div class="pt-1 flex justify-end">
                                    <a href="{{ route('consultations.show', $item) }}" class="text-xs font-bold text-[#6e56cf] hover:underline">
                                        Buka Diskusi Dua Arah &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </div>

    @push('scripts')
        <script>
            document.getElementById('quickPetPicker')?.addEventListener('change', (e) => {
                const opt = e.target.selectedOptions[0];
                if (!opt || !opt.value) {
                    document.getElementById('consult_pet_id').value = '';
                    return;
                }
                document.getElementById('consult_pet_id').value = opt.value;
                document.getElementById('consult_pet_name').value = opt.dataset.name || '';
                document.getElementById('consult_pet_type').value = opt.dataset.species || 'Kucing';
                document.getElementById('consult_pet_age').value = opt.dataset.age || '';
            });
        </script>
    @endpush
</x-app-layout>
