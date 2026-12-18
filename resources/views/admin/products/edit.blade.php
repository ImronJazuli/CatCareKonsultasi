<x-admin-layout>
  <x-slot name="title">Edit Produk — Cat Care Konsultasi</x-slot>

  <x-slot name="header">
    <div class="flex items-start gap-3.5">
      <span class="m-shape-4 mt-1" style="--m-shape-size: 22px; background: var(--color-5);" aria-hidden="true"></span>
      <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight">Edit Produk</h1>
        <p class="text-sm text-[#55527a]">Perbarui harga, stok, atau detail untuk {{ $product->name }}.</p>
      </div>
    </div>
    <a href="{{ route('admin.products.index') }}" class="m-btn-2"><span class="m-btn__label">Kembali</span></a>
  </x-slot>

  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <section class="cc-surface p-6 sm:p-8">
      <form method="POST" action="{{ route('admin.products.update', $product) }}">
        @csrf
        @method('PUT')
        @include('admin.products._form', ['submitLabel' => 'Perbarui Produk'])
      </form>
    </section>
  </div>
</x-admin-layout>
