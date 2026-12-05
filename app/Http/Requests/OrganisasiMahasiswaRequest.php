<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrganisasiMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_organisasi' => ['required', 'string', 'max:200'],
            'singkatan' => ['nullable', 'string', 'max:50'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'nama_ketua' => ['nullable', 'string', 'max:150'],
            'nama_wakil' => ['nullable', 'string', 'max:150'],
            'pembina' => ['nullable', 'string', 'max:150'],
            'periode' => ['nullable', 'string', 'max:50'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:20480'],
            'foto_kegiatan' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:20480'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:100'],
            'link_pendaftaran' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer'],
            'is_active' => ['nullable'],

            // Profil teknologi
            'tagline' => ['nullable', 'string', 'max:200'],
            'tech_stack' => ['nullable', 'string', 'max:255'],
            'jumlah_anggota' => ['nullable', 'integer', 'min:0'],
            'github' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],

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
            'nama_organisasi.required' => 'Nama organisasi wajib diisi.',
            'kategori.required' => 'Kategori organisasi wajib dipilih.',
            'logo.image' => 'Logo harus berupa berkas gambar.',
            'logo.max' => 'Ukuran berkas logo maksimal 20 MB.',
            'foto_kegiatan.image' => 'Foto kegiatan harus berupa berkas gambar.',
            'foto_kegiatan.max' => 'Ukuran berkas foto kegiatan maksimal 20 MB.',
            'images.max' => 'Maksimal 20 foto galeri sekali upload.',
            'images.*.image' => 'File galeri harus berupa gambar.',
            'images.*.mimes' => 'Format foto galeri harus JPG, PNG, atau WebP.',
            'images.*.max' => 'Ukuran setiap foto galeri maksimal 5 MB.',
        ];
    }
}
