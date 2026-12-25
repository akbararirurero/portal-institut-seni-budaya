@extends('layouts.admin')

@section('title', 'Pengaturan Akun')

@section('content')
<div class="mb-6">
    <span class="eyebrow">Akun Saya</span>
    <h1 class="mt-3 font-display text-3xl font-bold text-ink">Pengaturan Akun</h1>
    <p class="mt-2 text-sm text-muted">Perbarui nama, email, atau password akun dashboard Anda.</p>
</div>

<form action="{{ route('admin.account.update') }}" method="POST" class="grid gap-6 lg:grid-cols-12">
    @csrf
    @method('PUT')

    <div class="card space-y-5 rounded-3xl p-6 sm:p-7 lg:col-span-7">
        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Informasi Akun</p>
        <div>
            <label for="name" class="label">Nama Lengkap <span class="text-red-600">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="150" class="input @error('name') border-red-400 @enderror">
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="label">Email <span class="text-red-600">*</span></label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="180" class="input @error('email') border-red-400 @enderror">
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="rounded-2xl bg-cream-50 p-4 text-xs leading-relaxed text-muted">
            <span class="font-semibold text-ink">Role saat ini:</span> {{ $user->roleLabel() }}. Role hanya dapat diubah oleh administrator melalui halaman Manajemen Pengguna.
        </div>
    </div>

    <div class="space-y-6 lg:col-span-5">
        <div class="card space-y-5 rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Ganti Password <span class="font-normal normal-case tracking-normal text-muted">(opsional)</span></p>
            <div>
                <label for="current_password" class="label">Password Saat Ini</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="input @error('current_password') border-red-400 @enderror" placeholder="Wajib jika mengganti password">
                @error('current_password')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="label">Password Baru</label>
                <input id="password" name="password" type="password" autocomplete="new-password" class="input @error('password') border-red-400 @enderror" placeholder="Minimal 8 karakter">
                @error('password')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="label">Konfirmasi Password Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input" placeholder="Ulangi password baru">
            </div>
        </div>

        <div class="card rounded-3xl p-6 sm:p-7">
            <div class="flex flex-col gap-2.5">
                <button type="submit" class="btn-primary w-full">Simpan Pengaturan Akun</button>
                <a href="{{ route('admin.dashboard') }}" class="btn-outline w-full">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</form>

<div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn-outline btn-sm">Lihat Website Publik &nearr;</a>
    <div class="flex items-center gap-3 text-xs font-semibold">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-ghost btn-sm text-burgundy-700">Keluar dari Akun</button>
        </form>
    </div>
</div>
@endsection
