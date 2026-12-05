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
    /**
     * Tampilkan daftar sarana via DataTables.
     */
    public function index(SaranaDataTable $dataTables)
    {
        return $dataTables->render('pages.sarana.index');
    }

    /**
     * Tampilkan form tambah sarana.
     */
    public function create(): View
    {
        return view('pages.sarana.create');
    }

    /**
     * Simpan data sarana baru.
     */
    public function store(SaranaRequest $request): RedirectResponse
    {
        $sarana = Sarana::create($this->payload($request));
        $added = $this->syncGallery($request, $sarana);

        alert()->success('Berhasil!', 'Sarana berhasil ditambahkan'.($added ? " beserta {$added} foto galeri" : '').'.');

        return redirect()->route('sarana.index');
    }

    /**
     * Tampilkan form edit sarana.
     */
    public function edit(Sarana $sarana): View
    {
        $sarana->load('images');

        return view('pages.sarana.edit', compact('sarana'));
    }

    /**
     * Update data sarana.
     */
    public function update(SaranaRequest $request, Sarana $sarana): RedirectResponse
    {
        $sarana->update($this->payload($request));
        $this->syncGallery($request, $sarana);

        alert()->success('Berhasil!', 'Sarana berhasil diperbarui.');

        return redirect()->route('sarana.edit', $sarana);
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

        return redirect()->route('sarana.index');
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

    /**
     * Hapus foto terpilih, perbarui caption & urutan foto lama, lalu simpan foto baru.
     * Mengembalikan jumlah foto baru yang ditambahkan.
     */
    private function syncGallery(SaranaRequest $request, Sarana $sarana): int
    {
        // 1) Hapus
        $deleteIds = array_map('intval', (array) $request->input('delete_images', []));
        if ($deleteIds) {
            foreach ($sarana->images()->whereIn('id', $deleteIds)->get() as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        // 2) Caption & urutan foto lama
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

        // 3) Upload baru (ditaruh di akhir urutan)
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
}
