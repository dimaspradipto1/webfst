<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\KalenderAkademik;
use App\Models\Layanan;
use App\Models\Saran;
use App\Models\Sarana;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Kotak masuk Saran & Masukan (per unit), tindak lanjut, dan rekap untuk AMI/IKU.
 * Admin & "Pengelola Saran" melihat semua; "Pengelola Prodi" hanya prodinya; laboran hanya lab-nya.
 */
class SaranController extends Controller
{
    /** Jumlah saran baru yang dapat dilihat pengguna (badge sidebar) */
    public static function jumlahBaru(): int
    {
        return Auth::check() ? Saran::untuk(Auth::user())->where('status', 'baru')->count() : 0;
    }

    private function izin(Saran $saran): void
    {
        abort_unless($saran->bolehDikelola(Auth::user()), 403, 'Saran ini bukan untuk unit yang Anda kelola.');
    }

    /** Daftar unit yang terlihat oleh pengguna (untuk filter) */
    private function unitTerlihat(): array
    {
        $u = Auth::user();
        $penuh = Saran::aksesPenuh($u);
        if ($penuh) {
            return [$penuh, Layanan::orderBy('id')->get(['id', 'judul']), Sarana::orderBy('urutan')->orderBy('nama')->get(['id', 'nama'])];
        }
        $jb = $u->jabatanAktif();
        $prodi = ($u->hasExactRole('prodi') ? $u->prodiKelolaan()->orderBy('layanans.id')->get(['layanans.id', 'judul']) : collect())
            ->concat($jb->flatMap->prodi)->unique('id')->sortBy('id')->values();
        $labs = ($u->hasExactRole('laboran') ? $u->laboratorium()->orderBy('nama')->get(['saranas.id', 'nama']) : collect())
            ->concat($jb->flatMap->labs)->unique('id')->sortBy('nama')->values();

        return [$penuh, $prodi, $labs];
    }

    /** Terapkan filter bersama (daftar & rekap) */
    private function filter(Request $request)
    {
        $q = Saran::untuk(Auth::user());
        if ($unit = $request->query('unit')) {
            [$t, $id] = array_pad(explode(':', $unit, 2), 2, null);
            match ($t) {
                'prodi' => $q->where('tujuan', 'prodi')->where('layanan_id', (int) $id),
                'lab' => $q->where('tujuan', 'lab')->where('sarana_id', (int) $id),
                'fakultas', 'umum' => $q->where('tujuan', $t),
                default => null,
            };
        }
        if ($request->query('tugas') === 'saya') {
            $q->whereIn('jabatan_id', Auth::user()->jabatanAktif()->pluck('id')->all() ?: [0]);
        } elseif ($request->filled('jabatan')) {
            $request->query('jabatan') === 'none' ? $q->whereNull('jabatan_id') : $q->where('jabatan_id', (int) $request->query('jabatan'));
        }
        foreach (['kategori', 'jenis', 'prioritas'] as $f) {
            if ($request->filled($f)) {
                $q->where($f, $request->query($f));
            }
        }

        return $q;
    }

