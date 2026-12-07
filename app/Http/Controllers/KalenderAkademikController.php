<?php

namespace App\Http\Controllers;

use App\Models\KalenderAkademik;
use App\Models\KalenderJenis;
use App\Models\KalenderKegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KalenderAkademikController extends Controller
{
    public function index(): View
    {
        $items = KalenderAkademik::withCount('kegiatan')->orderByDesc('tahun_mulai')->get();
        $berjalan = KalenderAkademik::berjalan($items->where('is_active', true)->values());

        return view('pages.kalender-akademik.index', compact('items', 'berjalan'));
    }

    public function create(): View
    {
        $lalu = KalenderAkademik::orderByDesc('tahun_mulai')->first();
        $tahun = $lalu ? $lalu->tahun_mulai + 1 : (int) now()->format('Y');
        // Usulan periode: TA sebelumnya digeser 1 tahun, atau bawaan Sep–Feb & Mar–Agu
        [$g1, $g2] = $lalu ? [$lalu->rentangSemester(1), $lalu->rentangSemester(2)] : [
            [Carbon::create($tahun - 1, 9, 1), Carbon::create($tahun, 2, 1)->endOfMonth()],
            [Carbon::create($tahun, 3, 1), Carbon::create($tahun, 8, 31)],
        ];
        $kalender = new KalenderAkademik([
            'tahun_mulai' => $tahun,
            'gasal_mulai' => $g1[0]->addYear(), 'gasal_selesai' => $g1[1]->addYear(),
            'genap_mulai' => $g2[0]->addYear(), 'genap_selesai' => $g2[1]->addYear(),
            'is_active' => true,
        ]);

        return view('pages.kalender-akademik.form', ['kalender' => $kalender, 'kegiatan' => collect(), 'peta' => []]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $kalender = KalenderAkademik::create($data);
        $tambah = $request->boolean('isi_libur') ? $kalender->isiLiburNasionalTetap() : 0;

        return redirect()->route('akademik.kalender.edit', $kalender)
            ->with('success', "Kalender Akademik {$kalender->label} dibuat" . ($tambah ? " ({$tambah} libur nasional bertanggal tetap ditambahkan)" : '') . '. Silakan tambahkan kegiatan akademik.');
    }

    public function edit(KalenderAkademik $kalender): View
    {
        $kegiatan = $kalender->kegiatan()->get();
        $peta = KalenderAkademik::petaHari($kegiatan);

        return view('pages.kalender-akademik.form', compact('kalender', 'kegiatan', 'peta'));
    }

    public function update(Request $request, KalenderAkademik $kalender): RedirectResponse
    {
        $data = $this->validated($request, $kalender);
        $kalender->update($data);

        return redirect()->route('akademik.kalender.edit', $kalender)->with('success', "Pengaturan Kalender Akademik {$kalender->label} disimpan.");
    }

    public function destroy(KalenderAkademik $kalender): RedirectResponse
    {
        if ($kalender->file_pdf) {
            Storage::disk('public')->delete($kalender->file_pdf);
        }
        $label = $kalender->label;
        $kalender->delete();

        return redirect()->route('akademik.kalender')->with('success', "Kalender Akademik {$label} dihapus.");
    }

    /** Toggle tampil di website (is_active). */
    public function toggle(KalenderAkademik $kalender): RedirectResponse
    {
        $kalender->update(['is_active' => ! $kalender->is_active]);

        return back()->with('success', "Kalender Akademik {$kalender->label} " . ($kalender->is_active ? 'diaktifkan dan tampil di website.' : 'dinonaktifkan (disembunyikan dari website).'));
    }

    public function isiLibur(KalenderAkademik $kalender): RedirectResponse
    {
        $n = $kalender->isiLiburNasionalTetap();

        return back()->with('success', $n ? "{$n} libur nasional bertanggal tetap ditambahkan. Libur keagamaan (Idul Fitri, Waisak, dst.) silakan tambahkan sesuai SKB 3 Menteri." : 'Semua libur nasional bertanggal tetap sudah ada.');
    }

    // ── Kegiatan ──

    public function storeKegiatan(Request $request, KalenderAkademik $kalender): RedirectResponse
    {
        $kalender->kegiatan()->create($this->validatedKegiatan($request, $kalender));

        return redirect()->route('akademik.kalender.edit', $kalender)->with('success', 'Kegiatan ditambahkan.')->withFragment('kegiatan');
    }

    public function updateKegiatan(Request $request, KalenderAkademik $kalender, KalenderKegiatan $kegiatan): RedirectResponse
    {
        abort_unless($kegiatan->kalender_akademik_id === $kalender->id, 404);
        $kegiatan->update($this->validatedKegiatan($request, $kalender));

        return redirect()->route('akademik.kalender.edit', $kalender)->with('success', 'Kegiatan diperbarui.')->withFragment('kegiatan');
    }

    public function destroyKegiatan(KalenderAkademik $kalender, KalenderKegiatan $kegiatan): RedirectResponse
    {
        abort_unless($kegiatan->kalender_akademik_id === $kalender->id, 404);
        $kegiatan->delete();

        return redirect()->route('akademik.kalender.edit', $kalender)->with('success', 'Kegiatan dihapus.')->withFragment('kegiatan');
    }

    // ── Keterangan warna (jenis kegiatan) ──

    public function jenis(): View
    {
        $items = KalenderJenis::orderBy('urutan')->orderBy('id')->get();
        $pakai = KalenderKegiatan::selectRaw('jenis, count(*) as n')->groupBy('jenis')->pluck('n', 'jenis');

        return view('pages.kalender-akademik.jenis', compact('items', 'pakai'));
    }

    public function simpanJenis(Request $request): RedirectResponse
    {
        $request->validate([
            'jenis' => ['nullable', 'array'],
            'jenis.*.nama' => ['required', 'string', 'max:100'],
            'jenis.*.warna' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'jenis.*.urutan' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'baru' => ['nullable', 'array', 'max:20'],
            'baru.*.nama' => ['nullable', 'string', 'max:100'],
            'baru.*.warna' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'baru.*.urutan' => ['nullable', 'integer', 'min:0', 'max:60000'],
        ], [
            'jenis.*.nama.required' => 'Nama keterangan tidak boleh kosong.',
            'jenis.*.warna.regex' => 'Format warna harus heksadesimal, contoh #9f1521.',
            'baru.*.warna.regex' => 'Format warna harus heksadesimal, contoh #9f1521.',
        ]);

        foreach ((array) $request->input('jenis', []) as $id => $row) {
            KalenderJenis::whereKey($id)->update([
                'nama' => trim($row['nama']),
                'warna' => strtoupper($row['warna']),
                'urutan' => (int) ($row['urutan'] ?? 0),
            ]);
        }
        $tambah = 0;
        foreach ((array) $request->input('baru', []) as $row) {
            $nama = trim((string) ($row['nama'] ?? ''));
            if ($nama === '') {
                continue;
            }
            $base = \Illuminate\Support\Str::slug($nama, '_') ?: 'jenis';
            $kode = $base;
            for ($i = 2; KalenderJenis::where('kode', $kode)->exists(); $i++) {
                $kode = $base . '_' . $i;
            }
            KalenderJenis::create(['kode' => substr($kode, 0, 40), 'nama' => $nama, 'warna' => strtoupper($row['warna'] ?? '#0E9384'), 'urutan' => (int) ($row['urutan'] ?? 999)]);
            $tambah++;
        }
        KalenderJenis::lupakan();

        return redirect()->route('akademik.kalender.jenis')->with('success', 'Keterangan warna disimpan' . ($tambah ? " ({$tambah} keterangan baru)" : '') . '.');
    }

    public function hapusJenis(KalenderJenis $jenis): RedirectResponse
    {
        $n = KalenderKegiatan::where('jenis', $jenis->kode)->count();
        if ($n > 0) {
            return back()->withErrors(['jenis' => "“{$jenis->nama}” masih dipakai {$n} kegiatan. Pindahkan kegiatan tersebut ke keterangan lain terlebih dahulu."]);
        }
        $jenis->delete();

        return back()->with('success', "Keterangan “{$jenis->nama}” dihapus.");
    }

    // ── Validasi ──

    private function validated(Request $request, ?KalenderAkademik $kalender = null): array
    {
        $data = $request->validate([
            'tahun_mulai' => ['required', 'integer', 'between:2000,2100', Rule::unique('kalender_akademiks', 'tahun_mulai')->ignore($kalender?->id)],
            'gasal_mulai' => ['required', 'date'],
            'gasal_selesai' => ['required', 'date', 'after:gasal_mulai'],
            'genap_mulai' => ['required', 'date', 'after:gasal_mulai'],
            'genap_selesai' => ['required', 'date', 'after:genap_mulai', 'after_or_equal:gasal_selesai'],
            'keterangan' => ['nullable', 'string'],
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'link_pdf' => ['nullable', 'url:http,https', 'max:500'],
            'link_pdf_en' => ['nullable', 'url:http,https', 'max:500'],
            'jadwal_rutin' => ['nullable', 'array', 'max:12'],
            'jadwal_rutin.*.judul' => ['nullable', 'string', 'max:80'],
            'jadwal_rutin.*.catatan' => ['nullable', 'string', 'max:150'],
            'jadwal_rutin.*.baris' => ['nullable', 'array', 'max:10'],
            'jadwal_rutin.*.baris.*.tanggal' => ['nullable', 'string', 'max:40'],
            'jadwal_rutin.*.baris.*.label' => ['nullable', 'string', 'max:80'],
        ], [
            'tahun_mulai.unique' => 'Kalender untuk tahun akademik tersebut sudah ada.',
            'gasal_mulai.required' => 'Tanggal mulai Semester Gasal wajib diisi.',
            'gasal_selesai.required' => 'Tanggal selesai Semester Gasal wajib diisi.',
            'genap_mulai.required' => 'Tanggal mulai Semester Genap wajib diisi.',
            'genap_selesai.required' => 'Tanggal selesai Semester Genap wajib diisi.',
            'gasal_selesai.after' => 'Tanggal selesai Semester Gasal harus setelah tanggal mulainya.',
            'genap_mulai.after' => 'Semester Genap harus dimulai setelah awal Semester Gasal.',
            'genap_selesai.after' => 'Tanggal selesai Semester Genap harus setelah tanggal mulainya.',
            'genap_selesai.after_or_equal' => 'Semester Genap harus berakhir setelah Semester Gasal berakhir.',
            'file_pdf.mimes' => 'File kalender harus berformat PDF.',
            'file_pdf.max' => 'Ukuran file PDF maksimal 10 MB.',
            'link_pdf.url' => 'Link PDF harus berupa tautan lengkap (https://...).',
            'link_pdf_en.url' => 'Link versi bahasa Inggris harus berupa tautan lengkap (https://...).',
        ]);
        $data += array_fill_keys(['keterangan', 'link_pdf', 'link_pdf_en'], null);

        $a = Carbon::parse($data['gasal_mulai']);
        if ($a->diffInMonths(Carbon::parse($data['genap_selesai'])) >= 18) {
            throw ValidationException::withMessages(['genap_selesai' => 'Periode satu tahun akademik maksimal 18 bulan.']);
        }
        // Kolom lama tetap diisi (kompatibilitas)
        $data['bulan_mulai'] = $a->month;
        $data['bulan_genap'] = Carbon::parse($data['genap_mulai'])->month;

        // Jadwal rutin bulanan: buang grup/baris kosong
        $data['jadwal_rutin'] = collect($data['jadwal_rutin'] ?? [])
            ->map(fn ($g) => [
                'judul' => trim((string) ($g['judul'] ?? '')),
                'catatan' => trim((string) ($g['catatan'] ?? '')),
                'baris' => collect($g['baris'] ?? [])
                    ->map(fn ($b) => ['tanggal' => trim((string) ($b['tanggal'] ?? '')), 'label' => trim((string) ($b['label'] ?? ''))])
                    ->filter(fn ($b) => $b['tanggal'] !== '' || $b['label'] !== '')->values()->all(),
            ])
            ->filter(fn ($g) => $g['judul'] !== '')->values()->all() ?: null;

        unset($data['file_pdf']);
        if ($request->hasFile('file_pdf')) {
            if ($kalender?->file_pdf) {
                Storage::disk('public')->delete($kalender->file_pdf);
            }
            $file = $request->file('file_pdf');
            $data['file_pdf'] = $file->store('akademik/kalender', 'public');
            $data['file_nama'] = $file->getClientOriginalName();
        } elseif ($kalender && $request->boolean('hapus_pdf') && $kalender->file_pdf) {
            Storage::disk('public')->delete($kalender->file_pdf);
            $data['file_pdf'] = null;
            $data['file_nama'] = null;
        }
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function validatedKegiatan(Request $request, KalenderAkademik $kalender): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', Rule::in(KalenderJenis::pluck('kode')->all())],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'nama.required' => 'Nama kegiatan wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);
        $data += ['tanggal_selesai' => null, 'keterangan' => null];
        $data['jenjang'] = 'semua';

        $a = Carbon::parse($data['tanggal_mulai']);
        $b = $data['tanggal_selesai'] ? Carbon::parse($data['tanggal_selesai']) : $a;
        if ($a->lt($kalender->mulai()) || $b->gt($kalender->selesai())) {
            throw ValidationException::withMessages([
                'tanggal_mulai' => "Tanggal kegiatan harus berada dalam periode TA {$kalender->label} ({$kalender->periode}).",
            ]);
        }
        if ($b->isSameDay($a)) {
            $data['tanggal_selesai'] = null;
        }

        return $data;
    }
}
