<x-app-layout>
    <x-slot name="title">Rekam Medis {{ $medicalRecord->record_code }} — BCR Petcare</x-slot>

    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold text-[#6e56cf]">
                {{ $medicalRecord->record_code }} &middot; {{ $medicalRecord->pet?->name ?? '-' }} ({{ $medicalRecord->pet?->species ?? '-' }})
            </p>
            <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight">
                Detail Rekam Medis &amp; Resep Dokter
            </h1>
        </div>
        <div class="flex flex-wrap items-center gap-2 no-print shrink-0">
            <button type="button" onclick="window.print()" class="btn-catcare text-sm px-5 py-2">
                Cetak Rekam Medis
            </button>
            <a href="{{ route('medical-records.index') }}" class="btn-catcare-ghost text-sm px-4 py-2">
                &larr; Semua Rekam Medis
            </a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <article class="cc-card p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#e8e5f6] pb-5">
                <div class="flex items-start gap-3.5">
                    <img src="{{ asset('images/stickers/VaccineBook.svg') }}" alt="" width="44" height="44" class="cc-mascot w-11 h-11 object-contain shrink-0 hidden sm:block mt-0.5" aria-hidden="true" />
                    <div class="space-y-1">
                        <h2 class="text-xl sm:text-2xl font-bold text-[#232142]">
                            Pemeriksaan Klinis {{ $medicalRecord->pet?->name }} ({{ $medicalRecord->pet?->species }})
                        </h2>
                        <p class="text-xs text-[#55527a]">
                            {{ $medicalRecord->doctor?->name ?? 'Dokter Hewan' }}
                            &middot; {{ config('catcare.clinic_room_name', 'Ruang Pemeriksaan Klinik') }}
                            &middot; {{ ($medicalRecord->recorded_at ?? $medicalRecord->created_at)?->format('d M Y, H:i') }} WIB
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3 text-xs">
                    <div class="rounded-2xl bg-[#f5f5ff] border border-[#e2dff4] px-3.5 py-2">
                        <span class="block text-[10px] text-[#55527a]">Berat Badan</span>
                        <strong class="font-bold text-[#232142] tabular-nums">{{ $medicalRecord->weight_kg ? $medicalRecord->weight_kg . ' kg' : '-' }}</strong>
                    </div>
                    <div class="rounded-2xl bg-[#f5f5ff] border border-[#e2dff4] px-3.5 py-2">
                        <span class="block text-[10px] text-[#55527a]">Suhu Tubuh</span>
                        <strong class="font-bold text-[#232142] tabular-nums">{{ $medicalRecord->temperature_c ? $medicalRecord->temperature_c . ' °C' : '-' }}</strong>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <section class="rounded-[18px] bg-[#f5f5ff] border border-[#e2dff4] p-5 space-y-2">
                    <h3 class="text-sm font-bold text-[#232142]">Pemeriksaan Fisik</h3>
                    <p class="text-xs sm:text-sm text-[#55527a] whitespace-pre-wrap leading-relaxed">{{ $medicalRecord->examination_notes }}</p>
                </section>

                <section class="rounded-[18px] bg-[#f5f5ff] border border-[#e2dff4] p-5 space-y-2">
                    <h3 class="text-sm font-bold text-[#232142]">Diagnosis &amp; Tindakan</h3>
                    <p class="text-xs sm:text-sm font-semibold text-[#232142] whitespace-pre-wrap leading-relaxed">{{ $medicalRecord->diagnosis }}</p>
                    <p class="text-xs text-[#55527a] whitespace-pre-wrap leading-relaxed pt-1 border-t border-[#e2dff4]">{{ $medicalRecord->treatment_action }}</p>
                </section>

                <section class="rounded-[18px] bg-[#E4F6F0] border border-[#8fd4c1]/60 p-5 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-[#134e4a]">Resep Dokter Digital</h3>
                        <span class="text-[11px] font-bold text-[#134e4a] tabular-nums">{{ $medicalRecord->prescriptions->count() }} item</span>
                    </div>

                    @if ($medicalRecord->prescriptions->isEmpty())
                        <p class="text-xs text-[#134e4a]/90 leading-relaxed">
                            Tidak ada resep obat tambahan pada pemeriksaan ini. Obat hanya diberikan sesuai resep dokter saat kunjungan klinik.
                        </p>
                    @else
                        <div class="space-y-2">
                            @foreach ($medicalRecord->prescriptions as $rx)
                                <div class="rounded-xl bg-white/80 p-3 space-y-1">
                                    <p class="font-bold text-xs text-[#134e4a]">{{ $rx->medicine_name }}</p>
                                    <p class="text-[11px] font-semibold text-[#232142]">
                                        {{ $rx->dosage }}
                                        @if ($rx->frequency) &middot; {{ $rx->frequency }} @endif
                                        @if ($rx->duration) &middot; {{ $rx->duration }} @endif
                                    </p>
                                    @if ($rx->instructions)
                                        <p class="text-[11px] text-[#55527a]">{{ $rx->instructions }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </article>
    </div>
</x-app-layout>
