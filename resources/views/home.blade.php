@extends('layouts.public')

@section('title', 'Beranda')
@section('meta_description', 'Portal resmi Institut Seni dan Budaya: profil, program studi, berita, pengumuman, galeri karya seni mahasiswa dan dosen, serta agenda pameran budaya.')

@section('content')
@php
    $heroImage = \App\Support\Media::url($featuredArtworks->first()?->image) ?? asset('images/seed/artwork-1.svg');
    $secondaryImage = \App\Support\Media::url($featuredArtworks->get(1)?->image) ?? asset('images/seed/artwork-6.svg');
    $missionPoints = $profile?->missionPoints() ?? [];
    $nextExhibition = $upcomingExhibitions->first();
@endphp

{{-- HERO --}}
<section class="relative overflow-hidden bg-cream-50">
    <div class="pointer-events-none absolute -left-32 top-10 h-96 w-96 rounded-full bg-burgundy-100/60 blur-3xl"></div>
    <div class="pointer-events-none absolute right-0 top-0 h-[28rem] w-[28rem] rounded-full bg-gold-300/20 blur-3xl"></div>
    <div class="bg-artistic-grid pointer-events-none absolute inset-0 opacity-60"></div>

    <div class="container-custom relative grid items-center gap-14 py-16 lg:grid-cols-12 lg:py-24">
        <div class="lg:col-span-7">
            <span class="eyebrow animate-fade-up">Portal Resmi Institut Seni dan Budaya</span>
            <h1 class="mt-6 max-w-2xl text-balance font-display text-4xl leading-[1.08] font-bold text-ink sm:text-5xl lg:text-[4.1rem]">
                Merawat Seni, <em class="text-burgundy-600">Merayakan</em> Budaya Nusantara.
            </h1>
            <p class="mt-6 max-w-xl text-base leading-8 text-muted sm:text-lg">
                {{ $profile?->description ?? 'Ruang tumbuh bagi seniman, peneliti, dan penggerak budaya. Menghadirkan karya, gagasan, dan peristiwa seni yang dekat dengan masyarakat.' }}
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('artworks.index') }}" class="btn-primary">
                    Jelajahi Galeri Karya
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
                <a href="{{ route('exhibitions.index') }}" class="btn-outline">Lihat Agenda Pameran</a>
            </div>

            <dl class="mt-12 grid max-w-xl grid-cols-2 gap-x-6 gap-y-6 sm:grid-cols-4">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Karya Publik</dt>
                    <dd class="mt-1 font-display text-3xl font-bold text-burgundy-700">{{ $stats['artworks'] }}+</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Agenda Pameran</dt>
                    <dd class="mt-1 font-display text-3xl font-bold text-burgundy-700">{{ $stats['exhibitions'] }}+</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Program Studi</dt>
                    <dd class="mt-1 font-display text-3xl font-bold text-burgundy-700">{{ $stats['study_programs'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Fasilitas</dt>
                    <dd class="mt-1 font-display text-3xl font-bold text-burgundy-700">{{ $stats['facilities'] }}</dd>
                </div>
            </dl>
        </div>

        <div class="relative lg:col-span-5">
            <div class="relative mx-auto max-w-sm lg:max-w-none">
                <div class="absolute -left-4 -top-4 h-full w-full rounded-[2.5rem] border border-gold-400/50"></div>
                <div class="relative aspect-[4/5] overflow-hidden rounded-[2.5rem] bg-burgundy-900 shadow-soft">
                    <img src="{{ $heroImage }}" alt="Karya seni unggulan institusi" class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-burgundy-950/70 via-transparent to-transparent"></div>
                    @if($featuredArtworks->first())
                        <a href="{{ route('artworks.show', $featuredArtworks->first()) }}" class="absolute inset-x-5 bottom-5 rounded-2xl bg-cream-50/95 p-4 backdrop-blur transition hover:bg-white">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Karya Unggulan</p>
                            <p class="mt-1 font-display text-xl leading-snug font-semibold text-ink">{{ $featuredArtworks->first()->title }}</p>
                            <p class="mt-1 text-xs text-muted">{{ $featuredArtworks->first()->creator }} &middot; {{ $featuredArtworks->first()->category }}</p>
                        </a>
                    @endif
                </div>
                <div class="absolute -bottom-10 -left-8 hidden w-40 overflow-hidden rounded-2xl border-4 border-cream-50 bg-burgundy-800 shadow-soft sm:block lg:-left-14 lg:w-48">
                    <img src="{{ asset('images/seed/poster-2.svg') }}" alt="Poster pameran" class="aspect-[3/4] w-full object-cover">
                </div>
                @if($nextExhibition)
                    <div class="absolute -right-3 top-8 hidden max-w-[13rem] rounded-2xl border border-cream-200 bg-white/95 p-4 shadow-soft backdrop-blur sm:block lg:-right-8">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-600">Agenda Terdekat</p>
                        <p class="mt-1.5 font-display text-base leading-snug font-semibold text-ink">{{ \Illuminate\Support\Str::limit($nextExhibition->title, 42) }}</p>
                        <p class="mt-2 text-xs text-muted">{{ $nextExhibition->dateRangeLabel() }}</p>
                    </div>
                @endif
                <div class="absolute -right-4 -bottom-6 hidden rotate-6 overflow-hidden rounded-2xl border-4 border-cream-50 shadow-soft lg:block lg:w-36">
                    <img src="{{ $secondaryImage }}" alt="Karya seni" class="aspect-[4/5] w-full object-cover">
                </div>
            </div>
        </div>
    </div>

    {{-- Discipline strip --}}
    <div class="border-y border-cream-200 bg-white/70">
        <div class="container-custom flex flex-wrap items-center justify-between gap-x-8 gap-y-3 py-5 text-[11px] font-semibold uppercase tracking-[0.22em] text-muted">
            <span class="text-burgundy-700">Bidang Seni</span>
            @foreach(['Seni Lukis', 'Seni Patung', 'Fotografi', 'Seni Grafis', 'Seni Kriya', 'Seni Digital', 'Seni Tari', 'Seni Musik'] as $discipline)
                <span>{{ $discipline }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- PROFIL SINGKAT --}}
<section class="relative bg-cream-50 py-20 lg:py-28">
    <div class="container-custom grid items-center gap-14 lg:grid-cols-12">
        <div class="relative lg:col-span-5">
            <div class="grid grid-cols-2 gap-4">
                <div class="overflow-hidden rounded-[2rem] rounded-tr-none bg-burgundy-900 shadow-soft">
                    <img src="{{ asset('images/seed/program-1.svg') }}" alt="Suasana studio seni" class="aspect-[3/4] w-full object-cover">
                </div>
                <div class="mt-10 space-y-4">
                    <div class="overflow-hidden rounded-[2rem] rounded-bl-none bg-burgundy-900 shadow-soft">
                        <img src="{{ asset('images/seed/facility-1.svg') }}" alt="Galeri institusi" class="aspect-square w-full object-cover">
                    </div>
                    <div class="rounded-[2rem] bg-burgundy-700 p-6 text-cream-50">
                        <p class="font-display text-4xl font-bold text-gold-300">Sejak<br>Awal</p>
                        <p class="mt-3 text-sm leading-relaxed text-cream-100/80">Tumbuh dari sanggar budaya menjadi rumah bagi kreator muda Nusantara.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="lg:col-span-7 lg:pl-6">
            <span class="eyebrow">Tentang Institusi</span>
            <h2 class="section-title mt-5 text-balance">{{ $profile?->institution_name ?? 'Institut Seni dan Budaya' }} sebagai ruang tumbuh seni dan budaya.</h2>
            <p class="mt-6 text-base leading-8 text-muted">
                {{ $profile?->description ?? 'Institusi kami menghadirkan pendidikan seni yang berakar pada budaya Nusantara serta terbuka terhadap perkembangan zaman.' }}
            </p>
            @if($profile?->vision)
                <blockquote class="mt-8 border-l-2 border-gold-500 pl-5 font-display text-xl leading-relaxed italic text-burgundy-800">
                    &ldquo;{{ $profile->vision }}&rdquo;
                </blockquote>
            @endif
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('profile') }}" class="btn-primary">Profil Lengkap</a>
                <a href="{{ route('study-programs.index') }}" class="btn-outline">Program Studi</a>
            </div>
        </div>
    </div>
