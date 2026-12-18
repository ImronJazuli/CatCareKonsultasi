<x-guest-layout>
    <x-slot name="title">Daftar Akun — Cat Care Konsultasi</x-slot>

    <div class="mb-6">
        <h1 class="text-xl font-bold text-[#2a2a4a] tracking-tight">Daftar Akun Customer</h1>
        <p class="mt-1 text-sm text-[#59597a]">Buat akun untuk berkonsultasi dengan Asisten Cat Care.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" class="block mt-1.5 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1.5 w-full" type="password" name="password" required minlength="8" autocomplete="new-password" aria-describedby="reg-pass-hint" />
            <p id="reg-pass-hint" class="mt-1 text-xs text-[#59597a]">Minimal 8 karakter.</p>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
            <x-text-input id="password_confirmation" class="block mt-1.5 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="pt-2 flex flex-col gap-3">
            <x-primary-button class="w-full justify-center">
                Daftar Sekarang
            </x-primary-button>

            <a href="{{ route('auth.google.redirect') }}"
               class="inline-flex w-full items-center justify-center gap-2.5 px-4 py-2.5 rounded-full border border-[#d5d2ec] bg-white/85 text-sm font-semibold text-[#2a2a4a] hover:bg-[#f0edff] hover:border-[#6e56cf] transition shadow-sm">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                </svg>
                <span>Daftar dengan Google</span>
            </a>

            <p class="text-center text-sm text-[#59597a]">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#6e56cf] hover:underline">Masuk di sini</a>
            </p>
        </div>
    </form>
</x-guest-layout>
