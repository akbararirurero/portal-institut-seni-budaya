@extends('layouts.public')

@section('title', $announcement->title)

@section('content')
@php $breadcrumb = 'Pengumuman / '.\Illuminate\Support\Str::limit($announcement->title, 40); @endphp
<x-page-header eyebrow="Pengumuman Resmi" :title="$announcement->title" :breadcrumb="$breadcrumb" />

<section class="bg-cream-50 py-16 lg:py-24">
    <div class="container-custom max-w-3xl">
        <article class="card rounded-[2rem] p-7 sm:p-10">
            <div class="flex flex-wrap items-center gap-3 border-b border-cream-200 pb-6 text-sm text-muted">
                <span class="badge bg-burgundy-50 text-burgundy-700">Pengumuman</span>
                <time datetime="{{ optional($announcement->published_at)->toDateString() }}">{{ optional($announcement->published_at)->translatedFormat('l, d F Y') }}</time>
            </div>
            <div class="rich-text prose-paragraphs mt-6 text-[16px]">
                @foreach(preg_split('/\r\n|\r|\n+/', (string) $announcement->content) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ trim($paragraph) }}</p>
                    @endif
                @endforeach
            </div>
            <div class="mt-10 border-t border-cream-200 pt-6">
                <a href="{{ route('announcements.index') }}" class="btn-outline btn-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6-6-6 6-6"/></svg>
                    Semua Pengumuman
                </a>
            </div>
        </article>
    </div>
</section>
@endsection
