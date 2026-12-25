@php
    $isEdit = $studyProgram->exists;
    $action = $isEdit ? route('admin.study-programs.update', $studyProgram) : route('admin.study-programs.store');
@endphp
<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-12">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="card space-y-5 rounded-3xl p-6 sm:p-7 lg:col-span-8">
        <div>
            <label for="name" class="label">Nama Program Studi <span class="text-red-600">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $studyProgram->name) }}" required maxlength="180" class="input @error('name') border-red-400 @enderror" placeholder="Contoh: Seni Rupa">
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="description" class="label">Deskripsi Program Studi <span class="text-red-600">*</span></label>
            <textarea id="description" name="description" rows="12" required class="textarea @error('description') border-red-400 @enderror" placeholder="Jelaskan profil, kurikulum, dan keunggulan program studi...">{{ old('description', $studyProgram->description) }}</textarea>
            @error('description')<p class="form-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-6 lg:col-span-4">
        <div class="card rounded-3xl p-6 sm:p-7">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-burgundy-600">Gambar Program Studi</p>
            <div class="mt-4">
                <x-admin.image-input name="image" label="Unggah Gambar" :current="$studyProgram->image" hint="Rasio 16:10 disarankan. JPG, PNG, atau WEBP. Maksimal 2 MB." />
            </div>
            @if($isEdit && $studyProgram->slug)
                <div class="mt-5 rounded-xl bg-cream-50 p-3.5 text-xs text-muted">
                    <span class="font-semibold text-ink">Slug:</span> <code>{{ $studyProgram->slug }}</code>
                </div>
            @endif
        </div>
        <div class="card rounded-3xl p-6 sm:p-7">
            <div class="flex flex-col gap-2.5">
                <button type="submit" class="btn-primary w-full">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</button>
                <a href="{{ route('admin.study-programs.index') }}" class="btn-outline w-full">Batal &amp; Kembali</a>
            </div>
        </div>
    </div>
</form>
