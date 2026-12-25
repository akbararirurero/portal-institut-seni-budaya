@extends('layouts.public')

@section('title', 'Pengumuman')
@section('meta_description', 'Pengumuman resmi Institut Seni dan Budaya untuk mahasiswa, dosen, dan masyarakat.')

@section('content')
<x-page-header eyebrow="Informasi Resmi" title="Pengumuman" description="Informasi resmi terkait akademik, administrasi, jadwal kegiatan, dan layanan kampus." breadcrumb="Pengumuman" />

<section class="bg-cream-50 py-16 lg:py-24">
    <div class="container-custom max-w-5xl">
        <form action="{{ route('announcements.index') }}" method="GET" class="card flex flex-col gap-3 rounded-3xl p-4 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ $term }}" placeholder="Cari pengumuman..." class="input pl-11" aria-label="Cari pengumuman">
            </div>
            <button type="submit" class="btn-primary sm:px-7">Cari</button>
            @if($term !== '')
                <a href="{{ route('announcements.index') }}" class="btn-ghost text-sm">Reset</a>
            @endif
        </form>

        @if($term !== '')
            <p class="mt-5 text-sm text-muted">{{ $announcements->total() }} pengumuman ditemukan untuk <span class="font-semibold text-burgundy-700">&ldquo;{{ $term }}&rdquo;</span>.</p>
        @endif

        <div class="mt-8 space-y-4">
            @forelse($announcements as $announcement)
                <article class="card group rounded-3xl p-6 transition duration-300 hover:-translate-y-0.5 hover:border-burgundy-200 sm:p-7">
                    <div class="flex flex-col gap-5 sm:flex-row">
                        <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-700">
                            <span class="font-display text-2xl leading-none font-bold">{{ optional($announcement->published_at)->format('d') }}</span>
                            <span class="mt-1 text-[10px] font-semibold uppercase tracking-widest">{{ optional($announcement->published_at)->translatedFormat('M Y') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 class="font-display text-xl leading-snug font-semibold text-ink transition group-hover:text-burgundy-700 sm:text-2xl">
                                <a href="{{ route('announcements.show', $announcement) }}">{{ $announcement->title }}</a>
                            </h2>
                            <p class="mt-2 line-clamp-2 text-sm leading-7 text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 190) }}</p>
                            <a href="{{ route('announcements.show', $announcement) }}" class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-burgundy-700">
                                Baca pengumuman
                                <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-3xl border border-dashed border-cream-300 bg-white/60 p-12 text-center">
                    <p class="font-display text-2xl font-semibold text-ink">Pengumuman tidak ditemukan</p>
                    <p class="mt-2 text-sm text-muted">Coba kata kunci lain atau lihat seluruh pengumuman.</p>
                    <a href="{{ route('announcements.index') }}" class="btn-outline btn-sm mt-5">Lihat Semua</a>
                </div>
            @endforelse
        </div>

        <div class="mt-10">{{ $announcements->links() }}</div>
    </div>
</section>
@endsection
