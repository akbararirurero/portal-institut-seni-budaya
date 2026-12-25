@extends('layouts.public')

@section('title', $news->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($news->content), 150))

@section('content')
<section class="relative overflow-hidden bg-burgundy-950 pt-12 pb-36 text-cream-50 lg:pt-16 lg:pb-44">
    <div class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full bg-burgundy-600/50 blur-3xl"></div>
    <div class="container-custom relative">
        <nav class="mb-8 flex items-center gap-2 text-xs text-cream-200/60" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition hover:text-gold-300">Beranda</a>
            <span>/</span>
            <a href="{{ route('news.index') }}" class="transition hover:text-gold-300">Berita</a>
            <span>/</span>
            <span class="truncate text-gold-300">{{ \Illuminate\Support\Str::limit($news->title, 48) }}</span>
        </nav>
        <div class="max-w-3xl">
            <span class="eyebrow-light">Berita</span>
            <h1 class="mt-4 text-balance font-display text-3xl leading-[1.15] font-semibold text-white sm:text-4xl lg:text-5xl">{{ $news->title }}</h1>
            <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-cream-100/75">
                <span class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M8 3v4m8-4v4M3 10h18"/></svg>
                    {{ optional($news->published_at)->translatedFormat('d F Y') }}
                </span>
                <span class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M4 20c1.5-4 5-6 8-6s6.5 2 8 6"/></svg>
                    {{ $news->author }}
                </span>
            </div>
        </div>
    </div>
</section>

<section class="bg-cream-50 pb-20">
    <div class="container-custom -mt-28 lg:-mt-36">
        <div class="grid gap-10 lg:grid-cols-12">
            <article class="lg:col-span-8">
                <div class="card overflow-hidden rounded-[2rem]">
                    @if($news->image)
                        <img src="{{ \App\Support\Media::url($news->image) }}" alt="{{ $news->title }}" class="aspect-[16/9] w-full object-cover">
                    @endif
                    <div class="p-7 sm:p-10">
                        <div class="rich-text prose-paragraphs text-[16px]">
                            @foreach(preg_split('/\r\n|\r|\n+/', (string) $news->content) as $paragraph)
                                @if(trim($paragraph) !== '')
                                    <p>{{ trim($paragraph) }}</p>
                                @endif
                            @endforeach
                        </div>
                        <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-cream-200 pt-6">
                            <a href="{{ route('news.index') }}" class="btn-outline btn-sm">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6-6-6 6-6"/></svg>
                                Semua Berita
                            </a>
                            <div class="flex flex-wrap gap-2 text-xs text-muted">
                                <span class="rounded-full bg-cream-100 px-3 py-1.5">Oleh {{ $news->author }}</span>
                                <span class="rounded-full bg-cream-100 px-3 py-1.5">{{ optional($news->published_at)->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <aside class="lg:col-span-4">
                <div class="card sticky top-28 rounded-3xl p-7">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Berita Lainnya</p>
                    <div class="mt-5 space-y-5">
                        @forelse($related as $item)
                            <a href="{{ route('news.show', $item) }}" class="group block">
                                <div class="overflow-hidden rounded-xl bg-cream-200">
                                    @if($item->image)
                                        <img src="{{ \App\Support\Media::url($item->image) }}" alt="{{ $item->title }}" loading="lazy" class="aspect-[16/9] w-full object-cover transition duration-500 group-hover:scale-105">
                                    @endif
                                </div>
                                <p class="mt-2 text-xs text-muted">{{ optional($item->published_at)->translatedFormat('d F Y') }}</p>
                                <h3 class="mt-1 line-clamp-2 font-display text-lg leading-snug font-semibold text-ink transition group-hover:text-burgundy-700">{{ $item->title }}</h3>
                            </a>
                        @empty
                            <p class="text-sm text-muted">Belum ada berita lainnya.</p>
                        @endforelse
                    </div>
                    <a href="{{ route('news.index') }}" class="btn-primary btn-sm mt-6 w-full">Lihat Semua Berita</a>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
