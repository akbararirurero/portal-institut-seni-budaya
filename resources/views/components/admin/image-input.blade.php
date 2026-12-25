@props(['name', 'label', 'current' => null, 'hint' => 'JPG, PNG, atau WEBP. Maksimal 2 MB.'])
@php
    $currentUrl = $current ? \App\Support\Media::url($current) : null;
@endphp
<div x-data="{ preview: @js($currentUrl) }">
    <label class="label" for="{{ $name }}">{{ $label }}</label>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
        <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-cream-200 bg-cream-100">
            <template x-if="preview">
                <img :src="preview" alt="Pratinjau gambar" class="h-full w-full object-cover">
            </template>
            <div x-show="!preview" class="flex flex-col items-center gap-1 text-muted">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2" stroke-width="1.6"/><circle cx="8.5" cy="9.5" r="1.5" stroke-width="1.6"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="m4 17 5-5 4 4 2.5-2.5L20 17"/></svg>
                <span class="text-[10px] font-semibold uppercase tracking-wider">Belum ada</span>
            </div>
        </div>
        <div class="min-w-0 flex-1">
            <input id="{{ $name }}" name="{{ $name }}" type="file" accept="image/jpeg,image/png,image/webp"
                   @change="if ($event.target.files[0]) { preview = URL.createObjectURL($event.target.files[0]) }"
                   class="block w-full cursor-pointer rounded-xl border border-cream-300 bg-white text-sm text-muted file:mr-4 file:cursor-pointer file:rounded-l-xl file:border-0 file:bg-burgundy-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-burgundy-700 hover:file:bg-burgundy-100">
            <p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
            @error($name)<p class="form-error">{{ $message }}</p>@enderror
        </div>
    </div>
</div>