    public function index(Request $request): View
    {
        [$penuh, $prodi, $labs] = $this->unitTerlihat();
        $status = array_key_exists($request->query('status'), Saran::STATUS) ? $request->query('status') : null;
        $s = trim((string) $request->query('q'));

        $base = $this->filter($request);
        $hitung = (clone $base)->selectRaw('status, count(*) n')->groupBy('status')->pluck('n', 'status');
        $lewatSla = (clone $base)->whereNull('dibalas_at')->whereIn('status', ['baru', 'diproses'])->where('created_at', '<', now()->subDays(Saran::SLA_HARI))->count();

        $items = (clone $base)->with('prodi:id,judul', 'lab:id,nama', 'jabatan:id,nama,singkatan')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($request->query('sla') === '1', fn ($q) => $q->whereNull('dibalas_at')->whereIn('status', ['baru', 'diproses'])->where('created_at', '<', now()->subDays(Saran::SLA_HARI)))
            ->when($s !== '', fn ($q) => $q->where(fn ($w) => $w->where('kode', 'like', "%{$s}%")->orWhere('judul', 'like', "%{$s}%")->orWhere('isi', 'like', "%{$s}%")->orWhere('kategori_lain', 'like', "%{$s}%")->orWhere('nama', 'like', "%{$s}%")))
            ->orderByRaw("CASE status WHEN 'baru' THEN 0 WHEN 'diproses' THEN 1 ELSE 2 END")
            ->orderByRaw("CASE prioritas WHEN 'tinggi' THEN 0 WHEN 'normal' THEN 1 ELSE 2 END")
            ->latest()->paginate(20)->withQueryString();

        $saya = Auth::user()->jabatanAktif();
        $tugasSaya = $saya->isEmpty() ? 0 : Saran::untuk(Auth::user())->whereIn('jabatan_id', $saya->pluck('id'))->whereIn('status', ['baru', 'diproses'])->count();
        $jabatans = $penuh ? Jabatan::where('is_active', true)->urut()->get(['id', 'nama', 'singkatan', 'grup']) : collect();

        return view('pages.saran.index', compact('items', 'hitung', 'status', 'penuh', 'prodi', 'labs', 'lewatSla', 'saya', 'tugasSaya', 'jabatans') + ['q' => $s]);
    }

    public function show(Saran $saran): View
    {
        $this->izin($saran);
        $saran->load('prodi', 'lab', 'pembalas', 'logs.user', 'jabatan.users:id,name');
        [$penuh, $prodi, $labs] = $this->unitTerlihat();

        $wa = null;
        if ($saran->wa_nomor) {
            $wa = 'https://wa.me/'.$saran->wa_nomor.'?text='.rawurlencode(
                "Yth. {$saran->nama_tampil},\n\nTerima kasih atas ".strtolower(Saran::JENIS[$saran->jenis][0])." Anda kepada Fakultas Sains dan Teknologi UIS (tiket {$saran->kode}: \"{$saran->judul}\")."
                .($saran->balasan ? "\n\nTanggapan kami:\n{$saran->balasan}" : "\n\nSaat ini sedang kami tindak lanjuti.")
                ."\n\nStatus dapat dilacak di ".route('homepage.saran.lacak', ['kode' => $saran->kode])."\n\nSalam,\nFST Universitas Ibnu Sina"
            );
        }

        $jabatans = $penuh ? Jabatan::where('is_active', true)->urut()->with('users:id,name')->get() : collect();

        return view('pages.saran.show', ['s' => $saran, 'penuh' => $penuh, 'prodi' => $prodi, 'labs' => $labs, 'wa' => $wa, 'jabatans' => $jabatans]);
    }

