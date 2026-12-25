@extends('layouts.public')

@section('title', 'Agenda Pameran')
@section('meta_description', 'Agenda pameran seni dan budaya Institut Seni dan Budaya: jadwal pameran mendatang, sedang berlangsung, dan yang telah selesai.')

@section('content')
@php
    $filters = [
        '' => 'Semua Agenda',
        'upcoming' => 'Upcoming',
        'ongoing' => 'Ongoing',
        'completed' => 'Completed',
    ];
@endphp

<x-page-header eyebrow="Modul Agenda Pameran" title="Agenda Pameran" description="Ikuti jadwal pameran, festival, dan peristiwa seni yang diselenggarakan di ruang-ruang kampus kami." breadcrumb="Agenda Pameran" />

<section class="bg-cream-50 py-14 lg:py-20">
    <div class="container-custom">
        <div class="card rounded-3xl p-5 sm:p-6">
            <form action="{{ route('exhibitions.index') }}" method="GET" class="grid gap-3 md:grid-cols-12">
                <div class="relative md:col-span-6">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="m20 20-3.5-3.5"/></svg>
                    <input type="search" name="q" value="{{ $term }}" placeholder="Cari nama agenda, tema, atau lokasi..." class="input pl-11" aria-label="Cari agenda">
                </div>
                <div class="md:col-span-3">
                    <select name="status" class="select" aria-label="Filter status waktu">
                        @foreach($filters as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2 md:col-span-3">
                    <button type="submit" class="btn-primary flex-1">Terapkan</button>
                    @if($term !== '' || $status !== '')
                        <a href="{{ route('exhibitions.index') }}" class="btn-outline px-4" title="Reset filter">Reset</a>
                    @endif
                </div>
            </form>

            <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-cream-200 pt-5">
                @foreach($filters as $value => $label)
                    <a href="{{ route('exhibitions.index', array_filter(['q' => $term, 'status' => $value])) }}" class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $status === $value ? 'bg-burgundy-700 text-cream-50' : 'bg-cream-100 text-ink/70 hover:bg-cream-200' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        <div class="mt-7 flex flex-wrap items-center justify-between gap-2 text-sm text-muted">
            <p>
                Menampilkan <span class="font-semibold text-ink">{{ $exhibitions->firstItem() ?? 0 }}–{{ $exhibitions->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-ink">{{ $exhibitions->total() }}</span> agenda
                @if($status !== '') dengan status waktu <span class="font-semibold text-burgundy-700">{{ ucfirst($status) }}</span>@endif
                @if($term !== '') untuk pencarian <span class="font-semibold text-burgundy-700">&ldquo;{{ $term }}&rdquo;</span>@endif
            </p>
            <span class="inline-flex items-center gap-2 text-xs text-muted">
                <span class="h-2 w-2 rounded-full bg-gold-500"></span>
                Status waktu dihitung otomatis dari tanggal agenda
            </span>
        </div>

        <div class="mt-8 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($exhibitions as $exhibition)
                <x-exhibition-card :exhibition="$exhibition" />
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-cream-300 bg-white/60 p-12 text-center">
                    <p class="font-display text-2xl font-semibold text-ink">Agenda tidak ditemukan</p>
                    <p class="mt-2 text-sm text-muted">Belum ada agenda yang sesuai dengan pencarian atau status waktu tersebut.</p>
                    <a href="{{ route('exhibitions.index') }}" class="btn-outline btn-sm mt-5">Lihat Semua Agenda</a>
                </div>
            @endforelse
        </div>

        <div class="mt-12">{{ $exhibitions->links() }}</div>
    </div>
</section>
@endsection
