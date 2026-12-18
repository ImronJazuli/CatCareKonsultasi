<x-admin-layout>
  <x-slot name="title">Kelola Produk — Cat Care Konsultasi</x-slot>

  <x-slot name="header">
    <div class="flex items-start gap-3.5">
      <span class="m-shape-3 mt-1" style="--m-shape-size: 22px; background: var(--color-5);" aria-hidden="true"></span>
      <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight">Kelola Produk Kasir</h1>
        <p class="text-sm text-[#55527a]">Tambah, ubah, cari, dan pantau stok perlengkapan serta kebutuhan hewan.</p>
      </div>
    </div>
    <a href="{{ route('admin.products.create') }}" class="m-btn">
      <span class="m-btn__label">+ Tambah Produk</span>
    </a>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <section class="cc-surface-lilac p-4 sm:p-5">
      <search>
        <form method="GET" action="{{ route('admin.products.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
          <div class="sm:col-span-5">
            <label for="search" class="block text-xs font-semibold text-[#232142] mb-1">Cari Produk</label>
            <input type="search" id="search" name="search" value="{{ $search }}"
                   placeholder="Nama produk, kategori, atau deskripsi..."
                   class="cc-input" />
          </div>

          <div class="sm:col-span-3">
            <label for="category" class="block text-xs font-semibold text-[#232142] mb-1">Kategori</label>
            <select id="category" name="category" class="cc-input">
              <option value="">Semua Kategori</option>
              @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
              @endforeach
            </select>
          </div>

          <div class="sm:col-span-2 flex items-center min-h-[44px]">
            <label for="low_stock" class="inline-flex items-center gap-2 text-sm font-medium text-[#232142] cursor-pointer">
              <input type="checkbox" id="low_stock" name="low_stock" value="1" @checked($lowStockOnly)
                     class="rounded border-[#232142]/30 text-[#6e56cf] focus:ring-[#6e56cf]" />
              <span>Stok menipis</span>
            </label>
          </div>

          <div class="sm:col-span-2 flex gap-2">
            <button type="submit" class="m-btn flex-1"><span class="m-btn__label">Cari</span></button>
            @if ($search !== '' || $category !== '' || $lowStockOnly)
              <a href="{{ route('admin.products.index') }}" class="m-btn-2"><span class="m-btn__label">Reset</span></a>
            @endif
          </div>
        </form>
      </search>
    </section>

    <section class="cc-surface p-4 sm:p-6 space-y-4">
      <h2 id="products-table-heading" class="sr-only">Daftar Produk</h2>

      @if ($products->isEmpty())
        <div class="cc-surface-lilac p-8 text-center">
          <p class="text-sm font-medium text-[#55527a]">Tidak ada produk yang cocok dengan kriteria pencarian.</p>
          <div class="mt-4 flex justify-center gap-2.5">
            <a href="{{ route('admin.products.index') }}" class="m-btn-2"><span class="m-btn__label">Lihat Semua</span></a>
            <a href="{{ route('admin.products.create') }}" class="m-btn"><span class="m-btn__label">+ Tambah Produk</span></a>
          </div>
        </div>
      @else
        <div tabindex="0" role="region" aria-labelledby="products-table-heading" class="cc-table-wrap">
          <table class="cc-table responsive-stack text-sm">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($products as $product)
                <tr>
                  <td data-label="Produk">
                    <div class="min-w-0">
                      <div class="font-semibold text-[#232142]">{{ $product->name }}</div>
                      @if ($product->description)
                        <div class="text-xs text-[#55527a] line-clamp-1 max-w-md">{{ $product->description }}</div>
                      @endif
                    </div>
                  </td>
                  <td data-label="Kategori">
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#e9e5ff] text-[#4c35b0]">
                      {{ $product->category }}
                    </span>
                  </td>
                  <td data-label="Harga" class="font-bold text-[#232142] tabular-nums">
                    {{ $product->formattedPrice() }}
                  </td>
                  <td data-label="Stok" class="tabular-nums">
                    @if ($product->stock === 0)
                      <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#fff1f2] text-[#9f1239] border border-[#fda4af]">Habis (0)</span>
                    @elseif ($product->stock <= \App\Models\Product::LOW_STOCK_THRESHOLD)
                      <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#fef3c7] text-[#92400e] border border-[#fcd34d]">{{ $product->stock }} (Menipis)</span>
                    @else
                      <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#dcfce7] text-[#14532d] border border-[#86efac]">{{ $product->stock }}</span>
                    @endif
                  </td>
                  <td data-label="Aksi">
                    <div class="inline-flex items-center gap-2">
                      <a href="{{ route('admin.products.edit', $product) }}"
                         class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#e9e5ff] text-[#4c35b0] hover:bg-[#d8cffc] transition">
                        Edit
                      </a>
                      <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="delete-product-form inline">
                        @csrf
                        @method('DELETE')
                        <button type="button"
                                data-product-name="{{ $product->name }}"
                                class="btn-delete-product px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#fff1f2] text-[#be123c] border border-[#fda4af] hover:bg-rose-100 transition">
                          Hapus
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="pt-2">
          {{ $products->links('vendor.pagination.catcare') }}
        </div>
      @endif
    </section>
  </div>

  <dialog id="dialog-delete-product" class="cc-dialog" aria-labelledby="dialog-del-title">
    <div class="cc-surface p-6 flex flex-col gap-4">
      <div class="flex items-center gap-2.5">
        <span class="m-shape-5" style="--m-shape-size: 16px; background: #e11d48;" aria-hidden="true"></span>
        <h1 id="dialog-del-title" class="text-lg font-bold text-[#232142]">Hapus produk ini?</h1>
      </div>
      <p id="dialog-del-desc" class="text-sm text-[#55527a] leading-relaxed">
        Produk akan dihapus dari katalog kasir. Riwayat transaksi lama tetap aman.
      </p>
      <form method="dialog" class="flex flex-wrap gap-3 pt-1">
        <button type="submit" value="cancel" autofocus class="m-btn-2 flex-1 min-w-[110px]">
          <span class="m-btn__label">Batal</span>
        </button>
        <button type="submit" value="delete"
                class="flex-1 min-w-[110px] min-h-[44px] px-5 rounded-[22px_22px_9px_9px] bg-[#be123c] text-sm font-semibold text-white hover:bg-[#9f1239] transition">
          Ya, Hapus
        </button>
      </form>
    </div>
  </dialog>

  @push('scripts')
    <script>
      (function () {
        const dialog = document.getElementById('dialog-delete-product');
        const desc = document.getElementById('dialog-del-desc');
        let targetForm = null;

        document.querySelectorAll('.btn-delete-product').forEach((btn) => {
          btn.addEventListener('click', () => {
            targetForm = btn.closest('form');
            const name = btn.getAttribute('data-product-name') || 'produk ini';
            desc.textContent = `Apakah Anda yakin ingin menghapus "${name}" dari katalog kasir?`;

            if (dialog && typeof dialog.showModal === 'function') {
              dialog.returnValue = '';
              dialog.showModal();
            } else if (window.confirm(`Hapus produk "${name}"?`)) {
              targetForm.submit();
            }
          });
        });

        if (dialog) {
          dialog.addEventListener('close', () => {
            const val = dialog.returnValue;
            dialog.returnValue = '';
            if (val === 'delete' && targetForm) {
              targetForm.submit();
            }
            targetForm = null;
          });
        }
      })();
    </script>
  @endpush
</x-admin-layout>
