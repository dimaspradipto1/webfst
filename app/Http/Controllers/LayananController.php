<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function index(): View
    {
        $prodis = Layanan::orderBy('urutan')->get();

        if ($prodis->isEmpty()) {
            $defaults = Layanan::defaultProdis();

            foreach ($defaults as $d) {
                Layanan::create($d);
            }

            $prodis = Layanan::orderBy('urutan')->get();
        }

        return view('pages.layanan.index', compact('prodis'));
    }

    public function updateAll(Request $request): RedirectResponse
    {
        $request->validate([
            'prodis' => ['required', 'array', 'min:1'],
            'prodis.*.judul' => ['required', 'string', 'max:255'],
            'prodis.*.icon' => ['nullable', 'string', 'max:100'],
            'prodis.*.link' => ['nullable', 'string', 'max:500'],
        ], [
            'prodis.*.judul.required' => 'Nama Program Studi tidak boleh kosong.',
        ]);

        $submittedIds = [];
        $prodisInput = $request->input('prodis', []);

        foreach ($prodisInput as $index => $data) {
            $id = ! empty($data['id']) ? $data['id'] : null;
            $linkValue = ! empty(trim($data['link'] ?? '')) ? trim($data['link']) : null;
            if ($linkValue && ! str_starts_with($linkValue, 'http://') && ! str_starts_with($linkValue, 'https://') && ! str_starts_with($linkValue, '/') && ! str_starts_with($linkValue, '#')) {
                $linkValue = 'https://'.$linkValue;
            }

            $payload = [
                'icon' => $data['icon'] ?? 'bi-mortarboard-fill',
                'judul' => $data['judul'],
                'dasar_hukum' => $data['dasar_hukum'] ?? null,
                'link' => $linkValue,
                'deskripsi' => ! empty($data['deskripsi']) ? $data['deskripsi'] : $data['judul'],
                'rincian' => ! empty($data['rincian']) ? $data['rincian'] : null,
                'urutan' => $index + 1,
                'aktif' => isset($data['aktif']) && $data['aktif'] == '1',
            ];

            if ($id && ($existing = Layanan::find($id))) {
                $existing->update($payload);
                $submittedIds[] = $existing->id;
            } else {
                $new = Layanan::create($payload);
                $submittedIds[] = $new->id;
            }
        }

        if (! empty($submittedIds)) {
            Layanan::whereNotIn('id', $submittedIds)->delete();
        }

        alert()->success('Berhasil!', 'Pengaturan Link Menu Program Studi berhasil disimpan.');

        return redirect()->route('layanan.index');
    }

    public function editDetail(Layanan $layanan): View
    {
        $layananKami = ! empty($layanan->layanan_kami) ? $layanan->layanan_kami : Layanan::defaultLayananKami();
        $keunggulanStrip = ! empty($layanan->keunggulan_strip) ? $layanan->keunggulan_strip : Layanan::defaultKeunggulanStrip();
        $fasilitasItems = ! empty($layanan->fasilitas_items) ? $layanan->fasilitas_items : Layanan::defaultFasilitasItems();
        $pengumumanItems = ! empty($layanan->pengumuman_items) ? $layanan->pengumuman_items : [];
        $epedomanItems = ! empty($layanan->epedoman_items) ? $layanan->epedoman_items : Layanan::defaultEpedomanItems($layanan->judul);
        $theme = \App\Models\ThemeSetting::current();
        $heroEffects = \App\Models\ThemeSetting::heroSliderEffects();
        $prodiCourses = $layanan->kurikulums()->where('is_active', true)->orderBy('semester')->orderBy('urutan')->get();
        $jumlahKurikulum = $prodiCourses->count();

        return view('pages.layanan.edit-detail', compact(
            'layanan',
            'layananKami',
            'keunggulanStrip',
            'fasilitasItems',
            'pengumumanItems',
            'epedomanItems',
            'prodiCourses',
            'jumlahKurikulum',
            'theme',
            'heroEffects'
        ));
    }

    public function updateDetail(Request $request, Layanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'dasar_hukum' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'gambar_banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'foto_kaprodi' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'nama_kaprodi' => ['nullable', 'string', 'max:255'],
            'jabatan_kaprodi' => ['nullable', 'string', 'max:255'],
            'sambutan_kaprodi' => ['nullable', 'string'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'tujuan' => ['nullable', 'string'],
            'profil_lulusan' => ['nullable', 'string'],
            'akreditasi_status' => ['nullable', 'string', 'max:255'],
            'akreditasi_sk' => ['nullable', 'string', 'max:255'],
            'akreditasi_link' => ['nullable', 'string', 'max:500'],
            'jenjang' => ['nullable', 'string', 'max:100'],
            'gelar' => ['nullable', 'string', 'max:100'],
            'masa_studi' => ['nullable', 'string', 'max:100'],
            'konsentrasi' => ['nullable', 'string'],
            'peluang_karir' => ['nullable', 'string'],
            'info_kontak_deskripsi' => ['nullable', 'string'],
            'kontak_email' => ['nullable', 'string', 'max:150'],
            'kontak_telepon' => ['nullable', 'string', 'max:100'],
            'link_pendaftaran' => ['nullable', 'string', 'max:500'],
            'cta_judul' => ['nullable', 'string', 'max:255'],
            'cta_deskripsi' => ['nullable', 'string'],
            'cta_button_text' => ['nullable', 'string', 'max:100'],
            'cta_button_url' => ['nullable', 'string', 'max:500'],
            'fasilitas_judul' => ['nullable', 'string', 'max:255'],
            'fasilitas_deskripsi' => ['nullable', 'string'],
            'layanan_kami' => ['nullable', 'array'],
            'layanan_kami_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'keunggulan_strip' => ['nullable', 'array'],
            'fasilitas_items' => ['nullable', 'array'],
            'fasilitas_fotos.*' => ['nullable', 'array'],
            'fasilitas_fotos.*.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'pengumuman_items' => ['nullable', 'array'],
            'epedoman_items' => ['nullable', 'array'],
            'epedoman_files.*' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
            'esurat_judul' => ['nullable', 'string', 'max:255'],
            'esurat_deskripsi' => ['nullable', 'string'],
            'esurat_button_text' => ['nullable', 'string', 'max:100'],
            'esurat_url' => ['nullable', 'string', 'max:500'],
            'hero_banners' => ['nullable', 'array'],
            'hero_effect' => ['nullable', \Illuminate\Validation\Rule::in(array_keys(\App\Models\ThemeSetting::heroSliderEffects()))],
            'hero_interval' => ['nullable', 'integer', 'min:2000', 'max:20000'],
            'hero_speed' => ['nullable', 'integer', 'min:200', 'max:3000'],
            'hero_banner_baru' => ['nullable', 'array'],
            'hero_banner_baru.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
        ]);

        if ($request->hasFile('gambar_banner')) {
            if ($layanan->gambar_banner && Storage::disk('public')->exists($layanan->gambar_banner)) {
                Storage::disk('public')->delete($layanan->gambar_banner);
            }
            $validated['gambar_banner'] = $request->file('gambar_banner')->store('prodi/banner', 'public');
        } else {
            unset($validated['gambar_banner']);
        }

        if ($request->hasFile('foto_kaprodi')) {
            if ($layanan->foto_kaprodi && Storage::disk('public')->exists($layanan->foto_kaprodi)) {
                Storage::disk('public')->delete($layanan->foto_kaprodi);
            }
            $validated['foto_kaprodi'] = $request->file('foto_kaprodi')->store('prodi/kaprodi', 'public');
        } else {
            unset($validated['foto_kaprodi']);
        }

        // Normalize Layanan Kami (8 grid items + optional image upload)
        $layananKami = [];
        $uploadedLkImages = $request->file('layanan_kami_images', []);
        foreach ($request->input('layanan_kami', []) as $idx => $item) {
            $label = trim($item['label'] ?? '');
            if ($label === '') {
                continue;
            }
            $imagePath = $item['existing_image'] ?? null;
            if (! empty($uploadedLkImages[$idx])) {
                if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $uploadedLkImages[$idx]->store('prodi/layanan-kami', 'public');
            }
            $layananKami[] = [
                'icon' => trim($item['icon'] ?? 'bi-grid-fill') ?: 'bi-grid-fill',
                'image' => $imagePath,
                'label' => $label,
                'url' => trim($item['url'] ?? '#') ?: '#',
            ];
        }
        $validated['layanan_kami'] = $layananKami;
        unset($validated['layanan_kami_images']);

        // Normalize Keunggulan Strip (3 cards)
        $keunggulanStrip = [];
        foreach ($request->input('keunggulan_strip', []) as $item) {
            $judul = trim($item['judul'] ?? '');
            if ($judul === '') {
                continue;
            }
            $keunggulanStrip[] = [
                'icon' => trim($item['icon'] ?? 'bi-award-fill') ?: 'bi-award-fill',
                'judul' => $judul,
                'subjudul' => trim($item['subjudul'] ?? ''),
            ];
        }
        $validated['keunggulan_strip'] = $keunggulanStrip;

        // Normalize Fasilitas Items + multi-photo uploads
        $fasilitasItems = [];
        $uploadedFotos = $request->file('fasilitas_fotos', []);
        foreach ($request->input('fasilitas_items', []) as $idx => $item) {
            $nama = trim($item['nama'] ?? '');
            if ($nama === '') {
                continue;
            }

            $existingList = [];
            if (! empty($item['existing_fotos']) && is_array($item['existing_fotos'])) {
                $existingList = array_values(array_filter($item['existing_fotos']));
            } elseif (! empty($item['existing_foto'])) {
                $existingList = [$item['existing_foto']];
            }

            $deleteList = ! empty($item['delete_fotos']) && is_array($item['delete_fotos']) ? $item['delete_fotos'] : [];
            $keptFotos = [];
            foreach ($existingList as $oldPath) {
                if (in_array($oldPath, $deleteList, true)) {
                    if (Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                } else {
                    $keptFotos[] = $oldPath;
                }
            }

            if (! empty($uploadedFotos[$idx])) {
                $files = is_array($uploadedFotos[$idx]) ? $uploadedFotos[$idx] : [$uploadedFotos[$idx]];
                foreach ($files as $file) {
                    if ($file && $file->isValid()) {
                        $keptFotos[] = $file->store('prodi/fasilitas', 'public');
                    }
                }
            }

            $fasilitasItems[] = [
                'nama' => $nama,
                'deskripsi' => trim($item['deskripsi'] ?? ''),
                'foto' => $keptFotos[0] ?? null,
                'fotos' => $keptFotos,
            ];
        }
        $validated['fasilitas_items'] = $fasilitasItems;
        unset($validated['fasilitas_fotos']);

        // Normalize Pengumuman Items
        $pengumumanItems = [];
        foreach ($request->input('pengumuman_items', []) as $item) {
            $judul = trim($item['judul'] ?? '');
            if ($judul === '') {
                continue;
            }
            $pengumumanItems[] = [
                'judul' => $judul,
                'tanggal' => trim($item['tanggal'] ?? ''),
                'url' => trim($item['url'] ?? '#') ?: '#',
            ];
        }
        $validated['pengumuman_items'] = $pengumumanItems;

        // Normalize E-Pedoman & Panduan Items + optional PDF/DOC upload
        $epedomanItems = [];
        $uploadedEpedomanFiles = $request->file('epedoman_files', []);
        foreach ($request->input('epedoman_items', []) as $idx => $item) {
            $judul = trim($item['judul'] ?? '');
            if ($judul === '') {
                continue;
            }
            $filePath = $item['existing_file'] ?? null;
            if (! empty($uploadedEpedomanFiles[$idx])) {
                if ($filePath && Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
                $filePath = $uploadedEpedomanFiles[$idx]->store('prodi/epedoman', 'public');
            }
            $epedomanItems[] = [
                'judul' => $judul,
                'deskripsi' => trim($item['deskripsi'] ?? ''),
                'file' => $filePath,
                'url' => trim($item['url'] ?? ''),
            ];
        }
        $validated['epedoman_items'] = $epedomanItems;
        unset($validated['epedoman_files']);

        // Banner Hero Program Studi (slider di atas halaman prodi)
        $heroBanners = [];
        foreach ($request->input('hero_banners', []) as $item) {
            $path = $item['gambar'] ?? null;
            if (! $path) {
                continue;
            }
            if (! empty($item['hapus'])) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
                continue;
            }
            $heroBanners[] = [
                'gambar' => $path,
                'judul' => trim($item['judul'] ?? ''),
                'urutan' => (int) ($item['urutan'] ?? 0),
                'aktif' => ! empty($item['aktif']),
            ];
        }
        $nextUrutan = count($heroBanners) ? max(array_column($heroBanners, 'urutan')) + 1 : 1;
        foreach ($request->file('hero_banner_baru', []) as $file) {
            if ($file && $file->isValid()) {
                $heroBanners[] = [
                    'gambar' => $file->store('prodi/hero', 'public'),
                    'judul' => $layanan->judul,
                    'urutan' => $nextUrutan++,
                    'aktif' => true,
                ];
            }
        }
        usort($heroBanners, fn ($a, $b) => $a['urutan'] <=> $b['urutan']);
        $validated['hero_banners'] = array_values($heroBanners);
        unset($validated['hero_banner_baru']);

        $layanan->update($validated);

        $tab = $request->input('active_tab');

        return redirect()
            ->to(route('layanan.edit-detail', $layanan->id) . ($tab ? '?tab=' . urlencode($tab) : ''))
            ->with('success', 'Halaman Program Studi "' . $layanan->judul . '" berhasil disimpan.');
    }
}
