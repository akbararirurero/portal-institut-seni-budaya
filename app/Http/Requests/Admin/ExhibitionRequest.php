<?php

namespace App\Http\Requests\Admin;

use App\Models\Exhibition;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExhibitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'theme' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'min:10', 'max:8000'],
            'location' => ['required', 'string', 'max:180'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(Exhibition::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Nama agenda wajib diisi.',
            'theme.required' => 'Tema pameran wajib diisi.',
            'description.required' => 'Deskripsi agenda wajib diisi.',
            'location.required' => 'Lokasi pameran wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Tanggal mulai tidak valid.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.date' => 'Tanggal selesai tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'poster.image' => 'File poster tidak valid.',
            'poster.mimes' => 'Poster harus berformat JPG, JPEG, PNG, atau WEBP.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
            'status.in' => 'Status hanya boleh draft atau published.',
        ];
    }
}
