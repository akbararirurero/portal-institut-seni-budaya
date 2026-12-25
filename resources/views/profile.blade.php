@extends('layouts.public')

@section('title', 'Profil Institusi')
@section('meta_description', 'Sejarah, visi, misi, sambutan pimpinan, dan informasi kontak Institut Seni dan Budaya.')

@section('content')
@php
    $missionPoints = $profile?->missionPoints() ?? [];
@endphp

<x-page-header eyebrow="Profil Institusi" :title="($profile?->institution_name ?? 'Institut Seni dan Budaya').' — Merawat Seni, Menumbuhkan Budaya'" description="Mengenal lebih dekat sejarah, arah, dan komitmen institusi kami dalam dunia pendidikan seni dan budaya." breadcrumb="Profil" />

{{-- SEJARAH & DESKRIPSI --}}
<section class="bg-cream-50 py-20 lg:py-24">
    <div class="container-custom grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <span class="eyebrow">Sejarah Singkat</span>
            <h2 class="section-title mt-5">Perjalanan &amp; Identitas Institusi</h2>
            <div class="rich-text prose-paragraphs mt-6">
                @forelse(preg_split('/\r\n|\r|\n+/', (string) ($profile?->history ?? '')) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ trim($paragraph) }}</p>
                    @endif
                @empty
                    <p>Sejarah institusi belum ditambahkan.</p>
                @endforelse
            </div>
        </div>
        <div class="lg:col-span-5">
            <div class="card overflow-hidden rounded-[2rem]">
                <img src="{{ asset('images/seed/facility-1.svg') }}" alt="Galeri Institut Seni dan Budaya" class="aspect-[4/3] w-full object-cover">
                <div class="space-y-5 p-7">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Deskripsi Institusi</p>
                        <p class="mt-2 text-sm leading-7 text-muted">{{ $profile?->description ?? 'Institut Seni dan Budaya merupakan perguruan tinggi seni yang berkomitmen mengembangkan dan melestarikan budaya Nusantara.' }}</p>
                    </div>
                    <div class="grid gap-3 border-t border-cream-200 pt-5 text-sm">
                        <div class="flex gap-3"><span class="w-24 shrink-0 font-semibold text-ink">Email</span><a href="mailto:{{ $profile?->contact_email ?? 'info@institutsenibudaya.ac.id' }}" class="text-burgundy-700 hover:underline">{{ $profile?->contact_email ?? 'info@institutsenibudaya.ac.id' }}</a></div>
                        <div class="flex gap-3"><span class="w-24 shrink-0 font-semibold text-ink">Telepon</span><span class="text-muted">{{ $profile?->contact_phone ?? '(022) 1234 5678' }}</span></div>
                        <div class="flex gap-3"><span class="w-24 shrink-0 font-semibold text-ink">Alamat</span><span class="leading-relaxed text-muted">{{ $profile?->address ?? 'Jalan Budaya Nusantara No. 7, Bandung' }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- VISI MISI --}}
<section class="relative overflow-hidden bg-burgundy-900 py-20 text-cream-50 lg:py-24">
    <div class="pointer-events-none absolute -left-20 bottom-0 h-80 w-80 rounded-full bg-burgundy-600/40 blur-3xl"></div>
    <div class="container-custom relative grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <span class="eyebrow-light">Visi</span>
            <h2 class="mt-5 font-display text-3xl leading-tight font-semibold text-white lg:text-4xl">Cita-cita yang Kami Perjuangkan</h2>
            <p class="mt-6 font-display text-xl leading-relaxed text-cream-100/85 italic">
                &ldquo;{{ $profile?->vision ?? 'Menjadi pusat pendidikan seni dan budaya yang unggul, berkarakter kebangsaan, serta diakui secara nasional dan internasional.' }}&rdquo;
            </p>
        </div>
        <div class="lg:col-span-7">
            <span class="eyebrow-light">Misi</span>
            <h2 class="mt-5 font-display text-3xl leading-tight font-semibold text-white lg:text-4xl">Langkah Nyata Kami</h2>
            <ol class="mt-8 space-y-4">
                @forelse($missionPoints as $point)
                    <li class="flex gap-4 rounded-2xl border border-white/10 bg-white/[0.05] p-5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gold-400/15 font-display text-base font-bold text-gold-300">{{ $loop->iteration }}</span>
                        <p class="pt-1 text-sm leading-7 text-cream-100/85">{{ $point }}</p>
                    </li>
                @empty
                    <li class="rounded-2xl border border-white/10 p-5 text-sm text-cream-100/70">Misi institusi belum ditambahkan.</li>
                @endforelse
            </ol>
        </div>
    </div>
</section>

{{-- SAMBUTAN --}}
<section class="bg-cream-100 py-20 lg:py-24">
    <div class="container-custom">
        <div class="mx-auto max-w-4xl text-center">
            <span class="eyebrow justify-center">Sambutan Pimpinan</span>
            <h2 class="section-title mt-5">Membangun Ekosistem Seni yang Hidup</h2>
        </div>
        <div class="card relative mx-auto mt-10 max-w-5xl overflow-hidden rounded-[2.5rem] p-8 sm:p-12">
            <div class="pointer-events-none absolute -right-4 -top-10 font-display text-[12rem] leading-none text-burgundy-100/80">&ldquo;</div>
            <div class="relative grid gap-8 md:grid-cols-12">
                <div class="md:col-span-4">
                    <div class="overflow-hidden rounded-2xl bg-burgundy-900">
                        <img src="{{ asset('images/seed/program-3.svg') }}" alt="Panggung seni kampus" class="aspect-[4/5] w-full object-cover">
                    </div>
                    <div class="mt-5">
                        <p class="font-display text-xl font-semibold text-ink">Pimpinan</p>
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Institut Seni dan Budaya</p>
                    </div>
                </div>
                <div class="md:col-span-8">
                    <div class="rich-text prose-paragraphs">
                        @forelse(preg_split('/\r\n|\r|\n+/', (string) ($profile?->welcome_message ?? '')) as $paragraph)
                            @if(trim($paragraph) !== '')
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @empty
                            <p>Sambutan pimpinan belum ditambahkan.</p>
                        @endforelse
                    </div>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('study-programs.index') }}" class="btn-primary">Lihat Program Studi</a>
                        <a href="{{ route('contact') }}" class="btn-outline">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
