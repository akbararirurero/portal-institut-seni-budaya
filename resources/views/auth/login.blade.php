<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Admin — Institut Seni dan Budaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream-50 font-sans text-ink">
<div class="grid min-h-screen lg:grid-cols-2">
    <div class="relative hidden overflow-hidden bg-burgundy-950 p-12 text-cream-50 lg:flex lg:flex-col lg:justify-between">
        <div class="pointer-events-none absolute -right-20 -top-24 h-96 w-96 rounded-full bg-burgundy-600/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-16 h-96 w-96 rounded-full bg-gold-500/10 blur-3xl"></div>
        <div class="absolute inset-0 opacity-25">
            <img src="{{ asset('images/seed/poster-1.svg') }}" alt="" class="h-full w-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-br from-burgundy-950/85 via-burgundy-950/70 to-burgundy-900/80"></div>

        <a href="{{ route('home') }}" class="relative flex items-center gap-3">
            <span class="flex h-12 w-12 items-center justify-center rounded-full border border-gold-400/40 bg-burgundy-800 text-gold-300">
                <svg viewBox="0 0 48 48" class="h-7 w-7" fill="none" aria-hidden="true">
                    <path d="M24 5c-6 6-9 12-9 19a9 9 0 0 0 18 0c0-7-3-13-9-19Z" stroke="currentColor" stroke-width="2.2"/>
                    <path d="M24 14c-2.5 3.2-4 6.4-4 10a4 4 0 0 0 8 0c0-3.6-1.5-6.8-4-10Z" fill="currentColor"/>
                    <path d="M9 40c5-2.5 10-3.5 15-3.5S34 37.5 39 40" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
            </span>
            <span>
                <span class="block font-display text-xl font-bold text-white">Institut Seni dan Budaya</span>
                <span class="block text-[10px] font-semibold uppercase tracking-[0.28em] text-gold-300">Portal Resmi</span>
            </span>
        </a>

        <div class="relative max-w-lg">
            <span class="eyebrow-light">Dashboard Konten</span>
            <h1 class="mt-5 font-display text-4xl leading-[1.15] font-semibold text-white xl:text-5xl">Kelola karya, agenda, berita, dan informasi institusi dalam satu ruang.</h1>
            <p class="mt-5 text-sm leading-7 text-cream-100/70">Masuk menggunakan akun admin atau editor yang terdaftar. Setiap peran memiliki hak akses yang berbeda sesuai ketentuan.</p>
            <div class="mt-8 flex flex-wrap gap-2 text-xs font-medium text-cream-100/80">
                <span class="rounded-full border border-white/15 px-3 py-1.5">Galeri Karya</span>
                <span class="rounded-full border border-white/15 px-3 py-1.5">Agenda Pameran</span>
                <span class="rounded-full border border-white/15 px-3 py-1.5">Berita &amp; Pengumuman</span>
                <span class="rounded-full border border-white/15 px-3 py-1.5">Manajemen Pengguna</span>
            </div>
        </div>

        <p class="relative text-xs text-cream-200/50">&copy; {{ date('Y') }} Institut Seni dan Budaya. Project 7 — WEB.</p>
    </div>

    <div class="flex items-center justify-center px-5 py-12 sm:px-10">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-burgundy-700 hover:text-burgundy-900">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6-6-6 6-6"/></svg>
                Kembali ke halaman publik
            </a>

            <h2 class="mt-8 font-display text-3xl font-bold text-ink sm:text-4xl">Masuk ke Dashboard</h2>
            <p class="mt-2 text-sm text-muted">Gunakan email dan password akun Anda untuk melanjutkan.</p>

            @if($errors->any())
                <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input @error('email') border-red-400 @enderror" placeholder="nama@institutsenibudaya.ac.id">
                    @error('email')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="label">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="input @error('password') border-red-400 @enderror" placeholder="Masukkan password">
                    @error('password')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-2.5 text-sm text-muted">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-cream-300 text-burgundy-600 focus:ring-burgundy-500" @checked(old('remember'))>
                    Ingat saya di perangkat ini
                </label>
                <button type="submit" class="btn-primary w-full py-3.5">Masuk Dashboard</button>
            </form>

            @unless (app()->isProduction())
                <div class="mt-8 rounded-2xl border border-cream-200 bg-white p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Akun Demo Seeder</p>
                    <div class="mt-3 space-y-2 text-sm">
                        <div class="flex items-center justify-between gap-3 rounded-xl bg-cream-50 px-3.5 py-2.5">
                            <span class="font-semibold text-ink">Admin</span>
                            <code class="text-xs text-muted">admin@institutsenibudaya.test / password</code>
                        </div>
                        <div class="flex items-center justify-between gap-3 rounded-xl bg-cream-50 px-3.5 py-2.5">
                            <span class="font-semibold text-ink">Editor</span>
                            <code class="text-xs text-muted">editor@institutsenibudaya.test / password</code>
                        </div>
                    </div>
                </div>
            @endunless
        </div>
    </div>
</div>
</body>
</html>
