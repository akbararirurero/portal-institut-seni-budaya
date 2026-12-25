@extends('layouts.admin')

@section('title', 'Berita')

@section('content')
<div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <span class="eyebrow">Konten Publikasi</span>
        <h1 class="mt-3 font-display text-3xl font-bold text-ink">Kelola Berita</h1>
        <p class="mt-2 text-sm text-muted">Tulis, sunting, publikasikan, atau hapus berita kampus.</p>
    </div>
    <a href="{{ route('admin.news.create') }}" class="btn-primary shrink-0">+ Tambah Berita</a>
</div>

<form action="{{ route('admin.news.index') }}" method="GET" class="card mt-6 grid gap-3 rounded-2xl p-4 md:grid-cols-12">
    <input type="search" name="q" value="{{ $term }}" placeholder="Cari judul, penulis, atau isi berita..." class="input md:col-span-6" aria-label="Cari berita">
    <select name="status" class="select md:col-span-3" aria-label="Filter status">
        <option value="">Semua Status</option>
        <option value="published" @selected($status === 'published')>Published</option>
        <option value="draft" @selected($status === 'draft')>Draft</option>
    </select>
    <div class="flex gap-2 md:col-span-3">
        <button type="submit" class="btn-primary flex-1">Filter</button>
        @if($term !== '' || $status !== '')
            <a href="{{ route('admin.news.index') }}" class="btn-outline px-4">Reset</a>
        @endif
    </div>
</form>

<div class="card mt-6 overflow-hidden rounded-3xl">
    <div class="overflow-x-auto">
        <table class="admin-table min-w-full divide-y divide-cream-200">
            <thead class="bg-cream-50">
                <tr>
                    <th>Berita</th>
                    <th>Penulis</th>
                    <th>Tanggal Publikasi</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @forelse($news as $item)
                    <tr class="transition hover:bg-cream-50/60">
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="h-12 w-16 shrink-0 overflow-hidden rounded-xl bg-cream-200">
                                    @if($item->image)
                                        <img src="{{ \App\Support\Media::url($item->image) }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0 max-w-80">
                                    <a href="{{ route('admin.news.edit', $item) }}" class="block truncate font-semibold text-ink hover:text-burgundy-700">{{ $item->title }}</a>
                                    <p class="truncate text-xs text-muted">{{ $item->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap text-sm">{{ $item->author }}</td>
                        <td class="whitespace-nowrap text-xs text-muted">{{ $item->published_at?->translatedFormat('d M Y, H:i') ?? '—' }}</td>
                        <td><span class="{{ $item->isPublished() ? 'badge-published' : 'badge-draft' }}">{{ $item->isPublished() ? 'Published' : 'Draft' }}</span></td>
                        <td class="whitespace-nowrap text-right">
                            <div class="inline-flex items-center gap-1">
                                @if($item->isPublished())
                                    <a href="{{ route('news.show', $item) }}" target="_blank" rel="noopener" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-ink/70 hover:bg-cream-100">Lihat</a>
                                @endif
                                <a href="{{ route('admin.news.edit', $item) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-burgundy-700 hover:bg-burgundy-50">Ubah</a>
                                <form action="{{ route('admin.news.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus berita ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center">
                            <p class="font-display text-lg font-semibold text-ink">Belum ada berita</p>
                            <p class="mt-1 text-sm text-muted">Tambahkan berita pertama untuk mulai mengisi halaman kabar kampus.</p>
                            <a href="{{ route('admin.news.create') }}" class="btn-primary btn-sm mt-4">+ Tambah Berita</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $news->links() }}</div>
@endsection
