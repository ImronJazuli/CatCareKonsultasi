<x-app-layout>
    <x-slot name="title">Diskusi {{ $consultation->queue_code }} — BCR Petcare</x-slot>

    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold text-[#6e56cf]">
                {{ $consultation->queue_code }} &middot; {{ $consultation->pet?->name ?? $consultation->pet_name }} ({{ $consultation->pet?->species ?? $consultation->pet_type }})
            </p>
            <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight">
                Diskusi Lanjutan dengan Dokter Hewan
            </h1>
        </div>
        <div class="flex flex-wrap items-center gap-3 shrink-0">
            @if (\Illuminate\Support\Facades\Route::has('reservations.create'))
                <x-selection-button variant="mint" :href="route('reservations.create', ['consultation_id' => $consultation->id, 'pet_id' => $consultation->pet_id])">
                    Buat Reservasi
                </x-selection-button>
            @endif
            <a href="{{ route('consultations.index') }}" class="btn-catcare-ghost text-sm px-4 py-2">
                &larr; Semua Konsultasi
            </a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="cc-card p-4">
                <span class="block text-xs text-[#55527a]">Status Penanganan</span>
                <strong class="mt-1 inline-block px-3 py-0.5 rounded-full text-xs font-bold bg-[#E4F6F0] text-[#134e4a]">{{ ucfirst($consultation->status) }}</strong>
            </div>
            <div class="cc-card p-4">
                <span class="block text-xs text-[#55527a]">Dokter Penanggung Jawab</span>
                <strong class="mt-1 block text-sm font-bold text-[#232142]">{{ $consultation->doctor?->name ?? 'Menunggu dokter jaga' }}</strong>
            </div>
            <div class="cc-card p-4">
                <span class="block text-xs text-[#55527a]">Tingkat Urgensi</span>
                <strong class="mt-1 block text-sm font-bold text-[#232142]">{{ $consultation->urgency }}</strong>
            </div>
        </div>

        @if ($consultation->doctor_notes || $consultation->action_plan || $consultation->recommendedProduct)
            <section class="cc-card p-6 space-y-3">
                <h2 class="text-base font-bold text-[#232142]">Ringkasan Catatan Dokter</h2>
                @if ($consultation->doctor_notes)
                    <div class="rounded-2xl bg-[#f5f5ff] border border-[#e2dff4] p-3.5 text-sm text-[#232142]">
                        <span class="block text-xs font-bold text-[#4c35b0] mb-1">Analisis / Temuan Awal</span>
                        {{ $consultation->doctor_notes }}
                    </div>
                @endif
                @if ($consultation->action_plan)
                    <div class="rounded-2xl bg-[#f5f5ff] border border-[#e2dff4] p-3.5 text-sm text-[#232142]">
                        <span class="block text-xs font-bold text-[#4c35b0] mb-1">Rencana Perawatan di Rumah</span>
                        {{ $consultation->action_plan }}
                    </div>
                @endif
                @if ($consultation->recommendedProduct)
                    <div class="rounded-2xl bg-[#E4F6F0] border border-[#8fd4c1] p-3.5 text-xs text-[#134e4a]">
                        <strong>Rekomendasi Produk Gerai:</strong> {{ $consultation->recommendedProduct->name }}
                        @if ($consultation->recommended_dosage) &mdash; {{ $consultation->recommended_dosage }} @endif
                    </div>
                @endif
            </section>
        @endif

        <section class="cc-card p-5 sm:p-6 space-y-4">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/stickers/SymptomCamera.svg') }}" alt="" width="28" height="28" class="cc-mascot w-7 h-7 object-contain shrink-0" aria-hidden="true" />
                <h2 class="text-base font-bold text-[#232142]">Percakapan Dua Arah</h2>
            </div>

            <div class="space-y-3 max-h-[460px] overflow-y-auto pr-1 flex flex-col">
                @forelse ($consultation->messages as $msg)
                    @php $isCustomer = $msg->sender_role === \App\Models\ConsultationMessage::SENDER_CUSTOMER; @endphp
                    @if ($isCustomer)
                        <div class="max-w-[85%] self-end rounded-[18px] rounded-br-md px-4 py-3 text-sm leading-relaxed bg-[#6e56cf] text-white shadow-sm">
                            <span class="block text-[11px] font-bold mb-1 text-white/85">
                                {{ $msg->sender?->name ?? 'Anda' }}
                            </span>
                            <p class="whitespace-pre-wrap break-words">{{ $msg->message }}</p>
                            <span class="block mt-1 text-[10px] text-right text-white/75">
                                {{ $msg->created_at?->format('d M Y, H:i') }}
                            </span>
                        </div>
                    @else
                        <div class="max-w-[88%] self-start flex items-end gap-2.5">
                            <div class="w-9 h-9 rounded-full bg-[#e9e5ff] border border-[#dcd8f5] grid place-items-center shrink-0 p-1.5" aria-hidden="true">
                                <img src="{{ asset('images/mascots/Stethoscope.svg') }}" alt="" class="w-5 h-5 object-contain" />
                            </div>
                            <div class="rounded-[18px] rounded-bl-md px-4 py-3 text-sm leading-relaxed bg-[#f5f5ff] border border-[#dcd8f5] text-[#232142]">
                                <span class="block text-[11px] font-bold mb-1 text-[#4c35b0]">
                                    {{ $msg->sender?->name ?? 'Dokter Hewan' }}
                                </span>
                                <p class="whitespace-pre-wrap break-words">{{ $msg->message }}</p>
                                <span class="block mt-1 text-[10px] text-right text-[#55527a]">
                                    {{ $msg->created_at?->format('d M Y, H:i') }}
                                </span>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="rounded-2xl bg-[#f5f5ff] border border-[#e2dff4] p-4 text-sm text-[#232142]">
                        <span class="block text-xs font-bold text-[#4c35b0] mb-1">Keluhan Awal</span>
                        {{ $consultation->complaint }}
                    </div>
                @endforelse
            </div>

            <form method="POST" action="{{ route('consultations.messages.store', $consultation) }}" class="pt-3 border-t border-[#e8e5f6] space-y-2.5">
                @csrf
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 p-2 rounded-3xl sm:rounded-full bg-[#f5f5ff] border border-[#d8d3f2] focus-within:border-[#6e56cf] transition">
                    <label for="reply-message" class="sr-only">Tulis balasan untuk dokter hewan</label>
                    <input id="reply-message"
                           type="text"
                           name="message"
                           required
                           maxlength="2000"
                           placeholder="Tulis balasan untuk {{ $consultation->doctor?->name ?? 'dokter hewan' }}..."
                           class="flex-1 bg-transparent border-0 focus:ring-0 px-3 text-sm text-[#232142] placeholder:text-[#787499]" />
                    <button type="submit" class="btn-catcare text-xs px-5 py-2 shrink-0">Kirim</button>
                </div>
                @error('message')
                    <p class="text-xs font-semibold text-rose-700">{{ $message }}</p>
                @enderror
            </form>
        </section>
    </div>
</x-app-layout>
