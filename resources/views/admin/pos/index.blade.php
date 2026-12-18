<x-admin-layout>
  <x-slot name="title">Kasir POS — Cat Care Konsultasi</x-slot>

  <x-slot name="header">
    <div class="flex items-start gap-3.5">
      <span class="m-shape-4 mt-1" style="--m-shape-size: 24px; background: var(--color-5);" aria-hidden="true"></span>
      <div>
        <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight">Kasir Point of Sale (POS)</h1>
        <p class="text-sm text-[#55527a]">Pilih produk ke keranjang, tentukan metode pembayaran, dan cetak struk transaksi.</p>
      </div>
    </div>
    <a href="{{ route('admin.transactions.index') }}" class="m-btn-2"><span class="m-btn__label">Riwayat Transaksi</span></a>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if ($errors->any())
      <div role="alert" class="mb-6 rounded-2xl p-4 bg-[#fff1f2] border border-[#fda4af] text-[#9f1239] text-sm">
        <p class="font-bold mb-1">Transaksi belum dapat diproses:</p>
        <ul class="list-disc list-inside space-y-0.5">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <section class="lg:col-span-7 cc-surface p-5 sm:p-6 space-y-4" aria-labelledby="pos-catalog-title">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-center gap-2.5">
            <span class="m-shape-2" style="--m-shape-size: 14px; background: var(--color-5);" aria-hidden="true"></span>
            <h2 id="pos-catalog-title" class="text-lg font-bold text-[#232142]">Pilih Produk</h2>
          </div>
          <div class="flex-1 sm:max-w-xs">
            <label for="pos-search" class="sr-only">Cari produk POS</label>
            <input type="search" id="pos-search" placeholder="Cari nama atau kategori produk..." class="cc-input" />
          </div>
        </div>

        <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filter kategori">
          <button type="button" data-cat=""
                  class="pos-cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#6e56cf] text-white transition">
            Semua
          </button>
          @foreach ($categories as $cat)
            <button type="button" data-cat="{{ $cat }}"
                    class="pos-cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#f5f5ff] text-[#232142] border border-[#232142]/15 hover:bg-[#e9e5ff] transition">
              {{ $cat }}
            </button>
          @endforeach
        </div>

        <div id="pos-product-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[65vh] overflow-y-auto pr-1">
          @foreach ($products as $product)
            <article class="pos-product-card rounded-2xl bg-[#f5f5ff]/70 border border-[#232142]/12 p-4 flex flex-col justify-between gap-3 transition hover:border-[#6e56cf] hover:bg-white"
                     data-id="{{ $product->id }}"
                     data-name="{{ strtolower($product->name) }}"
                     data-category="{{ $product->category }}">
              <div>
                <div class="flex items-start justify-between gap-2">
                  <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#e9e5ff] text-[#4c35b0]">
                    {{ $product->category }}
                  </span>
                  <span class="text-xs font-bold tabular-nums {{ $product->stock === 0 ? 'text-[#be123c]' : ($product->stock <= \App\Models\Product::LOW_STOCK_THRESHOLD ? 'text-[#92400e]' : 'text-[#15803d]') }}">
                    Stok: {{ $product->stock }}
                  </span>
                </div>
                <h3 class="mt-2 font-bold text-sm text-[#232142] leading-snug">{{ $product->name }}</h3>
              </div>

              <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-[#232142]/10">
                <span class="font-extrabold text-sm text-[#6e56cf] tabular-nums">
                  {{ $product->formattedPrice() }}
                </span>
                <button type="button"
                        class="btn-add-cart px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $product->stock === 0 ? 'bg-slate-200 text-slate-500 cursor-not-allowed' : 'bg-[#6e56cf] text-white hover:bg-[#4c35b0]' }}"
                        data-product-id="{{ $product->id }}"
                        @disabled($product->stock === 0)>
                  {{ $product->stock === 0 ? 'Habis' : '+ Tambah' }}
                </button>
              </div>
            </article>
          @endforeach
        </div>

        <p id="pos-no-results" class="hidden text-center text-sm text-[#55527a] py-6">
          Produk tidak ditemukan untuk pencarian tersebut.
        </p>
      </section>

      <section class="lg:col-span-5 cc-surface p-5 sm:p-6 lg:sticky lg:top-24 space-y-4" aria-labelledby="pos-cart-title">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <span class="m-shape-6" style="--m-shape-size: 14px; background: var(--color-5);" aria-hidden="true"></span>
            <h2 id="pos-cart-title" class="text-lg font-bold text-[#232142]">Keranjang Transaksi</h2>
          </div>
          <button type="button" id="btn-clear-cart" class="text-xs font-semibold text-[#be123c] hover:underline hidden">
            Kosongkan
          </button>
        </div>

        <div id="pos-client-alert" role="alert" class="hidden rounded-xl px-3.5 py-2.5 bg-[#fff1f2] border border-[#fda4af] text-[#9f1239] text-xs font-medium"></div>

        <div id="cart-items-empty" class="cc-surface-lilac p-6 text-center text-sm text-[#55527a]">
          Keranjang masih kosong. Klik <strong>+ Tambah</strong> pada produk di sebelah kiri.
        </div>

        <div id="cart-items-list" class="hidden space-y-2.5 max-h-64 overflow-y-auto pr-1"></div>

        <form id="pos-checkout-form" method="POST" action="{{ route('admin.pos.store') }}" class="space-y-4 pt-3 border-t border-[#232142]/12">
          @csrf
          <div id="cart-hidden-inputs"></div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label for="customer_name" class="block font-semibold text-xs text-[#232142] mb-1">Nama Pembeli (Opsional)</label>
              <input id="customer_name" name="customer_name" type="text" class="cc-input"
                     value="{{ old('customer_name') }}" placeholder="Umum / Walk-in" />
            </div>
            <div>
              <label for="notes" class="block font-semibold text-xs text-[#232142] mb-1">Catatan (Opsional)</label>
              <input id="notes" name="notes" type="text" class="cc-input"
                     value="{{ old('notes') }}" placeholder="Keterangan tambahan" />
            </div>
          </div>

          <fieldset>
            <legend class="block text-xs font-semibold text-[#232142] mb-2">Metode Pembayaran *</legend>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
              @foreach ($paymentMethods as $method)
                @php $checked = old('payment_method', 'Tunai') === $method; @endphp
                <label class="cursor-pointer">
                  <input type="radio" name="payment_method" value="{{ $method }}"
                         class="peer sr-only payment-method-radio" @checked($checked) required />
                  <span class="flex items-center justify-center min-h-[40px] px-2.5 py-1.5 rounded-xl border border-[#232142]/18 bg-[#f5f5ff] text-xs font-semibold text-[#232142] peer-checked:bg-[#6e56cf] peer-checked:text-white peer-checked:border-[#6e56cf] peer-focus-visible:ring-2 peer-focus-visible:ring-[#6e56cf] transition">
                    {{ $method }}
                  </span>
                </label>
              @endforeach
            </div>
          </fieldset>

          <div>
            <div class="flex items-center justify-between mb-1">
              <label for="paid_amount" class="block font-semibold text-xs text-[#232142]">Nominal Bayar (Rp) *</label>
              <button type="button" id="btn-exact-cash" class="m-link text-xs font-semibold text-[#4c35b0]">
                Uang Pas
              </button>
            </div>
            <input id="paid_amount" name="paid_amount" type="number" inputmode="numeric" min="0" step="1"
                   class="cc-input tabular-nums font-bold text-base"
                   value="{{ old('paid_amount', 0) }}" required />
            <div class="mt-2 flex flex-wrap gap-1.5">
              @foreach ([20000, 50000, 100000, 200000] as $preset)
                <button type="button" class="preset-cash px-2.5 py-1 rounded-full bg-[#e9e5ff] border border-[#6e56cf]/20 text-[11px] font-semibold text-[#232142] hover:bg-[#d8cffc] tabular-nums transition"
                        data-amount="{{ $preset }}">
                  Rp {{ number_format($preset, 0, ',', '.') }}
                </button>
              @endforeach
            </div>
          </div>

          <div class="cc-surface-dark p-4 space-y-2 text-sm">
            <div class="flex items-center justify-between text-[#d8cffc]">
              <span>Total Belanja</span>
              <span id="summary-total" class="text-lg font-extrabold text-white tabular-nums">Rp 0</span>
            </div>
            <div class="flex items-center justify-between text-[#d8cffc]">
              <span>Nominal Bayar</span>
              <span id="summary-paid" class="font-semibold text-white tabular-nums">Rp 0</span>
            </div>
            <div class="pt-2 border-t border-white/15 flex items-center justify-between">
              <span class="font-semibold text-white">Kembalian</span>
              <span id="summary-change" class="text-base font-extrabold text-[#8fd4c1] tabular-nums">Rp 0</span>
            </div>
          </div>

          <button type="submit" id="btn-submit-pos" class="m-btn w-full py-3">
            <span class="m-btn__label" id="btn-submit-pos-label">Proses Pembayaran &amp; Cetak Struk</span>
          </button>
        </form>
      </section>
    </div>
  </div>

  @push('scripts')
    <script>
      (function () {
        const productsData = @json($productsPayload);
        const oldItems = @json(old('items', []));
        const productMap = new Map(productsData.map((p) => [Number(p.id), p]));
        const cart = new Map();

        const searchInput = document.getElementById('pos-search');
        const catButtons = document.querySelectorAll('.pos-cat-btn');
        const productCards = document.querySelectorAll('.pos-product-card');
        const noResultsEl = document.getElementById('pos-no-results');
        const cartListEl = document.getElementById('cart-items-list');
        const cartEmptyEl = document.getElementById('cart-items-empty');
        const hiddenInputsEl = document.getElementById('cart-hidden-inputs');
        const clearCartBtn = document.getElementById('btn-clear-cart');
        const paidInput = document.getElementById('paid_amount');
        const summaryTotal = document.getElementById('summary-total');
        const summaryPaid = document.getElementById('summary-paid');
        const summaryChange = document.getElementById('summary-change');
        const checkoutForm = document.getElementById('pos-checkout-form');
        const submitBtn = document.getElementById('btn-submit-pos');
        const submitBtnLabel = document.getElementById('btn-submit-pos-label');
        const clientAlert = document.getElementById('pos-client-alert');

        let activeCategory = '';

        function formatRp(num) {
          return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        function showAlert(msg) {
          if (!msg) {
            clientAlert.classList.add('hidden');
            clientAlert.textContent = '';
            return;
          }
          clientAlert.textContent = msg;
          clientAlert.classList.remove('hidden');
        }

        function filterCatalog() {
          const q = (searchInput.value || '').trim().toLowerCase();
          let visibleCount = 0;

          productCards.forEach((card) => {
            const name = card.getAttribute('data-name') || '';
            const cat = card.getAttribute('data-category') || '';
            const matchCat = !activeCategory || cat === activeCategory;
            const matchSearch = !q || name.includes(q) || cat.toLowerCase().includes(q);
            const show = matchCat && matchSearch;
            card.classList.toggle('hidden', !show);
            if (show) visibleCount++;
          });

          noResultsEl.classList.toggle('hidden', visibleCount > 0);
        }

        function computeTotal() {
          let total = 0;
          cart.forEach((qty, id) => {
            const p = productMap.get(id);
            if (p) total += p.price * qty;
          });
          return total;
        }

        function updateTotals() {
          const total = computeTotal();
          const paid = Math.max(0, parseInt(paidInput.value || '0', 10) || 0);
          const diff = paid - total;

          summaryTotal.textContent = formatRp(total);
          summaryPaid.textContent = formatRp(paid);

          if (diff < 0) {
            summaryChange.textContent = 'Kurang ' + formatRp(Math.abs(diff));
            summaryChange.classList.remove('text-[#8fd4c1]');
            summaryChange.classList.add('text-[#fda4af]');
          } else {
            summaryChange.textContent = formatRp(diff);
            summaryChange.classList.remove('text-[#fda4af]');
            summaryChange.classList.add('text-[#8fd4c1]');
          }
        }

        function renderCart() {
          cartListEl.innerHTML = '';
          hiddenInputsEl.innerHTML = '';

          const isEmpty = cart.size === 0;
          cartEmptyEl.classList.toggle('hidden', !isEmpty);
          cartListEl.classList.toggle('hidden', isEmpty);
          clearCartBtn.classList.toggle('hidden', isEmpty);

          let idx = 0;
          cart.forEach((qty, id) => {
            const product = productMap.get(id);
            if (!product) return;

            const row = document.createElement('div');
            row.className = 'rounded-2xl bg-[#f5f5ff] border border-[#232142]/12 p-3 flex items-center justify-between gap-3';

            const info = document.createElement('div');
            info.className = 'min-w-0 flex-1';
            const title = document.createElement('div');
            title.className = 'font-semibold text-xs sm:text-sm text-[#232142] truncate';
            title.textContent = product.name;
            const sub = document.createElement('div');
            sub.className = 'text-xs text-[#55527a] tabular-nums';
            sub.textContent = `${formatRp(product.price)} × ${qty} = ${formatRp(product.price * qty)}`;
            info.appendChild(title);
            info.appendChild(sub);

            const controls = document.createElement('div');
            controls.className = 'flex items-center gap-1.5 shrink-0';

            const decBtn = document.createElement('button');
            decBtn.type = 'button';
            decBtn.className = 'w-7 h-7 rounded-full border border-[#232142]/20 bg-white font-bold text-sm hover:bg-[#e9e5ff]';
            decBtn.textContent = '−';
            decBtn.setAttribute('aria-label', `Kurangi jumlah ${product.name}`);
            decBtn.addEventListener('click', () => {
              showAlert('');
              if (qty <= 1) cart.delete(id);
              else cart.set(id, qty - 1);
              renderCart();
            });

            const qtySpan = document.createElement('span');
            qtySpan.className = 'w-6 text-center text-xs font-bold tabular-nums';
            qtySpan.textContent = String(qty);

            const incBtn = document.createElement('button');
            incBtn.type = 'button';
            incBtn.className = 'w-7 h-7 rounded-full border border-[#232142]/20 bg-white font-bold text-sm hover:bg-[#e9e5ff] disabled:opacity-40';
            incBtn.textContent = '+';
            incBtn.disabled = qty >= product.stock;
            incBtn.setAttribute('aria-label', `Tambah jumlah ${product.name}`);
            incBtn.addEventListener('click', () => {
              showAlert('');
              if (qty < product.stock) {
                cart.set(id, qty + 1);
                renderCart();
              } else {
                showAlert(`Stok "${product.name}" tersisa ${product.stock}.`);
              }
            });

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'ml-1 w-7 h-7 rounded-full text-xs font-bold text-[#be123c] hover:bg-[#fff1f2]';
            delBtn.textContent = '×';
            delBtn.setAttribute('aria-label', `Hapus ${product.name} dari keranjang`);
            delBtn.addEventListener('click', () => {
              cart.delete(id);
              renderCart();
            });

            controls.appendChild(decBtn);
            controls.appendChild(qtySpan);
            controls.appendChild(incBtn);
            controls.appendChild(delBtn);

            row.appendChild(info);
            row.appendChild(controls);
            cartListEl.appendChild(row);

            const hId = document.createElement('input');
            hId.type = 'hidden';
            hId.name = `items[${idx}][product_id]`;
            hId.value = String(id);

            const hQty = document.createElement('input');
            hQty.type = 'hidden';
            hQty.name = `items[${idx}][quantity]`;
            hQty.value = String(qty);

            hiddenInputsEl.appendChild(hId);
            hiddenInputsEl.appendChild(hQty);
            idx++;
          });

          const selectedMethod = document.querySelector('.payment-method-radio:checked')?.value;
          if (selectedMethod && selectedMethod !== 'Tunai') {
            paidInput.value = String(computeTotal());
          }

          updateTotals();
        }

        if (Array.isArray(oldItems) && oldItems.length > 0) {
          oldItems.forEach((item) => {
            const pid = Number(item.product_id);
            const qty = Number(item.quantity);
            const p = productMap.get(pid);
            if (p && qty > 0) {
              cart.set(pid, Math.min(qty, p.stock || qty));
            }
          });
        }

        document.querySelectorAll('.btn-add-cart').forEach((btn) => {
          btn.addEventListener('click', () => {
            showAlert('');
            const id = Number(btn.getAttribute('data-product-id'));
            const product = productMap.get(id);
            if (!product || product.stock <= 0) return;

            const current = cart.get(id) || 0;
            if (current >= product.stock) {
              showAlert(`Stok "${product.name}" tidak mencukupi (maksimal ${product.stock}).`);
              return;
            }
            cart.set(id, current + 1);
            renderCart();
          });
        });

        clearCartBtn.addEventListener('click', () => {
          cart.clear();
          showAlert('');
          paidInput.value = '0';
          renderCart();
        });

        searchInput.addEventListener('input', filterCatalog);

        catButtons.forEach((btn) => {
          btn.addEventListener('click', () => {
            activeCategory = btn.getAttribute('data-cat') || '';
            catButtons.forEach((b) => {
              const active = (b.getAttribute('data-cat') || '') === activeCategory;
              b.className = 'pos-cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold transition ' +
                (active ? 'bg-[#6e56cf] text-white' : 'bg-[#f5f5ff] text-[#232142] border border-[#232142]/15 hover:bg-[#e9e5ff]');
            });
            filterCatalog();
          });
        });

        document.querySelectorAll('.payment-method-radio').forEach((radio) => {
          radio.addEventListener('change', () => {
            if (radio.value !== 'Tunai') {
              paidInput.value = String(computeTotal());
              updateTotals();
            }
          });
        });

        document.getElementById('btn-exact-cash').addEventListener('click', () => {
          paidInput.value = String(computeTotal());
          updateTotals();
        });

        document.querySelectorAll('.preset-cash').forEach((btn) => {
          btn.addEventListener('click', () => {
            paidInput.value = btn.getAttribute('data-amount') || '0';
            updateTotals();
          });
        });

        paidInput.addEventListener('input', updateTotals);

        checkoutForm.addEventListener('submit', (e) => {
          showAlert('');
          if (cart.size === 0) {
            e.preventDefault();
            showAlert('Keranjang belanja masih kosong. Tambahkan minimal 1 produk terlebih dahulu.');
            searchInput.focus();
            return;
          }
          const total = computeTotal();
          const paid = parseInt(paidInput.value || '0', 10) || 0;
          if (paid < total) {
            e.preventDefault();
            showAlert(`Nominal pembayaran kurang dari total belanja (${formatRp(total)}).`);
            paidInput.focus();
            return;
          }
          submitBtn.disabled = true;
          if (submitBtnLabel) submitBtnLabel.textContent = 'Menyimpan transaksi...';
        });

        renderCart();
      })();
    </script>
  @endpush
</x-admin-layout>
