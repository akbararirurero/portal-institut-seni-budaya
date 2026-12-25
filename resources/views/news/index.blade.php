@extends('layouts.public')

@section('title', 'Berita')
@section('meta_description', 'Berita terbaru seputar kegiatan akademik, prestasi, dan peristiwa seni di Institut Seni dan Budaya.')

@section('content')
<x-page-header eyebrow="Kabar Kampus" title="Berita" description="Informasi terkini tentang kegiatan akademik, prestasi mahasiswa, kolaborasi, dan peristiwa seni di kampus." breadcrumb="Berita" />

<section class="bg-cream-50 py-16 lg:py-24">
    <div class="container-custom">
        <form action="{{ route('news.index') }}" method="GET" class="card flex flex-col gap-3 rounded-3xl p-4 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ $term }}" placeholder="Cari judul berita, penulis, atau isi berita..." class="input pl-11" aria-label="Cari berita">
            </div>
            <button type="submit" class="btn-primary sm:px-7">Cari Berita</button>
            @if($term !== '')
                <a href="{{ route('news.index') }}" class="btn-ghost text-sm">Reset</a>
            @endif
        </form>

        @if($term !== '')
            <p class="mt-5 text-sm text-muted">Menampilkan hasil pencarian untuk <span class="font-semibold text-burgundy-700">&ldquo;{{ $term }}&rdquo;</span> &middot; {{ $news->total() }} berita ditemukan.</p>
        @endif

        <div class="mt-8 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($news as $item)
                <x-news-card :news="$item" />
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-cream-300 bg-white/60 p-12 text-center">
                    <p class="font-display text-2xl font-semibold text-ink">Berita tidak ditemukan</p>
                    <p class="mt-2 text-sm text-muted">Coba gunakan kata kunci lain atau lihat semua berita terbaru.</p>
                    <a href="{{ route('news.index') }}" class="btn-outline btn-sm mt-5">Lihat Semua Berita</a>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $news->links() }}
        </div>
    </div>
</section>
@endsection
