@extends('layouts.admin')

@section('title', 'Detail Agenda Pameran')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <a href="{{ route('admin.exhibitions.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-burgundy-700 hover:underline">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6-6-6 6-6"/></svg>
        Kembali ke Agenda Pameran
    </a>
    <div class="flex flex-wrap gap-2">
        @if($exhibition->isPublished())
            <a href="{{ route('exhibitions.show', $exhibition) }}" target="_blank" rel="noopener" class="btn-outline btn-sm">Lihat di Website &nearr;</a>
        @endif
        <a href="{{ route('admin.exhibitions.edit', $exhibition) }}" class="btn-primary btn-sm">Ubah Agenda</a>
        <form action="{{ route('admin.exhibitions.destroy', $exhibition) }}" method="POST" onsubmit="return confirm('Hapus agenda pameran ini? Tindakan ini tidak dapat dibatalkan.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger btn-sm">Hapus</button>
        </form>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-5">
        <div class="card overflow-hidden rounded-3xl p-3">
            <div class="overflow-hidden rounded-2xl bg-burgundy-950">
                @if($exhibition->poster)
                    <img src="{{ \App\Support\Media::url($exhibition->poster) }}" alt="Poster {{ $exhibition->title }}" class="aspect-[3/4] w-full object-cover">
                @else
                    <div class="flex aspect-[3/4] items-center justify-center bg-gradient-to-br from-burgundy-700 to-burgundy-950 font-display text-7xl text-gold-300">{{ mb_substr($exhibition->title, 0, 1) }}</div>
                @endif
            </div>
        </div>
    </div>

    <div class="lg:col-span-7">
        <div class="card rounded-3xl p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="{{ match($exhibition->timeStatusKey()) { 'upcoming' => 'badge-upcoming', 'ongoing' => 'badge-ongoing', default => 'badge-completed' } }}">{{ $exhibition->timeStatus() }}</span>
                <span class="{{ $exhibition->isPublished() ? 'badge-published' : 'badge-draft' }}">{{ $exhibition->isPublished() ? 'Published' : 'Draft' }}</span>
            </div>
            <h1 class="mt-4 font-display text-3xl leading-tight font-bold text-ink">{{ $exhibition->title }}</h1>
            <p class="mt-2 font-display text-lg text-burgundy-700 italic">{{ $exhibition->theme }}</p>

            <div class="rich-text prose-paragraphs mt-6">
                @foreach(preg_split('/\r\n|\r|\n+/', (string) $exhibition->description) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ trim($paragraph) }}</p>
                    @endif
                @endforeach
            </div>

            <dl class="mt-8 grid gap-4 border-t border-cream-200 pt-6 text-sm sm:grid-cols-2">
                <div><dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">Tanggal Mulai</dt><dd class="mt-1 font-medium text-ink">{{ $exhibition->start_date->translatedFormat('l, d F Y') }}</dd></div>
                <div><dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">Tanggal Selesai</dt><dd class="mt-1 font-medium text-ink">{{ $exhibition->end_date->translatedFormat('l, d F Y') }}</dd></div>
                <div><dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">Lokasi</dt><dd class="mt-1 font-medium text-ink">{{ $exhibition->location }}</dd></div>
                <div><dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">Slug</dt><dd class="mt-1 break-all font-medium text-ink">{{ $exhibition->slug }}</dd></div>
                <div><dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">Dibuat</dt><dd class="mt-1 font-medium text-ink">{{ $exhibition->created_at?->translatedFormat('d F Y, H:i') }}</dd></div>
                <div><dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">Diperbarui</dt><dd class="mt-1 font-medium text-ink">{{ $exhibition->updated_at?->translatedFormat('d F Y, H:i') }}</dd></div>
            </dl>
        </div>
    </div>
</div>
@endsection
