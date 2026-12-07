<?php

namespace App\Http\Controllers;

use App\Http\Requests\StrukturOrganisasiRequest;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StrukturOrganisasiController extends Controller
{
    private const MAX_BYTES = 20 * 1024 * 1024;

    private const MIME_EXT = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];

    public function index(): View
    {
        $struktur = StrukturOrganisasi::first();

        return view('pages.struktur-organisasi.index', compact('struktur'));
    }

    public function store(StrukturOrganisasiRequest $request): RedirectResponse
    {
        $struktur = StrukturOrganisasi::first() ?? new StrukturOrganisasi;

        if ($request->filled('struktur_b64')) {
            // Gambar dikirim sebagai base64 (dibersihkan di browser) agar lolos ModSecurity hosting.
            $path = $this->storeBase64((string) $request->input('struktur_b64'));
        } elseif ($request->hasFile('url_struktur')) {
            $path = $request->file('url_struktur')->store('struktur-organisasi', 'public');
        } else {
            throw ValidationException::withMessages(['url_struktur' => 'File gambar struktur organisasi wajib diunggah.']);
        }

        $this->deleteFile($struktur);
        $struktur->url_struktur = 'storage/'.$path;
        $struktur->save();

        alert()->success('Berhasil!', 'Struktur organisasi berhasil diperbarui.');

        return redirect()->route('struktur-organisasi.index');
    }

    public function destroy(StrukturOrganisasi $strukturOrganisasi): RedirectResponse
    {
        $this->deleteFile($strukturOrganisasi);
        $strukturOrganisasi->delete();

        alert()->success('Berhasil!', 'Struktur organisasi berhasil dihapus.');

        return redirect()->route('struktur-organisasi.index');
    }

    private function storeBase64(string $b64): string
    {
        $b64 = preg_replace('#^data:image/[a-z+]+;base64,#i', '', trim($b64));
        $bytes = base64_decode($b64, true);

        $info = $bytes !== false ? @getimagesizefromstring($bytes) : false;
        $mime = $info['mime'] ?? null;

        if (! $bytes || ! isset(self::MIME_EXT[$mime])) {
            throw ValidationException::withMessages(['url_struktur' => 'File harus berupa gambar PNG, JPG, atau WebP yang valid.']);
        }
        if (strlen($bytes) > self::MAX_BYTES) {
            throw ValidationException::withMessages(['url_struktur' => 'Ukuran gambar maksimal 20 MB.']);
        }

        $path = 'struktur-organisasi/'.Str::random(40).'.'.self::MIME_EXT[$mime];
        Storage::disk('public')->put($path, $bytes);

        return $path;
    }

    private function deleteFile(StrukturOrganisasi $struktur): void
    {
        if ($struktur->url_struktur) {
            Storage::disk('public')->delete(Str::after($struktur->url_struktur, 'storage/'));
        }
    }
}
