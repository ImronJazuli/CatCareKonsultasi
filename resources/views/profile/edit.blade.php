<x-app-layout>
    <x-slot name="title">Profil Akun — Cat Care Konsultasi</x-slot>

    <x-slot name="header">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#2a2a4a] tracking-tight">Profil Akun</h1>
            <p class="text-sm text-[#59597a]">Kelola informasi akun dan kata sandi Anda.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 sm:p-8 glass-strong rounded-3xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 glass-strong rounded-3xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 glass-strong rounded-3xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
