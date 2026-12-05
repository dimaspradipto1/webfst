<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaranaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'icon' => ['required', 'string', 'max:100'],
            'nama' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'konten' => ['nullable', 'string'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],

            // Galeri (multi upload)
            'images' => ['nullable', 'array', 'max:20'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'new_captions' => ['nullable', 'array'],
            'new_captions.*' => ['nullable', 'string', 'max:200'],
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string', 'max:200'],
            'image_order' => ['nullable', 'array'],
            'image_order.*' => ['integer'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'icon.required' => 'Icon Bootstrap wajib diisi.',
            'nama.required' => 'Nama sarana wajib diisi.',
            'images.max' => 'Maksimal 20 foto sekali upload.',
            'images.*.image' => 'File galeri harus berupa gambar.',
            'images.*.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'images.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
        ];
    }
}
