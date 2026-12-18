<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Ditolak — Cat Care Konsultasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-[#2a2a4a] antialiased min-h-screen flex items-center justify-center p-4">
    <div class="gt-bg" id="gtBg" aria-hidden="true">
        <canvas class="gt-bg__canvas"></canvas>
        <div class="gt-bg__veil"></div>
    </div>

    <main class="glass-strong rounded-3xl p-8 max-w-md w-full text-center space-y-4">
        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">403 — Akses Ditolak</span>
        <h1 class="text-2xl font-bold tracking-tight text-[#2a2a4a]">Akses Tidak Diizinkan</h1>
        <p class="text-sm text-[#59597a]">
            Maaf, akun Anda tidak memiliki izin untuk mengakses halaman atau modul ini.
        </p>
        <div class="pt-2 flex justify-center gap-3">
            <a href="{{ route('dashboard') }}" class="btn-catcare">Kembali ke Beranda</a>
            <a href="{{ route('chat.index') }}" class="btn-catcare-ghost">Konsultasi AI</a>
        </div>
    </main>

    <script src="{{ asset('js/bg-tiles.js') }}" defer></script>
</body>
</html>
