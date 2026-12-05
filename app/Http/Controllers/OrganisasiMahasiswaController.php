<?php

namespace App\Http\Controllers;

use App\DataTables\OrganisasiMahasiswaDataTable;
use App\Http\Requests\OrganisasiMahasiswaRequest;
use App\Models\OrganisasiMahasiswa;
use App\Models\OrganisasiMahasiswaSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrganisasiMahasiswaController extends Controller
{
    public function index(OrganisasiMahasiswaDataTable $dataTable)
    {
        $setting = OrganisasiMahasiswaSetting::firstOrCreate(
            ['id' => 1],
            [
                'badge_teks' => 'LEMBAGA KEMAHASISWAAN · FST',
                'judul' => 'Kiprah & Inovasi Mahasiswa FST',
                'judul_highlight' => 'Inovasi',
                'deskripsi' => 'Himpunan program studi, komunitas developer, dan unit kegiatan mahasiswa Fakultas Sains dan Teknologi. Tempat mahasiswa belajar memimpin, berkolaborasi, dan membangun solusi teknologi nyata.',
                'tombol_teks' => 'Jelajahi Semua Organisasi',
                'tombol_url' => null,
                'hint_teks' => 'Klik kartu untuk melihat profil & galeri kegiatan',
                'terminal_host' => 'prestasi@fst-uis',
            ]
        );

        return $dataTable->render('pages.organisasi-mahasiswa.index', compact('setting'));
    }

    public function updateSetting(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'badge_teks' => ['nullable', 'string', 'max:255'],
            'judul' => ['required', 'string', 'max:255'],
            'judul_highlight' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tombol_teks' => ['nullable', 'string', 'max:255'],
            'tombol_url' => ['nullable', 'string', 'max:255'],
            'hint_teks' => ['nullable', 'string', 'max:255'],
            'terminal_host' => ['nullable', 'string', 'max:60', 'regex:/^[A-Za-z0-9@._\-]+$/'],
        ], [
            'terminal_host.regex' => 'Host terminal hanya boleh huruf, angka, @ . _ -',
            'judul.required' => 'Judul seksi wajib diisi.',
        ]);

        $setting = OrganisasiMahasiswaSetting::firstOrCreate(['id' => 1]);
        $setting->update($validated);

        if (function_exists('alert')) {
            alert()->success('Berhasil!', 'Pengaturan seksi Organisasi Mahasiswa berhasil disimpan.');
        }

        return redirect()->route('organisasi-mahasiswa.index')->with('success', 'Pengaturan seksi Organisasi Mahasiswa berhasil disimpan.');
    }

    /** Simpan daftar saran tag Tech Stack (tambah / hapus dari form). */
    public function updateTechSuggestions(Request $request)
    {
        $request->validate([
            'tags' => ['present', 'array', 'max:100'],
            'tags.*' => ['string', 'max:30'],
        ]);

        $tags = [];
        foreach ((array) $request->input('tags', []) as $t) {
            $t = trim(strip_tags((string) $t));
            if ($t !== '' && ! in_array(mb_strtolower($t), array_map('mb_strtolower', $tags), true)) {
                $tags[] = $t;
            }
        }

        $setting = OrganisasiMahasiswaSetting::firstOrCreate(['id' => 1], ['judul' => 'Organisasi Mahasiswa']);
        $setting->tech_suggestions = $tags;
        $setting->save();

        return response()->json(['ok' => true, 'tags' => $tags]);
    }

    public function create(): View
    {
        return view('pages.organisasi-mahasiswa.create');
    }

    public function store(OrganisasiMahasiswaRequest $request): RedirectResponse
    {
        $data = $this->cleanData($request);

        // Generate unique slug
        $base = ! empty($data['singkatan']) ? $data['singkatan'] : $data['nama_organisasi'];
        $slug = Str::slug($base);
        $originalSlug = $slug;
        $count = 1;
        while (OrganisasiMahasiswa::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }
        $data['slug'] = $slug;

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('organisasi/logo', 'public');
        }

        if ($request->hasFile('foto_kegiatan')) {
            $data['foto_kegiatan'] = $request->file('foto_kegiatan')->store('organisasi/kegiatan', 'public');
        }

        $organisasi = OrganisasiMahasiswa::create($data);
        $this->syncGallery($request, $organisasi);

        return redirect()
            ->route('organisasi-mahasiswa.index')
            ->with('success', 'Data organisasi mahasiswa berhasil ditambahkan.');
    }

    public function edit(OrganisasiMahasiswa $organisasiMahasiswa): View
    {
        $organisasiMahasiswa->load('images');
        return view('pages.organisasi-mahasiswa.edit', compact('organisasiMahasiswa'));
    }

    public function update(OrganisasiMahasiswaRequest $request, OrganisasiMahasiswa $organisasiMahasiswa): RedirectResponse
    {
        $data = $this->cleanData($request);

        if ($request->hasFile('logo')) {
            if ($organisasiMahasiswa->logo && Storage::disk('public')->exists($organisasiMahasiswa->logo)) {
                Storage::disk('public')->delete($organisasiMahasiswa->logo);
            }
            $data['logo'] = $request->file('logo')->store('organisasi/logo', 'public');
        }

        if ($request->hasFile('foto_kegiatan')) {
            if ($organisasiMahasiswa->foto_kegiatan && Storage::disk('public')->exists($organisasiMahasiswa->foto_kegiatan)) {
                Storage::disk('public')->delete($organisasiMahasiswa->foto_kegiatan);
            }
            $data['foto_kegiatan'] = $request->file('foto_kegiatan')->store('organisasi/kegiatan', 'public');
        }

        $organisasiMahasiswa->update($data);
        $this->syncGallery($request, $organisasiMahasiswa);

        return redirect()
            ->route('organisasi-mahasiswa.edit', $organisasiMahasiswa)
            ->with('success', 'Data organisasi mahasiswa berhasil diperbarui.');
    }

    public function destroy(OrganisasiMahasiswa $organisasiMahasiswa): RedirectResponse
    {
        if ($organisasiMahasiswa->logo && Storage::disk('public')->exists($organisasiMahasiswa->logo)) {
            Storage::disk('public')->delete($organisasiMahasiswa->logo);
        }

        if ($organisasiMahasiswa->foto_kegiatan && Storage::disk('public')->exists($organisasiMahasiswa->foto_kegiatan)) {
            Storage::disk('public')->delete($organisasiMahasiswa->foto_kegiatan);
        }

        foreach ($organisasiMahasiswa->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $organisasiMahasiswa->delete();

        return redirect()
            ->route('organisasi-mahasiswa.index')
            ->with('success', 'Data organisasi mahasiswa berhasil dihapus.');
    }

    /** Data tervalidasi tanpa field galeri + normalisasi tech stack. */
    private function cleanData(OrganisasiMahasiswaRequest $request): array
    {
        $data = collect($request->validated())
            ->except(['images', 'new_captions', 'captions', 'image_order', 'delete_images', 'logo', 'foto_kegiatan'])
            ->all();
        $data['is_active'] = $request->has('is_active');

        if (! empty($data['tech_stack'])) {
            $tags = array_unique(array_filter(array_map('trim', explode(',', $data['tech_stack']))));
            $data['tech_stack'] = implode(', ', $tags) ?: null;
        }

        return $data;
    }

    /** Hapus foto terpilih, perbarui caption & urutan, lalu simpan foto baru. */
    private function syncGallery(OrganisasiMahasiswaRequest $request, OrganisasiMahasiswa $organisasi): void
    {
        $deleteIds = array_map('intval', (array) $request->input('delete_images', []));
        if ($deleteIds) {
            foreach ($organisasi->images()->whereIn('id', $deleteIds)->get() as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        $captions = (array) $request->input('captions', []);
        $order = array_values(array_map('intval', (array) $request->input('image_order', [])));
        foreach ($organisasi->images()->get() as $image) {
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
        $newCaptions = array_values((array) $request->input('new_captions', []));
        $next = (int) $organisasi->images()->max('urutan');
        foreach (array_values($files) as $i => $file) {
            $organisasi->images()->create([
                'path' => $file->store('organisasi/galeri', 'public'),
                'caption' => ($newCaptions[$i] ?? null) ?: null,
                'urutan' => ++$next,
            ]);
        }
    }
}
