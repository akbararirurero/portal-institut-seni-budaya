<?php

namespace App\Http\Requests\Admin;

use App\Models\Artwork;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArtworkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'creator' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', Rule::in(Artwork::CATEGORIES)],
            'year' => ['required', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(Artwork::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul karya wajib diisi.',
            'creator.required' => 'Nama pembuat karya wajib diisi.',
            'category.required' => 'Kategori karya wajib dipilih.',
            'category.in' => 'Kategori karya tidak valid.',
            'year.required' => 'Tahun karya wajib diisi.',
            'year.integer' => 'Tahun karya harus berupa angka.',
            'year.min' => 'Tahun karya tidak valid.',
            'year.max' => 'Tahun karya tidak boleh melebihi tahun depan.',
            'description.required' => 'Deskripsi karya wajib diisi.',
            'description.min' => 'Deskripsi karya minimal :min karakter.',
            'image.image' => 'File gambar tidak valid.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'status.in' => 'Status hanya boleh draft atau published.',
        ];
    }
}
