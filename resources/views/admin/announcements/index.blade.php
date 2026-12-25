@extends('layouts.admin')

@section('title', 'Pengumuman')

@section('content')
<div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <span class="eyebrow">Konten Publikasi</span>
        <h1 class="mt-3 font-display text-3xl font-bold text-ink">Kelola Pengumuman</h1>
        <p class="mt-2 text-sm text-muted">Kelola pengumuman resmi untuk mahasiswa, dosen, dan masyarakat.</p>
    </div>
    <a href="{{ route('admin.announcements.create') }}" class="btn-primary shrink-0">+ Tambah Pengumuman</a>
</div>

<form action="{{ route('admin.announcements.index') }}" method="GET" class="card mt-6 grid gap-3 rounded-2xl p-4 md:grid-cols-12">
    <input type="search" name="q" value="{{ $term }}" placeholder="Cari judul atau isi pengumuman..." class="input md:col-span-6" aria-label="Cari pengumuman">
    <select name="status" class="select md:col-span-3" aria-label="Filter status">
        <option value="">Semua Status</option>
        <option value="published" @selected($status === 'published')>Published</option>
        <option value="draft" @selected($status === 'draft')>Draft</option>
    </select>
    <div class="flex gap-2 md:col-span-3">
        <button type="submit" class="btn-primary flex-1">Filter</button>
        @if($term !== '' || $status !== '')
            <a href="{{ route('admin.announcements.index') }}" class="btn-outline px-4">Reset</a>
        @endif
    </div>
</form>

<div class="card mt-6 overflow-hidden rounded-3xl">
    <div class="overflow-x-auto">
        <table class="admin-table min-w-full divide-y divide-cream-200">
            <thead class="bg-cream-50">
                <tr>
                    <th>Pengumuman</th>
                    <th>Tanggal Publikasi</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @forelse($announcements as $item)
                    <tr class="transition hover:bg-cream-50/60">
                        <td>
                            <div class="max-w-xl">
                                <a href="{{ route('admin.announcements.edit', $item) }}" class="block truncate font-semibold text-ink hover:text-burgundy-700">{{ $item->title }}</a>
                                <p class="mt-0.5 truncate text-xs text-muted">{{ $item->slug }}</p>
                            </div>
                        </td>
                        <td class="whitespace-nowrap text-xs text-muted">{{ $item->published_at?->translatedFormat('d M Y, H:i') ?? '—' }}</td>
                        <td><span class="{{ $item->isPublished() ? 'badge-published' : 'badge-draft' }}">{{ $item->isPublished() ? 'Published' : 'Draft' }}</span></td>
                        <td class="whitespace-nowrap text-right">
                            <div class="inline-flex items-center gap-1">
                                @if($item->isPublished())
                                    <a href="{{ route('announcements.show', $item) }}" target="_blank" rel="noopener" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-ink/70 hover:bg-cream-100">Lihat</a>
                                @endif
                                <a href="{{ route('admin.announcements.edit', $item) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-burgundy-700 hover:bg-burgundy-50">Ubah</a>
                                <form action="{{ route('admin.announcements.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center">
                            <p class="font-display text-lg font-semibold text-ink">Belum ada pengumuman</p>
                            <p class="mt-1 text-sm text-muted">Tambahkan pengumuman pertama untuk ditampilkan di portal.</p>
                            <a href="{{ route('admin.announcements.create') }}" class="btn-primary btn-sm mt-4">+ Tambah Pengumuman</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $announcements->links() }}</div>
@endsection
