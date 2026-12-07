<?php

namespace App\Http\Controllers;

use App\Models\EDokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EDokumenController extends Controller
{
    // ── Admin ──

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = $request->query('kategori');
        $status = $request->query('status');

        $items = EDokumen::query()
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('nama', 'like', "%{$q}%")->orWhere('deskripsi', 'like', "%{$q}%")))
            ->when($kategori, fn ($w) => $w->where('kategori', $kategori))
            ->when($status === 'aktif', fn ($w) => $w->where('is_active', true))
            ->when($status === 'nonaktif', fn ($w) => $w->where('is_active', false))
            ->urut()->get();

        $stats = [
            'total' => EDokumen::count(),
            'tampil' => EDokumen::tampil()->count(),
            'tanpa_link' => EDokumen::whereNull('file_path')->where(fn ($w) => $w->whereNull('link_url')->orWhere('link_url', ''))->count(),
            'dilihat' => (int) EDokumen::sum('dilihat'),
        ];

        return view('pages.e-dokumen.index', compact('items', 'stats', 'q', 'kategori', 'status'));
    }

    public function create(): View
    {
        $dokumen = new EDokumen(['kategori' => 'Panduan', 'is_active' => true, 'urutan' => (int) EDokumen::max('urutan') + 1]);

        return view('pages.e-dokumen.form', compact('dokumen'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dokumen = EDokumen::create($this->validated($request));

        return redirect()->route('e-dokumen.index')->with('success', "Dokumen “{$dokumen->nama}” ditambahkan.");
    }

    public function edit(EDokumen $dokumen): View
    {
        return view('pages.e-dokumen.form', compact('dokumen'));
    }

    public function update(Request $request, EDokumen $dokumen): RedirectResponse
    {
        $dokumen->update($this->validated($request, $dokumen));

        return redirect()->route('e-dokumen.index')->with('success', "Dokumen “{$dokumen->nama}” diperbarui.");
    }

    public function destroy(EDokumen $dokumen): RedirectResponse
    {
        if ($dokumen->file_path) {
            Storage::disk('public')->delete($dokumen->file_path);
        }
        $dokumen->delete();

        return back()->with('success', "Dokumen “{$dokumen->nama}” dihapus.");
    }

    public function toggle(EDokumen $dokumen): RedirectResponse
    {
        if (! $dokumen->is_active && ! $dokumen->url) {
            return back()->withErrors(['link_url' => "“{$dokumen->nama}” belum memiliki link atau file. Lengkapi dahulu sebelum diaktifkan."]);
        }
        $dokumen->update(['is_active' => ! $dokumen->is_active]);

        return back()->with('success', "“{$dokumen->nama}” " . ($dokumen->is_active ? 'ditampilkan di website.' : 'disembunyikan dari website.'));
    }

    private function validated(Request $request, ?EDokumen $dokumen = null): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(array_keys(EDokumen::KATEGORI))],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'link_url' => ['nullable', 'url:http,https', 'max:500'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx', 'max:20480'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ], [
            'nama.required' => 'Nama dokumen wajib diisi.',
            'kategori.in' => 'Pilih kategori dokumen yang tersedia.',
            'link_url.url' => 'Link dokumen harus berupa tautan lengkap, contoh: https://drive.google.com/...',
            'file.mimes' => 'File harus berformat PDF, Word, Excel, atau PowerPoint.',
            'file.max' => 'Ukuran file maksimal 20 MB.',
        ]);
        $data += ['deskripsi' => null, 'link_url' => null];
        $data['urutan'] = (int) ($data['urutan'] ?? 0);
        unset($data['file']);

        if ($request->hasFile('file')) {
            if ($dokumen?->file_path) {
                Storage::disk('public')->delete($dokumen->file_path);
            }
            $f = $request->file('file');
            $data['file_path'] = $f->store('e-dokumen', 'public');
            $data['file_nama'] = $f->getClientOriginalName();
            $data['file_size'] = $f->getSize();
        } elseif ($dokumen && $request->boolean('hapus_file') && $dokumen->file_path) {
            Storage::disk('public')->delete($dokumen->file_path);
            $data['file_path'] = $data['file_nama'] = $data['file_size'] = null;
        }

        $punyaSumber = ! empty($data['link_url']) || ! empty($data['file_path']) || ($dokumen?->file_path && ! $request->boolean('hapus_file'));
        $data['is_active'] = $request->boolean('is_active') && $punyaSumber;

        return $data;
    }

    // ── Website ──

    public function publik(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = $request->query('kategori');
        $base = EDokumen::tampil();
        $counts = (clone $base)->selectRaw('kategori, count(*) as n')->groupBy('kategori')->pluck('n', 'kategori');
        $items = (clone $base)
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('nama', 'like', "%{$q}%")->orWhere('deskripsi', 'like', "%{$q}%")))
            ->when($kategori && isset(EDokumen::KATEGORI[$kategori]), fn ($w) => $w->where('kategori', $kategori))
            ->urut()->get();

        return view('layouts.frontend.e-dokumen', compact('items', 'counts', 'q', 'kategori'));
    }

    /** Hitung kunjungan lalu arahkan ke dokumen. */
    public function buka(EDokumen $dokumen): RedirectResponse
    {
        abort_unless($dokumen->is_active && $dokumen->url, 404);
        $dokumen->increment('dilihat');

        return redirect()->away($dokumen->url);
    }
}
