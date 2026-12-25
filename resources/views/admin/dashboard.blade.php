@extends('layouts.admin')

@section('title', 'Ringkasan Dashboard')

@section('content')
@php $user = auth()->user(); @endphp

<div class="relative overflow-hidden rounded-3xl bg-burgundy-900 p-7 text-cream-50 shadow-soft sm:p-9">
    <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-burgundy-600/50 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-gold-500/10 blur-3xl"></div>
    <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            <span class="eyebrow-light">{{ $user->isAdmin() ? 'Administrator' : 'Editor' }} Panel</span>
            <h1 class="mt-4 font-display text-2xl leading-tight font-semibold text-white sm:text-3xl lg:text-4xl">Selamat datang, {{ $user->name }}.</h1>
            <p class="mt-3 text-sm leading-7 text-cream-100/75">
                @if($user->isAdmin())
                    Kelola seluruh konten portal, profil institusi, program studi, fasilitas, hingga pengguna dashboard.
                @else
                    Kelola berita, pengumuman, galeri karya, dan agenda pameran. Pengaturan pengguna dan institusi hanya dapat diakses administrator.
                @endif
            </p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.artworks.create') }}" class="btn-light btn-sm">+ Tambah Karya</a>
            <a href="{{ route('admin.exhibitions.create') }}" class="btn border border-white/25 text-cream-50 hover:bg-white/10 btn-sm">+ Tambah Agenda</a>
        </div>
    </div>
</div>

