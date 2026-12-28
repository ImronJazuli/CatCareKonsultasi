<x-app-layout>
    <x-slot name="title">Profil Akun — BCR Petcare</x-slot>

    @php
        $user = Auth::user();
    @endphp

    <x-slot name="header">
        <div class="space-y-2">
            <h1 class="text-xl sm:text-2xl font-bold text-[#232142] tracking-tight">Profil Akun</h1>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-[#e9e5ff] text-[#4c35b0]">
                    {{ $user->roleLabel() }}
                </span>
                @if ($user->hasVerifiedEmail())
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-[#E4F6F0] text-[#134e4a]">
                        <span class="w-2 h-2 rounded-full bg-[#0d9488]" aria-hidden="true"></span>
                        Email Terverifikasi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-[#fef3c7] text-[#92400e]">
                        Belum Verifikasi Email
                    </span>
                @endif
                @if (! empty($user->google_id))
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-[#dbeafe] text-[#1e3a8a]">
                        Google Terhubung
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 sm:p-8 cc-card">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 cc-card">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 cc-card border-[#fecdd3]">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
