<?php

namespace App\Http\Controllers;

use App\DataTables\SaranaDataTable;
use App\Http\Requests\SaranaRequest;
use App\Models\Sarana;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SaranaController extends Controller
{
    use \App\Http\Controllers\Concerns\KelolaGaleriSarana;

    /**
     * Tampilkan daftar sarana via DataTables.
     */
    public function index(SaranaDataTable $dataTables)
    {
        // Sarana kampus kini dikelola terpadu di menu Laboratorium
        return redirect()->route('lab.index');
    }

    /**
     * Tampilkan form tambah sarana.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('lab.create');
    }

    /**
     * Simpan data sarana baru.
     */
    public function store(SaranaRequest $request): RedirectResponse
    {
        $sarana = Sarana::create($this->payload($request));
        $added = $this->syncGallery($request, $sarana);

        alert()->success('Berhasil!', 'Sarana berhasil ditambahkan'.($added ? " beserta {$added} foto galeri" : '').'.');

        return redirect()->route('lab.index');
    }

    /**
     * Tampilkan form edit sarana.
     */
    public function edit(Sarana $sarana): RedirectResponse
    {
        return redirect()->route('lab.profil', $sarana);
    }

    /**
     * Update data sarana.
     */
    public function update(SaranaRequest $request, Sarana $sarana): RedirectResponse
    {
        $sarana->update($this->payload($request));
        $this->syncGallery($request, $sarana);

        alert()->success('Berhasil!', 'Sarana berhasil diperbarui.');

        return redirect()->route('lab.profil', $sarana);
    }

    /**
     * Hapus data sarana beserta file galerinya.
     */
    public function destroy(Sarana $sarana): RedirectResponse
    {
        foreach ($sarana->images as $image) {
            Storage::disk('public')->delete($image->path);
        }
        $sarana->delete();

        alert()->success('Berhasil!', 'Sarana berhasil dihapus.');

        return redirect()->route('lab.index');
    }

    private function payload(SaranaRequest $request): array
    {
        return [
            'icon' => $request->icon,
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'konten' => $request->konten,
            'urutan' => $request->urutan ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
