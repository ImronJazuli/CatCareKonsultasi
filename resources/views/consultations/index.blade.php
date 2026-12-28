<x-app-layout>
    <x-slot name="title">Konsultasi Lanjutan Dokter — BCR Petcare</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3.5">
            <img src="{{ asset('images/mascots/Boba_CuriousChat.svg') }}" alt="Boba" title="Klik Boba!" width="52" height="52" class="cc-mascot cc-mascot--alt w-[52px] h-[52px] object-contain shrink-0 hidden sm:block" />
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight" data-cc-motion="rise" data-cc-split="lines">
                    Konsultasi Lanjutan dengan Dokter Hewan
                </h1>
                <p class="text-sm text-[#55527a]">Pantau catatan medis awal, diskusi dua arah bersama dokter, dan lanjutkan ke reservasi klinik.</p>
            </div>
        </div>
        <x-selection-button variant="pink" :href="route('dashboard')" class="shrink-0">
            Ajak ngobrol
        </x-selection-button>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @if ($consultations instanceof \Illuminate\Contracts\Pagination\Paginator ? $consultations->isEmpty() : $consultations->isEmpty())
            <section class="cc-card p-10 text-center flex flex-col items-center gap-4">
                <div class="flex items-center justify-center gap-3">
                    <img src="{{ asset('images/mascots/Stethoscope.svg') }}" alt="Stetoskop" title="Konsultasi Dokter" width="60" height="60" class="cc-mascot w-[60px] h-[60px] object-contain" />
                    <img src="{{ asset('images/stickers/SymptomCamera.svg') }}" alt="" width="48" height="48" class="cc-mascot cc-mascot--alt w-12 h-12 object-contain" aria-hidden="true" />
                </div>
                <h2 class="text-lg font-bold text-[#232142]">Belum ada riwayat konsultasi dokter</h2>
                <p class="text-sm text-[#55527a] max-w-md mx-auto">
                    Mulai dengan skrining Asisten AI atau kirim keluhan hewan Anda langsung dari Beranda agar ditinjau dokter hewan kami.
                </p>
                <div class="flex flex-wrap justify-center gap-3 pt-1">
                    <a href="{{ route('chat.index') }}" class="btn-catcare-ghost text-sm px-5 py-2.5">Konsultasi AI</a>
                    <x-selection-button variant="pink" :href="route('dashboard')">
                        Ajak ngobrol dokter
                    </x-selection-button>
                </div>
            </section>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5" data-cc-items=".consult-item">
                @foreach ($consultations as $item)
                    @php
                        $unreadCount = $item->messages->where('sender_role', 'dokter')->whereNull('read_at')->count();
                        $statusBadge = match($item->status) {
                            'selesai', 'ditangani' => 'bg-[#E4F6F0] text-[#134e4a]',
                            'menunggu' => 'bg-[#fef3c7] text-[#92400e]',
                            default => 'bg-[#e9e5ff] text-[#4c35b0]',
                        };
                    @endphp
                    <article class="consult-item cc-stagger cc-card p-5 flex flex-col justify-between gap-4 hover:shadow-lg transition" data-cc-motion="card">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="font-bold text-[#4c35b0]">{{ $item->queue_code }}</span>
                                <div class="flex items-center gap-1.5">
                                    @if ($unreadCount > 0)
                                        <span class="px-2.5 py-0.5 rounded-full font-bold bg-[#ffe4e6] text-[#881337]">{{ $unreadCount }} balasan baru</span>
                                    @endif
                                    <span class="px-2.5 py-0.5 rounded-full font-bold {{ $statusBadge }}">{{ ucfirst($item->status) }}</span>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                @php
                                    $conAvatar = $item->pet
                                        ? $item->pet->avatarUrl()
                                        : \App\Models\Pet::resolvePoolAvatar((string) ($item->pet_type ?? 'Kucing'), (string) ($item->pet_name ?? ''), null, null, (int) $item->id)['url'];
                                @endphp
                                <img src="{{ $conAvatar }}" alt="{{ $item->pet?->name ?? $item->pet_name }}" width="44" height="44" loading="lazy" class="w-11 h-11 rounded-full object-cover border border-[#dcd8f5] shrink-0" />
                                <div class="min-w-0">
                                    <h2 class="text-base font-bold text-[#232142]">
                                        {{ $item->pet?->name ?? $item->pet_name }} ({{ $item->pet?->species ?? $item->pet_type }})
                                    </h2>
                                    <p class="text-xs text-[#55527a]">
                                        Dokter: <strong class="text-[#232142]">{{ $item->doctor?->name ?? 'Menunggu penugasan dokter' }}</strong>
                                        &middot; {{ $item->messages->count() }} pesan
                                    </p>
                                </div>
                            </div>
                            <p class="text-sm text-[#232142] line-clamp-2 leading-relaxed">{{ $item->complaint }}</p>
                        </div>

                        <div class="pt-3 border-t border-[#e8e5f6] flex items-center justify-between gap-2">
                            <span class="text-[11px] text-[#55527a]">Diperbarui {{ ($item->status_updated_at ?? $item->updated_at)?->format('d M Y, H:i') }}</span>
                            <a href="{{ route('consultations.show', $item) }}" class="btn-catcare text-xs px-4 py-2">
                                Buka Diskusi &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($consultations instanceof \Illuminate\Contracts\Pagination\Paginator)
                <div>{{ $consultations->links() }}</div>
            @endif
        @endif
    </div>
</x-app-layout>
