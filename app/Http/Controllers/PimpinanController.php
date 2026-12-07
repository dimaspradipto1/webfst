<?php

namespace App\Http\Controllers;

use App\Models\Pimpinan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PimpinanController extends Controller
{
    public function index(): View
    {
        $grouped = Pimpinan::orderBy('urutan')->orderBy('id')->get()->groupBy('kelompok');

        return view('pages.pimpinan.index', [
            'grouped' => $grouped,
            'kelompok' => Pimpinan::KELOMPOK,
            'total' => $grouped->flatten()->count(),
        ]);
    }

    public function create(Request $request): View
    {
        $pimpinan = new Pimpinan([
            'kelompok' => array_key_exists($request->query('kelompok'), Pimpinan::KELOMPOK) ? $request->query('kelompok') : 'fakultas',
            'urutan' => (int) Pimpinan::max('urutan') + 1,
            'is_active' => true,
        ]);

        return view('pages.pimpinan.form', ['pimpinan' => $pimpinan, 'kelompok' => Pimpinan::KELOMPOK]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Pimpinan::uniqueSlug($data['nama']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pimpinan', 'public');
        }

        $pimpinan = Pimpinan::create($data);

        return redirect()->route('pimpinan.edit', $pimpinan)
            ->with('success', 'Profil pimpinan berhasil ditambahkan.');
    }

    public function edit(Pimpinan $pimpinan): View
    {
        return view('pages.pimpinan.form', ['pimpinan' => $pimpinan, 'kelompok' => Pimpinan::KELOMPOK]);
    }

    public function update(Request $request, Pimpinan $pimpinan): RedirectResponse
    {
        $data = $this->validated($request);

        if ($data['nama'] !== $pimpinan->nama) {
            $data['slug'] = Pimpinan::uniqueSlug($data['nama'], $pimpinan->id);
        }

        if ($request->hasFile('foto')) {
            $this->deleteFoto($pimpinan);
            $data['foto'] = $request->file('foto')->store('pimpinan', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $this->deleteFoto($pimpinan);
            $data['foto'] = null;
        }

        $pimpinan->update($data);

        return redirect()->route('pimpinan.edit', $pimpinan)
            ->with('success', 'Profil pimpinan berhasil disimpan.');
    }

    public function destroy(Pimpinan $pimpinan): RedirectResponse
    {
        $this->deleteFoto($pimpinan);
        $pimpinan->delete();

        // lepaskan kotak bagan struktur yang mengarah ke pimpinan ini
        if ($struktur = \App\Models\StrukturOrganisasi::first()) {
            $struktur->hotspots = collect($struktur->hotspots ?? [])
                ->reject(fn ($h) => ($h['ref'] ?? '') === 'pimpinan:'.$pimpinan->id)->values()->all();
            $struktur->save();
        }

        return redirect()->route('pimpinan.index')
            ->with('success', 'Profil pimpinan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'kelompok' => ['required', Rule::in(array_keys(Pimpinan::KELOMPOK))],
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:500'],
            'unit' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'profil' => ['nullable', 'string'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'nama.required' => 'Nama pimpinan wajib diisi.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 20 MB.',
        ]);

        unset($data['foto']);
        $data['urutan'] = $data['urutan'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function deleteFoto(Pimpinan $pimpinan): void
    {
        if ($pimpinan->foto && Storage::disk('public')->exists($pimpinan->foto)) {
            Storage::disk('public')->delete($pimpinan->foto);
        }
    }
}
