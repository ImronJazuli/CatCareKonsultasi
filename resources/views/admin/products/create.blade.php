<x-admin-layout>
  <x-slot name="title">Tambah Produk — Cat Care Konsultasi</x-slot>

  <x-slot name="header">
    <div class="flex items-start gap-3.5">
      <span class="m-shape-6 mt-1" style="--m-shape-size: 22px; background: var(--color-5);" aria-hidden="true"></span>
      <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight">Tambah Produk Baru</h1>
        <p class="text-sm text-[#55527a]">Lengkapi informasi produk yang akan dijual di kasir Cat Care.</p>
      </div>
    </div>
    <a href="{{ route('admin.products.index') }}" class="m-btn-2"><span class="m-btn__label">Kembali</span></a>
  </x-slot>

  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <section class="cc-surface p-6 sm:p-8">
      <form method="POST" action="{{ route('admin.products.store') }}">
        @csrf
        @include('admin.products._form', ['submitLabel' => 'Simpan Produk'])
      </form>
    </section>
  </div>
</x-admin-layout>
