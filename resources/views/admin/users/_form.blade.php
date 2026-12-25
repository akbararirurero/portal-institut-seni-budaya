@php
    $isEdit = $user->exists;
    $action = $isEdit ? route('admin.users.update', $user) : route('admin.users.store');
@endphp
<form action="{{ $action }}" method="POST" class="grid gap-6 lg:grid-cols-12">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="card space-y-5 rounded-3xl p-6 sm:p-7 lg:col-span-8">
        <div>
            <label for="name" class="label">Nama Lengkap <span class="text-red-600">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="150" class="input @error('name') border-red-400 @enderror" placeholder="Nama pengguna">
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="email" class="label">Email <span class="text-red-600">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="180" class="input @error('email') border-red-400 @enderror" placeholder="nama@institutsenibudaya.ac.id">
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="role" class="label">Role <span class="text-red-600">*</span></label>
                <select id="role" name="role" required class="select @error('role') border-red-400 @enderror">
                    <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor — konten publikasi</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin — akses penuh</option>
                </select>
                @error('role')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="rounded-2xl border border-cream-200 bg-cream-50 p-5">
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-burgundy-600">Keamanan Password</p>
            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="label">Password {{ $isEdit ? '(opsional)' : '' }} @if(! $isEdit)<span class="text-red-600">*</span>@endif</label>
                    <input id="password" name="password" type="password" {{ $isEdit ? '' : 'required' }} autocomplete="new-password" class="input @error('password') border-red-400 @enderror" placeholder="{{ $isEdit ? 'Kosongkan jika tidak diganti' : 'Minimal 8 karakter' }}">
                    @error('password')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="label">Konfirmasi Password {{ $isEdit ? '' : '*' }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" {{ $isEdit ? '' : 'required' }} autocomplete="new-password" class="input" placeholder="Ulangi password">
                </div>
            </div>
            <p class="mt-3 text-xs text-muted">Password disimpan dalam bentuk hash. Minimal 8 karakter.</p>
        </div>
    </div>

    <div class="space-y-6 lg:col-span-4">
        <div class="card rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Hak Akses Role</p>
            <ul class="mt-4 space-y-3 text-xs leading-relaxed text-muted">
                <li><span class="font-semibold text-ink">Admin:</span> akses penuh seluruh modul, profil institusi, program studi, fasilitas, dan manajemen pengguna.</li>
                <li><span class="font-semibold text-ink">Editor:</span> mengelola berita, pengumuman, galeri karya, dan agenda pameran. Akses ke manajemen pengguna ditolak dengan HTTP 403.</li>
            </ul>
        </div>
        <div class="card rounded-3xl p-6 sm:p-7">
            <div class="flex flex-col gap-2.5">
                <button type="submit" class="btn-primary w-full">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</button>
                <a href="{{ route('admin.users.index') }}" class="btn-outline w-full">Batal &amp; Kembali</a>
            </div>
        </div>
    </div>
</form>