    public function update(Request $request, Saran $saran): RedirectResponse
    {
        $this->izin($saran);
        $penuh = Saran::aksesPenuh(Auth::user());
        // Isian editor TinyMCE disimpan sebagai teks polos (tanpa tag HTML)
        $request->merge([
            'balasan' => Saran::teksPolos($request->input('balasan')) ?: null,
            'catatan_internal' => Saran::teksPolos($request->input('catatan_internal')) ?: null,
        ]);
        $v = $request->validate([
            'status' => ['required', Rule::in(array_keys(Saran::STATUS))],
            'prioritas' => ['required', Rule::in(array_keys(Saran::PRIORITAS))],
            'balasan' => ['nullable', 'string', 'max:5000', Rule::requiredIf(fn () => $request->input('status') === 'selesai')],
            'catatan_internal' => ['nullable', 'string', 'max:3000'],
        ], ['balasan.required' => 'Tuliskan tanggapan resmi sebelum menandai saran sebagai Selesai.']);

        $uid = Auth::id();
        $data = ['status' => $v['status'], 'prioritas' => $v['prioritas'], 'catatan_internal' => $v['catatan_internal'] ?? null];
        $balasan = trim((string) ($v['balasan'] ?? ''));
        if ($balasan !== trim((string) $saran->balasan)) {
            $data['balasan'] = $balasan ?: null;
            if ($balasan) {
                $data['dibalas_oleh'] = $uid;
                $data['dibalas_at'] = $saran->dibalas_at ?? now(); // waktu tanggapan pertama (untuk SLA)
                if ($v['status'] === 'baru') {
                    $data['status'] = 'diproses';
                }
            }
        }
        if ($data['status'] === 'diproses' && ! $saran->diproses_at) {
            $data['diproses_at'] = now();
        }
        if ($data['status'] === 'selesai') {
            $data['selesai_at'] = $saran->selesai_at ?? now();
            $data['diproses_at'] = $saran->diproses_at ?? now();
        } elseif ($saran->status === 'selesai') {
            $data['selesai_at'] = null;
        }
        if ($penuh) {
            $data['tampil_publik'] = $request->boolean('tampil_publik') && $saran->izin_publik;
        }

        $lama = $saran->only(['status', 'prioritas', 'balasan', 'catatan_internal', 'tampil_publik']);
        $saran->update($data);

        if ($lama['status'] !== $saran->status) {
            $saran->catat('status', Saran::STATUS[$lama['status']][0].' → '.Saran::STATUS[$saran->status][0]);
        }
        if ($lama['prioritas'] !== $saran->prioritas) {
            $saran->catat('prioritas', Saran::PRIORITAS[$saran->prioritas]);
        }
        if (array_key_exists('balasan', $data) && $saran->balasan) {
            $saran->catat('balasan', $lama['balasan'] ? 'Tanggapan diperbarui' : 'Tanggapan resmi dikirim');
        }
        if (trim((string) $lama['catatan_internal']) !== trim((string) $saran->catatan_internal) && $saran->catatan_internal) {
            $saran->catat('catatan', $saran->catatan_internal);
        }
        if ($penuh && (bool) $lama['tampil_publik'] !== $saran->tampil_publik) {
            $saran->catat('publik', $saran->tampil_publik ? 'Ditampilkan di website' : 'Disembunyikan dari website');
        }

        return back()->with('success', 'Tindak lanjut saran '.$saran->kode.' disimpan.');
    }

    /** Pindahkan saran ke unit lain (hanya admin / Pengelola Saran) */
    /**
     * Disposisi: teruskan saran ke jabatan yang memiliki akun, sekaligus (opsional) koreksi unit tujuan.
     * Hanya pengelola (admin / Tata Usaha / akses penuh).
     */
    public function disposisi(Request $request, Saran $saran): RedirectResponse
    {
        abort_unless(Saran::aksesPenuh(Auth::user()), 403);
        $v = $request->validate([
            'jabatan_id' => ['nullable', Rule::exists('jabatans', 'id')->where('is_active', true)],
            'tujuan' => ['required', Rule::in(array_keys(Saran::TUJUAN))],
            'layanan_id' => ['nullable', 'required_if:tujuan,prodi', 'exists:layanans,id'],
            'sarana_id' => ['nullable', 'required_if:tujuan,lab', 'exists:saranas,id'],
            'alasan' => ['nullable', 'string', 'max:300'],
        ], [
            'layanan_id.required_if' => 'Pilih program studi.',
            'sarana_id.required_if' => 'Pilih laboratorium.',
            'jabatan_id.exists' => 'Jabatan tujuan tidak valid.',
        ]);

        $jabatan = filled($v['jabatan_id'] ?? null) ? Jabatan::withCount('users')->find($v['jabatan_id']) : null;
        if ($jabatan && $jabatan->users_count === 0) {
            return back()->withErrors(['jabatan_id' => 'Jabatan "'.$jabatan->nama.'" belum memiliki akun. Buat akunnya di menu Jabatan & Akun terlebih dahulu.']);
        }

        $unitLama = $saran->unit;
        $jabLama = $saran->jabatan_id;
        $saran->fill([
            'tujuan' => $v['tujuan'],
            'layanan_id' => $v['tujuan'] === 'prodi' ? $v['layanan_id'] : null,
            'sarana_id' => $v['tujuan'] === 'lab' ? $v['sarana_id'] : null,
            'jabatan_id' => $jabatan?->id,
        ]);
        if ($jabatan && $jabLama !== $jabatan->id) {
            $saran->disposisi_at = now();
        }
        if (! $saran->isDirty()) {
            return back()->with('success', 'Tidak ada perubahan disposisi.');
        }
        $saran->save();
        $saran->load('prodi', 'lab');

        $alasan = filled($v['alasan'] ?? null) ? ' — '.$v['alasan'] : '';
        if ($jabLama !== $saran->jabatan_id) {
            $saran->catat('disposisi', ($jabatan ? 'Diteruskan ke '.$jabatan->nama : 'Disposisi ditarik kembali (ditangani pengelola)').$alasan);
        }
        if ($unitLama !== $saran->unit) {
            $saran->catat('disposisi', 'Unit tujuan: '.$unitLama.' → '.$saran->unit.($jabLama === $saran->jabatan_id ? $alasan : ''));
        }

        return back()->with('success', $jabatan ? 'Saran diteruskan ke '.$jabatan->nama.'.' : 'Disposisi disimpan.');
    }

