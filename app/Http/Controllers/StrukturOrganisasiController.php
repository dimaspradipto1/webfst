<?php

namespace App\Http\Controllers;

use App\Http\Requests\StrukturOrganisasiRequest;
use App\Models\StrukturOrganisasi;
use App\Support\StrukturBoxDetector;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $people = StrukturOrganisasi::people();

        return view('pages.struktur-organisasi.index', compact('struktur', 'people'));
    }

    /**
     * Simpan kotak-kotak bagan (posisi dalam persen) yang terhubung ke pimpinan / staf.
     */
    public function saveHotspots(Request $request): RedirectResponse
    {
        $request->validate(['hotspots' => ['nullable', 'string', 'max:200000']]);

        $struktur = StrukturOrganisasi::first();
        if (! $struktur || ! $struktur->url_struktur) {
            return redirect()->route('struktur-organisasi.index')->with('error', 'Unggah gambar struktur organisasi terlebih dahulu.');
        }

        $people = StrukturOrganisasi::people();
        $raw = json_decode((string) $request->input('hotspots', '[]'), true);

        $clean = collect(is_array($raw) ? $raw : [])
            ->filter(fn ($h) => is_array($h) && (isset($people[$h['ref'] ?? '']) || $this->label($h) !== ''))
            ->map(function ($h) use ($people) {
                $num = fn ($v, $min, $max) => round(min($max, max($min, (float) $v)), 3);
                $x = $num($h['x'] ?? 0, 0, 100);
                $y = $num($h['y'] ?? 0, 0, 100);

                return array_filter([
                    'x' => $x,
                    'y' => $y,
                    'w' => $num($h['w'] ?? 0, 0.3, 100 - $x),
                    'h' => $num($h['h'] ?? 0, 0.3, 100 - $y),
                    'ref' => isset($people[$h['ref'] ?? '']) ? (string) $h['ref'] : null,
                    'label' => $this->label($h) ?: null,
                ], fn ($v) => $v !== null);
            })
            ->values()
            ->take(300)
            ->all();

        $struktur->hotspots = $clean;
        $struktur->save();

        return redirect()->route('struktur-organisasi.index', ['tab' => 'titik'])
            ->with('success', count($clean).' kotak bagan berhasil disimpan.');
    }

    /**
     * Deteksi otomatis kotak/card pada gambar bagan (dipanggil dari editor admin).
     */
    public function detectHotspots(): JsonResponse
    {
        $struktur = StrukturOrganisasi::first();
        $file = $struktur?->url_struktur ? public_path($struktur->url_struktur) : null;

        if (! $file || ! is_file($file)) {
            return response()->json(['boxes' => [], 'message' => 'Gambar struktur belum diunggah.'], 422);
        }

        @set_time_limit(120);
        $boxes = StrukturBoxDetector::detect($file);

        return response()->json([
            'boxes' => $boxes,
            'message' => $boxes ? count($boxes).' kotak terdeteksi.' : 'Tidak ada kotak yang terdeteksi. Buat kotak secara manual.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $h
     */
    private function label(array $h): string
    {
        return Str::limit(trim(strip_tags((string) ($h['label'] ?? ''))), 150, '');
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
