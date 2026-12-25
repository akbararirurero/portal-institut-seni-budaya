@extends('layouts.public')

@section('title', $studyProgram->name)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($studyProgram->description), 150))

@section('content')
@php $breadcrumb = 'Program Studi / '.$studyProgram->name; @endphp
<x-page-header eyebrow="Program Studi" :title="$studyProgram->name" :breadcrumb="$breadcrumb" />

<section class="bg-cream-50 py-16 lg:py-24">
    <div class="container-custom">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="mb-8 overflow-hidden rounded-[2rem] bg-burgundy-900 shadow-soft">
                    @if($studyProgram->image)
                        <img src="{{ \App\Support\Media::url($studyProgram->image) }}" alt="{{ $studyProgram->name }}" class="aspect-[16/10] w-full object-cover">
                    @else
                        <div class="flex aspect-[16/10] items-center justify-center bg-gradient-to-br from-burgundy-700 to-burgundy-950 font-display text-6xl text-gold-300">{{ mb_substr($studyProgram->name, 0, 2) }}</div>
                    @endif
                </div>
                <span class="eyebrow">Tentang Program</span>
                <h2 class="section-title mt-4">Profil Program Studi</h2>
                <div class="rich-text prose-paragraphs mt-6">
                    @foreach(preg_split('/\r\n|\r|\n+/', (string) $studyProgram->description) as $paragraph)
                        @if(trim($paragraph) !== '')
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>
                <div class="mt-9 flex flex-wrap gap-3">
                    <a href="{{ route('study-programs.index') }}" class="btn-outline">Kembali ke Daftar</a>
                    <a href="{{ route('contact') }}" class="btn-primary">Tanya Pendaftaran</a>
                </div>
            </div>

            <aside class="lg:col-span-5">
                <div class="card rounded-3xl p-7">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Program Studi Lain</p>
                    <div class="mt-5 space-y-3">
                        @forelse($others as $other)
                            <a href="{{ route('study-programs.show', $other) }}" class="group flex items-center gap-4 rounded-2xl border border-cream-200 p-3 transition hover:border-burgundy-200 hover:bg-cream-50">
                                <div class="h-16 w-20 shrink-0 overflow-hidden rounded-xl bg-burgundy-900">
                                    @if($other->image)
                                        <img src="{{ \App\Support\Media::url($other->image) }}" alt="{{ $other->name }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-display text-lg leading-snug font-semibold text-ink transition group-hover:text-burgundy-700">{{ $other->name }}</p>
                                    <p class="mt-0.5 text-xs text-muted">Lihat program</p>
                                </div>
                            </a>
                        @empty
                            <p class="text-sm text-muted">Belum ada program studi lain.</p>
                        @endforelse
                    </div>
                </div>

                <div class="mt-6 overflow-hidden rounded-3xl bg-burgundy-800 p-7 text-cream-50">
                    <p class="eyebrow-light">Galeri Karya</p>
                    <h3 class="mt-3 font-display text-2xl leading-snug font-semibold text-white">Lihat karya mahasiswa dan dosen kami.</h3>
                    <a href="{{ route('artworks.index') }}" class="btn-light btn-sm mt-5">Jelajahi Galeri</a>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
