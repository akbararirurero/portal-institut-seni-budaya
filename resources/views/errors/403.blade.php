<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Akses Ditolak | Institut Seni dan Budaya</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-cream-50 px-5 py-16 font-sans text-ink">
    <div class="w-full max-w-lg text-center">
        <p class="font-display text-[7rem] leading-none font-bold text-burgundy-200">403</p>
        <span class="eyebrow justify-center">Akses Terbatas</span>
        <h1 class="mt-4 font-display text-3xl font-bold text-ink sm:text-4xl">Anda tidak memiliki izin untuk membuka halaman ini.</h1>
        <p class="mt-4 text-sm leading-7 text-muted">{{ $exception->getMessage() ?: 'Halaman ini hanya dapat diakses oleh pengguna dengan role tertentu. Jika Anda editor, manajemen pengguna dan pengaturan institusi hanya tersedia untuk admin.' }}</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('home') }}" class="btn-primary">Kembali ke {{ auth()->check() ? 'Dashboard' : 'Beranda' }}</a>
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-outline">Keluar &amp; Ganti Akun</button>
                </form>
            @endauth
        </div>
    </div>
</body>
</html>
