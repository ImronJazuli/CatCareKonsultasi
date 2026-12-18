<x-app-layout>
    <x-slot name="title">Beranda — Cat Care Konsultasi</x-slot>

    <x-slot name="header">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#2a2a4a] tracking-tight">
                Halo, {{ Auth::user()->name }}
            </h1>
            <p class="text-sm text-[#59597a]">Selamat datang di layanan skrining kesehatan kucing &amp; anjing Cat Care.</p>
        </div>
        <a href="{{ route('chat.index') }}" class="btn-catcare">
            Mulai Konsultasi AI
        </a>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <section class="glass-strong rounded-3xl p-6 flex flex-col justify-between gap-4">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#e4dfff] text-[#4c35b0]">
                        Asisten AI Aktif
                    </span>
                    <h2 class="mt-3 text-xl font-bold text-[#2a2a4a]">Konsultasi Kesehatan Hewan</h2>
                    <p class="mt-2 text-sm text-[#59597a] leading-relaxed">
                        Ceritakan gejala kucing atau anjing Anda untuk mendapatkan panduan perawatan awal dan tingkat urgensi pemeriksaan ke dokter hewan.
                    </p>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-[#e0e0f0]">
                    <span class="text-sm text-[#59597a] tabular-nums">
                        Riwayat tersimpan: <strong class="text-[#2a2a4a]">{{ $recentMessagesCount }}</strong> pesan
                    </span>
                    <a href="{{ route('chat.index') }}" class="btn-catcare">Buka Ruang Chat</a>
                </div>
            </section>

            <section class="glass-strong rounded-3xl p-6 flex flex-col justify-between gap-4">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#d8e6ff] text-[#1e3a8a]">
                        Panduan Keselamatan
                    </span>
                    <h2 class="mt-3 text-xl font-bold text-[#2a2a4a]">Kapan Harus Segera ke Klinik?</h2>
                    <ul class="mt-2 space-y-1.5 text-sm text-[#59597a] list-disc list-inside">
                        <li>Sulit bernapas, kejang, atau perdarahan hebat</li>
                        <li>Dugaan keracunan cokelat, bawang, atau obat manusia</li>
                        <li>Tidak bisa buang air kecil atau muntah terus-menerus</li>
                    </ul>
                </div>
                <p class="text-xs text-[#59597a] pt-2 border-t border-[#e0e0f0]">
                    Catatan: Hasil konsultasi AI merupakan skrining awal, bukan diagnosis dokter hewan.
                </p>
            </section>
        </div>

        <section class="glass-strong rounded-3xl p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-[#2a2a4a]">Jadwalkan Konsultasi ke Dokter Hewan</h2>
                    <p class="text-xs sm:text-sm text-[#59597a]">Kirim keluhan hewan kesayangan Anda agar langsung masuk ke antrian evaluasi dokter.</p>
                </div>
            </div>

            @if (session('success'))
                <div role="status" class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm font-medium text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('consultations.request') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                @csrf
                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Nama Hewan</span>
                    <input type="text" name="pet_name" required maxlength="80" placeholder="Misal: Mochi" class="w-full rounded-2xl border-[#d5d2ec] bg-white/85 text-sm" />
                </label>
                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Jenis Hewan</span>
                    <select name="pet_type" class="w-full rounded-2xl border-[#d5d2ec] bg-white/85 text-sm">
                        <option value="Kucing">Kucing</option>
                        <option value="Anjing">Anjing</option>
                    </select>
                </label>
                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Perkiraan Urgensi</span>
                    <select name="urgency" class="w-full rounded-2xl border-[#d5d2ec] bg-white/85 text-sm">
                        <option value="PANTAU">Pantau (Ringan)</option>
                        <option value="SEGERA">Segera (&le; 24 jam)</option>
                        <option value="DARURAT">Darurat</option>
                    </select>
                </label>
                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Usia Hewan (Opsional)</span>
                    <input type="text" name="pet_age" maxlength="60" placeholder="Misal: 2 tahun" class="w-full rounded-2xl border-[#d5d2ec] bg-white/85 text-sm" />
                </label>
                <label class="block sm:col-span-2 lg:col-span-3">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Keluhan Singkat</span>
                    <input type="text" name="complaint" required maxlength="2000" placeholder="Ceritakan gejala yang dialami hewan..." class="w-full rounded-2xl border-[#d5d2ec] bg-white/85 text-sm" />
                </label>
                <div class="flex items-end">
                    <button type="submit" class="btn-catcare w-full justify-center">Kirim ke Dokter</button>
                </div>
            </form>

            @if (($consultations ?? collect())->isNotEmpty())
                <div class="pt-4 border-t border-[#e0e0f0] space-y-3">
                    <h3 class="text-sm font-bold text-[#2a2a4a]">Riwayat Pengajuan Dokter Anda</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach ($consultations as $item)
                            <div class="rounded-2xl bg-white/80 border border-[#e0e0f0] p-4 space-y-2">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-bold text-[#2a2a4a]">{{ $item->queue_code }} · {{ $item->pet_name }} ({{ $item->pet_type }})</span>
                                    <span class="px-2.5 py-0.5 rounded-full font-semibold bg-[#e4dfff] text-[#4c35b0]">{{ ucfirst($item->status) }}</span>
                                </div>
                                <p class="text-xs text-[#59597a]">{{ $item->complaint }}</p>
                                @if ($item->doctor_notes)
                                    <div class="rounded-xl bg-[#f5f5ff] p-2.5 text-xs text-[#2a2a4a]">
                                        <span class="font-semibold block text-[#4c35b0]">Catatan {{ $item->doctor?->name ?? 'Dokter' }}:</span>
                                        {{ $item->doctor_notes }}
                                        @if ($item->recommendedProduct)
                                            <span class="block mt-1 font-semibold text-emerald-700">Saran produk: {{ $item->recommendedProduct->name }} @if($item->recommended_dosage) ({{ $item->recommended_dosage }}) @endif</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        @if ($featuredProducts->isNotEmpty())
            <section class="glass-strong rounded-3xl p-6">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-[#2a2a4a]">Rekomendasi Perlengkapan di Gerai</h2>
                        <p class="text-xs sm:text-sm text-[#59597a]">Tersedia untuk pembelian langsung melalui kasir klinik Cat Care.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($featuredProducts as $product)
                        <div class="rounded-2xl bg-white/80 border border-[#e0e0f0] p-4 flex flex-col justify-between gap-2">
                            <div>
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#e4dfff] text-[#4c35b0]">{{ $product->category }}</span>
                                <h3 class="mt-2 font-bold text-sm text-[#2a2a4a]">{{ $product->name }}</h3>
                                @if ($product->description)
                                    <p class="mt-1 text-xs text-[#59597a] line-clamp-2">{{ $product->description }}</p>
                                @endif
                            </div>
                            <div class="pt-2 border-t border-[#e0e0f0] flex items-center justify-between text-xs">
                                <span class="font-bold text-sm text-[#6e56cf] tabular-nums">{{ $product->formattedPrice() }}</span>
                                <span class="text-[#59597a] tabular-nums">Stok {{ $product->stock }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
