@php
    $institutionName = $siteProfile?->institution_name ?? 'Institut Seni dan Budaya';
    $navLinks = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Profil', 'route' => 'profile', 'active' => 'profile'],
        ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => 'study-programs.*'],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => 'facilities.*'],
        ['label' => 'Berita', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => 'announcements.*'],
        ['label' => 'Galeri Karya', 'route' => 'artworks.index', 'active' => 'artworks.*'],
        ['label' => 'Agenda', 'route' => 'exhibitions.index', 'active' => 'exhibitions.*'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Portal resmi '.$institutionName.' — informasi institusi, program studi, berita, galeri karya seni, dan agenda pameran.')">
    <title>@yield('title', 'Beranda') — {{ $institutionName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream-50 font-sans text-ink antialiased">
<div x-data="{ open: false }" class="flex min-h-screen flex-col">
    <header class="sticky top-0 z-50 border-b border-cream-200/80 bg-cream-50/90 backdrop-blur-xl">
        <div class="container-custom flex h-20 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="group flex items-center gap-3">
                <span class="relative flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-burgundy-700 text-cream-50 shadow-soft">
                    @if($siteProfile?->logo)
                        <img src="{{ \App\Support\Media::url($siteProfile->logo) }}" alt="Logo {{ $institutionName }}" class="h-full w-full object-cover">
                    @else
                        <svg viewBox="0 0 48 48" class="h-7 w-7" fill="none" aria-hidden="true">
                            <path d="M24 5c-6 6-9 12-9 19a9 9 0 0 0 18 0c0-7-3-13-9-19Z" stroke="currentColor" stroke-width="2.2"/>
                            <path d="M24 14c-2.5 3.2-4 6.4-4 10a4 4 0 0 0 8 0c0-3.6-1.5-6.8-4-10Z" fill="#c9a66b"/>
                            <path d="M9 40c5-2.5 10-3.5 15-3.5S34 37.5 39 40" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                        </svg>
                    @endif
                </span>
                <span class="leading-tight">
                    <span class="block font-display text-lg font-bold tracking-tight text-burgundy-800">{{ $institutionName }}</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.28em] text-muted">Portal Resmi</span>
                </span>
            </a>

            <nav class="hidden items-center gap-6 xl:flex" aria-label="Navigasi utama">
                @foreach($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="relative py-2 text-[13px] font-semibold tracking-wide transition {{ request()->routeIs($link['active']) ? 'text-burgundy-700' : 'text-ink/70 hover:text-burgundy-700' }}">
                        {{ $link['label'] }}
                        @if(request()->routeIs($link['active']))
                            <span class="absolute -bottom-0.5 left-1/2 h-1 w-1 -translate-x-1/2 rounded-full bg-gold-500"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-2 xl:flex">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn-primary btn-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-outline btn-sm">Masuk</a>
                @endauth
            </div>

            <button type="button" @click="open = !open" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-cream-300 bg-white text-burgundy-700 xl:hidden" :aria-expanded="open" aria-label="Buka menu navigasi">
                <svg x-show="!open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="open" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <div x-show="open" x-cloak x-transition.origin.top class="border-t border-cream-200 bg-cream-50 xl:hidden">
            <nav class="container-custom grid gap-1 py-4" aria-label="Navigasi seluler">
                @foreach($navLinks as $link)
                    <a href="{{ route($link['route']) }}" @click="open = false"
                       class="rounded-xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs($link['active']) ? 'bg-burgundy-50 text-burgundy-700' : 'text-ink/75 hover:bg-cream-100' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('contact') }}" @click="open = false" class="rounded-xl px-4 py-3 text-sm font-semibold text-ink/75 hover:bg-cream-100">Kontak</a>
                <div class="mt-2 flex gap-2 border-t border-cream-200 pt-4">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn-primary flex-1">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-outline flex-1">Masuk Admin</a>
                    @endauth
                    <a href="{{ route('contact') }}" class="btn-primary flex-1">Hubungi Kami</a>
                </div>
            </nav>
        </div>
    </header>

    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4500)" x-transition class="fixed right-4 top-24 z-[60] max-w-sm rounded-2xl border border-emerald-200 bg-white px-5 py-4 text-sm text-emerald-800 shadow-soft">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="m5 13 4 4L19 7"/></svg>
                </span>
                <p class="leading-relaxed">{{ session('success') }}</p>
                <button type="button" @click="show = false" class="ml-auto text-emerald-700/60 hover:text-emerald-900" aria-label="Tutup notifikasi">&times;</button>
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="relative overflow-hidden bg-burgundy-950 text-cream-100">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-burgundy-700/50 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 left-1/4 h-64 w-64 rounded-full bg-gold-500/10 blur-3xl"></div>

        <div class="container-custom relative py-16">
            <div class="grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full border border-gold-400/40 bg-burgundy-800 text-gold-300">
                            <svg viewBox="0 0 48 48" class="h-7 w-7" fill="none" aria-hidden="true">
                                <path d="M24 5c-6 6-9 12-9 19a9 9 0 0 0 18 0c0-7-3-13-9-19Z" stroke="currentColor" stroke-width="2.2"/>
                                <path d="M24 14c-2.5 3.2-4 6.4-4 10a4 4 0 0 0 8 0c0-3.6-1.5-6.8-4-10Z" fill="currentColor"/>
                                <path d="M9 40c5-2.5 10-3.5 15-3.5S34 37.5 39 40" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <div>
                            <p class="font-display text-xl font-bold text-white">{{ $institutionName }}</p>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.28em] text-gold-300">Portal Resmi</p>
                        </div>
                    </div>
                    <p class="mt-5 max-w-sm text-sm leading-7 text-cream-200/70">
                        {{ $siteProfile?->description ?? 'Portal informasi resmi institusi untuk berita, program studi, galeri karya seni, dan agenda pameran budaya.' }}
                    </p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="rounded-full border border-white/15 px-3 py-1 text-[11px] font-medium text-cream-200/80">Seni &amp; Budaya</span>
                        <span class="rounded-full border border-white/15 px-3 py-1 text-[11px] font-medium text-cream-200/80">Pendidikan</span>
                        <span class="rounded-full border border-white/15 px-3 py-1 text-[11px] font-medium text-cream-200/80">Publikasi Karya</span>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="font-display text-lg font-semibold text-white">Jelajahi</h3>
                    <ul class="mt-5 space-y-3 text-sm text-cream-200/75">
                        <li><a href="{{ route('home') }}" class="transition hover:text-gold-300">Beranda</a></li>
                        <li><a href="{{ route('profile') }}" class="transition hover:text-gold-300">Profil Institut</a></li>
                        <li><a href="{{ route('study-programs.index') }}" class="transition hover:text-gold-300">Program Studi</a></li>
                        <li><a href="{{ route('facilities.index') }}" class="transition hover:text-gold-300">Fasilitas</a></li>
                        <li><a href="{{ route('news.index') }}" class="transition hover:text-gold-300">Berita</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="transition hover:text-gold-300">Pengumuman</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="font-display text-lg font-semibold text-white">Modul Khusus</h3>
                    <ul class="mt-5 space-y-3 text-sm text-cream-200/75">
                        <li><a href="{{ route('artworks.index') }}" class="transition hover:text-gold-300">Galeri Karya</a></li>
                        <li><a href="{{ route('exhibitions.index') }}" class="transition hover:text-gold-300">Agenda Pameran</a></li>
                        <li><a href="{{ route('contact') }}" class="transition hover:text-gold-300">Kontak</a></li>
                        @guest
                            <li><a href="{{ route('login') }}" class="transition hover:text-gold-300">Login Admin</a></li>
                        @else
                            <li><a href="{{ route('admin.dashboard') }}" class="transition hover:text-gold-300">Dashboard</a></li>
                        @endguest
                    </ul>
                </div>

                <div class="lg:col-span-4">
                    <h3 class="font-display text-lg font-semibold text-white">Hubungi Kami</h3>
                    <ul class="mt-5 space-y-4 text-sm text-cream-200/75">
                        <li class="flex gap-3">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5" stroke-width="1.8"/></svg>
                            <span class="leading-6">{{ $siteProfile?->address ?? 'Jalan Budaya Nusantara No. 7, Bandung, Jawa Barat' }}</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16v12H4z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m4 7 8 6 8-6"/></svg>
                            <a href="mailto:{{ $siteProfile?->contact_email ?? 'info@institutsenibudaya.ac.id' }}" class="transition hover:text-gold-300">{{ $siteProfile?->contact_email ?? 'info@institutsenibudaya.ac.id' }}</a>
                        </li>
                        <li class="flex gap-3">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>
                            <span>{{ $siteProfile?->contact_phone ?? '(022) 1234 5678' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-14 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-cream-200/50 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} {{ $institutionName }}. Seluruh hak cipta dilindungi.</p>
                <p>Portal Informasi &amp; Publikasi Seni Budaya &middot; Project 7 WEB</p>
            </div>
        </div>
    </footer>
</div>
</body>
</html>
