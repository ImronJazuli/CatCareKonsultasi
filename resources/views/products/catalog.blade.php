<x-app-layout>
    <x-slot name="title">Katalog Produk &amp; Stok — BCR Petcare</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3.5">
            <img src="{{ asset('images/stickers/FoodBowl.svg') }}" alt="" width="44" height="44" class="cc-mascot cc-mascot--alt w-11 h-11 object-contain shrink-0 hidden sm:block" aria-hidden="true" />
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight" data-cc-motion="rise" data-cc-split="lines">
                    Katalog Produk Gerai BCR Petcare
                </h1>
                <p class="text-sm text-[#55527a]">
                    Stok terkini makanan dan aksesoris kucing maupun anjing. Obat medis hanya diberikan melalui resep dokter saat pemeriksaan.
                </p>
            </div>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-catcare-ghost text-sm px-4 py-2 shrink-0">
            &larr; Kembali ke Beranda
        </a>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-[276px_minmax(0,1fr)] gap-6 lg:gap-8 items-start">
            {{-- Sticky Sidebar Filter (Tegal Mentari x BCR Petcare Palette) --}}
            <aside aria-label="Filter katalog produk"
                   class="lg:sticky lg:top-24 rounded-3xl bg-[#ece9ff]/90 border border-[#d8d3f2] p-5 space-y-5 shadow-sm">
                <form method="GET" action="{{ route('products.catalog') }}" class="space-y-5">
                    @if ($category !== '')
                        <input type="hidden" name="category" value="{{ $category }}" />
                    @endif

                    {{-- Search --}}
                    <div class="space-y-2">
                        <label for="catalog-q" class="block text-base font-bold text-[#232142]">Cari</label>
                        <div class="relative">
                            <svg class="w-4 h-4 text-[#55527a] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                            </svg>
                            <input id="catalog-q"
                                   type="search"
                                   name="q"
                                   value="{{ $q }}"
                                   placeholder="Royal Canin, sisir, SKU..."
                                   class="w-full h-10 rounded-full border-[#d4ceee] bg-white pl-10 pr-4 text-sm text-[#232142] placeholder:text-[#787499] focus:border-[#6e56cf] focus:ring-[#6e56cf]" />
                        </div>
                    </div>

                    {{-- Category Chips with Duotone Mini Icons --}}
                    <div class="space-y-2.5">
                        <p class="text-base font-bold text-[#232142]">Kategori</p>
                        <div class="flex flex-wrap lg:flex-col gap-2" role="group" aria-label="Filter kategori produk">
                            <a href="{{ route('products.catalog', array_filter(['q' => $q, 'stock' => $stockFilter, 'sort' => $sort !== 'latest' ? $sort : null])) }}"
                               class="inline-flex items-center gap-2.5 h-10 pl-1.5 pr-4 rounded-full text-sm font-semibold transition {{ $category === '' ? 'bg-[#6e56cf] text-white shadow-sm' : 'bg-white text-[#232142] border border-[#d4ceee] hover:border-[#6e56cf]' }}">
                                <span class="w-7 h-7 rounded-full bg-[#fcd34d] border border-[#232142] grid place-items-center shrink-0" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none"><rect x="4" y="10" width="16" height="10" rx="3" fill="#d8cffc" stroke="#232142" stroke-width="1.6"/><path d="M8 10c0-3 2-5 4-5s4 2 4 5" stroke="#232142" stroke-width="1.6"/></svg>
                                </span>
                                <span class="flex-1">Semua</span>
                                <span class="text-xs opacity-80 tabular-nums">{{ $totalCatalogCount ?? 0 }}</span>
                            </a>
                            @foreach ($categories as $cat)
                                @php
                                    $isCatActive = $category === $cat;
                                    $catIconBg = $cat === 'Makanan' ? '#9ec2ff' : '#f2b6df';
                                    $catCount = $categoryCounts[$cat] ?? 0;
                                @endphp
                                <a href="{{ route('products.catalog', array_filter(['q' => $q, 'category' => $cat, 'stock' => $stockFilter, 'sort' => $sort !== 'latest' ? $sort : null])) }}"
                                   class="inline-flex items-center gap-2.5 h-10 pl-1.5 pr-4 rounded-full text-sm font-semibold transition {{ $isCatActive ? 'bg-[#6e56cf] text-white shadow-sm' : 'bg-white text-[#232142] border border-[#d4ceee] hover:border-[#6e56cf]' }}">
                                    <span class="w-7 h-7 rounded-full border border-[#232142] grid place-items-center shrink-0" style="background: {{ $isCatActive ? '#ffffff' : $catIconBg }}" aria-hidden="true">
                                        @if ($cat === 'Makanan')
                                            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none"><rect x="6" y="4" width="12" height="16" rx="2.5" fill="#fff" stroke="#232142" stroke-width="1.6"/><rect x="6" y="4" width="12" height="5" rx="2" fill="#6e56cf"/></svg>
                                        @else
                                            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none"><circle cx="12" cy="11" r="6" stroke="#232142" stroke-width="2"/><circle cx="12" cy="17" r="2.6" fill="#fcd34d" stroke="#232142" stroke-width="1.4"/></svg>
                                        @endif
                                    </span>
                                    <span class="flex-1">{{ $cat }}</span>
                                    <span class="text-xs opacity-80 tabular-nums">{{ $catCount }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Stock & Sort Filters --}}
                    <div class="space-y-2.5">
                        <label for="catalog-stock" class="block text-base font-bold text-[#232142]">Status Stok</label>
                        <select id="catalog-stock" name="stock" class="w-full rounded-2xl border-[#d4ceee] bg-white text-sm text-[#232142] py-2.5 pl-3.5 pr-8 focus:border-[#6e56cf] focus:ring-[#6e56cf]">
                            <option value="">Semua Status Stok</option>
                            <option value="available" @selected($stockFilter === 'available')>Stok Tersedia (&gt; 0)</option>
                            <option value="low" @selected($stockFilter === 'low')>Stok Menipis (&le; {{ \App\Models\Product::LOW_STOCK_THRESHOLD }})</option>
                        </select>
                    </div>

                    <div class="space-y-2.5">
                        <label for="catalog-sort" class="block text-base font-bold text-[#232142]">Urutkan</label>
                        <select id="catalog-sort" name="sort" class="w-full rounded-2xl border-[#d4ceee] bg-white text-sm text-[#232142] py-2.5 pl-3.5 pr-8 focus:border-[#6e56cf] focus:ring-[#6e56cf]">
                            <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Harga Terendah</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Harga Tertinggi</option>
                            <option value="stock_desc" @selected($sort === 'stock_desc')>Stok Terbanyak</option>
                        </select>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <button type="submit" class="flex-1 min-h-[42px] px-4 rounded-full bg-[#6e56cf] hover:bg-[#5b44b8] text-white text-sm font-semibold transition shadow-sm">
                            Terapkan
                        </button>
                        @if ($q !== '' || $category !== '' || $stockFilter !== '' || $sort !== 'latest')
                            <a href="{{ route('products.catalog') }}"
                               class="inline-flex items-center gap-1.5 min-h-[42px] px-3.5 rounded-full bg-[#ffe4e6] border border-[#f43f5e] text-[#881337] text-xs font-bold hover:bg-[#fecdd3] transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                                    <path d="M18 6 6 18M6 6l12 12"/>
                                </svg>
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <div class="pt-4 border-t border-[#d8d3f2] flex items-center gap-3">
                    <img src="{{ asset('images/mascots/Mochi_CuriousTilt.svg') }}" alt="Mochi" title="Klik Mochi!" width="48" height="48" class="cc-mascot w-12 h-12 object-contain shrink-0" />
                    <p class="text-xs text-[#55527a] leading-snug">
                        Butuh saran pakan atau aksesori untuk anabulmu?
                        <a href="{{ route('chat.index') }}" class="font-bold text-[#6e56cf] hover:underline block mt-0.5">Tanya Mochi &rarr;</a>
                    </p>
                </div>
            </aside>

            {{-- Right Product Grid Area --}}
            <div class="space-y-4 min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-semibold text-[#232142]" aria-live="polite">
                        @if ($products->isEmpty())
                            0 produk ditemukan
                        @else
                            Menampilkan <span class="tabular-nums">{{ $products->count() }}</span> dari <span class="tabular-nums">{{ $products->total() }}</span> produk aktif
                        @endif
                    </p>
                </div>

                @if ($products->isEmpty())
                    <section class="rounded-3xl bg-white border border-[#d8d3f2] p-10 text-center flex flex-col items-center gap-3 shadow-sm">
                        <img src="{{ asset('images/products/EmptyState_NoFilterMatch.svg') }}"
                             alt="Tidak ada produk ditemukan"
                             width="240" height="190"
                             class="w-56 h-auto" />
                        <h2 class="text-lg font-bold text-[#232142]">Belum ada produk yang cocok</h2>
                        <p class="text-sm text-[#55527a] max-w-md">
                            Coba ubah kata kunci pencarian atau kurangi filter kategori/stok agar produk lain ikut muncul.
                        </p>
                        <a href="{{ route('products.catalog') }}"
                           class="mt-1 inline-flex items-center gap-2 px-5 min-h-[42px] rounded-full bg-[#6e56cf] text-white text-sm font-semibold hover:bg-[#5b44b8] transition">
                            Reset &amp; Tampilkan Semua
                        </a>
                    </section>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5" data-cc-items=".catalog-card">
                        @foreach ($products as $product)
                            @php
                                $isOut = $product->stock <= 0;
                                $isLow = ! $isOut && $product->stock <= \App\Models\Product::LOW_STOCK_THRESHOLD;
                                $photo = $product->photoUrl();
                                $frameCol = $product->frameToneColor();
                                $dotCol = $isOut ? '#f43f5e' : ($isLow ? '#fcd34d' : ($product->category === 'Aksesoris' ? '#9ec2ff' : '#8fd4c1'));
                                $tagLabel = $isOut ? 'Stok Habis' : ($isLow ? 'Stok Menipis' : 'Stok Aman');
                            @endphp
                            <article class="catalog-card cc-stagger group rounded-[22px] bg-white border border-[#dcd8f5] overflow-hidden flex flex-col transition hover:-translate-y-0.5 hover:shadow-lg"
                                     style="border-color: #dcd8f5;"
                                     data-cc-motion="card">
                                <a href="{{ route('products.catalog.show', $product) }}" class="relative block aspect-[4/3] p-2" style="background: {{ $frameCol }};">
                                    @if ($photo)
                                        <img src="{{ $photo }}"
                                             alt="{{ $product->name }}"
                                             width="480" height="360"
                                             loading="lazy"
                                             class="w-full h-full object-cover rounded-[15px] bg-[#f5f5ff] transition duration-300 group-hover:scale-[1.02]" />
                                    @else
                                        <div class="w-full h-full rounded-[15px] bg-[#f5f5ff] grid place-items-center text-sm font-semibold text-[#55527a]">
                                            {{ $product->category }}
                                        </div>
                                    @endif
                                    <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white text-[#232142] text-[11px] font-bold shadow-sm">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background: {{ $dotCol }}" aria-hidden="true"></span>
                                        {{ $tagLabel }}
                                    </span>
                                </a>

                                <div class="flex-1 flex flex-col gap-1.5 p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10.5px] font-bold uppercase tracking-wider text-[#6e56cf]">
                                            {{ $product->category }}
                                        </span>
                                        @if ($product->sku)
                                            <span class="text-[10.5px] font-mono text-[#6c6c8a]">SKU: {{ $product->sku }}</span>
                                        @endif
                                    </div>

                                    <h2 class="text-[15.5px] font-bold text-[#232142] leading-snug">
                                        <a href="{{ route('products.catalog.show', $product) }}" class="hover:text-[#6e56cf] transition">
                                            {{ $product->name }}
                                        </a>
                                    </h2>

                                    @if ($product->description)
                                        <p class="text-xs text-[#55527a] line-clamp-2 leading-relaxed">{{ $product->description }}</p>
                                    @endif

                                    <div class="mt-auto pt-3 flex items-center justify-between gap-2">
                                        <span class="text-[17px] font-extrabold text-[#232142] tabular-nums">{{ $product->formattedPrice() }}</span>
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold tabular-nums {{ $isOut ? 'bg-rose-100 text-rose-800' : ($isLow ? 'bg-[#fef3c7] text-[#92400e]' : 'bg-[#E4F6F0] text-[#134e4a]') }}">
                                            {{ $isOut ? 'Habis' : 'Stok ' . $product->stock }}
                                        </span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="pt-3">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