    public function lampiran(Saran $saran): StreamedResponse
    {
        $this->izin($saran);
        abort_unless($saran->lampiran && Storage::disk('local')->exists($saran->lampiran), 404);

        return Storage::disk('local')->response($saran->lampiran, $saran->kode.'.'.pathinfo($saran->lampiran, PATHINFO_EXTENSION), [
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; img-src 'self'; style-src 'unsafe-inline'",
        ]);
    }

    public function destroy(Saran $saran): RedirectResponse
    {
        abort_unless(Auth::user()->isAdmin(), 403, 'Hanya admin yang dapat menghapus saran.');
        if ($saran->lampiran) {
            Storage::disk('local')->delete($saran->lampiran);
        }
        $kode = $saran->kode;
        $saran->delete();

        return redirect()->route('saran.index')->with('success', "Saran {$kode} dihapus.");
    }

    /** Periode rekap: ?dari&sampai, atau ?ta=<id kalender>&sem=1|2, default TA berjalan */
    private function periode(Request $request): array
    {
        $tz = KalenderAkademik::TZ;
        if ($request->filled('dari') || $request->filled('sampai')) {
            $a = Carbon::parse($request->query('dari') ?: now($tz)->startOfYear()->toDateString(), $tz)->startOfDay();
            $b = Carbon::parse($request->query('sampai') ?: now($tz)->toDateString(), $tz)->endOfDay();

            return [$a, $b, $a->translatedFormat('j M Y').' – '.$b->translatedFormat('j M Y'), null, null];
        }
        $kal = $request->filled('ta') ? KalenderAkademik::find($request->query('ta')) : null;
        $sem = in_array((int) $request->query('sem'), [1, 2], true) ? (int) $request->query('sem') : null;
        if (! $kal) {
            $hit = Sarana::semesterPada(Carbon::parse(now($tz)->toDateString()));
            $kal = $hit[0][0] ?? KalenderAkademik::orderByDesc('id')->first();
        }
        if (! $kal) {
            $a = now($tz)->startOfYear();
            $b = now($tz)->endOfDay();

            return [$a, $b, 'Tahun '.$a->year, null, null];
        }
        if ($sem) {
            [$a, $b] = $kal->rentangSemester($sem);
            $label = 'Semester '.KalenderAkademik::namaSemester($sem).' '.$kal->label;
        } else {
            [$a] = $kal->rentangSemester(1);
            [, $b] = $kal->rentangSemester(2);
            $label = 'Tahun Akademik '.$kal->label;
        }

        return [Carbon::parse($a, $tz)->startOfDay(), Carbon::parse($b, $tz)->endOfDay(), $label, $kal, $sem];
    }

