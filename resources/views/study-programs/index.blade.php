@extends('layouts.public')

@section('title', 'Program Studi')
@section('meta_description', 'Program studi di Institut Seni dan Budaya: Seni Rupa, Desain Komunikasi Visual, Seni Tari, dan Seni Musik.')

@section('content')
<x-page-header eyebrow="Pendidikan" title="Program Studi" description="Pilih jalur seni yang sesuai dengan minat dan bakatmu. Setiap program studi memadukan praktik artistik, riset, dan keterlibatan dengan masyarakat." breadcrumb="Program Studi" />

<section class="bg-cream-50 py-16 lg:py-24">
    <div class="container-custom">
        <div class="grid gap-7 sm:grid-cols-2">
            @forelse($programs as $program)
                <article class="card group overflow-hidden rounded-3xl transition duration-500 hover:-translate-y-1.5 hover:shadow-soft">
                    <a href="{{ route('study-programs.show', $program) }}" class="block">
                        <div class="relative aspect-[16/9] overflow-hidden bg-burgundy-900">
                            @if($program->image)
                                <img src="{{ \App\Support\Media::url($program->image) }}" alt="{{ $program->name }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                            @else
                                <div class="flex h-full items-center justify-center bg-gradient-to-br from-burgundy-700 to-burgundy-950 font-display text-4xl text-gold-300">{{ mb_substr($program->name, 0, 2) }}</div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-burgundy-950/60 via-transparent to-transparent"></div>
                            <span class="absolute left-5 top-5 rounded-full bg-cream-50/95 px-3 py-1 text-[11px] font-semibold text-burgundy-700">Program Studi</span>
                        </div>
                        <div class="p-7">
                            <h2 class="font-display text-2xl leading-snug font-semibold text-ink transition group-hover:text-burgundy-700">{{ $program->name }}</h2>
                            <p class="mt-3 line-clamp-3 text-sm leading-7 text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($program->description), 180) }}</p>
                            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-burgundy-700">
                                Lihat detail program
                                <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </span>
                        </div>
                    </a>
                </article>
            @empty
                <p class="col-span-full rounded-2xl border border-dashed border-cream-300 p-10 text-center text-sm text-muted">Belum ada program studi yang ditambahkan.</p>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $programs->links() }}
        </div>
    </div>
</section>
@endsection
