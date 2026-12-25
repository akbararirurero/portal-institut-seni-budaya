@props(['news'])
@php
    $imageUrl = \App\Support\Media::url($news->image);
@endphp
<article class="card group overflow-hidden transition duration-500 hover:-translate-y-1.5 hover:shadow-soft">
    <a href="{{ route('news.show', $news) }}" class="block">
        <div class="relative aspect-[16/10] overflow-hidden bg-cream-200">
            @if($imageUrl)
                <img src="{{ $imageUrl }}" alt="{{ $news->title }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
            @else
                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-burgundy-700 to-burgundy-950 text-cream-100">
                    <span class="font-display text-4xl">{{ mb_substr($news->title, 0, 1) }}</span>
                </div>
            @endif
            <span class="absolute left-4 top-4 rounded-full bg-cream-50/95 px-3 py-1 text-[11px] font-semibold text-burgundy-700">Berita</span>
        </div>
        <div class="p-5">
            <div class="flex flex-wrap items-center gap-2 text-xs font-medium text-muted">
                <time datetime="{{ optional($news->published_at)->toDateString() }}">{{ optional($news->published_at)->translatedFormat('d F Y') }}</time>
                <span class="h-1 w-1 rounded-full bg-gold-500"></span>
                <span>{{ $news->author }}</span>
            </div>
            <h3 class="mt-2 line-clamp-2 font-display text-xl leading-snug font-semibold text-ink transition group-hover:text-burgundy-700">{{ $news->title }}</h3>
            <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($news->content), 120) }}</p>
            <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-burgundy-700">
                Baca selengkapnya
                <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </span>
        </div>
    </a>
</article>
