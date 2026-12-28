<x-app-layout>
    <x-slot name="title">Buat Reservasi Klinik — BCR Petcare</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3.5">
            <img src="{{ asset('images/stickers/CatCarrier.svg') }}" alt="" width="44" height="44" class="cc-mascot w-11 h-11 object-contain shrink-0 hidden sm:block" aria-hidden="true" />
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#2a2a4a] tracking-tight" data-cc-motion="rise" data-cc-split="lines">
                    Buat Reservasi Kunjungan Klinik
                </h1>
                <p class="text-sm text-[#59597a]">Pilih hewan peliharaan dan jadwal dokter pada {{ config('catcare.clinic_room_name', 'Ruang Pemeriksaan Klinik') }}.</p>
            </div>
        </div>
        <a href="{{ route('reservations.index') }}" class="btn-catcare-ghost text-sm px-4 py-2 shrink-0">
            &larr; Daftar Reservasi
        </a>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @if ($pets->isEmpty())
            <section class="glass-strong rounded-3xl p-8 text-center space-y-4">
                <h2 class="text-lg font-bold text-[#2a2a4a]">Daftarkan Hewan Peliharaan Terlebih Dahulu</h2>
                <p class="text-sm text-[#59597a] max-w-md mx-auto">
                    Sebelum membuat reservasi klinik, pastikan profil kucing atau anjing Anda sudah tercatat di menu Data Hewan.
                </p>
                <a href="{{ route('pets.index') }}" class="btn-catcare text-sm px-5 py-2">+ Tambah Data Hewan</a>
            </section>
        @elseif ($schedules->isEmpty())
            <section class="glass-strong rounded-3xl p-8 text-center space-y-3">
                <h2 class="text-lg font-bold text-[#2a2a4a]">Belum Ada Slot Jadwal Praktik Aktif</h2>
                <p class="text-sm text-[#59597a]">Silakan hubungi admin klinik untuk membuka jadwal praktik dokter.</p>
            </section>
        @else
            <form method="POST" action="{{ route('reservations.store') }}" class="glass-strong rounded-3xl p-6 sm:p-8 space-y-6">
                @csrf

                @if ($selectedConsultation)
                    <input type="hidden" name="consultation_id" value="{{ $selectedConsultation->id }}" />
                    <div class="rounded-2xl bg-[#e4dfff]/70 border border-[#d5d2ec] p-4 text-xs text-[#2a2a4a]">
                        <strong>Tindak Lanjut Konsultasi {{ $selectedConsultation->queue_code }}:</strong>
                        {{ $selectedConsultation->complaint }}
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="block text-xs font-semibold text-[#59597a] mb-1">Pilih Hewan Peliharaan <span class="text-rose-600">*</span></span>
                        <select name="pet_id" required class="w-full rounded-2xl border-[#d5d2ec] bg-white/90 text-sm">
                            <option value="">-- Pilih Hewan --</option>
                            @foreach ($pets as $pet)
                                <option value="{{ $pet->id }}" @selected((string) old('pet_id', $preselectedPetId) === (string) $pet->id)>
                                    {{ $pet->name }} ({{ $pet->species }} · {{ $pet->displayAge() }})
                                </option>
                            @endforeach
                        </select>
                        @error('pet_id')
                            <span class="mt-1 block text-xs text-rose-700 font-semibold">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block">
                        <span class="block text-xs font-semibold text-[#59597a] mb-1">Tanggal Kunjungan <span class="text-rose-600">*</span></span>
                        <input type="date" id="scheduled_date" name="scheduled_date" required min="{{ now()->toDateString() }}" value="{{ old('scheduled_date') }}" class="w-full rounded-2xl border-[#d5d2ec] bg-white/90 text-sm" />
                        <span id="dateHelper" class="mt-1 block text-[11px] text-[#59597a]">Tanggal disesuaikan dengan hari slot praktik yang dipilih.</span>
                        @error('scheduled_date')
                            <span class="mt-1 block text-xs text-rose-700 font-semibold">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <div class="space-y-2.5">
                    <span class="block text-xs font-semibold text-[#59597a]">Pilih Slot Jadwal Praktik ({{ config('catcare.clinic_room_name', 'Ruang Pemeriksaan Klinik') }}) <span class="text-rose-600">*</span></span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($schedules as $slot)
                            <label class="flex items-start gap-3 rounded-2xl bg-white/85 border border-[#d5d2ec] p-3.5 cursor-pointer hover:border-[#6e56cf] transition">
                                <input type="radio"
                                       name="schedule_id"
                                       value="{{ $slot->id }}"
                                       data-day="{{ $slot->day_of_week }}"
                                       data-day-label="{{ $slot->dayLabel() }}"
                                       data-suggested-date="{{ $nextDatesByDay[$slot->day_of_week] ?? '' }}"
                                       class="mt-1 text-[#6e56cf] focus:ring-[#6e56cf]"
                                       @checked((string) old('schedule_id') === (string) $slot->id)
                                       required />
                                <div class="text-xs space-y-0.5 min-w-0">
                                    <div class="font-bold text-[#2a2a4a]">{{ $slot->dayLabel() }} · {{ $slot->timeRangeLabel() }}</div>
                                    <div class="font-semibold text-[#6e56cf]">{{ $slot->doctor?->name ?? 'Dokter Klinik' }}</div>
                                    <div class="text-[#59597a]">Kuota maks {{ $slot->quota }} pasien @if($slot->notes) · {{ $slot->notes }} @endif</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('schedule_id')
                        <span class="mt-1 block text-xs text-rose-700 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Keluhan / Keperluan Pemeriksaan</span>
                    <textarea name="complaint_summary" rows="3" maxlength="2000" placeholder="Jelaskan keluhan singkat, kebutuhan vaksinasi, atau rencana kontrol..." class="w-full rounded-2xl border-[#d5d2ec] bg-white/90 text-sm">{{ old('complaint_summary', $selectedConsultation?->complaint) }}</textarea>
                </label>

                <div class="rounded-2xl bg-white/80 border border-[#e0e0f0] p-4 flex flex-wrap items-center justify-between gap-4 text-xs">
                    <div>
                        <span class="block text-[#59597a]">Estimasi Biaya Konsultasi</span>
                        <strong class="text-base text-[#2a2a4a] tabular-nums">Rp {{ number_format($defaultTotalFee, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <span class="block text-[#59597a]">Uang Muka (DP) untuk Terbit QR Check-In</span>
                        <strong class="text-base text-[#6e56cf] tabular-nums">Rp {{ number_format($defaultDpAmount, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('reservations.index') }}" class="btn-catcare-ghost text-sm px-4 py-2">Batal</a>
                    <button type="submit" class="btn-catcare text-sm px-6 py-2.5">Buat Reservasi &amp; Lanjut Bayar DP</button>
                </div>
            </form>

            @push('scripts')
                <script>
                    document.querySelectorAll('input[name="schedule_id"]').forEach((radio) => {
                        radio.addEventListener('change', () => {
                            const suggested = radio.dataset.suggestedDate;
                            const dayLabel = radio.dataset.dayLabel;
                            const dateInput = document.getElementById('scheduled_date');
                            const helper = document.getElementById('dateHelper');
                            if (suggested && dateInput) {
                                dateInput.value = suggested;
                            }
                            if (helper && dayLabel) {
                                helper.textContent = `Slot dipilih berlaku untuk hari ${dayLabel}. Tanggal diisi otomatis ke hari ${dayLabel} terdekat.`;
                            }
                        });
                    });
                </script>
            @endpush
        @endif
    </div>
</x-app-layout>
