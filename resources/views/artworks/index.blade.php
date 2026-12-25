@extends('layouts.public')

@section('title', 'Galeri Karya')
@section('meta_description', 'Galeri karya seni mahasiswa, dosen, dan civitas akademika Institut Seni dan Budaya: lukisan, patung, fotografi, grafis, kriya, digital, tari, dan musik.')

@section('content')
<x-page-header eyebrow="Modul Galeri Karya" title="Galeri Karya Seni" description="Jelajahi karya mahasiswa, dosen, dan civitas akademika — dari lukisan, patung, fotografi, hingga seni digital, tari, dan musik." breadcrumb="Galeri Karya" />

<section class="bg-cream-50 py-14 lg:py-20">
    <div class="container-custom">
        <div class="card rounded-3xl p-5 sm:p-6">
            <form action="{{ route('artworks.index') }}" method="GET" class="grid gap-3 md:grid-cols-12">
                <div class="relative md:col-span-6">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="m20 20-3.5-3.5"/></svg>
                    <input type="search" name="q" value="{{ $term }}" placeholder="Cari judul karya, pembuat, atau deskripsi..." class="input pl-11" aria-label="Cari karya">
                </div>
                <div class="md:col-span-3">
                    <select name="category" class="select" aria-label="Filter kategori">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2 md:col-span-3">
                    <button type="submit" class="btn-primary flex-1">Terapkan</button>
                    @if($term !== '' || $category !== '')
                        <a href="{{ route('artworks.index') }}" class="btn-outline px-4" title="Reset filter">Reset</a>
                    @endif
                </div>
            </form>

            <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-cream-200 pt-5">
                <a href="{{ route('artworks.index', array_filter(['q' => $term])) }}" class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $category === '' ? 'bg-burgundy-700 text-cream-50' : 'bg-cream-100 text-ink/70 hover:bg-cream-200' }}">Semua</a>
                @foreach($categories as $cat)
                    <a href="{{ route('artworks.index', array_filter(['q' => $term, 'category' => $cat])) }}" class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $category === $cat ? 'bg-burgundy-700 text-cream-50' : 'bg-cream-100 text-ink/70 hover:bg-cream-200' }}">{{ $cat }}</a>
                @endforeach
            </div>
        </div>

        <div class="mt-7 flex flex-wrap items-center justify-between gap-2 text-sm text-muted">
            <p>
                Menampilkan <span class="font-semibold text-ink">{{ $artworks->firstItem() ?? 0 }}–{{ $artworks->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-ink">{{ $artworks->total() }}</span> karya
                @if($category !== '') pada kategori <span class="font-semibold text-burgundy-700">{{ $category }}</span>@endif
                @if($term !== '') untuk pencarian <span class="font-semibold text-burgundy-700">&ldquo;{{ $term }}&rdquo;</span>@endif
            </p>
            @if($category !== '' || $term !== '')
                <a href="{{ route('artworks.index') }}" class="font-semibold text-burgundy-700 hover:underline">Hapus semua filter</a>
            @endif
        </div>

        <div class="mt-8 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($artworks as $artwork)
                <x-artwork-card :artwork="$artwork" />
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-cream-300 bg-white/60 p-12 text-center">
                    <p class="font-display text-2xl font-semibold text-ink">Karya tidak ditemukan</p>
                    <p class="mt-2 text-sm text-muted">Belum ada karya yang sesuai dengan pencarian atau filter kategori tersebut.</p>
                    <a href="{{ route('artworks.index') }}" class="btn-outline btn-sm mt-5">Lihat Semua Karya</a>
                </div>
            @endforelse
        </div>

        <div class="mt-12">{{ $artworks->links() }}</div>
    </div>
</section>
@endsection
