@extends('layouts.public')

@section('title', $exhibition->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($exhibition->description), 150))

@section('content')
@php
    $timeStatus = $exhibition->timeStatus();
    $badgeClass = match ($exhibition->timeStatusKey()) {
        'upcoming' => 'badge-upcoming',
        'ongoing' => 'badge-ongoing',
        default => 'badge-completed',
    };
@endphp

<section class="relative overflow-hidden bg-burgundy-950 py-12 text-cream-50 lg:py-16">
    <div class="pointer-events-none absolute -right-24 top-0 h-96 w-96 rounded-full bg-burgundy-600/40 blur-3xl"></div>
    <div class="container-custom relative">
        <nav class="mb-8 flex flex-wrap items-center gap-2 text-xs text-cream-200/60" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition hover:text-gold-300">Beranda</a>
            <span>/</span>
            <a href="{{ route('exhibitions.index') }}" class="transition hover:text-gold-300">Agenda Pameran</a>
            <span>/</span>
            <span class="text-gold-300">{{ \Illuminate\Support\Str::limit($exhibition->title, 50) }}</span>
        </nav>

        <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-5">
                <div class="relative mx-auto max-w-sm lg:max-w-none">
                    <div class="absolute -left-4 -top-4 h-full w-full rounded-[2rem] border border-gold-400/40"></div>
                    <div class="relative aspect-[3/4] overflow-hidden rounded-[2rem] bg-burgundy-900 shadow-soft">
                        @if($exhibition->poster)
                            <img src="{{ \App\Support\Media::url($exhibition->poster) }}" alt="Poster {{ $exhibition->title }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center bg-gradient-to-br from-burgundy-700 to-burgundy-950 font-display text-7xl text-gold-300">{{ mb_substr($exhibition->title, 0, 1) }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-center lg:col-span-7">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="{{ $badgeClass }}">{{ $timeStatus }}</span>
                    <span class="badge border border-white/15 text-cream-100/80">{{ $exhibition->dateRangeLabel() }}</span>
                </div>
                <h1 class="mt-5 text-balance font-display text-3xl leading-[1.1] font-bold text-white sm:text-4xl lg:text-[3.1rem]">{{ $exhibition->title }}</h1>
                <p class="mt-4 font-display text-xl text-gold-300 italic">{{ $exhibition->theme }}</p>

                <div class="rich-text prose-paragraphs mt-6 text-cream-100/80">
                    @foreach(preg_split('/\r\n|\r|\n+/', (string) $exhibition->description) as $paragraph)
                        @if(trim($paragraph) !== '')
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-white/[0.06] p-5">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-300">Tanggal Pelaksanaan</p>
                        <p class="mt-2 text-sm leading-6 font-semibold text-white">{{ $exhibition->start_date->translatedFormat('l, d F Y') }}</p>
                        <p class="text-sm text-cream-100/70">hingga {{ $exhibition->end_date->translatedFormat('l, d F Y') }}</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/[0.06] p-5">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-300">Lokasi</p>
                        <p class="mt-2 flex items-start gap-2 text-sm leading-6 font-semibold text-white">
                            <svg class="mt-1 h-4 w-4 shrink-0 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5" stroke-width="1.8"/></svg>
                            {{ $exhibition->location }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('exhibitions.index') }}" class="btn-light">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6-6-6 6-6"/></svg>
                        Semua Agenda
                    </a>
                    <a href="{{ route('contact') }}" class="btn border border-white/25 text-cream-50 hover:bg-white/10">Informasi Kunjungan</a>
                </div>
            </div>
        </div>
    </div>
</section>

@if($related->isNotEmpty())
    <section class="bg-cream-50 py-16 lg:py-20">
        <div class="container-custom">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="eyebrow">Agenda Lainnya</span>
                    <h2 class="section-title mt-4">Pameran &amp; Peristiwa Seni Lain</h2>
                </div>
                <a href="{{ route('exhibitions.index') }}" class="btn-outline btn-sm shrink-0">Lihat Semua Agenda</a>
            </div>
            <div class="mt-9 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($related as $item)
                    <x-exhibition-card :exhibition="$item" />
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
