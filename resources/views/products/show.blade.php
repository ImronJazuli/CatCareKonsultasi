<x-app-layout>
    <x-slot name="title">{{ $product->name }} — Katalog BCR Petcare</x-slot>

    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold text-[#6e56cf]">Katalog Produk Gerai · {{ $product->category }}</p>
            <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight" data-cc-motion="rise" data-cc-split="lines">
                {{ $product->name }}
            </h1>
        </div>
        <a href="{{ route('products.catalog') }}" class="btn-catcare-ghost text-sm px-4 py-2 shrink-0">
            &larr; Kembali ke Katalog
        </a>
    </x-slot>

    @php
        $photo = $product->photoUrl();
        $frameCol = $product->frameToneColor();
        $isOut = $product->stock <= 0;
        $isLow = ! $isOut && $product->stock <= \App\Models\Product::LOW_STOCK_THRESHOLD;
    @endphp

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <article class="rounded-[28px] bg-white border border-[#dcd8f5] p-5 sm:p-8 shadow-sm grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)] gap-6 sm:gap-8 items-start">
            <div class="relative rounded-3xl p-2.5 aspect-[4/3]" style="background: {{ $frameCol }};">
                @if ($photo)
                    <img src="{{ $photo }}" alt="{{ $product->name }}" width="640" height="480" class="w-full h-full object-cover rounded-[18px] bg-[#f5f5ff]" />
                @else
                    <div class="w-full h-full rounded-[18px] bg-[#f5f5ff] grid place-items-center text-sm font-semibold text-[#55527a]">
                        {{ $product->category }}
                    </div>
                @endif
                <span class="absolute left-5 top-5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white text-[#232142] text-xs font-bold shadow-sm">
                    <span class="w-2.5 h-2.5 rounded-full {{ $isOut ? 'bg-rose-500' : ($isLow ? 'bg-amber-400' : 'bg-[#8fd4c1]') }}" aria-hidden="true"></span>
                    {{ $isOut ? 'Stok Habis' : ($isLow ? 'Stok Menipis' : 'Stok Aman') }}
                </span>
            </div>

            <div class="space-y-5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#e9e5ff] text-[#4c35b0]">{{ $product->category }}</span>
                    @if ($product->sku)
                        <span class="px-3 py-1 rounded-full text-xs font-mono bg-[#f5f5ff] border border-[#d8d3f2] text-[#55527a]">SKU: {{ $product->sku }}</span>
                    @endif
                </div>

                <div>
                    <h2 class="text-2xl font-bold text-[#232142] leading-tight">{{ $product->name }}</h2>
                    <strong class="mt-2 block text-3xl font-extrabold text-[#6e56cf] tabular-nums">{{ $product->formattedPrice() }}</strong>
                </div>

                @if ($product->description)
                    <p class="text-sm text-[#55527a] leading-relaxed">{{ $product->description }}</p>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <div class="rounded-2xl bg-[#f5f5ff] border border-[#dcd8f5] p-4">
                        <span class="block text-xs text-[#55527a]">Ketersediaan Stok</span>
                        <strong class="mt-1 block text-base font-bold tabular-nums {{ $isOut ? 'text-rose-700' : ($isLow ? 'text-amber-700' : 'text-[#134e4a]') }}">
                            {{ $isOut ? 'Stok sedang habis' : "{$product->stock} unit tersedia" }}
                        </strong>
                    </div>
                    <div class="rounded-2xl bg-[#E4F6F0] p-4">
                        <span class="block text-xs text-[#134e4a]">Pembelian di Gerai</span>
                        <p class="mt-1 text-xs font-semibold text-[#134e4a] leading-snug">
                            Tunai, QRIS, E-Wallet, atau M-Banking lewat kasir klinik.
                        </p>
                    </div>
                </div>
            </div>
        </article>

        @if ($relatedProducts->isNotEmpty())
            <section class="space-y-4">
                <h2 class="text-lg font-bold text-[#232142]">Produk {{ $product->category }} Lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    @foreach ($relatedProducts as $rel)
                        @php $relPhoto = $rel->photoUrl(); @endphp
                        <a href="{{ route('products.catalog.show', $rel) }}" class="rounded-2xl bg-white border border-[#dcd8f5] overflow-hidden flex flex-col hover:shadow-md transition">
                            <div class="aspect-[4/3] p-1.5" style="background: {{ $rel->frameToneColor() }};">
                                @if ($relPhoto)
                                    <img src="{{ $relPhoto }}" alt="{{ $rel->name }}" width="320" height="240" loading="lazy" class="w-full h-full object-cover rounded-[12px]" />
                                @else
                                    <div class="w-full h-full rounded-[12px] bg-[#f5f5ff] grid place-items-center text-xs text-[#55527a]">{{ $rel->category }}</div>
                                @endif
                            </div>
                            <div class="p-3.5 flex flex-col gap-1 flex-1">
                                <h3 class="font-bold text-sm text-[#232142] leading-snug">{{ $rel->name }}</h3>
                                <div class="mt-auto pt-2 flex items-center justify-between gap-2">
                                    <span class="font-bold text-sm text-[#6e56cf] tabular-nums">{{ $rel->formattedPrice() }}</span>
                                    <span class="text-xs text-[#55527a] tabular-nums">Stok {{ $rel->stock }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
