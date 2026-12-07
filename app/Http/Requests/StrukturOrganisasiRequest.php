<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StrukturOrganisasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Normalnya gambar dikirim sebagai base64 (struktur_b64) agar tidak diblokir firewall hosting;
            // unggahan file biasa tetap didukung sebagai cadangan.
            'struktur_b64' => ['nullable', 'string'],
            'url_struktur' => ['nullable', 'required_without:struktur_b64', 'image', 'mimes:png,jpg,jpeg,webp', 'max:20480'],
        ];
    }

    public function messages(): array
    {
        return [
            'url_struktur.required_without' => 'File gambar struktur organisasi wajib diunggah.',
            'url_struktur.image' => 'File harus berupa gambar.',
            'url_struktur.mimes' => 'Gambar struktur organisasi harus berformat PNG, JPG, atau WebP.',
            'url_struktur.max' => 'Ukuran gambar maksimal 20 MB.',
        ];
    }
}
