<div class="space-y-5">
  <div>
    <label for="name" class="block font-semibold text-sm text-[#232142]">Nama Produk *</label>
    <input id="name" name="name" type="text" class="cc-input mt-1.5"
           value="{{ old('name', $product->name ?? '') }}" required maxlength="150"
           autocomplete="off"
           placeholder="Contoh: Royal Canin Hair & Skin 400g" />
    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div>
      <label for="category" class="block font-semibold text-sm text-[#232142]">Kategori *</label>
      <select id="category" name="category" required class="cc-input mt-1.5">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($categories as $cat)
          <option value="{{ $cat }}" @selected(old('category', $product->category ?? '') === $cat)>{{ $cat }}</option>
        @endforeach
      </select>
      <x-input-error :messages="$errors->get('category')" class="mt-1.5" />
    </div>

    <div>
      <label for="price" class="block font-semibold text-sm text-[#232142]">Harga (Rp) *</label>
      <input id="price" name="price" type="number" inputmode="numeric" min="0" step="1"
             class="cc-input mt-1.5 tabular-nums"
             value="{{ old('price', $product->price ?? '') }}" required
             autocomplete="off"
             placeholder="50000" />
      <x-input-error :messages="$errors->get('price')" class="mt-1.5" />
    </div>

    <div>
      <label for="stock" class="block font-semibold text-sm text-[#232142]">Stok *</label>
      <input id="stock" name="stock" type="number" inputmode="numeric" min="0" step="1"
             class="cc-input mt-1.5 tabular-nums"
             value="{{ old('stock', $product->stock ?? 0) }}" autocomplete="off" required />
      <x-input-error :messages="$errors->get('stock')" class="mt-1.5" />
    </div>
  </div>

  <div>
    <label for="description" class="block font-semibold text-sm text-[#232142]">Deskripsi Produk</label>
    <textarea id="description" name="description" rows="4" maxlength="2000"
              placeholder="Keterangan singkat manfaat, ukuran, atau cara pakai..."
              class="cc-input mt-1.5">{{ old('description', $product->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-1.5" />
  </div>

  <div class="pt-4 flex flex-wrap items-center justify-end gap-3 border-t border-[#232142]/12">
    <a href="{{ route('admin.products.index') }}" class="m-btn-2"><span class="m-btn__label">Batal</span></a>
    <button type="submit" class="m-btn"><span class="m-btn__label">{{ $submitLabel }}</span></button>
  </div>
</div>
