@extends('layouts.admin')

@section('title', 'Profil Institusi')

@section('content')
<div class="mb-6">
    <span class="eyebrow">Khusus Administrator</span>
    <h1 class="mt-3 font-display text-3xl font-bold text-ink">Pengelolaan Profil Institusi</h1>
    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-muted">Perbarui identitas, sejarah, visi, misi, sambutan pimpinan, dan informasi kontak yang tampil di halaman profil publik.</p>
</div>

<form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-12">
    @csrf
    @method('PUT')

    <div class="space-y-6 lg:col-span-8">
        <div class="card space-y-5 rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Identitas Institusi</p>
            <div>
                <label for="institution_name" class="label">Nama Institusi <span class="text-red-600">*</span></label>
                <input id="institution_name" name="institution_name" type="text" value="{{ old('institution_name', $profile->institution_name) }}" required maxlength="180" class="input @error('institution_name') border-red-400 @enderror">
                @error('institution_name')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="description" class="label">Deskripsi Singkat</label>
                <textarea id="description" name="description" rows="3" class="textarea @error('description') border-red-400 @enderror" placeholder="Deskripsi singkat institusi untuk beranda dan footer...">{{ old('description', $profile->description) }}</textarea>
                @error('description')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="history" class="label">Sejarah Institusi</label>
                <textarea id="history" name="history" rows="8" class="textarea @error('history') border-red-400 @enderror" placeholder="Pisahkan paragraf dengan baris baru...">{{ old('history', $profile->history) }}</textarea>
                @error('history')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="card space-y-5 rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Visi, Misi &amp; Sambutan</p>
            <div>
                <label for="vision" class="label">Visi</label>
                <textarea id="vision" name="vision" rows="3" class="textarea @error('vision') border-red-400 @enderror">{{ old('vision', $profile->vision) }}</textarea>
                @error('vision')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="mission" class="label">Misi</label>
                <textarea id="mission" name="mission" rows="6" class="textarea @error('mission') border-red-400 @enderror" placeholder="Satu poin misi per baris...">{{ old('mission', $profile->mission) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">Tulis setiap poin misi pada baris baru. Sistem akan menampilkannya sebagai daftar bernomor.</p>
                @error('mission')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="welcome_message" class="label">Sambutan Pimpinan</label>
                <textarea id="welcome_message" name="welcome_message" rows="7" class="textarea @error('welcome_message') border-red-400 @enderror">{{ old('welcome_message', $profile->welcome_message) }}</textarea>
                @error('welcome_message')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="space-y-6 lg:col-span-4">
        <div class="card rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Logo Institusi</p>
            <div class="mt-4">
                <x-admin.image-input name="logo" label="Unggah Logo" :current="$profile->logo" hint="Gunakan gambar persegi. JPG, PNG, atau WEBP. Maksimal 2 MB." />
            </div>
        </div>

        <div class="card space-y-4 rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Kontak Institusi</p>
            <div>
                <label for="contact_email" class="label">Email</label>
                <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $profile->contact_email) }}" class="input @error('contact_email') border-red-400 @enderror">
                @error('contact_email')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="contact_phone" class="label">Telepon</label>
                <input id="contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone', $profile->contact_phone) }}" class="input @error('contact_phone') border-red-400 @enderror">
                @error('contact_phone')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="address" class="label">Alamat</label>
                <textarea id="address" name="address" rows="3" class="textarea @error('address') border-red-400 @enderror">{{ old('address', $profile->address) }}</textarea>
                @error('address')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="card rounded-3xl p-6 sm:p-7">
            <div class="flex flex-col gap-2.5">
                <button type="submit" class="btn-primary w-full">Simpan Profil Institusi</button>
                <a href="{{ route('profile') }}" target="_blank" rel="noopener" class="btn-outline w-full">Lihat Halaman Profil &nearr;</a>
            </div>
        </div>
    </div>
</form>
@endsection
