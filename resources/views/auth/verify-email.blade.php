<x-guest-layout>
    <x-slot name="title">Verifikasi Email — Cat Care Konsultasi</x-slot>

    <div class="mb-4">
        <h1 class="text-xl font-bold text-[#2a2a4a] tracking-tight">Verifikasi Alamat Email</h1>
        <p class="mt-1.5 text-sm text-[#59597a] leading-relaxed">
            Terima kasih telah mendaftar! Sebelum melanjutkan, mohon verifikasi email Anda dengan mengklik tautan yang telah kami kirim ke alamat email Anda. Jika belum menerimanya, Anda dapat meminta kirim ulang di bawah ini.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div role="status" class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>
                Kirim Ulang Email Verifikasi
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm font-medium text-[#59597a] hover:text-[#2a2a4a] rounded-md">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
