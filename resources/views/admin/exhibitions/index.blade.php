@extends('layouts.admin')

@section('title', 'Agenda Pameran')

@section('content')
<div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <span class="eyebrow">Modul Agenda Pameran</span>
        <h1 class="mt-3 font-display text-3xl font-bold text-ink">Kelola Agenda Pameran</h1>
        <p class="mt-2 text-sm text-muted">Atur jadwal, tema, lokasi, poster, dan status publikasi agenda pameran.</p>
    </div>
    <a href="{{ route('admin.exhibitions.create') }}" class="btn-primary shrink-0">+ Tambah Agenda</a>
</div>

<form action="{{ route('admin.exhibitions.index') }}" method="GET" class="card mt-6 grid gap-3 rounded-2xl p-4 md:grid-cols-12">
    <input type="search" name="q" value="{{ $term }}" placeholder="Cari nama agenda, tema, lokasi..." class="input md:col-span-6" aria-label="Cari agenda">
    <select name="status" class="select md:col-span-3" aria-label="Filter status publikasi">
        <option value="">Semua Status Publikasi</option>
        <option value="published" @selected($status === 'published')>Published</option>
        <option value="draft" @selected($status === 'draft')>Draft</option>
    </select>
    <div class="flex gap-2 md:col-span-3">
        <button type="submit" class="btn-primary flex-1">Filter</button>
        @if($term !== '' || $status !== '')
            <a href="{{ route('admin.exhibitions.index') }}" class="btn-outline px-4">Reset</a>
        @endif
    </div>
</form>

<div class="card mt-6 overflow-hidden rounded-3xl">
    <div class="overflow-x-auto">
        <table class="admin-table min-w-full divide-y divide-cream-200">
            <thead class="bg-cream-50">
                <tr>
                    <th>Agenda</th>
                    <th>Tema</th>
                    <th>Tanggal</th>
                    <th>Status Waktu</th>
                    <th>Publikasi</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @forelse($exhibitions as $exhibition)
                    <tr class="transition hover:bg-cream-50/60">
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="h-16 w-12 shrink-0 overflow-hidden rounded-xl bg-burgundy-900">
                                    @if($exhibition->poster)
                                        <img src="{{ \App\Support\Media::url($exhibition->poster) }}" alt="{{ $exhibition->title }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0 max-w-64">
                                    <a href="{{ route('admin.exhibitions.show', $exhibition) }}" class="block truncate font-semibold text-ink hover:text-burgundy-700">{{ $exhibition->title }}</a>
                                    <p class="truncate text-xs text-muted">{{ $exhibition->location }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="max-w-48 text-sm text-muted">{{ \Illuminate\Support\Str::limit($exhibition->theme, 42) }}</td>
                        <td class="whitespace-nowrap text-xs text-muted">
                            {{ $exhibition->start_date->translatedFormat('d M Y') }}<br>
                            <span class="text-ink/60">s.d. {{ $exhibition->end_date->translatedFormat('d M Y') }}</span>
                        </td>
                        <td>
                            <span class="{{ match($exhibition->timeStatusKey()) { 'upcoming' => 'badge-upcoming', 'ongoing' => 'badge-ongoing', default => 'badge-completed' } }}">{{ $exhibition->timeStatus() }}</span>
                        </td>
                        <td><span class="{{ $exhibition->isPublished() ? 'badge-published' : 'badge-draft' }}">{{ $exhibition->isPublished() ? 'Published' : 'Draft' }}</span></td>
                        <td class="whitespace-nowrap text-right">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.exhibitions.show', $exhibition) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-ink/70 hover:bg-cream-100">Lihat</a>
                                <a href="{{ route('admin.exhibitions.edit', $exhibition) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-burgundy-700 hover:bg-burgundy-50">Ubah</a>
                                <form action="{{ route('admin.exhibitions.destroy', $exhibition) }}" method="POST" onsubmit="return confirm('Hapus agenda pameran ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <p class="font-display text-lg font-semibold text-ink">Belum ada agenda</p>
                            <p class="mt-1 text-sm text-muted">Tambahkan agenda pameran pertama untuk mulai mengisi kalender seni.</p>
                            <a href="{{ route('admin.exhibitions.create') }}" class="btn-primary btn-sm mt-4">+ Tambah Agenda</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $exhibitions->links() }}</div>
@endsection