    public function rekap(Request $request): View|StreamedResponse
    {
        [$penuh, $prodi, $labs] = $this->unitTerlihat();
        [$a, $b, $label, $kal, $sem] = $this->periode($request);

        $rows = $this->filter($request)->with('prodi:id,judul', 'lab:id,nama')
            ->whereBetween('created_at', [$a->copy()->utc(), $b->copy()->utc()])->orderBy('created_at')->get();

        if ($request->query('format') === 'csv') {
            return $this->csv($rows, $label);
        }

        $valid = $rows->where('status', '!=', 'ditolak');
        $dibalas = $valid->whereNotNull('dibalas_at');
        $sla = $dibalas->filter(fn ($s) => $s->lama_tanggap <= Saran::SLA_HARI);
        $ringkas = [
            'total' => $rows->count(),
            'valid' => $valid->count(),
            'dibalas' => $dibalas->count(),
            'persen' => $valid->count() ? round($dibalas->count() / $valid->count() * 100, 1) : 0,
            'selesai' => $valid->where('status', 'selesai')->count(),
            'persen_selesai' => $valid->count() ? round($valid->where('status', 'selesai')->count() / $valid->count() * 100, 1) : 0,
            'rata_hari' => $dibalas->count() ? round($dibalas->avg('lama_tanggap'), 1) : null,
            'persen_sla' => $dibalas->count() ? round($sla->count() / $dibalas->count() * 100, 1) : null,
            'rating' => $valid->whereNotNull('rating')->avg('rating'),
            'n_rating' => $valid->whereNotNull('rating')->count(),
        ];

        $perUnit = $rows->groupBy(fn ($s) => $s->unit)->map(fn ($g) => [
            'total' => $g->count(),
            'baru' => $g->where('status', 'baru')->count(),
            'diproses' => $g->where('status', 'diproses')->count(),
            'selesai' => $g->where('status', 'selesai')->count(),
            'ditolak' => $g->where('status', 'ditolak')->count(),
            'rata_hari' => ($d = $g->whereNotNull('dibalas_at'))->count() ? round($d->avg('lama_tanggap'), 1) : null,
            'rating' => $g->whereNotNull('rating')->avg('rating'),
        ])->sortByDesc('total');
        $perKategori = $rows->countBy('kategori')->sortDesc();
        $perJenis = $rows->countBy('jenis');
        $perPelapor = $rows->countBy('status_pelapor')->sortDesc();
        $perBulan = $rows->groupBy(fn ($s) => $s->created_at->timezone(KalenderAkademik::TZ)->format('Y-m'))->map->count();
        $bulan = collect();
        for ($m = $a->copy()->startOfMonth(); $m->lte($b); $m->addMonth()) {
            $bulan[$m->format('Y-m')] = ['label' => $m->translatedFormat('M y'), 'n' => $perBulan[$m->format('Y-m')] ?? 0];
        }
        $daftarTa = KalenderAkademik::orderByDesc('id')->get();

        return view('pages.saran.rekap', compact('ringkas', 'perUnit', 'perKategori', 'perJenis', 'perPelapor', 'bulan', 'label', 'a', 'b', 'kal', 'sem', 'daftarTa', 'penuh', 'prodi', 'labs'));
    }

    private function csv($rows, string $label): StreamedResponse
    {
        $nama = 'rekap-saran-'.Str::slug($label).'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['Kode', 'Tanggal Masuk', 'Unit Tujuan', 'Jenis', 'Kategori', 'Kategori Lainnya', 'Judul', 'Isi', 'Pelapor', 'Status Pelapor', 'Status', 'Prioritas', 'Tanggapan', 'Tanggal Tanggapan', 'Lama Tanggap (hari)', 'Tanggal Selesai', 'Kepuasan (1-5)', 'Komentar Kepuasan'], ';');
            foreach ($rows as $s) {
                fputcsv($out, [
                    $s->kode,
                    $s->created_at->timezone(KalenderAkademik::TZ)->format('Y-m-d H:i'),
                    $s->unit,
                    Saran::JENIS[$s->jenis][0] ?? $s->jenis,
                    $s->kategori,
                    $s->kategori_lain,
                    $s->judul,
                    $s->isi,
                    $s->nama_tampil,
                    Saran::PELAPOR[$s->status_pelapor] ?? $s->status_pelapor,
                    Saran::STATUS[$s->status][0] ?? $s->status,
                    Saran::PRIORITAS[$s->prioritas] ?? $s->prioritas,
                    $s->balasan,
                    $s->dibalas_at?->timezone(KalenderAkademik::TZ)->format('Y-m-d H:i'),
                    $s->lama_tanggap !== null ? str_replace('.', ',', (string) $s->lama_tanggap) : '',
                    $s->selesai_at?->timezone(KalenderAkademik::TZ)->format('Y-m-d H:i'),
                    $s->rating,
                    $s->rating_komentar,
                ], ';');
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
