@props(['artwork'])
@php
    $imageUrl = \App\Support\Media::url($artwork->image);
@endphp
<article class="card group overflow-hidden transition duration-500 hover:-translate-y-1.5 hover:shadow-soft">
    <a href="{{ route('artworks.show', $artwork) }}" class="block">
        <div class="relative aspect-[4/5] overflow-hidden bg-cream-200">
            @if($imageUrl)
                <img src="{{ $imageUrl }}" alt="{{ $artwork->title }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
            @else
                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-burgundy-700 to-burgundy-950 text-cream-100">
                    <span class="font-display text-5xl">{{ mb_substr($artwork->title, 0, 1) }}</span>
                </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-burgundy-950/55 via-transparent to-transparent opacity-80"></div>
            <span class="absolute left-4 top-4 rounded-full bg-cream-50/95 px-3 py-1 text-[11px] font-semibold text-burgundy-700 shadow-sm">{{ $artwork->category }}</span>
            <span class="absolute bottom-4 right-4 inline-flex h-9 w-9 items-center justify-center rounded-full bg-cream-50/95 text-burgundy-700 opacity-0 transition duration-300 group-hover:opacity-100">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17 17 7M9 7h8v8"/></svg>
            </span>
        </div>
        <div class="p-5">
            <h3 class="line-clamp-2 font-display text-xl leading-snug font-semibold text-ink transition group-hover:text-burgundy-700">{{ $artwork->title }}</h3>
            <p class="mt-2 flex items-center gap-2 text-sm text-muted">
                <span class="font-medium text-ink/70">{{ $artwork->creator }}</span>
                <span class="h-1 w-1 rounded-full bg-gold-500"></span>
                <span>{{ $artwork->year }}</span>
            </p>
        </div>
    </a>
</article>
