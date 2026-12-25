@php
    $isEdit = $news->exists;
    $action = $isEdit ? route('admin.news.update', $news) : route('admin.news.store');
@endphp
<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-12">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="card space-y-5 rounded-3xl p-6 sm:p-7 lg:col-span-8">
        <div>
            <label for="title" class="label">Judul Berita <span class="text-red-600">*</span></label>
            <input id="title" name="title" type="text" value="{{ old('title', $news->title) }}" required maxlength="200" class="input @error('title') border-red-400 @enderror" placeholder="Tulis judul berita yang menarik">
            @error('title')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="author" class="label">Penulis <span class="text-red-600">*</span></label>
                <input id="author" name="author" type="text" value="{{ old('author', $news->author) }}" required maxlength="120" class="input @error('author') border-red-400 @enderror" placeholder="Nama penulis">
                @error('author')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="status" class="label">Status Publikasi <span class="text-red-600">*</span></label>
                <select id="status" name="status" required class="select @error('status') border-red-400 @enderror">
                    <option value="published" @selected(old('status', $news->status) === 'published')>Published</option>
                    <option value="draft" @selected(old('status', $news->status) === 'draft')>Draft</option>
                </select>
                @error('status')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="published_at" class="label">Tanggal Publikasi <span class="font-normal text-muted">(opsional)</span></label>
            <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', optional($news->published_at)->format('Y-m-d\TH:i')) }}" class="input @error('published_at') border-red-400 @enderror">
            <p class="mt-1.5 text-xs text-muted">Jika dikosongkan saat status published, sistem otomatis mengisi waktu sekarang.</p>
            @error('published_at')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="content" class="label">Isi Berita <span class="text-red-600">*</span></label>
            <textarea id="content" name="content" rows="14" required class="textarea @error('content') border-red-400 @enderror" placeholder="Tulis isi berita... Pisahkan paragraf dengan baris baru.">{{ old('content', $news->content) }}</textarea>
            @error('content')<p class="form-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-6 lg:col-span-4">
        <div class="card rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Gambar Berita</p>
            <div class="mt-4">
                <x-admin.image-input name="image" label="Unggah Gambar" :current="$news->image" hint="Rasio 16:10 disarankan. JPG, PNG, atau WEBP. Maksimal 2 MB." />
            </div>
            @if($isEdit && $news->slug)
                <div class="mt-5 rounded-xl bg-cream-50 p-3.5 text-xs text-muted">
                    <span class="font-semibold text-ink">Slug:</span> <code>{{ $news->slug }}</code>
                </div>
            @endif
        </div>

        <div class="card rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Simpan Perubahan</p>
            <div class="mt-5 flex flex-col gap-2.5">
                <button type="submit" class="btn-primary w-full">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}</button>
                <a href="{{ route('admin.news.index') }}" class="btn-outline w-full">Batal &amp; Kembali</a>
            </div>
        </div>
    </div>
</form>
