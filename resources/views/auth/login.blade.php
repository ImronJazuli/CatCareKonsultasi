<x-guest-layout>
    <x-slot name="title">Masuk — Cat Care Konsultasi</x-slot>

    <div class="mb-6">
        <h1 class="text-xl font-bold text-[#2a2a4a] tracking-tight">Masuk ke Cat Care</h1>
        <p class="mt-1 text-sm text-[#59597a]">Akses konsultasi dokter hewan, AI skrining, dan manajemen BCR Petcare &amp; Shop.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1.5 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-[#d5d2ec] text-[#6e56cf] shadow-sm focus:ring-[#6e56cf]" name="remember">
                <span class="ms-2 text-sm text-[#59597a]">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-[#6e56cf] hover:underline rounded-md" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <div class="pt-2 flex flex-col gap-3">
            <x-primary-button class="w-full justify-center">
                Masuk
            </x-primary-button>

            <div class="relative flex items-center py-1">
                <div class="flex-grow border-t border-[#e0e0f0]"></div>
                <span class="shrink mx-3 text-xs font-medium text-[#7b7b99]">atau khusus Customer</span>
                <div class="flex-grow border-t border-[#e0e0f0]"></div>
            </div>

            <a href="{{ route('auth.google.redirect') }}"
               class="inline-flex w-full items-center justify-center gap-2.5 px-4 py-2.5 rounded-full border border-[#d5d2ec] bg-white/85 text-sm font-semibold text-[#2a2a4a] hover:bg-[#f0edff] hover:border-[#6e56cf] transition shadow-sm">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                </svg>
                <span>Masuk dengan Google</span>
            </a>

            <p class="text-center text-sm text-[#59597a]">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#6e56cf] hover:underline">Daftar sebagai Customer</a>
            </p>
        </div>
    </form>
</x-guest-layout>