</section>

{{-- VISI MISI --}}
<section class="relative overflow-hidden bg-burgundy-900 py-20 text-cream-50 lg:py-28">
    <div class="pointer-events-none absolute -right-24 top-0 h-96 w-96 rounded-full bg-burgundy-600/50 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-gold-500/10 blur-3xl"></div>
    <div class="container-custom relative grid gap-14 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <span class="eyebrow-light">Arah Institusi</span>
            <h2 class="mt-5 font-display text-3xl leading-tight font-semibold text-white sm:text-4xl lg:text-[2.75rem]">Visi &amp; Misi</h2>
            <div class="mt-8 rounded-3xl border border-white/10 bg-white/5 p-7">
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold-300">Visi</p>
                <p class="mt-3 font-display text-xl leading-relaxed font-medium text-cream-50">
                    {{ $profile?->vision ?? 'Menjadi pusat pendidikan seni dan budaya yang unggul, berkarakter kebangsaan, serta diakui secara nasional dan internasional.' }}
                </p>
            </div>
        </div>
        <div class="lg:col-span-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold-300">Misi</p>
            <ol class="mt-6 space-y-4">
                @forelse($missionPoints as $point)
                    <li class="flex gap-4 rounded-2xl border border-white/10 bg-white/[0.04] p-5 transition hover:bg-white/[0.08]">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gold-400/15 font-display text-lg font-bold text-gold-300">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <p class="pt-1 text-sm leading-7 text-cream-100/85">{{ $point }}</p>
                    </li>
                @empty
                    <li class="rounded-2xl border border-white/10 p-5 text-sm text-cream-100/70">Misi institusi belum ditambahkan.</li>
                @endforelse
            </ol>
        </div>
    </div>
