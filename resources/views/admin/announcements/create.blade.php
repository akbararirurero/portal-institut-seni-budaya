@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-burgundy-700 hover:underline">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6-6-6 6-6"/></svg>
        Kembali ke Pengumuman
    </a>
    <h1 class="mt-4 font-display text-3xl font-bold text-ink">Tambah Pengumuman</h1>
    <p class="mt-2 text-sm text-muted">Buat pengumuman baru untuk ditampilkan di portal publik.</p>
</div>

@include('admin.announcements._form', ['announcement' => $announcement])
@endsection
