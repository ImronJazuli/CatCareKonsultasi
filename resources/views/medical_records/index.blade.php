<x-app-layout>
    <x-slot name="title">Rekam Medis &amp; Resep — BCR Petcare</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3.5">
            <img src="{{ asset('images/mascots/Mochi_AlertVet.svg') }}" alt="Mochi" title="Klik Mochi!" width="52" height="52" class="cc-mascot w-[52px] h-[52px] object-contain shrink-0 hidden sm:block" />
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight" data-cc-motion="rise" data-cc-split="lines">
                    Rekam Medis &amp; Resep Hewan
                </h1>
                <p class="text-sm text-[#55527a]">Hasil pemeriksaan fisik, diagnosis dokter hewan, tindakan medis, dan resep perawatan hewan Anda.</p>
            </div>
        </div>
        <a href="{{ route('reservations.index') }}" class="btn-catcare-ghost text-sm px-4 py-2 shrink-0">
            Lihat Reservasi Klinik
        </a>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @if ($records instanceof \Illuminate\Contracts\Pagination\Paginator ? $records->isEmpty() : $records->isEmpty())
            <section class="cc-card p-10 text-center flex flex-col items-center gap-4">
                <div class="flex items-center justify-center gap-3">
                    <img src="{{ asset('images/mascots/Stethoscope.svg') }}" alt="Stetoskop" width="58" height="58" class="cc-mascot w-[58px] h-[58px] object-contain" />
                    <img src="{{ asset('images/stickers/VaccineBook.svg') }}" alt="" width="48" height="48" class="cc-mascot cc-mascot--alt w-12 h-12 object-contain" aria-hidden="true" />
                </div>
                <h2 class="text-lg font-bold text-[#232142]">Belum ada rekam medis tercatat</h2>
                <p class="text-sm text-[#55527a] max-w-md mx-auto">
                    Rekam medis &amp; resep dokter akan muncul secara otomatis setelah hewan Anda selesai diperiksa oleh Dokter Hewan.
                </p>
                <x-selection-button variant="mint" :href="route('reservations.create')">
                    Buat Reservasi Pemeriksaan
                </x-selection-button>
            </section>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5" data-cc-items=".rkm-card">
                @foreach ($records as $rec)
                    <article class="rkm-card cc-stagger cc-card p-5 flex flex-col justify-between gap-4 hover:shadow-lg transition" data-cc-motion="card">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold font-mono bg-[#e9e5ff] text-[#4c35b0]">
                                    {{ $rec->record_code }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full font-semibold bg-[#E4F6F0] text-[#134e4a]">
                                    {{ $rec->prescriptions->count() }} item resep
                                </span>
                            </div>

                            <div class="flex items-center gap-3">
                                @php
                                    $recAvatar = $rec->pet
                                        ? $rec->pet->avatarUrl()
                                        : \App\Models\Pet::resolvePoolAvatar('Kucing', (string) $rec->record_code, null, null, (int) $rec->id)['url'];
                                @endphp
                                <img src="{{ $recAvatar }}" alt="{{ $rec->pet?->name ?? 'Hewan' }}" width="44" height="44" loading="lazy" class="w-11 h-11 rounded-full object-cover border border-[#dcd8f5] shrink-0" />
                                <div class="min-w-0">
                                    <h2 class="text-base font-bold text-[#232142]">
                                        {{ $rec->pet?->name ?? '-' }} ({{ $rec->pet?->species ?? '-' }})
                                    </h2>
                                    <p class="text-xs text-[#55527a]">
                                        Dokter Pemeriksa: <strong class="text-[#232142]">{{ $rec->doctor?->name ?? 'Dokter Hewan' }}</strong>
                                    </p>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-[#f5f5ff] border border-[#e2dff4] p-3.5 text-xs space-y-1">
                                <span class="block text-[#55527a]">Diagnosis Dokter</span>
                                <p class="font-semibold text-[#232142] line-clamp-2">{{ $rec->diagnosis }}</p>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-[#e8e5f6] flex items-center justify-between gap-2">
                            <span class="text-[11px] text-[#55527a]">
                                Dicatat {{ ($rec->recorded_at ?? $rec->created_at)?->format('d M Y, H:i') }}
                            </span>
                            <a href="{{ route('medical-records.show', $rec) }}" class="btn-catcare text-xs px-4 py-2">
                                Baca Rekam Medis &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($records instanceof \Illuminate\Contracts\Pagination\Paginator)
                <div>{{ $records->links() }}</div>
            @endif
        @endif
    </div>
</x-app-layout>
