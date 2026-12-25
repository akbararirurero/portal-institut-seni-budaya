@php
    $isEdit = $exhibition->exists;
    $action = $isEdit ? route('admin.exhibitions.update', $exhibition) : route('admin.exhibitions.store');
    $startDate = old('start_date', optional($exhibition->start_date)->format('Y-m-d'));
    $endDate = old('end_date', optional($exhibition->end_date)->format('Y-m-d'));
@endphp
<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-12">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="card space-y-5 rounded-3xl p-6 sm:p-7 lg:col-span-8">
        <div>
            <label for="title" class="label">Nama Agenda / Pameran <span class="text-red-600">*</span></label>
            <input id="title" name="title" type="text" value="{{ old('title', $exhibition->title) }}" required maxlength="180" class="input @error('title') border-red-400 @enderror" placeholder="Contoh: Pameran Akbar: Wajah Nusantara">
            @error('title')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="theme" class="label">Tema Pameran <span class="text-red-600">*</span></label>
                <input id="theme" name="theme" type="text" value="{{ old('theme', $exhibition->theme) }}" required maxlength="180" class="input @error('theme') border-red-400 @enderror" placeholder="Contoh: Keberagaman budaya dalam bahasa visual">
                @error('theme')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="location" class="label">Lokasi <span class="text-red-600">*</span></label>
                <input id="location" name="location" type="text" value="{{ old('location', $exhibition->location) }}" required maxlength="180" class="input @error('location') border-red-400 @enderror" placeholder="Contoh: Galeri Utama, Gedung A">
                @error('location')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="start_date" class="label">Tanggal Mulai <span class="text-red-600">*</span></label>
                <input id="start_date" name="start_date" type="date" value="{{ $startDate }}" required class="input @error('start_date') border-red-400 @enderror">
                @error('start_date')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="end_date" class="label">Tanggal Selesai <span class="text-red-600">*</span></label>
                <input id="end_date" name="end_date" type="date" value="{{ $endDate }}" required class="input @error('end_date') border-red-400 @enderror">
                <p class="mt-1.5 text-xs text-muted">Tidak boleh lebih awal dari tanggal mulai.</p>
                @error('end_date')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="status" class="label">Status Publikasi <span class="text-red-600">*</span></label>
                <select id="status" name="status" required class="select @error('status') border-red-400 @enderror">
                    <option value="published" @selected(old('status', $exhibition->status) === 'published')>Published — tampil di agenda publik</option>
                    <option value="draft" @selected(old('status', $exhibition->status) === 'draft')>Draft — hanya tersimpan di dashboard</option>
                </select>
                @error('status')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div class="rounded-xl bg-cream-50 p-4 text-xs leading-relaxed text-muted">
                <span class="font-semibold text-ink">Status waktu otomatis:</span> Upcoming, Ongoing, atau Completed dihitung dari tanggal mulai dan selesai, terpisah dari status publikasi draft/published.
            </div>
        </div>

        <div>
            <label for="description" class="label">Deskripsi Agenda <span class="text-red-600">*</span></label>
            <textarea id="description" name="description" rows="8" required class="textarea @error('description') border-red-400 @enderror" placeholder="Jelaskan konsep, rangkaian acara, seniman yang terlibat, dan informasi kunjungan...">{{ old('description', $exhibition->description) }}</textarea>
            @error('description')<p class="form-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-6 lg:col-span-4">
        <div class="card rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Poster Pameran</p>
            <div class="mt-4">
                <x-admin.image-input name="poster" label="Unggah Poster" :current="$exhibition->poster" hint="Rasio poster 3:4 disarankan. JPG, PNG, atau WEBP. Maksimal 2 MB." />
            </div>
            @if($isEdit && $exhibition->slug)
                <div class="mt-5 rounded-xl bg-cream-50 p-3.5 text-xs text-muted">
                    <span class="font-semibold text-ink">Slug:</span> <code>{{ $exhibition->slug }}</code>
                </div>
            @endif
        </div>

        <div class="card rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Simpan Perubahan</p>
            <p class="mt-2 text-xs leading-relaxed text-muted">Agenda published langsung tampil di halaman agenda publik dengan status waktu otomatis.</p>
            <div class="mt-5 flex flex-col gap-2.5">
                <button type="submit" class="btn-primary w-full">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Agenda' }}</button>
                <a href="{{ route('admin.exhibitions.index') }}" class="btn-outline w-full">Batal &amp; Kembali</a>
            </div>
        </div>
    </div>
</form>
