@php
    $adminUser = auth()->user();
    $roleLabel = $adminUser?->isAdmin() ? 'Administrator' : 'Editor';
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Dashboard Institut Seni dan Budaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream-100/70 font-sans text-ink antialiased">
<div x-data="{ sidebarOpen: false }" class="min-h-screen lg:pl-72">
    {{-- SIDEBAR --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col overflow-hidden bg-burgundy-950 text-cream-50 transition-transform duration-300 lg:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        <div class="pointer-events-none absolute -right-16 top-10 h-48 w-48 rounded-full bg-burgundy-600/40 blur-3xl"></div>
        <div class="relative flex h-20 shrink-0 items-center justify-between border-b border-white/10 px-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-full border border-gold-400/40 bg-burgundy-900 text-gold-300">
                    <svg viewBox="0 0 48 48" class="h-6 w-6" fill="none" aria-hidden="true">
                        <path d="M24 5c-6 6-9 12-9 19a9 9 0 0 0 18 0c0-7-3-13-9-19Z" stroke="currentColor" stroke-width="2.2"/>
                        <path d="M24 14c-2.5 3.2-4 6.4-4 10a4 4 0 0 0 8 0c0-3.6-1.5-6.8-4-10Z" fill="currentColor"/>
                        <path d="M9 40c5-2.5 10-3.5 15-3.5S34 37.5 39 40" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block font-display text-base font-bold text-white">Institut Seni</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.24em] text-gold-300">&amp; Budaya</span>
                </span>
            </a>
            <button type="button" @click="sidebarOpen = false" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-cream-200 hover:bg-white/10 lg:hidden" aria-label="Tutup sidebar">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <nav class="relative flex-1 space-y-7 overflow-y-auto px-4 py-6" aria-label="Navigasi dashboard">
            <div>
                <p class="px-3.5 text-[10px] font-semibold uppercase tracking-[0.22em] text-cream-200/40">Utama</p>
                <div class="mt-2.5 space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'admin-nav-link-active' : '' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/></svg>
                        Dashboard
                    </a>
                </div>
            </div>

            <div>
                <p class="px-3.5 text-[10px] font-semibold uppercase tracking-[0.22em] text-cream-200/40">Konten &amp; Publikasi</p>
                <div class="mt-2.5 space-y-1">
                    <a href="{{ route('admin.artworks.index') }}" class="admin-nav-link {{ request()->routeIs('admin.artworks.*') ? 'admin-nav-link-active' : '' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2" stroke-width="1.8"/><circle cx="8.5" cy="9.5" r="1.5" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m4 17 5-5 4 4 2.5-2.5L20 17"/></svg>
                        Galeri Karya
                    </a>
                    <a href="{{ route('admin.exhibitions.index') }}" class="admin-nav-link {{ request()->routeIs('admin.exhibitions.*') ? 'admin-nav-link-active' : '' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M8 3v4m8-4v4M3 10h18"/></svg>
                        Agenda Pameran
                    </a>
                    <a href="{{ route('admin.news.index') }}" class="admin-nav-link {{ request()->routeIs('admin.news.*') ? 'admin-nav-link-active' : '' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5h11a2 2 0 0 1 2 2v10H7a2 2 0 0 0-2 2V5Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9h1a2 2 0 0 1 2 2v5a1 1 0 0 1-1 1h-2M8 9h6M8 12.5h6M8 16h4"/></svg>
                        Berita
                    </a>
                    <a href="{{ route('admin.announcements.index') }}" class="admin-nav-link {{ request()->routeIs('admin.announcements.*') ? 'admin-nav-link-active' : '' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 10v4a1 1 0 0 0 1 1h2l4 4V5L7 9H5a1 1 0 0 0-1 1Zm12-1.5a5 5 0 0 1 0 7M18.5 6a8.5 8.5 0 0 1 0 12"/></svg>
                        Pengumuman
                    </a>
                </div>
            </div>

            @if($adminUser?->isAdmin())
                <div>
                    <p class="px-3.5 text-[10px] font-semibold uppercase tracking-[0.22em] text-cream-200/40">Institusi</p>
                    <div class="mt-2.5 space-y-1">
                        <a href="{{ route('admin.profile.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.profile.*') ? 'admin-nav-link-active' : '' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 20V9l8-5 8 5v11M9 20v-6h6v6"/></svg>
                            Profil Institusi
                        </a>
                        <a href="{{ route('admin.study-programs.index') }}" class="admin-nav-link {{ request()->routeIs('admin.study-programs.*') ? 'admin-nav-link-active' : '' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 9 9-5 9 5-9 5-9-5Zm4 2.5V16c2.5 2.5 7.5 2.5 10 0v-4.5M21 9v5"/></svg>
                            Program Studi
                        </a>
                        <a href="{{ route('admin.facilities.index') }}" class="admin-nav-link {{ request()->routeIs('admin.facilities.*') ? 'admin-nav-link-active' : '' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l7-4 7 4v14M9 10h2m2 0h2M9 14h2m2 0h2M10 21v-3h4v3"/></svg>
                            Fasilitas
                        </a>
                    </div>
                </div>
            @endif

            <div>
                <p class="px-3.5 text-[10px] font-semibold uppercase tracking-[0.22em] text-cream-200/40">Sistem</p>
                <div class="mt-2.5 space-y-1">
                    @if($adminUser?->isAdmin())
                        <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'admin-nav-link-active' : '' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M3 20c.8-3.7 3.4-5.5 6-5.5s5.2 1.8 6 5.5M16 5.5a3 3 0 0 1 0 5.8M17.5 14.8c1.7.6 2.9 2.1 3.5 4.2"/></svg>
                            Manajemen Pengguna
                        </a>
                    @endif
                    <a href="{{ route('admin.account.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.account.*') ? 'admin-nav-link-active' : '' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M4.5 20c1-4 4.2-6 7.5-6s6.5 2 7.5 6"/></svg>
                        Pengaturan Akun
                    </a>
                </div>
            </div>
        </nav>

        <div class="relative border-t border-white/10 p-4">
            <div class="rounded-2xl bg-white/[0.06] p-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold-400/20 font-display text-sm font-bold text-gold-300">{{ strtoupper(mb_substr($adminUser?->name ?? 'U', 0, 2)) }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">{{ $adminUser?->name }}</p>
                        <p class="text-[11px] text-gold-300">{{ $roleLabel }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-white/15 px-3 py-2 text-xs font-semibold text-cream-100 transition hover:bg-white/10">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 17l5-5-5-5M15 12H4"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-ink/60 backdrop-blur-sm lg:hidden"></div>

    <div class="flex min-h-screen flex-col">
        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 border-b border-cream-200 bg-cream-50/90 backdrop-blur-xl">
            <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-cream-300 bg-white text-burgundy-700 lg:hidden" aria-label="Buka sidebar">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-muted">Dashboard</p>
                        <p class="truncate text-sm font-semibold text-ink">@yield('title', 'Ringkasan')</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="hidden items-center gap-2 rounded-full border border-cream-300 bg-white px-3.5 py-2 text-xs font-semibold text-ink/75 transition hover:border-burgundy-300 hover:text-burgundy-700 sm:inline-flex">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 4h6v6m0-6L10 14M20 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h5"/></svg>
                        Lihat Website
                    </a>
                    <div class="flex items-center gap-2.5 rounded-full border border-cream-200 bg-white py-1.5 pl-1.5 pr-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-burgundy-700 font-display text-xs font-bold text-gold-300">{{ strtoupper(mb_substr($adminUser?->name ?? 'U', 0, 2)) }}</span>
                        <div class="hidden leading-tight sm:block">
                            <p class="max-w-32 truncate text-xs font-semibold text-ink">{{ $adminUser?->name }}</p>
                            <p class="text-[10px] font-medium text-muted">{{ $roleLabel }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition class="mb-6 flex items-start justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="m5 13 4 4L19 7"/></svg>
                        <p class="leading-relaxed">{{ session('success') }}</p>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-700/60 hover:text-emerald-900" aria-label="Tutup">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 flex items-start justify-between gap-4 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M12 8v5m0 3h.01"/></svg>
                        <p class="leading-relaxed">{{ session('error') }}</p>
                    </div>
                    <button type="button" @click="show = false" class="text-red-700/60 hover:text-red-900" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-cream-200 px-4 py-4 text-xs text-muted sm:px-6 lg:px-8">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} Institut Seni dan Budaya — Dashboard Pengelolaan Konten.</p>
                <p>Project 7 &middot; Modul Galeri Karya &amp; Agenda Pameran</p>
            </div>
        </footer>
    </div>
</div>
</body>
</html>
