<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Sarana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Galeri foto sarana/laboratorium: hapus, caption, urutan, unggah baru. */
trait KelolaGaleriSarana
{
    /** Aturan validasi profil + galeri (dipakai Sarana & Laboratorium) */
    protected function aturanProfilSarana(): array
    {
        return [
            'icon' => ['required', 'string', 'max:100'],
            'nama' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'konten' => ['nullable', 'string'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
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

    /**
     * Hapus foto terpilih, perbarui caption & urutan foto lama, lalu simpan foto baru.
     * Mengembalikan jumlah foto baru yang ditambahkan.
     */
    protected function syncGallery(Request $request, Sarana $sarana): int
    {
        $deleteIds = array_map('intval', (array) $request->input('delete_images', []));
        if ($deleteIds) {
            foreach ($sarana->images()->whereIn('id', $deleteIds)->get() as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        $captions = (array) $request->input('captions', []);
        $order = array_values(array_map('intval', (array) $request->input('image_order', [])));
        foreach ($sarana->images()->get() as $image) {
            $data = [];
            if (array_key_exists($image->id, $captions)) {
                $data['caption'] = $captions[$image->id] ?: null;
            }
            $pos = array_search($image->id, $order, true);
            if ($pos !== false) {
                $data['urutan'] = $pos + 1;
            }
            if ($data) {
                $image->update($data);
            }
        }

        $files = $request->file('images', []);
        if (! $files) {
            return 0;
        }
        $newCaptions = array_values((array) $request->input('new_captions', []));
        $next = (int) $sarana->images()->max('urutan');
        foreach (array_values($files) as $i => $file) {
            $sarana->images()->create([
                'path' => $file->store('sarana/gallery', 'public'),
                'caption' => ($newCaptions[$i] ?? null) ?: null,
                'urutan' => ++$next,
            ]);
        }

        return count($files);
    }

    /** Hapus lab/sarana beserta file galerinya */
    protected function hapusSarana(Sarana $sarana): void
    {
        foreach ($sarana->images as $image) {
            Storage::disk('public')->delete($image->path);
        }
        $sarana->delete();
    }
}