</section>

{{-- SAMBUTAN PIMPINAN --}}
<section class="bg-cream-100 py-20 lg:py-24">
    <div class="container-custom">
        <div class="card relative overflow-hidden rounded-[2.5rem] p-8 sm:p-12">
            <div class="pointer-events-none absolute -right-10 -top-10 font-display text-[13rem] leading-none text-burgundy-100/70">&ldquo;</div>
            <div class="relative grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-4">
                    <div class="flex items-center gap-4">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-burgundy-700 font-display text-2xl font-bold text-gold-300">IS</div>
                        <div>
                            <p class="font-display text-xl font-semibold text-ink">Pimpinan</p>
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Institut Seni dan Budaya</p>
                        </div>
                    </div>
                    <div class="mt-8 hidden overflow-hidden rounded-2xl bg-burgundy-900 lg:block">
                        <img src="{{ asset('images/seed/program-3.svg') }}" alt="Suasana akademik seni" class="aspect-[4/3] w-full object-cover">
                    </div>
                </div>
                <div class="lg:col-span-8">
                    <span class="eyebrow">Sambutan Pimpinan</span>
                    <h2 class="mt-4 font-display text-2xl leading-snug font-semibold text-ink sm:text-3xl">Seni adalah cara kita berbicara dan merawat ingatan.</h2>
                    <div class="rich-text prose-paragraphs mt-5">
                        @forelse(preg_split('/\r\n|\r|\n+/', (string) ($profile?->welcome_message ?? 'Selamat datang di portal resmi Institut Seni dan Budaya. Semoga portal ini menjadi jembatan antara karya dan masyarakat.')) as $paragraph)
                            @if(trim($paragraph) !== '')
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @empty
                        @endforelse
                    </div>
                    <div class="mt-7 flex items-center gap-3">
                        <span class="h-px w-10 bg-gold-500"></span>
                        <p class="text-sm font-semibold text-burgundy-700">Pimpinan Institut Seni dan Budaya</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PROGRAM STUDI --}}
