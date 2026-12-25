@extends('layouts.admin')

@section('title', 'Galeri Karya')

@section('content')
<div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <span class="eyebrow">Modul Galeri Karya</span>
        <h1 class="mt-3 font-display text-3xl font-bold text-ink">Kelola Karya Seni</h1>
        <p class="mt-2 text-sm text-muted">Tambah, ubah, publikasikan, atau hapus karya seni civitas akademika.</p>
    </div>
    <a href="{{ route('admin.artworks.create') }}" class="btn-primary shrink-0">+ Tambah Karya</a>
</div>

<form action="{{ route('admin.artworks.index') }}" method="GET" class="card mt-6 grid gap-3 rounded-2xl p-4 md:grid-cols-12">
    <input type="search" name="q" value="{{ $term }}" placeholder="Cari judul, pembuat, deskripsi..." class="input md:col-span-4" aria-label="Cari karya">
    <select name="category" class="select md:col-span-3" aria-label="Filter kategori">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
        @endforeach
    </select>
    <select name="status" class="select md:col-span-2" aria-label="Filter status">
        <option value="">Semua Status</option>
        <option value="published" @selected($status === 'published')>Published</option>
        <option value="draft" @selected($status === 'draft')>Draft</option>
    </select>
    <div class="flex gap-2 md:col-span-3">
        <button type="submit" class="btn-primary flex-1">Filter</button>
        @if($term !== '' || $status !== '' || $category !== '')
            <a href="{{ route('admin.artworks.index') }}" class="btn-outline px-4">Reset</a>
        @endif
    </div>
</form>

<div class="card mt-6 overflow-hidden rounded-3xl">
    <div class="overflow-x-auto">
        <table class="admin-table min-w-full divide-y divide-cream-200">
            <thead class="bg-cream-50">
                <tr>
                    <th>Karya</th>
                    <th>Pembuat</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @forelse($artworks as $artwork)
                    <tr class="transition hover:bg-cream-50/60">
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="h-14 w-12 shrink-0 overflow-hidden rounded-xl bg-cream-200">
                                    @if($artwork->image)
                                        <img src="{{ \App\Support\Media::url($artwork->image) }}" alt="{{ $artwork->title }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0 max-w-64">
                                    <a href="{{ route('admin.artworks.show', $artwork) }}" class="block truncate font-semibold text-ink hover:text-burgundy-700">{{ $artwork->title }}</a>
                                    <p class="truncate text-xs text-muted">{{ $artwork->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap text-sm">{{ $artwork->creator }}</td>
                        <td class="whitespace-nowrap"><span class="rounded-full bg-cream-100 px-2.5 py-1 text-xs font-medium text-ink/70">{{ $artwork->category }}</span></td>
                        <td class="whitespace-nowrap text-sm text-muted">{{ $artwork->year }}</td>
                        <td><span class="{{ $artwork->isPublished() ? 'badge-published' : 'badge-draft' }}">{{ $artwork->isPublished() ? 'Published' : 'Draft' }}</span></td>
                        <td class="whitespace-nowrap text-right">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.artworks.show', $artwork) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-ink/70 hover:bg-cream-100">Lihat</a>
                                <a href="{{ route('admin.artworks.edit', $artwork) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-burgundy-700 hover:bg-burgundy-50">Ubah</a>
                                <form action="{{ route('admin.artworks.destroy', $artwork) }}" method="POST" onsubmit="return confirm('Hapus karya ini? Tindakan ini tidak dapat dibatalkan.')">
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
                            <p class="font-display text-lg font-semibold text-ink">Belum ada karya</p>
                            <p class="mt-1 text-sm text-muted">Tambahkan karya seni pertama untuk mulai mengisi galeri.</p>
                            <a href="{{ route('admin.artworks.create') }}" class="btn-primary btn-sm mt-4">+ Tambah Karya</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $artworks->links() }}</div>
@endsection
