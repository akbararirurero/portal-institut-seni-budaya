@extends('layouts.public')

@section('title', 'Fasilitas')
@section('meta_description', 'Fasilitas Institut Seni dan Budaya: galeri utama, studio seni rupa, panggung pertunjukan, dan perpustakaan arsip seni.')

@section('content')
<x-page-header eyebrow="Sarana & Prasarana" title="Fasilitas Kampus" description="Ruang-ruang yang kami siapkan untuk mendukung proses belajar, berkarya, berlatih, dan memamerkan karya kepada publik." breadcrumb="Fasilitas" />

<section class="bg-cream-50 py-16 lg:py-24">
    <div class="container-custom">
        <div class="grid gap-7 md:grid-cols-2">
            @forelse($facilities as $facility)
                <article class="card group overflow-hidden rounded-3xl transition duration-500 hover:-translate-y-1.5 hover:shadow-soft">
                    <div class="relative aspect-[16/10] overflow-hidden bg-burgundy-900">
                        @if($facility->image)
                            <img src="{{ \App\Support\Media::url($facility->image) }}" alt="{{ $facility->name }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center bg-gradient-to-br from-burgundy-700 to-burgundy-950 font-display text-4xl text-gold-300">{{ mb_substr($facility->name, 0, 2) }}</div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-burgundy-950/65 via-transparent to-transparent"></div>
                        <span class="absolute left-5 top-5 rounded-full bg-cream-50/95 px-3 py-1 text-[11px] font-semibold text-burgundy-700">Fasilitas</span>
                        <h2 class="absolute bottom-5 left-6 right-6 font-display text-2xl leading-snug font-semibold text-white">{{ $facility->name }}</h2>
                    </div>
                    <div class="p-7">
                        <p class="text-sm leading-7 text-muted">{{ $facility->description }}</p>
                    </div>
                </article>
            @empty
                <p class="col-span-full rounded-2xl border border-dashed border-cream-300 p-10 text-center text-sm text-muted">Belum ada fasilitas yang ditambahkan.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