<section class="bg-cream-50 py-20 lg:py-28">
    <div class="container-custom">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <span class="eyebrow">Pendidikan</span>
                <h2 class="section-title mt-5">Program Studi</h2>
                <p class="mt-4 text-base leading-8 text-muted">Empat program studi yang memadukan keterampilan artistik, riset, dan kepekaan budaya.</p>
            </div>
            <a href="{{ route('study-programs.index') }}" class="btn-outline shrink-0">Semua Program Studi</a>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($studyPrograms as $program)
                <a href="{{ route('study-programs.show', $program) }}" class="card group overflow-hidden transition duration-500 hover:-translate-y-1.5 hover:shadow-soft">
                    <div class="aspect-[4/3] overflow-hidden bg-burgundy-900">
                        @if($program->image)
                            <img src="{{ \App\Support\Media::url($program->image) }}" alt="{{ $program->name }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center bg-gradient-to-br from-burgundy-700 to-burgundy-950 font-display text-3xl text-gold-300">{{ mb_substr($program->name, 0, 2) }}</div>
                        @endif
                    </div>
                    <div class="p-5">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-600">Program Studi</p>
                        <h3 class="mt-2 font-display text-xl leading-snug font-semibold text-ink transition group-hover:text-burgundy-700">{{ $program->name }}</h3>
                        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($program->description), 110) }}</p>
                        <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-burgundy-700">Selengkapnya
                            <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </span>
                    </div>
                </a>
            @empty
                <p class="col-span-full rounded-2xl border border-dashed border-cream-300 p-8 text-center text-sm text-muted">Belum ada program studi yang ditambahkan.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- GALERI KARYA UNGGULAN --}}
<section class="relative overflow-hidden bg-white py-20 lg:py-28">
    <div class="container-custom">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <span class="eyebrow">Modul Galeri Karya</span>
                <h2 class="section-title mt-5">Karya Terbaru dari Civitas Akademika</h2>
                <p class="mt-4 text-base leading-8 text-muted">Dokumentasi dan publikasi karya mahasiswa, dosen, dan komunitas seni institusi.</p>
            </div>
            <a href="{{ route('artworks.index') }}" class="btn-primary shrink-0">Lihat Semua Karya</a>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($featuredArtworks as $artwork)
                <x-artwork-card :artwork="$artwork" />
            @empty
                <p class="col-span-full rounded-2xl border border-dashed border-cream-300 p-8 text-center text-sm text-muted">Belum ada karya yang dipublikasikan.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- AGENDA PAMERAN --}}
