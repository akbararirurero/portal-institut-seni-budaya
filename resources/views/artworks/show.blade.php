@extends('layouts.public')

@section('title', $artwork->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($artwork->description), 150))

@section('content')
<section class="bg-cream-50 py-10 lg:py-16">
    <div class="container-custom">
        <nav class="mb-8 flex flex-wrap items-center gap-2 text-xs text-muted" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition hover:text-burgundy-700">Beranda</a>
            <span>/</span>
            <a href="{{ route('artworks.index') }}" class="transition hover:text-burgundy-700">Galeri Karya</a>
            <span>/</span>
            <span class="text-burgundy-700">{{ \Illuminate\Support\Str::limit($artwork->title, 50) }}</span>
        </nav>

        <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-7">
                <div class="card overflow-hidden rounded-[2.5rem] p-3 sm:p-4">
                    <div class="relative overflow-hidden rounded-[2rem] bg-burgundy-950">
                        @if($artwork->image)
                            <img src="{{ \App\Support\Media::url($artwork->image) }}" alt="{{ $artwork->title }}" class="max-h-[42rem] w-full object-cover">
                        @else
                            <div class="flex aspect-[4/5] items-center justify-center bg-gradient-to-br from-burgundy-700 to-burgundy-950 font-display text-7xl text-gold-300">{{ mb_substr($artwork->title, 0, 1) }}</div>
                        @endif
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-burgundy-950/30 via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-center lg:col-span-5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge bg-burgundy-700 text-cream-50">{{ $artwork->category }}</span>
                    <span class="badge bg-cream-200 text-ink/75">{{ $artwork->year }}</span>
                </div>
                <h1 class="mt-5 text-balance font-display text-3xl leading-[1.1] font-bold text-ink sm:text-4xl lg:text-[2.9rem]">{{ $artwork->title }}</h1>
                <p class="mt-4 flex items-center gap-2.5 text-base text-muted">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-burgundy-50 font-display text-sm font-bold text-burgundy-700">{{ mb_substr($artwork->creator, 0, 1) }}</span>
                    <span>Karya <span class="font-semibold text-ink">{{ $artwork->creator }}</span></span>
                </p>

                <div class="rich-text prose-paragraphs mt-7">
                    @foreach(preg_split('/\r\n|\r|\n+/', (string) $artwork->description) as $paragraph)
                        @if(trim($paragraph) !== '')
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>

                <dl class="mt-8 grid grid-cols-2 gap-4 rounded-2xl border border-cream-200 bg-white p-5 text-sm">
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.18em] text-muted">Pembuat</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $artwork->creator }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.18em] text-muted">Kategori</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $artwork->category }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.18em] text-muted">Tahun</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $artwork->year }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-semibold uppercase tracking-[0.18em] text-muted">Status Karya</dt>
                        <dd class="mt-1"><span class="badge-published">Dipublikasikan</span></dd>
                    </div>
                </dl>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('artworks.index') }}" class="btn-outline">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6-6-6 6-6"/></svg>
                        Kembali ke Galeri
                    </a>
                    <a href="{{ route('contact') }}" class="btn-primary">Hubungi Kurator</a>
                </div>
            </div>
        </div>
    </div>
</section>

@if($related->isNotEmpty())
    <section class="border-t border-cream-200 bg-cream-100 py-16 lg:py-20">
        <div class="container-custom">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="eyebrow">Karya Terkait</span>
                    <h2 class="section-title mt-4">Karya Lain dalam Kategori {{ $artwork->category }}</h2>
                </div>
                <a href="{{ route('artworks.index', ['category' => $artwork->category]) }}" class="btn-outline btn-sm shrink-0">Lihat Kategori</a>
            </div>
            <div class="mt-9 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($related as $item)
                    <x-artwork-card :artwork="$item" />
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
