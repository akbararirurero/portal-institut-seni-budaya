@props(['exhibition'])
@php
    $posterUrl = \App\Support\Media::url($exhibition->poster);
    $timeStatus = $exhibition->timeStatus();
    $badgeClass = match ($exhibition->timeStatusKey()) {
        'upcoming' => 'badge-upcoming',
        'ongoing' => 'badge-ongoing',
        default => 'badge-completed',
    };
@endphp
<article class="card group overflow-hidden transition duration-500 hover:-translate-y-1.5 hover:shadow-soft">
    <a href="{{ route('exhibitions.show', $exhibition) }}" class="block">
        <div class="relative aspect-[4/5] overflow-hidden bg-burgundy-900">
            @if($posterUrl)
                <img src="{{ $posterUrl }}" alt="Poster {{ $exhibition->title }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
            @else
                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-burgundy-700 to-burgundy-950 text-cream-100">
                    <span class="font-display text-5xl">{{ mb_substr($exhibition->title, 0, 1) }}</span>
                </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-burgundy-950/70 via-transparent to-transparent"></div>
            <span class="absolute left-4 top-4 {{ $badgeClass }} shadow-sm">{{ $timeStatus }}</span>
            <div class="absolute inset-x-4 bottom-4 text-cream-50">
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-gold-300">{{ $exhibition->dateRangeLabel() }}</p>
                <h3 class="mt-1 line-clamp-2 font-display text-2xl leading-tight font-semibold">{{ $exhibition->title }}</h3>
            </div>
        </div>
        <div class="p-5">
            <p class="line-clamp-1 text-sm font-medium text-burgundy-700">{{ $exhibition->theme }}</p>
            <p class="mt-2 flex items-start gap-2 text-sm text-muted">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5" stroke-width="1.8"/></svg>
                <span class="line-clamp-2">{{ $exhibition->location }}</span>
            </p>
        </div>
    </a>
</article>