<section class="bg-cream-100 py-20 lg:py-28">
    <div class="container-custom">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <span class="eyebrow">Modul Agenda Pameran</span>
                <h2 class="section-title mt-5">Agenda Pameran Terdekat</h2>
                <p class="mt-4 text-base leading-8 text-muted">Jadwal pameran dan peristiwa seni yang dapat dikunjungi di ruang-ruang kampus.</p>
            </div>
            <a href="{{ route('exhibitions.index') }}" class="btn-outline shrink-0">Semua Agenda</a>
        </div>

        <div class="mt-12 space-y-5">
            @forelse($upcomingExhibitions as $exhibition)
                <article class="card group overflow-hidden rounded-3xl transition duration-500 hover:-translate-y-1 hover:shadow-soft">
                    <a href="{{ route('exhibitions.show', $exhibition) }}" class="grid gap-0 md:grid-cols-12">
                        <div class="relative aspect-[16/10] overflow-hidden bg-burgundy-900 md:col-span-4 md:aspect-auto md:min-h-56">
                            @if($exhibition->poster)
                                <img src="{{ \App\Support\Media::url($exhibition->poster) }}" alt="Poster {{ $exhibition->title }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                            @endif
                            <span class="absolute left-4 top-4 {{ $exhibition->timeStatusKey() === 'ongoing' ? 'badge-ongoing' : 'badge-upcoming' }}">{{ $exhibition->timeStatus() }}</span>
                        </div>
                        <div class="flex flex-col justify-center gap-4 p-6 md:col-span-8 md:flex-row md:items-center md:justify-between md:p-8">
                            <div class="max-w-2xl">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-gold-600">{{ $exhibition->dateRangeLabel() }}</p>
                                <h3 class="mt-2 font-display text-2xl leading-snug font-semibold text-ink transition group-hover:text-burgundy-700">{{ $exhibition->title }}</h3>
                                <p class="mt-2 text-sm font-medium text-burgundy-700">{{ $exhibition->theme }}</p>
                                <p class="mt-3 flex items-start gap-2 text-sm text-muted">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5" stroke-width="1.8"/></svg>
                                    {{ $exhibition->location }}
                                </p>
                            </div>
                            <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-burgundy-600/20 text-burgundy-700 transition group-hover:bg-burgundy-600 group-hover:text-cream-50">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17 17 7M9 7h8v8"/></svg>
                            </span>
                        </div>
                    </a>
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-cream-300 p-8 text-center text-sm text-muted">Belum ada agenda pameran mendatang.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- BERITA & PENGUMUMAN --}}
<section class="bg-cream-50 py-20 lg:py-28">
    <div class="container-custom">
        <div class="grid gap-14 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="eyebrow">Kabar Kampus</span>
                        <h2 class="section-title mt-5">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-burgundy-700 hover:text-burgundy-900">
                        Semua Berita
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                </div>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse($latestNews as $item)
                        <x-news-card :news="$item" />
                    @empty
                        <p class="col-span-full rounded-2xl border border-dashed border-cream-300 p-8 text-center text-sm text-muted">Belum ada berita yang dipublikasikan.</p>
                    @endforelse
                </div>
            </div>

            <aside class="lg:col-span-4">
                <div class="flex items-end justify-between">
                    <div>
                        <span class="eyebrow">Informasi</span>
                        <h2 class="section-title mt-5 text-3xl">Pengumuman</h2>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-burgundy-700 hover:text-burgundy-900">Semua</a>
                </div>
                <div class="mt-8 space-y-4">
                    @forelse($announcements as $announcement)
                        <a href="{{ route('announcements.show', $announcement) }}" class="card group flex gap-4 p-5 transition hover:-translate-y-0.5 hover:border-burgundy-200">
                            <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-2xl bg-burgundy-50 text-burgundy-700">
                                <span class="font-display text-xl leading-none font-bold">{{ optional($announcement->published_at)->format('d') }}</span>
                                <span class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide">{{ optional($announcement->published_at)->translatedFormat('M') }}</span>
                            </div>
                            <div class="min-w-0">
                                <h3 class="line-clamp-2 text-sm leading-snug font-semibold text-ink transition group-hover:text-burgundy-700">{{ $announcement->title }}</h3>
                                <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 80) }}</p>
                            </div>
                        </a>
                    @empty
                        <p class="rounded-2xl border border-dashed border-cream-300 p-6 text-center text-sm text-muted">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
</section>

{{-- CTA KONTAK --}}
<section class="bg-cream-50 pb-20 lg:pb-28">
    <div class="container-custom">
        <div class="relative overflow-hidden rounded-[2.5rem] bg-burgundy-800 px-7 py-12 text-cream-50 sm:px-12 lg:px-16 lg:py-16">
            <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-gold-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 h-72 w-72 rounded-full bg-burgundy-500/40 blur-3xl"></div>
            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <span class="eyebrow-light">Kunjungi &amp; Terhubung</span>
                    <h2 class="mt-4 font-display text-3xl leading-tight font-semibold text-white sm:text-4xl">Ingin berkunjung, berkolaborasi, atau tahu lebih banyak tentang kampus?</h2>
                    <p class="mt-4 text-sm leading-7 text-cream-100/75">Tim kami siap membantu informasi akademik, kunjungan galeri, kolaborasi seni, dan publikasi karya.</p>
                </div>
                <div class="flex shrink-0 flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="btn-light">Hubungi Kami</a>
                    <a href="mailto:{{ $profile?->contact_email ?? 'info@institutsenibudaya.ac.id' }}" class="btn border border-white/25 text-cream-50 hover:bg-white/10">Kirim Email</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
