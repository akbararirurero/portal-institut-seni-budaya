@php
    $isEdit = $announcement->exists;
    $action = $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store');
@endphp
<form action="{{ $action }}" method="POST" class="grid gap-6 lg:grid-cols-12">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="card space-y-5 rounded-3xl p-6 sm:p-7 lg:col-span-8">
        <div>
            <label for="title" class="label">Judul Pengumuman <span class="text-red-600">*</span></label>
            <input id="title" name="title" type="text" value="{{ old('title', $announcement->title) }}" required maxlength="200" class="input @error('title') border-red-400 @enderror" placeholder="Contoh: Pendaftaran Ujian Tengah Semester Dibuka">
            @error('title')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="content" class="label">Isi Pengumuman <span class="text-red-600">*</span></label>
            <textarea id="content" name="content" rows="12" required class="textarea @error('content') border-red-400 @enderror" placeholder="Tulis isi pengumuman secara jelas... Pisahkan paragraf dengan baris baru.">{{ old('content', $announcement->content) }}</textarea>
            @error('content')<p class="form-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-6 lg:col-span-4">
        <div class="card space-y-5 rounded-3xl p-6 sm:p-7">
            <div>
                <label for="status" class="label">Status Publikasi <span class="text-red-600">*</span></label>
                <select id="status" name="status" required class="select @error('status') border-red-400 @enderror">
                    <option value="published" @selected(old('status', $announcement->status) === 'published')>Published — tampil di halaman publik</option>
                    <option value="draft" @selected(old('status', $announcement->status) === 'draft')>Draft — hanya tersimpan di dashboard</option>
                </select>
                @error('status')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="published_at" class="label">Tanggal Publikasi <span class="font-normal text-muted">(opsional)</span></label>
                <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', optional($announcement->published_at)->format('Y-m-d\TH:i')) }}" class="input @error('published_at') border-red-400 @enderror">
                <p class="mt-1.5 text-xs text-muted">Kosongkan agar sistem mengisi waktu sekarang saat published.</p>
                @error('published_at')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            @if($isEdit && $announcement->slug)
                <div class="rounded-xl bg-cream-50 p-3.5 text-xs text-muted">
                    <span class="font-semibold text-ink">Slug:</span> <code>{{ $announcement->slug }}</code>
                </div>
            @endif
        </div>

        <div class="card rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Simpan Perubahan</p>
            <div class="mt-5 flex flex-col gap-2.5">
                <button type="submit" class="btn-primary w-full">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</button>
                <a href="{{ route('admin.announcements.index') }}" class="btn-outline w-full">Batal &amp; Kembali</a>
            </div>
        </div>
    </div>
</form>
