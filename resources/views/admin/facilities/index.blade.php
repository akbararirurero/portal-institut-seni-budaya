@extends('layouts.admin')

@section('title', 'Fasilitas')

@section('content')
<div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <span class="eyebrow">Institusi</span>
        <h1 class="mt-3 font-display text-3xl font-bold text-ink">Kelola Fasilitas</h1>
        <p class="mt-2 text-sm text-muted">Kelola daftar fasilitas kampus beserta foto dan deskripsinya.</p>
    </div>
    <a href="{{ route('admin.facilities.create') }}" class="btn-primary shrink-0">+ Tambah Fasilitas</a>
</div>

<form action="{{ route('admin.facilities.index') }}" method="GET" class="card mt-6 flex flex-col gap-3 rounded-2xl p-4 sm:flex-row">
    <input type="search" name="q" value="{{ $term }}" placeholder="Cari nama atau deskripsi fasilitas..." class="input flex-1" aria-label="Cari fasilitas">
    <button type="submit" class="btn-primary sm:px-7">Cari</button>
    @if($term !== '')
        <a href="{{ route('admin.facilities.index') }}" class="btn-outline">Reset</a>
    @endif
</form>

<div class="card mt-6 overflow-hidden rounded-3xl">
    <div class="overflow-x-auto">
        <table class="admin-table min-w-full divide-y divide-cream-200">
            <thead class="bg-cream-50">
                <tr>
                    <th>Fasilitas</th>
                    <th>Deskripsi</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @forelse($facilities as $facility)
                    <tr class="transition hover:bg-cream-50/60">
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="h-12 w-16 shrink-0 overflow-hidden rounded-xl bg-burgundy-900">
                                    @if($facility->image)
                                        <img src="{{ \App\Support\Media::url($facility->image) }}" alt="{{ $facility->name }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0 max-w-64">
                                    <p class="truncate font-semibold text-ink">{{ $facility->name }}</p>
                                    <p class="truncate text-xs text-muted">{{ $facility->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="max-w-md text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($facility->description), 110) }}</td>
                        <td class="whitespace-nowrap text-right">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('facilities.index') }}" target="_blank" rel="noopener" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-ink/70 hover:bg-cream-100">Lihat</a>
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-burgundy-700 hover:bg-burgundy-50">Ubah</a>
                                <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-12 text-center">
                            <p class="font-display text-lg font-semibold text-ink">Belum ada fasilitas</p>
                            <a href="{{ route('admin.facilities.create') }}" class="btn-primary btn-sm mt-4">+ Tambah Fasilitas</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $facilities->links() }}</div>
@endsection
