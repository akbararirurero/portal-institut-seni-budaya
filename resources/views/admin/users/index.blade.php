@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <span class="eyebrow">Khusus Administrator</span>
        <h1 class="mt-3 font-display text-3xl font-bold text-ink">Manajemen Pengguna</h1>
        <p class="mt-2 text-sm text-muted">Kelola akun dashboard beserta role-nya. Halaman ini hanya dapat diakses oleh admin.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn-primary shrink-0">+ Tambah Pengguna</a>
</div>

<form action="{{ route('admin.users.index') }}" method="GET" class="card mt-6 grid gap-3 rounded-2xl p-4 md:grid-cols-12">
    <input type="search" name="q" value="{{ $term }}" placeholder="Cari nama atau email pengguna..." class="input md:col-span-6" aria-label="Cari pengguna">
    <select name="role" class="select md:col-span-3" aria-label="Filter role">
        <option value="">Semua Role</option>
        <option value="admin" @selected($role === 'admin')>Admin</option>
        <option value="editor" @selected($role === 'editor')>Editor</option>
    </select>
    <div class="flex gap-2 md:col-span-3">
        <button type="submit" class="btn-primary flex-1">Filter</button>
        @if($term !== '' || $role !== '')
            <a href="{{ route('admin.users.index') }}" class="btn-outline px-4">Reset</a>
        @endif
    </div>
</form>

<div class="card mt-6 overflow-hidden rounded-3xl">
    <div class="overflow-x-auto">
        <table class="admin-table min-w-full divide-y divide-cream-200">
            <thead class="bg-cream-50">
                <tr>
                    <th>Pengguna</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Terdaftar</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @forelse($users as $userItem)
                    <tr class="transition hover:bg-cream-50/60">
                        <td>
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $userItem->isAdmin() ? 'bg-burgundy-700 text-gold-300' : 'bg-cream-200 text-ink/70' }} font-display text-xs font-bold">{{ strtoupper(mb_substr($userItem->name, 0, 2)) }}</span>
                                <div>
                                    <p class="font-semibold text-ink">{{ $userItem->name }} @if($userItem->is(auth()->user()))<span class="ml-1 text-[10px] font-semibold uppercase tracking-wider text-burgundy-600">(Anda)</span>@endif</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-sm text-muted">{{ $userItem->email }}</td>
                        <td>
                            <span class="{{ $userItem->isAdmin() ? 'badge bg-burgundy-700 text-cream-50' : 'badge bg-cream-200 text-ink/75' }}">{{ $userItem->roleLabel() }}</span>
                        </td>
                        <td class="whitespace-nowrap text-xs text-muted">{{ $userItem->created_at?->translatedFormat('d M Y') }}</td>
                        <td class="whitespace-nowrap text-right">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.users.edit', $userItem) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-burgundy-700 hover:bg-burgundy-50">Ubah</a>
                                @if(! $userItem->is(auth()->user()))
                                    <form action="{{ route('admin.users.destroy', $userItem) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center">
                            <p class="font-display text-lg font-semibold text-ink">Pengguna tidak ditemukan</p>
                            <a href="{{ route('admin.users.create') }}" class="btn-primary btn-sm mt-4">+ Tambah Pengguna</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $users->links() }}</div>
@endsection
