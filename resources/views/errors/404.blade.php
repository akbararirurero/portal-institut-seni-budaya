<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 — Halaman Tidak Ditemukan | Institut Seni dan Budaya</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-cream-50 px-5 py-16 font-sans text-ink">
    <div class="w-full max-w-lg text-center">
        <p class="font-display text-[7rem] leading-none font-bold text-burgundy-200">404</p>
        <span class="eyebrow justify-center">Tidak Ditemukan</span>
        <h1 class="mt-4 font-display text-3xl font-bold text-ink sm:text-4xl">Halaman atau konten yang Anda cari tidak tersedia.</h1>
        <p class="mt-4 text-sm leading-7 text-muted">Konten mungkin telah dihapus, masih berstatus draft, atau alamat yang Anda buka tidak tepat.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="btn-primary">Kembali ke Beranda</a>
            <a href="{{ route('artworks.index') }}" class="btn-outline">Lihat Galeri Karya</a>
        </div>
    </div>
</body>
</html>