{{-- STATISTIK --}}
<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="admin-stat-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted">Galeri Karya</p>
                <p class="mt-2 font-display text-4xl font-bold text-ink">{{ $stats['artworks'] }}</p>
                <p class="mt-1 text-xs text-muted"><span class="font-semibold text-emerald-700">{{ $stats['artworks_published'] }} published</span> &middot; {{ $stats['artworks'] - $stats['artworks_published'] }} draft</p>
            </div>
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2" stroke-width="1.8"/><circle cx="8.5" cy="9.5" r="1.5" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m4 17 5-5 4 4 2.5-2.5L20 17"/></svg>
            </span>
        </div>
        <a href="{{ route('admin.artworks.index') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-burgundy-700 hover:underline">Kelola karya &rarr;</a>
    </div>

    <div class="admin-stat-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted">Agenda Pameran</p>
                <p class="mt-2 font-display text-4xl font-bold text-ink">{{ $stats['exhibitions'] }}</p>
                <p class="mt-1 text-xs text-muted"><span class="font-semibold text-emerald-700">{{ $stats['exhibitions_published'] }} published</span> &middot; {{ $stats['exhibitions'] - $stats['exhibitions_published'] }} draft</p>
            </div>
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gold-300/30 text-gold-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M8 3v4m8-4v4M3 10h18"/></svg>
            </span>
        </div>
        <a href="{{ route('admin.exhibitions.index') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-burgundy-700 hover:underline">Kelola agenda &rarr;</a>
    </div>

    <div class="admin-stat-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted">Berita &amp; Pengumuman</p>
                <p class="mt-2 font-display text-4xl font-bold text-ink">{{ $stats['news'] + $stats['announcements'] }}</p>
                <p class="mt-1 text-xs text-muted">{{ $stats['news_published'] }} berita published &middot; {{ $stats['announcements'] }} pengumuman</p>
            </div>
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-cream-200 text-ink/70">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5h11a2 2 0 0 1 2 2v10H7a2 2 0 0 0-2 2V5Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9h1a2 2 0 0 1 2 2v5a1 1 0 0 1-1 1h-2M8 9h6M8 12.5h6M8 16h4"/></svg>
            </span>
        </div>
        <a href="{{ route('admin.news.index') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-burgundy-700 hover:underline">Kelola berita &rarr;</a>
    </div>

    @if($user->isAdmin())
        <div class="admin-stat-card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted">Pengguna Dashboard</p>
                    <p class="mt-2 font-display text-4xl font-bold text-ink">{{ $stats['users'] }}</p>
                    <p class="mt-1 text-xs text-muted">{{ $stats['study_programs'] }} prodi &middot; {{ $stats['facilities'] }} fasilitas</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M3 20c.8-3.7 3.4-5.5 6-5.5s5.2 1.8 6 5.5M16 5.5a3 3 0 0 1 0 5.8M17.5 14.8c1.7.6 2.9 2.1 3.5 4.2"/></svg>
                </span>
            </div>
            <a href="{{ route('admin.users.index') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-burgundy-700 hover:underline">Kelola pengguna &rarr;</a>
        </div>
    @else
        <div class="admin-stat-card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted">Hak Akses Anda</p>
                    <p class="mt-2 font-display text-3xl font-bold text-ink">Editor</p>
                    <p class="mt-1 text-xs leading-relaxed text-muted">Konten publikasi: berita, pengumuman, karya, agenda.</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3 5 6v5c0 4.5 3 8.2 7 10 4-1.8 7-5.5 7-10V6l-7-3Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 12 2 2 4-4"/></svg>
                </span>
            </div>
            <p class="mt-4 text-xs text-muted">Manajemen pengguna &amp; pengaturan institusi dibatasi.</p>
        </div>
    @endif
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-12">
    {{-- KARYA TERBARU --}}
    <section class="card overflow-hidden rounded-3xl xl:col-span-7">
        <div class="flex items-center justify-between gap-4 border-b border-cream-200 px-6 py-5">
            <div>
                <h2 class="font-display text-xl font-semibold text-ink">Karya Seni Terbaru</h2>
                <p class="mt-0.5 text-xs text-muted">5 karya yang terakhir ditambahkan</p>
            </div>
            <a href="{{ route('admin.artworks.index') }}" class="text-xs font-semibold text-burgundy-700 hover:underline">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table min-w-full divide-y divide-cream-200">
                <thead class="bg-cream-50">
                    <tr>
                        <th>Karya</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cream-100">
                    @forelse($recentArtworks as $artwork)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl bg-cream-200">
                                        @if($artwork->image)
                                            <img src="{{ \App\Support\Media::url($artwork->image) }}" alt="{{ $artwork->title }}" class="h-full w-full object-cover">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-ink">{{ $artwork->title }}</p>
                                        <p class="truncate text-xs text-muted">{{ $artwork->creator }} &middot; {{ $artwork->year }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap text-xs text-muted">{{ $artwork->category }}</td>
                            <td><span class="{{ $artwork->isPublished() ? 'badge-published' : 'badge-draft' }}">{{ $artwork->isPublished() ? 'Published' : 'Draft' }}</span></td>
                            <td class="whitespace-nowrap text-right">
                                <a href="{{ route('admin.artworks.edit', $artwork) }}" class="text-xs font-semibold text-burgundy-700 hover:underline">Ubah</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 text-center text-sm text-muted">Belum ada karya. Mulai dengan menambahkan karya pertama.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- AGENDA --}}
    <div class="space-y-6 xl:col-span-5">
        <section class="card rounded-3xl p-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-semibold text-ink">Agenda Mendatang</h2>
                    <p class="mt-0.5 text-xs text-muted">Agenda published yang belum berakhir</p>
                </div>
                <a href="{{ route('admin.exhibitions.index') }}" class="text-xs font-semibold text-burgundy-700 hover:underline">Semua</a>
            </div>
            <div class="mt-5 space-y-3">
                @forelse($upcomingExhibitions as $exhibition)
                    <a href="{{ route('admin.exhibitions.show', $exhibition) }}" class="group flex gap-4 rounded-2xl border border-cream-200 p-3 transition hover:border-burgundy-200 hover:bg-cream-50">
                        <div class="h-16 w-14 shrink-0 overflow-hidden rounded-xl bg-burgundy-900">
                            @if($exhibition->poster)
                                <img src="{{ \App\Support\Media::url($exhibition->poster) }}" alt="{{ $exhibition->title }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="{{ $exhibition->timeStatusKey() === 'ongoing' ? 'badge-ongoing' : 'badge-upcoming' }}">{{ $exhibition->timeStatus() }}</span>
                                <span class="text-[11px] text-muted">{{ $exhibition->dateRangeLabel() }}</span>
                            </div>
                            <p class="mt-1.5 line-clamp-2 text-sm leading-snug font-semibold text-ink transition group-hover:text-burgundy-700">{{ $exhibition->title }}</p>
                        </div>
                    </a>
                @empty
                    <p class="rounded-2xl border border-dashed border-cream-300 p-6 text-center text-sm text-muted">Belum ada agenda mendatang.</p>
                @endforelse
            </div>
        </section>

        <section class="card rounded-3xl p-6">
            <h2 class="font-display text-xl font-semibold text-ink">Akses Cepat</h2>
            <div class="mt-4 grid grid-cols-2 gap-2.5">
                <a href="{{ route('admin.news.create') }}" class="rounded-xl border border-cream-200 px-4 py-3 text-xs font-semibold text-ink transition hover:border-burgundy-200 hover:bg-burgundy-50 hover:text-burgundy-700">+ Berita Baru</a>
                <a href="{{ route('admin.announcements.create') }}" class="rounded-xl border border-cream-200 px-4 py-3 text-xs font-semibold text-ink transition hover:border-burgundy-200 hover:bg-burgundy-50 hover:text-burgundy-700">+ Pengumuman</a>
                <a href="{{ route('admin.artworks.create') }}" class="rounded-xl border border-cream-200 px-4 py-3 text-xs font-semibold text-ink transition hover:border-burgundy-200 hover:bg-burgundy-50 hover:text-burgundy-700">+ Karya Seni</a>
                <a href="{{ route('admin.exhibitions.create') }}" class="rounded-xl border border-cream-200 px-4 py-3 text-xs font-semibold text-ink transition hover:border-burgundy-200 hover:bg-burgundy-50 hover:text-burgundy-700">+ Agenda Pameran</a>
            </div>
            <a href="{{ route('admin.account.edit') }}" class="mt-3 flex items-center justify-between rounded-xl bg-burgundy-50 px-4 py-3 text-xs font-semibold text-burgundy-700 transition hover:bg-burgundy-100">
                Pengaturan Akun
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 6l6 6-6 6"/></svg>
            </a>
        </section>
    </div>
</div>
@endsection
