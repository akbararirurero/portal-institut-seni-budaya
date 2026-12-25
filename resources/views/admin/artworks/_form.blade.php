@php
    $isEdit = $artwork->exists;
    $action = $isEdit ? route('admin.artworks.update', $artwork) : route('admin.artworks.store');
@endphp
<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-12">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="card space-y-5 rounded-3xl p-6 sm:p-7 lg:col-span-8">
        <div>
            <label for="title" class="label">Judul Karya <span class="text-red-600">*</span></label>
            <input id="title" name="title" type="text" value="{{ old('title', $artwork->title) }}" required maxlength="180" class="input @error('title') border-red-400 @enderror" placeholder="Contoh: Rindu yang Tersisa di Kanvas">
            @error('title')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="creator" class="label">Pembuat / Seniman <span class="text-red-600">*</span></label>
                <input id="creator" name="creator" type="text" value="{{ old('creator', $artwork->creator) }}" required maxlength="150" class="input @error('creator') border-red-400 @enderror" placeholder="Nama mahasiswa / dosen">
                @error('creator')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="year" class="label">Tahun Pembuatan <span class="text-red-600">*</span></label>
                <input id="year" name="year" type="number" value="{{ old('year', $artwork->year) }}" required min="1900" max="{{ now()->year + 1 }}" class="input @error('year') border-red-400 @enderror">
                @error('year')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="category" class="label">Kategori <span class="text-red-600">*</span></label>
                <select id="category" name="category" required class="select @error('category') border-red-400 @enderror">
                    <option value="" disabled @selected(! old('category', $artwork->category))>Pilih kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $artwork->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="status" class="label">Status Publikasi <span class="text-red-600">*</span></label>
                <select id="status" name="status" required class="select @error('status') border-red-400 @enderror">
                    <option value="published" @selected(old('status', $artwork->status) === 'published')>Published — tampil di galeri publik</option>
                    <option value="draft" @selected(old('status', $artwork->status) === 'draft')>Draft — hanya tersimpan di dashboard</option>
                </select>
                @error('status')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="description" class="label">Deskripsi Karya <span class="text-red-600">*</span></label>
            <textarea id="description" name="description" rows="7" required class="textarea @error('description') border-red-400 @enderror" placeholder="Ceritakan konsep, medium, ukuran, dan gagasan di balik karya...">{{ old('description', $artwork->description) }}</textarea>
            @error('description')<p class="form-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-6 lg:col-span-4">
        <div class="card rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Gambar Karya</p>
            <div class="mt-4">
                <x-admin.image-input name="image" label="Unggah Gambar" :current="$artwork->image" hint="Rasio potret 4:5 disarankan. JPG, PNG, atau WEBP. Maksimal 2 MB." />
            </div>
            @if($isEdit && $artwork->slug)
                <div class="mt-5 rounded-xl bg-cream-50 p-3.5 text-xs text-muted">
                    <span class="font-semibold text-ink">Slug:</span> <code>{{ $artwork->slug }}</code>
                </div>
            @endif
        </div>

        <div class="card rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Simpan Perubahan</p>
            <p class="mt-2 text-xs leading-relaxed text-muted">Karya berstatus published langsung tampil di halaman galeri publik.</p>
            <div class="mt-5 flex flex-col gap-2.5">
                <button type="submit" class="btn-primary w-full">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Karya' }}</button>
                <a href="{{ route('admin.artworks.index') }}" class="btn-outline w-full">Batal &amp; Kembali</a>
            </div>
        </div>
    </div>
</form>
