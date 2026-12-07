<?php

namespace App\Http\Controllers;

use App\DataTables\KurikulumDataTable;
use App\Http\Requests\KurikulumRequest;
use App\Models\Kurikulum;
use App\Models\Layanan;
use App\Services\KurikulumExcelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KurikulumController extends Controller
{
    private function resolveReturnUrl(?string $returnTo): ?string
    {
        if (empty($returnTo)) {
            return null;
        }
        $returnTo = trim($returnTo);
        if (str_starts_with($returnTo, '/') && ! str_starts_with($returnTo, '//')) {
            return $returnTo;
        }
        $appUrl = rtrim(url('/'), '/');
        if (str_starts_with($returnTo, $appUrl . '/') || $returnTo === $appUrl) {
            return $returnTo;
        }

        return null;
    }
    public function index(KurikulumDataTable $dataTable)
    {
        $prodis = Layanan::where('aktif', true)->orderBy('urutan')->get();

        return $dataTable->render('pages.kurikulum.index', compact('prodis'));
    }

    public function create(): View
    {
        $prodis = Layanan::where('aktif', true)->orderBy('urutan')->get();

        return view('pages.kurikulum.create', compact('prodis'));
    }

    public function store(KurikulumRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        if ($request->filled('layanan_id')) {
            $prodi = Layanan::find($request->layanan_id);
            $data['prodi_nama'] = $prodi?->judul;
        }

        Kurikulum::create($data);

        if ($returnUrl = $this->resolveReturnUrl($request->input('return_to'))) {
            return redirect()->to($returnUrl)->with('success', 'Matakuliah kurikulum berhasil ditambahkan.');
        }

        return redirect()
            ->route('kurikulum.index')
            ->with('success', 'Matakuliah kurikulum berhasil ditambahkan.');
    }

    public function edit(Kurikulum $kurikulum): View
    {
        $prodis = Layanan::where('aktif', true)->orderBy('urutan')->get();

        return view('pages.kurikulum.edit', compact('kurikulum', 'prodis'));
    }

    public function update(KurikulumRequest $request, Kurikulum $kurikulum): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        if ($request->filled('layanan_id')) {
            $prodi = Layanan::find($request->layanan_id);
            $data['prodi_nama'] = $prodi?->judul;
        }

        // RPS kini memakai link Google Drive: file lama dilepas saat link diisi
        if (! empty($data['link_rps']) && $kurikulum->file_rps) {
            Storage::disk('public')->delete($kurikulum->file_rps);
            $data['file_rps'] = null;
        }

        $kurikulum->update($data);

        if ($returnUrl = $this->resolveReturnUrl($request->input('return_to'))) {
            return redirect()->to($returnUrl)->with('success', 'Matakuliah kurikulum berhasil diperbarui.');
        }

        return redirect()
            ->route('kurikulum.index')
            ->with('success', 'Matakuliah kurikulum berhasil diperbarui.');
    }

    public function downloadTemplate(KurikulumExcelService $excel): StreamedResponse
    {
        return $excel->downloadTemplate();
    }

    public function importExcel(Request $request, KurikulumExcelService $excel): RedirectResponse
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ], [
            'file_excel.required' => 'Pilih file Excel yang akan diimpor.',
            'file_excel.mimes' => 'File harus berformat Excel (.xlsx / .xls) atau CSV.',
            'file_excel.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        try {
            $report = $excel->import($request->file('file_excel'));
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('kurikulum.index')
                ->with('error', $e instanceof \RuntimeException ? $e->getMessage() : 'File tidak dapat dibaca. Pastikan memakai template import kurikulum (.xlsx).');
        }

        return redirect()->route('kurikulum.index')->with('import_report', $report);
    }

    public function destroy(Request $request, Kurikulum $kurikulum): RedirectResponse
    {
        if ($kurikulum->file_rps && Storage::disk('public')->exists($kurikulum->file_rps)) {
            Storage::disk('public')->delete($kurikulum->file_rps);
        }

        $kurikulum->delete();

        if ($returnUrl = $this->resolveReturnUrl($request->input('return_to'))) {
            return redirect()->to($returnUrl)->with('success', 'Matakuliah kurikulum berhasil dihapus.');
        }

        return redirect()
            ->route('kurikulum.index')
            ->with('success', 'Matakuliah kurikulum berhasil dihapus.');
    }
}
