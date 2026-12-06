<?php

namespace App\Http\Controllers;

use App\Models\FacultyStat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FacultyStatController extends Controller
{
    /**
     * Data statistik tunggal yang tampil di beranda (sama dengan query frontend).
     */
    private function single(): ?FacultyStat
    {
        return FacultyStat::where('is_active', true)->latest('id')->first()
            ?? FacultyStat::latest('id')->first();
    }

    /**
     * Tidak ada halaman daftar: langsung ke form edit (atau form isi pertama kali).
     */
    public function index(): RedirectResponse|View
    {
        $stat = $this->single();

        return $stat
            ? redirect()->route('faculty-stat.edit', $stat)
            : view('pages.faculty-stat.create');
    }

    /**
     * Form tambah hanya dipakai bila belum ada data sama sekali.
     */
    public function create(): RedirectResponse|View
    {
        $stat = $this->single();

        return $stat
            ? redirect()->route('faculty-stat.edit', $stat)
            : view('pages.faculty-stat.create');
    }

    /**
     * Simpan data statistik baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],

            // Tab 1: Mahasiswa
            'tab_1_label' => ['required', 'string', 'max:50'],
            'mhs_total' => ['required', 'integer', 'min:0'],
            'mhs_total_label' => ['required', 'string', 'max:100'],
            'mhs_baru' => ['required', 'integer', 'min:0'],
            'mhs_baru_label' => ['required', 'string', 'max:100'],
            'mhs_alumni' => ['required', 'integer', 'min:0'],
            'mhs_alumni_label' => ['required', 'string', 'max:100'],

            // Tab 2: Prestasi
            'tab_2_label' => ['required', 'string', 'max:50'],
            'prestasi_nasional' => ['required', 'integer', 'min:0'],
            'prestasi_nasional_label' => ['required', 'string', 'max:100'],
            'prestasi_provinsi' => ['required', 'integer', 'min:0'],
            'prestasi_provinsi_label' => ['required', 'string', 'max:100'],
            'prestasi_internasional' => ['required', 'integer', 'min:0'],
            'prestasi_internasional_label' => ['required', 'string', 'max:100'],

            // Tab 3: Kerjasama
            'tab_3_label' => ['required', 'string', 'max:50'],
            'kerjasama_total' => ['required', 'integer', 'min:0'],
            'kerjasama_total_label' => ['required', 'string', 'max:100'],
            'kerjasama_perusahaan' => ['required', 'integer', 'min:0'],
            'kerjasama_perusahaan_label' => ['required', 'string', 'max:100'],
            'kerjasama_pemerintahan' => ['required', 'integer', 'min:0'],
            'kerjasama_pemerintahan_label' => ['required', 'string', 'max:100'],
            'kerjasama_sekolah' => ['required', 'integer', 'min:0'],
            'kerjasama_sekolah_label' => ['required', 'string', 'max:100'],

            'display_mode' => ['nullable', 'in:ringkas,tab'],
            'overlay_opacity' => ['nullable', 'integer', 'min:0', 'max:100'],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'jumlah_prodi' => ['nullable', 'integer', 'min:0'],
            'total_mahasiswa' => ['nullable', 'integer', 'min:0'],
            'total_dosen' => ['nullable', 'integer', 'min:0'],
            'total_alumni' => ['nullable', 'integer', 'min:0'],
            'prodi_label' => ['nullable', 'string', 'max:100'],
            'mahasiswa_label' => ['nullable', 'string', 'max:100'],
            'dosen_label' => ['nullable', 'string', 'max:100'],
            'alumni_label' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data = [
            'title' => $validated['title'],
            'is_active' => $request->has('is_active') ? true : false,

            // Model tampilan Ringkas (4 angka)
            'display_mode' => $validated['display_mode'] ?? 'ringkas',
            'overlay_opacity' => $validated['overlay_opacity'] ?? 75,
            'subtitle' => $validated['subtitle'] ?? null,
            'jumlah_prodi' => $validated['jumlah_prodi'] ?? 0,
            'total_mahasiswa' => $validated['total_mahasiswa'] ?? 0,
            'total_dosen' => $validated['total_dosen'] ?? 0,
            'total_alumni' => $validated['total_alumni'] ?? 0,
            'prodi_label' => $validated['prodi_label'] ?? 'Program Studi',
            'mahasiswa_label' => $validated['mahasiswa_label'] ?? 'Total Mahasiswa',
            'dosen_label' => $validated['dosen_label'] ?? 'Dosen',
            'alumni_label' => $validated['alumni_label'] ?? 'Alumni',

            // Tab 1: Mahasiswa
            'tab_1_label' => $validated['tab_1_label'],
            'mhs_total' => $validated['mhs_total'],
            'mhs_total_label' => $validated['mhs_total_label'],
            'mhs_baru' => $validated['mhs_baru'],
            'mhs_baru_label' => $validated['mhs_baru_label'],
            'mhs_alumni' => $validated['mhs_alumni'],
            'mhs_alumni_label' => $validated['mhs_alumni_label'],

            // Tab 2: Prestasi
            'tab_2_label' => $validated['tab_2_label'],
            'prestasi_nasional' => $validated['prestasi_nasional'],
            'prestasi_nasional_label' => $validated['prestasi_nasional_label'],
            'prestasi_provinsi' => $validated['prestasi_provinsi'],
            'prestasi_provinsi_label' => $validated['prestasi_provinsi_label'],
            'prestasi_internasional' => $validated['prestasi_internasional'],
            'prestasi_internasional_label' => $validated['prestasi_internasional_label'],

            // Tab 3: Kerjasama
            'tab_3_label' => $validated['tab_3_label'],
            'kerjasama_total' => $validated['kerjasama_total'],
            'kerjasama_total_label' => $validated['kerjasama_total_label'],
            'kerjasama_perusahaan' => $validated['kerjasama_perusahaan'],
            'kerjasama_perusahaan_label' => $validated['kerjasama_perusahaan_label'],
            'kerjasama_pemerintahan' => $validated['kerjasama_pemerintahan'],
            'kerjasama_pemerintahan_label' => $validated['kerjasama_pemerintahan_label'],
            'kerjasama_sekolah' => $validated['kerjasama_sekolah'],
            'kerjasama_sekolah_label' => $validated['kerjasama_sekolah_label'],
        ];

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $request->file('background_image')->store('faculty-stats', 'public');
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('faculty-stats', 'public');
        }

        $stat = FacultyStat::create($data);

        return redirect()->route('faculty-stat.edit', $stat)
            ->with('success', 'Data statistik fakultas berhasil disimpan.');
    }

    /**
     * Tampilkan form edit data statistik.
     */
    public function edit(FacultyStat $facultyStat): View
    {
        return view('pages.faculty-stat.edit', compact('facultyStat'));
    }

    /**
     * Update data statistik fakultas.
     */
    public function update(Request $request, FacultyStat $facultyStat): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],

            // Tab 1: Mahasiswa
            'tab_1_label' => ['required', 'string', 'max:50'],
            'mhs_total' => ['required', 'integer', 'min:0'],
            'mhs_total_label' => ['required', 'string', 'max:100'],
            'mhs_baru' => ['required', 'integer', 'min:0'],
            'mhs_baru_label' => ['required', 'string', 'max:100'],
            'mhs_alumni' => ['required', 'integer', 'min:0'],
            'mhs_alumni_label' => ['required', 'string', 'max:100'],

            // Tab 2: Prestasi
            'tab_2_label' => ['required', 'string', 'max:50'],
            'prestasi_nasional' => ['required', 'integer', 'min:0'],
            'prestasi_nasional_label' => ['required', 'string', 'max:100'],
            'prestasi_provinsi' => ['required', 'integer', 'min:0'],
            'prestasi_provinsi_label' => ['required', 'string', 'max:100'],
            'prestasi_internasional' => ['required', 'integer', 'min:0'],
            'prestasi_internasional_label' => ['required', 'string', 'max:100'],

            // Tab 3: Kerjasama
            'tab_3_label' => ['required', 'string', 'max:50'],
            'kerjasama_total' => ['required', 'integer', 'min:0'],
            'kerjasama_total_label' => ['required', 'string', 'max:100'],
            'kerjasama_perusahaan' => ['required', 'integer', 'min:0'],
            'kerjasama_perusahaan_label' => ['required', 'string', 'max:100'],
            'kerjasama_pemerintahan' => ['required', 'integer', 'min:0'],
            'kerjasama_pemerintahan_label' => ['required', 'string', 'max:100'],
            'kerjasama_sekolah' => ['required', 'integer', 'min:0'],
            'kerjasama_sekolah_label' => ['required', 'string', 'max:100'],

            'display_mode' => ['nullable', 'in:ringkas,tab'],
            'overlay_opacity' => ['nullable', 'integer', 'min:0', 'max:100'],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'jumlah_prodi' => ['nullable', 'integer', 'min:0'],
            'total_mahasiswa' => ['nullable', 'integer', 'min:0'],
            'total_dosen' => ['nullable', 'integer', 'min:0'],
            'total_alumni' => ['nullable', 'integer', 'min:0'],
            'prodi_label' => ['nullable', 'string', 'max:100'],
            'mahasiswa_label' => ['nullable', 'string', 'max:100'],
            'dosen_label' => ['nullable', 'string', 'max:100'],
            'alumni_label' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data = [
            'title' => $validated['title'],
            'is_active' => $request->has('is_active') ? true : false,

            // Model tampilan Ringkas (4 angka)
            'display_mode' => $validated['display_mode'] ?? $facultyStat->display_mode ?? 'ringkas',
            'overlay_opacity' => $validated['overlay_opacity'] ?? $facultyStat->overlay_opacity ?? 75,
            'subtitle' => $validated['subtitle'] ?? null,
            'jumlah_prodi' => $validated['jumlah_prodi'] ?? $facultyStat->jumlah_prodi,
            'total_mahasiswa' => $validated['total_mahasiswa'] ?? $facultyStat->total_mahasiswa,
            'total_dosen' => $validated['total_dosen'] ?? $facultyStat->total_dosen,
            'total_alumni' => $validated['total_alumni'] ?? $facultyStat->total_alumni,
            'prodi_label' => $validated['prodi_label'] ?? $facultyStat->prodi_label,
            'mahasiswa_label' => $validated['mahasiswa_label'] ?? $facultyStat->mahasiswa_label,
            'dosen_label' => $validated['dosen_label'] ?? $facultyStat->dosen_label,
            'alumni_label' => $validated['alumni_label'] ?? $facultyStat->alumni_label,

            // Tab 1: Mahasiswa
            'tab_1_label' => $validated['tab_1_label'],
            'mhs_total' => $validated['mhs_total'],
            'mhs_total_label' => $validated['mhs_total_label'],
            'mhs_baru' => $validated['mhs_baru'],
            'mhs_baru_label' => $validated['mhs_baru_label'],
            'mhs_alumni' => $validated['mhs_alumni'],
            'mhs_alumni_label' => $validated['mhs_alumni_label'],

            // Tab 2: Prestasi
            'tab_2_label' => $validated['tab_2_label'],
            'prestasi_nasional' => $validated['prestasi_nasional'],
            'prestasi_nasional_label' => $validated['prestasi_nasional_label'],
            'prestasi_provinsi' => $validated['prestasi_provinsi'],
            'prestasi_provinsi_label' => $validated['prestasi_provinsi_label'],
            'prestasi_internasional' => $validated['prestasi_internasional'],
            'prestasi_internasional_label' => $validated['prestasi_internasional_label'],

            // Tab 3: Kerjasama
            'tab_3_label' => $validated['tab_3_label'],
            'kerjasama_total' => $validated['kerjasama_total'],
            'kerjasama_total_label' => $validated['kerjasama_total_label'],
            'kerjasama_perusahaan' => $validated['kerjasama_perusahaan'],
            'kerjasama_perusahaan_label' => $validated['kerjasama_perusahaan_label'],
            'kerjasama_pemerintahan' => $validated['kerjasama_pemerintahan'],
            'kerjasama_pemerintahan_label' => $validated['kerjasama_pemerintahan_label'],
            'kerjasama_sekolah' => $validated['kerjasama_sekolah'],
            'kerjasama_sekolah_label' => $validated['kerjasama_sekolah_label'],
        ];

        // Background Image
        if ($request->hasFile('background_image')) {
            if ($facultyStat->background_image && Storage::disk('public')->exists($facultyStat->background_image)) {
                Storage::disk('public')->delete($facultyStat->background_image);
            }
            $data['background_image'] = $request->file('background_image')->store('faculty-stats', 'public');
        } elseif ($request->boolean('remove_background') && ! $request->hasFile('background_image')) {
            if ($facultyStat->background_image && Storage::disk('public')->exists($facultyStat->background_image)) {
                Storage::disk('public')->delete($facultyStat->background_image);
            }
            $data['background_image'] = null;
        }

        // Gambar Pendukung (Opsional)
        if ($request->hasFile('image')) {
            if ($facultyStat->image && Storage::disk('public')->exists($facultyStat->image)) {
                Storage::disk('public')->delete($facultyStat->image);
            }
            $data['image'] = $request->file('image')->store('faculty-stats', 'public');
        } elseif ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            if ($facultyStat->image && Storage::disk('public')->exists($facultyStat->image)) {
                Storage::disk('public')->delete($facultyStat->image);
            }
            $data['image'] = null;
        }

        $facultyStat->update($data);

        return redirect()->route('faculty-stat.edit', $facultyStat)
            ->with('success', 'Data statistik fakultas berhasil disimpan.');
    }

    /**
     * Penghapusan dinonaktifkan (data tunggal): kembali ke form edit.
     */
    public function destroy(FacultyStat $facultyStat): RedirectResponse
    {
        return redirect()->route('faculty-stat.edit', $facultyStat);
    }
}
