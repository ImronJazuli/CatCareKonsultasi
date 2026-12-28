<x-app-layout>
    <x-slot name="title">Data Hewan Peliharaan — BCR Petcare</x-slot>

    <x-slot name="header">
        <div class="flex items-center gap-3.5">
            <div class="hidden sm:flex items-end shrink-0">
                <img src="{{ asset('images/mascots/Mochi_HappyAnswer.svg') }}" alt="Mochi" title="Klik Mochi!" width="50" height="50" class="cc-mascot w-12 h-12 object-contain" />
                <img src="{{ asset('images/mascots/Boba_HappyWag.svg') }}" alt="Boba" title="Klik Boba!" width="44" height="44" class="cc-mascot cc-mascot--alt w-11 h-11 object-contain -ml-2" />
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight" data-cc-motion="rise" data-cc-split="lines">
                    Profil Hewan Peliharaan
                </h1>
                <p class="text-sm text-[#55527a]">
                    Data tersimpan dipakai otomatis di ruang /chat, reservasi klinik, dan rekam medis dokter (khusus Kucing &amp; Anjing).
                </p>
            </div>
        </div>
        <x-selection-button variant="amber" id="openCreatePetBtn" class="shrink-0">
            + Tambah Hewan
        </x-selection-button>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @if ($errors->any())
            <div role="alert" class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 space-y-1">
                <p class="font-bold">Periksa kembali data hewan yang diisi:</p>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="glass-strong rounded-3xl p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('pets.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1 min-w-[240px]">
                <label class="relative flex-1 min-w-[210px] max-w-md">
                    <span class="sr-only">Cari nama hewan, ras, microchip, atau alergi</span>
                    <input type="search"
                           name="q"
                           value="{{ $q }}"
                           placeholder="Cari nama, ras, warna bulu, alergi..."
                           class="w-full rounded-full border-[#d5d2ec] bg-white/85 pl-4 pr-4 py-2 text-sm text-[#2a2a4a] focus:border-[#6e56cf] focus:ring-[#6e56cf]" />
                </label>
                @if ($species !== '')
                    <input type="hidden" name="species" value="{{ $species }}" />
                @endif
                <button type="submit" class="btn-catcare-ghost text-sm px-4 py-2">Cari</button>
                @if ($q !== '' || $species !== '')
                    <a href="{{ route('pets.index') }}" class="text-xs font-semibold text-[#59597a] hover:text-[#6e56cf] px-2">Reset</a>
                @endif
            </form>

            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter jenis hewan">
                <img src="{{ asset('images/stickers/Tracker_WalkingCatSide.svg') }}" alt="" width="36" height="36" class="cc-mascot w-9 h-9 object-contain hidden md:block mr-1" aria-hidden="true" />
                <a href="{{ route('pets.index', array_filter(['q' => $q])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $species === '' ? 'bg-[#6e56cf] text-white' : 'bg-white/75 text-[#59597a] border border-[#d5d2ec] hover:border-[#6e56cf]' }}">
                    Semua ({{ $pets->count() }})
                </a>
                @foreach (\App\Models\Pet::SPECIES as $sp)
                    <a href="{{ route('pets.index', array_filter(['q' => $q, 'species' => $sp])) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $species === $sp ? 'bg-[#6e56cf] text-white' : 'bg-white/75 text-[#59597a] border border-[#d5d2ec] hover:border-[#6e56cf]' }}">
                        {{ $sp }}
                    </a>
                @endforeach
            </div>
        </section>

        @if ($pets->isEmpty())
            <section class="rounded-[28px] bg-white border-2 border-[#6e56cf] p-8 sm:p-10 text-center flex flex-col items-center gap-4 shadow-sm">
                <div class="w-48 h-28 rounded-2xl bg-[#e9e5ff] border border-[#dcd8f5] flex items-end justify-center gap-1.5 p-2">
                    <img src="{{ asset('images/stickers/HarnessLeash.svg') }}" alt="" width="38" height="38" class="cc-mascot w-9 h-9 object-contain self-center" aria-hidden="true" />
                    <img src="{{ asset('images/mascots/Mochi_HappyAnswer.svg') }}" alt="Mochi" title="Klik Mochi!" width="76" height="76" class="cc-mascot w-[76px] h-[76px] object-contain" />
                    <img src="{{ asset('images/mascots/Boba_HappyWag.svg') }}" alt="Boba" title="Klik Boba!" width="70" height="70" class="cc-mascot cc-mascot--alt w-[70px] h-[70px] object-contain" />
                </div>
                <div class="max-w-md mx-auto space-y-1.5">
                    <h2 class="text-lg sm:text-xl font-bold text-[#232142]">
                        {{ $q !== '' || $species !== '' ? 'Tidak ada hewan yang cocok dengan filter' : 'Tambahkan profil kucing atau anjing pertamamu' }}
                    </h2>
                    <p class="text-sm text-[#55527a]">
                        Simpan nama, ras, umur, berat badan, status steril, dan riwayat vaksinasi agar tidak perlu mengisi ulang saat skrining atau reservasi.
                    </p>
                </div>
                <x-selection-button variant="amber" onclick="document.getElementById('openCreatePetBtn')?.click()">
                    + Daftarkan Hewan Pertama
                </x-selection-button>
            </section>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-cc-items=".pet-card">
                @foreach ($pets as $pet)
                    @php
                        $petPayload = [
                            'id' => $pet->id,
                            'name' => $pet->name,
                            'species' => $pet->species,
                            'breed' => $pet->breed,
                            'gender' => $pet->gender,
                            'color_markings' => $pet->color_markings,
                            'birth_date' => $pet->birth_date?->format('Y-m-d'),
                            'age_text' => $pet->age_text,
                            'weight_kg' => $pet->weight_kg,
                            'is_sterilized' => $pet->is_sterilized === null ? '' : ($pet->is_sterilized ? '1' : '0'),
                            'microchip_number' => $pet->microchip_number,
                            'vaccination_status' => $pet->vaccination_status,
                            'vaccine_history' => $pet->vaccine_history,
                            'allergies' => $pet->allergies,
                            'medical_notes' => $pet->medical_notes,
                            'avatar_url' => $pet->avatarUrl(),
                            'avatar_source' => $pet->avatarSource(),
                            'update_url' => route('pets.update', $pet),
                        ];
                        $vaccBadgeClass = match ($pet->vaccination_status) {
                            'lengkap' => 'bg-[#E4F6F0] text-[#134e4a] border-[#8fd4c1]',
                            'sebagian' => 'bg-[#fef3c7] text-[#92400e] border-[#fcd34d]',
                            default => 'bg-[#f5f5ff] text-[#55527a] border-[#dcd8f5]',
                        };
                        $petPhoto = $pet->avatarUrl();
                        $isUploadedPhoto = $pet->avatarSource() === 'uploaded';
                        $frameTint = $pet->species === 'Anjing' ? '#fce7f3' : '#e9e5ff';
                    @endphp
                    <article class="pet-card cc-stagger rounded-3xl bg-white border border-[#dcd8f5] overflow-hidden flex flex-col justify-between transition hover:shadow-lg" data-cc-motion="card">
                        <div>
                            <div class="relative h-44 p-2" style="background: {{ $frameTint }};">
                                <img src="{{ $petPhoto }}" alt="{{ $pet->name }} ({{ $pet->species }})" width="380" height="176" loading="lazy" class="w-full h-full object-cover rounded-2xl bg-[#f5f5ff]" />
                                <span class="absolute left-4 top-4 inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border shadow-sm {{ $vaccBadgeClass }}">
                                    {{ $pet->vaccinationLabel() }}
                                </span>
                                <span class="absolute right-4 bottom-4 inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold border shadow-sm {{ $isUploadedPhoto ? 'bg-[#E4F6F0] text-[#134e4a] border-[#8fd4c1]' : 'bg-white/95 text-[#4c35b0] border-[#dcd8f5]' }}">
                                    {{ $isUploadedPhoto ? 'Foto Sendiri' : 'Otomatis' }}
                                </span>
                            </div>

                            <div class="p-5 space-y-3">
                                <div>
                                    <h2 class="text-xl font-bold text-[#232142] truncate">{{ $pet->name }}</h2>
                                    <p class="text-xs font-semibold text-[#6e56cf] mt-0.5">
                                        {{ $pet->species }}@if($pet->gender) &middot; {{ $pet->gender }}@endif
                                        @if ($pet->breed) &middot; {{ $pet->breed }} @endif
                                    </p>
                                </div>

                                <dl class="grid grid-cols-3 gap-2 rounded-2xl bg-[#f5f5ff] border border-[#e2dff4] p-2.5 text-xs">
                                    <div>
                                        <dt class="text-[10px] text-[#55527a]">Usia</dt>
                                        <dd class="font-bold text-[#232142] mt-0.5 truncate">{{ $pet->displayAge() }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[10px] text-[#55527a]">Berat</dt>
                                        <dd class="font-bold text-[#232142] mt-0.5 tabular-nums truncate">{{ $pet->weightLabel() }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[10px] text-[#55527a]">Steril</dt>
                                        <dd class="font-bold text-[#232142] mt-0.5 truncate">{{ $pet->sterilizationLabel() }}</dd>
                                    </div>
                                </dl>

                                <div class="space-y-1.5 text-xs text-[#55527a]">
                                    @if ($pet->color_markings)
                                        <p><strong class="text-[#232142]">Warna:</strong> {{ $pet->color_markings }}</p>
                                    @endif
                                    @if ($pet->microchip_number)
                                        <p><strong class="text-[#232142]">Microchip:</strong> <span class="font-mono">{{ $pet->microchip_number }}</span></p>
                                    @endif
                                    @if ($pet->vaccine_history)
                                        <p><strong class="text-[#232142]">Vaksin:</strong> {{ $pet->vaccine_history }}</p>
                                    @endif
                                    @if ($pet->allergies)
                                        <div class="rounded-xl bg-[#fff1f2] border border-[#fecdd3] px-3 py-1.5 text-[#881337]">
                                            <strong>Alergi:</strong> {{ $pet->allergies }}
                                        </div>
                                    @endif
                                    @if ($pet->medical_notes)
                                        <div class="rounded-xl bg-[#f5f5ff] border border-[#e2dff4] px-3 py-1.5 text-[#232142]">
                                            <strong class="text-[#4c35b0]">Catatan:</strong> {{ $pet->medical_notes }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="px-5 py-3.5 border-t border-[#e8e5f6] flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <button type="button"
                                        class="btn-edit-pet px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#e9e5ff] text-[#4c35b0] hover:bg-[#d8cffc] transition"
                                        data-pet='@json($petPayload)'>
                                    Edit Profil
                                </button>
                                <a href="{{ route('reservations.create', ['pet_id' => $pet->id]) }}"
                                   class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#6e56cf] text-white hover:bg-[#5b44b8] transition">
                                    Reservasi
                                </a>
                            </div>
                            <button type="button"
                                    class="btn-delete-pet inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 hover:bg-rose-100 transition"
                                    data-pet-name="{{ $pet->name }}"
                                    data-delete-url="{{ route('pets.destroy', $pet) }}">
                                Hapus
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Modal Tambah / Edit Data Hewan -->
    <dialog id="petFormDialog" class="catcare-dialog w-[min(680px,calc(100vw-24px))] rounded-3xl p-0 bg-white border border-[#d5d2ec] shadow-2xl">
        <div class="flex items-center justify-between px-6 py-4 border-b border-[#e0e0f0]">
            <div>
                <h2 id="petDialogTitle" class="text-lg font-bold text-[#2a2a4a]">Tambah Data Hewan</h2>
                <p class="text-xs text-[#59597a]">Data klinis standar pasien klinik kucing &amp; anjing BCR Petcare.</p>
            </div>
            <button type="button" id="closePetDialogBtn" aria-label="Tutup dialog" class="w-9 h-9 rounded-full grid place-items-center text-[#59597a] hover:bg-[#f5f5ff] hover:text-[#2a2a4a]">
                &times;
            </button>
        </div>

        <form id="petForm" method="POST" action="{{ route('pets.store') }}" enctype="multipart/form-data" class="p-6 space-y-4 max-h-[78vh] overflow-y-auto">
            @csrf
            <input type="hidden" name="_method" id="petFormMethod" value="POST" />
            <input type="hidden" name="remove_photo" id="pet_remove_photo" value="0" />

            <!-- Zone Upload Foto Asli Hewan (selaras mockup FigCraft U02) -->
            <div id="petPhotoDropzone" class="rounded-2xl bg-[#f8f8ff] border-2 border-dashed border-[#6e56cf]/60 p-4 flex flex-col sm:flex-row items-center gap-4 transition">
                <div class="flex flex-col items-center gap-1.5 shrink-0">
                    <div class="w-32 h-24 rounded-2xl bg-[#e9e5ff] border border-[#dcd8f5] overflow-hidden grid place-items-center">
                        <img id="petPhotoPreview" src="{{ asset('images/pets/unsplash/cat_03_orange_kitten_rest.jpg') }}" alt="Preview foto hewan" class="w-full h-full object-cover" />
                    </div>
                    <span id="petPhotoModeLabel" class="text-[10.5px] font-bold px-2.5 py-0.5 rounded-full bg-[#e9e5ff] text-[#4c35b0]">Otomatis Pool Unsplash</span>
                </div>
                <div class="flex-1 text-center sm:text-left space-y-2 min-w-0">
                    <p class="text-sm font-bold text-[#232142]">Foto Profil Hewan (Opsional)</p>
                    <p class="text-xs text-[#55527a] leading-relaxed">
                        Unggah foto asli kucing/anjing (JPG, PNG, WebP maks. 2 MB). Jika kosong, sistem otomatis memilih foto unik sesuai ras &amp; nama hewan.
                    </p>
                    <input type="file" id="pet_photo_input" name="photo" accept="image/jpeg,image/png,image/webp" class="hidden" />
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 pt-0.5">
                        <button type="button" id="pickPetPhotoBtn" class="px-4 py-1.5 rounded-full text-xs font-bold bg-[#6e56cf] text-white hover:bg-[#5b44b8] transition">
                            + Pilih Foto
                        </button>
                        <button type="button" id="usePoolPhotoBtn" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#e9e5ff] text-[#4c35b0] hover:bg-[#d8cffc] transition">
                            Pakai Pool Otomatis
                        </button>
                        <button type="button" id="removePetPhotoBtn" class="hidden px-3 py-1.5 rounded-full text-xs font-semibold bg-[#ffe4e6] text-[#881337] hover:bg-rose-200 transition">
                            Hapus Foto
                        </button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Nama Hewan <span class="text-rose-600">*</span></span>
                    <input type="text" id="pet_name" name="name" required maxlength="80" value="{{ old('name') }}" placeholder="Misal: Mochi" class="w-full rounded-2xl border-[#d5d2ec] text-sm" />
                </label>

                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Jenis Hewan <span class="text-rose-600">*</span></span>
                    <select id="pet_species" name="species" required class="w-full rounded-2xl border-[#d5d2ec] text-sm">
                        @foreach (\App\Models\Pet::SPECIES as $sp)
                            <option value="{{ $sp }}" @selected(old('species', 'Kucing') === $sp)>{{ $sp }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Ras / Breed</span>
                    <input type="text" id="pet_breed" name="breed" maxlength="80" list="breedSuggestions" value="{{ old('breed') }}" placeholder="Misal: Persian / Domestik" class="w-full rounded-2xl border-[#d5d2ec] text-sm" />
                    <datalist id="breedSuggestions"></datalist>
                </label>

                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Jenis Kelamin</span>
                    <select id="pet_gender" name="gender" class="w-full rounded-2xl border-[#d5d2ec] text-sm">
                        <option value="">Pilih jenis kelamin</option>
                        @foreach (\App\Models\Pet::GENDERS as $g)
                            <option value="{{ $g }}" @selected(old('gender') === $g)>{{ $g }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Tanggal Lahir (Opsional)</span>
                    <input type="date" id="pet_birth_date" name="birth_date" max="{{ now()->toDateString() }}" value="{{ old('birth_date') }}" class="w-full rounded-2xl border-[#d5d2ec] text-sm" />
                </label>

                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Perkiraan Umur (Jika Tgl Lahir Tdk Tahu)</span>
                    <input type="text" id="pet_age_text" name="age_text" maxlength="60" value="{{ old('age_text') }}" placeholder="Misal: 2 tahun / 6 bulan" class="w-full rounded-2xl border-[#d5d2ec] text-sm" />
                </label>

                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Berat Badan (kg)</span>
                    <input type="number" id="pet_weight_kg" name="weight_kg" step="0.05" min="0.05" max="120" value="{{ old('weight_kg') }}" placeholder="Misal: 3.8" class="w-full rounded-2xl border-[#d5d2ec] text-sm" />
                </label>

                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Status Sterilisasi (Kebiri)</span>
                    <select id="pet_is_sterilized" name="is_sterilized" class="w-full rounded-2xl border-[#d5d2ec] text-sm">
                        <option value="" @selected(old('is_sterilized', '') === '')>Belum Diketahui</option>
                        <option value="1" @selected(old('is_sterilized') === '1')>Sudah Steril</option>
                        <option value="0" @selected(old('is_sterilized') === '0')>Belum Steril</option>
                    </select>
                </label>

                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Warna / Corak Bulu</span>
                    <input type="text" id="pet_color_markings" name="color_markings" maxlength="80" value="{{ old('color_markings') }}" placeholder="Misal: Putih krim / Calico" class="w-full rounded-2xl border-[#d5d2ec] text-sm" />
                </label>

                <label class="block">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Nomor Microchip (Opsional)</span>
                    <input type="text" id="pet_microchip_number" name="microchip_number" maxlength="60" value="{{ old('microchip_number') }}" placeholder="15 digit nomor microchip" class="w-full rounded-2xl border-[#d5d2ec] text-sm" />
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-2 border-t border-[#e0e0f0]">
                <label class="block sm:col-span-2">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Status Vaksinasi <span class="text-rose-600">*</span></span>
                    <select id="pet_vaccination_status" name="vaccination_status" required class="w-full rounded-2xl border-[#d5d2ec] text-sm">
                        @foreach ($vaccinationLabels as $key => $label)
                            <option value="{{ $key }}" @selected(old('vaccination_status', 'belum') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block sm:col-span-2">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Riwayat Vaksin &amp; Obat Cacing</span>
                    <textarea id="pet_vaccine_history" name="vaccine_history" rows="2" maxlength="1000" placeholder="Catat nama vaksin dan bulan/tahun terakhir..." class="w-full rounded-2xl border-[#d5d2ec] text-sm">{{ old('vaccine_history') }}</textarea>
                    <small id="vaccineHint" class="block mt-1 text-[11px] text-[#59597a]"></small>
                </label>

                <label class="block sm:col-span-2">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Alergi Pakan / Obat / Lingkungan</span>
                    <textarea id="pet_allergies" name="allergies" rows="2" maxlength="1000" placeholder="Contoh: Alergi protein ayam, sensitif shampo tertentu, atau Tidak ada" class="w-full rounded-2xl border-[#d5d2ec] text-sm">{{ old('allergies') }}</textarea>
                </label>

                <label class="block sm:col-span-2">
                    <span class="block text-xs font-semibold text-[#59597a] mb-1">Catatan Medis / Obat Rutin</span>
                    <textarea id="pet_medical_notes" name="medical_notes" rows="2" maxlength="2000" placeholder="Riwayat sakit, operasi, atau suplemen yang sedang dikonsumsi..." class="w-full rounded-2xl border-[#d5d2ec] text-sm">{{ old('medical_notes') }}</textarea>
                </label>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#e0e0f0]">
                <button type="button" id="cancelPetDialogBtn" class="btn-catcare-ghost text-sm px-4 py-2">Batal</button>
                <button type="submit" id="submitPetDialogBtn" class="btn-catcare text-sm px-5 py-2">Simpan Data Hewan</button>
            </div>
        </form>
    </dialog>

    <!-- Dialog Konfirmasi Hapus Hewan -->
    <dialog id="petDeleteDialog" class="catcare-dialog w-[min(420px,calc(100vw-24px))] rounded-3xl p-6 bg-white border border-rose-200 shadow-2xl space-y-4">
        <div class="space-y-1.5">
            <h2 class="text-lg font-bold text-[#2a2a4a]">Hapus Data Hewan?</h2>
            <p class="text-sm text-[#59597a]">
                Data profil medis <strong id="deletePetTargetName" class="text-[#2a2a4a]">hewan ini</strong> akan dihapus dari daftar peliharaan Anda.
            </p>
        </div>
        <form id="petDeleteForm" method="POST" action="" class="flex items-center justify-end gap-2 pt-2">
            @csrf
            @method('DELETE')
            <button type="button" id="cancelDeletePetBtn" class="btn-catcare-ghost text-sm px-4 py-2">Batal</button>
            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-rose-600 text-white hover:bg-rose-700 transition">
                Ya, Hapus
            </button>
        </form>
    </dialog>

    @push('scripts')
        <script>
            (() => {
                const breeds = @json($commonBreeds);
                const vaccineHints = @json($recommendedVaccines);
                const storeUrl = @json(route('pets.store'));

                const dialog = document.getElementById('petFormDialog');
                const deleteDialog = document.getElementById('petDeleteDialog');
                const form = document.getElementById('petForm');
                const methodInput = document.getElementById('petFormMethod');
                const titleEl = document.getElementById('petDialogTitle');
                const submitBtn = document.getElementById('submitPetDialogBtn');
                const speciesEl = document.getElementById('pet_species');
                const datalistEl = document.getElementById('breedSuggestions');
                const hintEl = document.getElementById('vaccineHint');
                const photoInput = document.getElementById('pet_photo_input');
                const photoPreview = document.getElementById('petPhotoPreview');
                const photoModeLabel = document.getElementById('petPhotoModeLabel');
                const removePhotoInput = document.getElementById('pet_remove_photo');
                const removePhotoBtn = document.getElementById('removePetPhotoBtn');
                const dropzone = document.getElementById('petPhotoDropzone');
                const defaultCatPreview = @json(asset('images/pets/unsplash/cat_03_orange_kitten_rest.jpg'));
                const defaultDogPreview = @json(asset('images/pets/unsplash/dog_01_golden.jpg'));
                let objectUrl = null;

                const setPhotoPreview = (src, source) => {
                    photoPreview.src = src;
                    if (source === 'uploaded') {
                        photoModeLabel.textContent = 'Foto Upload Sendiri';
                        photoModeLabel.className = 'text-[10.5px] font-bold px-2.5 py-0.5 rounded-full bg-[#E4F6F0] text-[#134e4a]';
                        removePhotoBtn.classList.remove('hidden');
                    } else {
                        photoModeLabel.textContent = 'Otomatis Pool Unsplash';
                        photoModeLabel.className = 'text-[10.5px] font-bold px-2.5 py-0.5 rounded-full bg-[#e9e5ff] text-[#4c35b0]';
                        removePhotoBtn.classList.add('hidden');
                    }
                };

                const clearSelectedFile = () => {
                    if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
                    if (photoInput) photoInput.value = '';
                };

                const applyFilePreview = (file) => {
                    if (!file) return;
                    if (objectUrl) URL.revokeObjectURL(objectUrl);
                    objectUrl = URL.createObjectURL(file);
                    removePhotoInput.value = '0';
                    setPhotoPreview(objectUrl, 'uploaded');
                };

                document.getElementById('pickPetPhotoBtn')?.addEventListener('click', () => photoInput?.click());
                photoInput?.addEventListener('change', () => {
                    const f = photoInput.files?.[0];
                    if (f) applyFilePreview(f);
                });
                const switchToAutoPool = () => {
                    clearSelectedFile();
                    removePhotoInput.value = '1';
                    setPhotoPreview(speciesEl.value === 'Anjing' ? defaultDogPreview : defaultCatPreview, 'pool');
                };
                document.getElementById('usePoolPhotoBtn')?.addEventListener('click', switchToAutoPool);
                removePhotoBtn?.addEventListener('click', switchToAutoPool);
                dropzone?.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.classList.add('border-[#6e56cf]'); });
                dropzone?.addEventListener('dragleave', () => dropzone.classList.remove('border-[#6e56cf]'));
                dropzone?.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('border-[#6e56cf]');
                    const f = e.dataTransfer?.files?.[0];
                    if (f && photoInput) {
                        const dt = new DataTransfer();
                        dt.items.add(f);
                        photoInput.files = dt.files;
                        applyFilePreview(f);
                    }
                });

                const syncSpeciesHelpers = (species) => {
                    const list = breeds[species] || [];
                    datalistEl.innerHTML = '';
                    list.forEach((b) => {
                        const opt = document.createElement('option');
                        opt.value = b;
                        datalistEl.appendChild(opt);
                    });
                    hintEl.textContent = vaccineHints[species]
                        ? `Referensi vaksin inti ${species}: ${vaccineHints[species]}.`
                        : '';
                };

                const resetFormForCreate = () => {
                    form.action = storeUrl;
                    methodInput.value = 'POST';
                    titleEl.textContent = 'Tambah Data Hewan';
                    submitBtn.textContent = 'Simpan Data Hewan';
                    form.reset();
                    clearSelectedFile();
                    removePhotoInput.value = '0';
                    speciesEl.value = 'Kucing';
                    document.getElementById('pet_vaccination_status').value = 'belum';
                    setPhotoPreview(defaultCatPreview, 'pool');
                    syncSpeciesHelpers('Kucing');
                };

                const populateForEdit = (pet) => {
                    form.action = pet.update_url;
                    methodInput.value = 'PATCH';
                    titleEl.textContent = `Ubah Profil · ${pet.name}`;
                    submitBtn.textContent = 'Simpan Perubahan';
                    clearSelectedFile();
                    removePhotoInput.value = '0';

                    document.getElementById('pet_name').value = pet.name ?? '';
                    speciesEl.value = pet.species ?? 'Kucing';
                    document.getElementById('pet_breed').value = pet.breed ?? '';
                    document.getElementById('pet_gender').value = pet.gender ?? '';
                    document.getElementById('pet_color_markings').value = pet.color_markings ?? '';
                    document.getElementById('pet_birth_date').value = pet.birth_date ?? '';
                    document.getElementById('pet_age_text').value = pet.age_text ?? '';
                    document.getElementById('pet_weight_kg').value = pet.weight_kg ?? '';
                    document.getElementById('pet_is_sterilized').value = pet.is_sterilized ?? '';
                    document.getElementById('pet_microchip_number').value = pet.microchip_number ?? '';
                    document.getElementById('pet_vaccination_status').value = pet.vaccination_status ?? 'belum';
                    document.getElementById('pet_vaccine_history').value = pet.vaccine_history ?? '';
                    document.getElementById('pet_allergies').value = pet.allergies ?? '';
                    document.getElementById('pet_medical_notes').value = pet.medical_notes ?? '';

                    setPhotoPreview(
                        pet.avatar_url || (speciesEl.value === 'Anjing' ? defaultDogPreview : defaultCatPreview),
                        pet.avatar_source === 'uploaded' ? 'uploaded' : 'pool'
                    );
                    syncSpeciesHelpers(speciesEl.value);
                };

                speciesEl?.addEventListener('change', () => syncSpeciesHelpers(speciesEl.value));
                syncSpeciesHelpers(speciesEl?.value || 'Kucing');

                document.getElementById('openCreatePetBtn')?.addEventListener('click', () => {
                    resetFormForCreate();
                    dialog.showModal();
                });

                document.getElementById('closePetDialogBtn')?.addEventListener('click', () => dialog.close());
                document.getElementById('cancelPetDialogBtn')?.addEventListener('click', () => dialog.close());

                document.querySelectorAll('.btn-edit-pet').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const raw = btn.getAttribute('data-pet');
                        if (!raw) return;
                        populateForEdit(JSON.parse(raw));
                        dialog.showModal();
                    });
                });

                const deleteForm = document.getElementById('petDeleteForm');
                const deleteNameEl = document.getElementById('deletePetTargetName');
                document.querySelectorAll('.btn-delete-pet').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        deleteForm.action = btn.getAttribute('data-delete-url') || '';
                        deleteNameEl.textContent = btn.getAttribute('data-pet-name') || 'hewan ini';
                        deleteDialog.showModal();
                    });
                });
                document.getElementById('cancelDeletePetBtn')?.addEventListener('click', () => deleteDialog.close());

                @if ($errors->any())
                    dialog.showModal();
                @endif
            })();
        </script>
    @endpush
</x-app-layout>
