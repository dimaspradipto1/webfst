<?php

namespace App\Http\Controllers;

use App\Models\KalenderAkademik;
use App\Models\KalenderKegiatan;
use App\Models\LabPeminjaman;
use App\Models\Sarana;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Layanan publik laboratorium: ketersediaan ruang, pengajuan peminjaman,
 * pelacakan status dengan kode tiket, dan pembatalan oleh pemohon.
 */
class LabPublikController extends Controller
{
    public const JAM_BUKA = '07:00';
    public const JAM_TUTUP = '21:00';
    public const MIN_HARI = 1;   // paling cepat H-1
    public const MAKS_HARI = 60; // paling lambat 60 hari ke depan

    /** Halaman daftar seluruh laboratorium + status pemakaian saat ini */
    public function daftar(): View
    {
        $now = now(KalenderAkademik::TZ);
        $hariIni = self::hariIni();
        $jam = $now->format('H:i');
        $labs = Sarana::where('is_active', true)->with('images')->withSum(['inventaris as unit' => fn ($q) => $q->where('tampil_publik', true)], 'jumlah_baik')
            ->orderBy('urutan')->orderBy('nama')->get();

        $semester = Sarana::semesterPada($hariIni);
        foreach ($labs as $l) {
            // Jadwal praktikum semester berjalan (jumlah sesi/minggu)
            $l->sesi = collect($semester)->sum(fn ($ks) => $l->jadwal()->where('kalender_akademik_id', $ks[0]->id)->where('semester', $ks[1])->count());
            // Sedang dipakai sekarang? (praktikum atau peminjaman disetujui)
            $pakai = $l->jadwalPada($hariIni)->first(fn ($j) => substr($j->jam_mulai, 0, 5) <= $jam && $jam < substr($j->jam_selesai, 0, 5));
            $pinjam = $pakai ? null : $l->peminjaman()->where('status', 'disetujui')->whereDate('tanggal', $hariIni->toDateString())
                ->where('jam_mulai', '<=', $jam . ':00')->where('jam_selesai', '>', $jam . ':00')->first();
            $l->dipakai = $pakai ? 'Praktikum ' . $pakai->mata_kuliah . ' s.d. ' . substr($pakai->jam_selesai, 0, 5) : ($pinjam ? 'Dipinjam s.d. ' . substr($pinjam->jam_selesai, 0, 5) : null);
        }
        $kal = $semester[0][0] ?? null;
        $sem = $semester[0][1] ?? null;

        return view('layouts.frontend.laboratorium', compact('labs', 'kal', 'sem', 'now'));
    }

    private function lab(string $slug): Sarana
    {
        return Sarana::where('is_active', true)
            ->where(fn ($q) => $q->where('slug', $slug)->orWhere('id', ctype_digit($slug) ? (int) $slug : 0))
            ->firstOrFail();
    }

    private static function hariIni(): Carbon
    {
        return Carbon::parse(now(KalenderAkademik::TZ)->toDateString());
    }

    /** Hari libur (kegiatan jenis "libur" di Kalender Akademik) pada tanggal ini */
    private static function libur(Carbon $tgl): ?string
    {
        $k = KalenderKegiatan::where('jenis', 'libur')
            ->whereDate('tanggal_mulai', '<=', $tgl->toDateString())
            ->where(fn ($q) => $q->whereDate('tanggal_selesai', '>=', $tgl->toDateString())->orWhere(fn ($w) => $w->whereNull('tanggal_selesai')->whereDate('tanggal_mulai', $tgl->toDateString())))
            ->first();

        return $k?->nama;
    }

    /** Slot terpakai pada tanggal tertentu (untuk membantu pemohon memilih jam). */
    public function ketersediaan(Request $request, string $slug): JsonResponse
    {
        $lab = $this->lab($slug);
        $request->validate(['tanggal' => ['required', 'date_format:Y-m-d']]);
        $tgl = Carbon::parse($request->query('tanggal'));

        $slot = $lab->jadwalPada($tgl)->map(fn ($j) => ['mulai' => substr($j->jam_mulai, 0, 5), 'selesai' => substr($j->jam_selesai, 0, 5), 'label' => 'Praktikum ' . $j->mata_kuliah, 'jenis' => 'praktikum'])
            ->merge($lab->peminjaman()->aktif()->whereDate('tanggal', $tgl->toDateString())->orderBy('jam_mulai')->get()
                ->map(fn ($p) => ['mulai' => substr($p->jam_mulai, 0, 5), 'selesai' => substr($p->jam_selesai, 0, 5), 'label' => $p->status === 'disetujui' ? 'Sudah dipinjam' : 'Sedang diajukan', 'jenis' => $p->status]))
            ->sortBy('mulai')->values();

        return response()->json([
            'tanggal' => $tgl->translatedFormat('l, j F Y'),
            'libur' => self::libur($tgl),
            'minggu' => $tgl->isSunday(),
            'buka' => self::JAM_BUKA,
            'tutup' => self::JAM_TUTUP,
            'slot' => $slot,
        ]);
    }

    public function pinjam(Request $request, string $slug): RedirectResponse
    {
        $lab = $this->lab($slug);
        abort_unless($lab->bisa_dipinjam, 404);

        // Honeypot: bot mengisi kolom tersembunyi
        if (filled($request->input('website'))) {
            return back()->with('lab_ok', 'Pengajuan diterima.');
        }

        $min = self::hariIni()->addDays(self::MIN_HARI);
        $maks = self::hariIni()->addDays(self::MAKS_HARI);
        $v = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'jenis_pemohon' => ['required', Rule::in(array_keys(LabPeminjaman::JENIS))],
            'identitas' => ['required', 'string', 'max:40', 'regex:/^[A-Za-z0-9.\-\/ ]+$/'],
            'prodi' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:' . $min->toDateString(), 'before_or_equal:' . $maks->toDateString()],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'jumlah_peserta' => ['required', 'integer', 'min:1', 'max:' . ($lab->kapasitas ?: 500)],
            'keperluan' => ['required', 'string', 'min:10', 'max:1000'],
            'setuju' => ['accepted'],
        ], [
            'identitas.required' => 'NIM / NIDN / NIP wajib diisi.',
            'identitas.regex' => 'NIM / NIDN / NIP hanya berisi huruf, angka, titik, atau strip.',
            'no_hp.regex' => 'Nomor HP/WhatsApp tidak valid (contoh: 081234567890).',
            'tanggal.after_or_equal' => 'Peminjaman diajukan paling lambat H-' . self::MIN_HARI . ' (mulai ' . $min->translatedFormat('j F Y') . ').',
            'tanggal.before_or_equal' => 'Peminjaman paling jauh ' . self::MAKS_HARI . ' hari ke depan.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'jumlah_peserta.max' => 'Jumlah peserta melebihi kapasitas lab (' . ($lab->kapasitas ?: 500) . ' orang).',
            'keperluan.min' => 'Jelaskan keperluan minimal 10 karakter.',
            'setuju.accepted' => 'Anda harus menyetujui tata tertib laboratorium.',
        ]);

        $tgl = Carbon::parse($v['tanggal']);
        $err = [];
        if ($v['jam_mulai'] < self::JAM_BUKA || $v['jam_selesai'] > self::JAM_TUTUP) {
            $err['jam_mulai'] = 'Jam peminjaman antara ' . self::JAM_BUKA . '–' . self::JAM_TUTUP . ' WIB.';
        } elseif (Carbon::parse($v['jam_mulai'])->diffInMinutes(Carbon::parse($v['jam_selesai'])) > 8 * 60) {
            $err['jam_selesai'] = 'Durasi peminjaman maksimal 8 jam per pengajuan.';
        }
        if ($tgl->isSunday()) {
            $err['tanggal'] = 'Laboratorium tidak melayani peminjaman pada hari Minggu.';
        } elseif ($libur = self::libur($tgl)) {
            $err['tanggal'] = "Tanggal tersebut hari libur ({$libur}).";
        }
        if (! $err && ($bentrok = $lab->cekBentrok($tgl, $v['jam_mulai'], $v['jam_selesai']))) {
            $err['jam_mulai'] = $bentrok . ' Silakan pilih jam lain.';
        }
        $aktif = LabPeminjaman::where('status', 'menunggu')->where(fn ($q) => $q->where('no_hp', $v['no_hp'])->orWhere('identitas', $v['identitas']))->count();
        if ($aktif >= 3) {
            $err['no_hp'] = 'Anda masih memiliki 3 pengajuan yang menunggu persetujuan. Tunggu hingga diproses.';
        }
        if ($err) {
            throw ValidationException::withMessages($err);
        }

        $p = $lab->peminjaman()->create(array_merge($v, [
            'email' => $v['email'] ?? null,
            'prodi' => $v['prodi'] ?? null,
            'status' => 'menunggu',
            'ip' => $request->ip(),
        ]));
        $this->ingatTiket($p->kode);

        return redirect()->route('homepage.lab.tiket', $p->kode)
            ->with('lab_ok', 'Pengajuan peminjaman berhasil dikirim. Simpan kode tiket Anda: ' . $p->kode);
    }

    private function ingatTiket(string $kode): void
    {
        $t = session('lab_tiket', []);
        if (! in_array($kode, $t, true)) {
            $t[] = $kode;
        }
        session(['lab_tiket' => array_slice($t, -10)]);
    }

    private function bolehLihat(string $kode): bool
    {
        return in_array($kode, session('lab_tiket', []), true);
    }

    /** Halaman lacak pengajuan */
    public function cek(Request $request): View
    {
        $tiket = LabPeminjaman::with('sarana:id,nama,slug,icon')->whereIn('kode', session('lab_tiket', []))->latest()->get();

        return view('layouts.frontend.lab-peminjaman', ['mode' => 'cek', 'tiket' => $tiket, 'p' => null, 'kodeAwal' => $request->query('kode')]);
    }

    /** Verifikasi kode tiket + 4 digit terakhir nomor HP */
    public function verifikasi(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'kode' => ['required', 'string', 'max:20'],
            'hp4' => ['required', 'digits:4'],
        ], ['hp4.digits' => 'Masukkan 4 digit terakhir nomor HP yang didaftarkan.']);
        $kode = strtoupper(trim($v['kode']));
        $p = LabPeminjaman::where('kode', $kode)->first();
        if (! $p || substr(preg_replace('/\D/', '', $p->no_hp), -4) !== $v['hp4']) {
            throw ValidationException::withMessages(['kode' => 'Kode tiket atau nomor HP tidak cocok.']);
        }
        $this->ingatTiket($p->kode);

        return redirect()->route('homepage.lab.tiket', $p->kode);
    }

    public function tiket(string $kode): View|RedirectResponse
    {
        $kode = strtoupper($kode);
        if (! $this->bolehLihat($kode)) {
            return redirect()->route('homepage.lab.cek', ['kode' => $kode]);
        }
        $p = LabPeminjaman::with('sarana')->where('kode', $kode)->firstOrFail();
        $tiket = LabPeminjaman::with('sarana:id,nama,slug,icon')->whereIn('kode', session('lab_tiket', []))->latest()->get();

        return view('layouts.frontend.lab-peminjaman', ['mode' => 'tiket', 'tiket' => $tiket, 'p' => $p, 'kodeAwal' => null]);
    }

    public function batal(string $kode): RedirectResponse
    {
        $kode = strtoupper($kode);
        abort_unless($this->bolehLihat($kode), 403);
        $p = LabPeminjaman::where('kode', $kode)->firstOrFail();
        if (! in_array($p->status, LabPeminjaman::AKTIF, true) || $p->sudah_lewat) {
            return back()->with('lab_err', 'Pengajuan ini tidak dapat dibatalkan.');
        }
        $p->update(['status' => 'dibatalkan', 'catatan_admin' => trim(($p->catatan_admin ? $p->catatan_admin . "\n" : '') . 'Dibatalkan oleh pemohon.')]);

        return back()->with('lab_ok', 'Pengajuan ' . $p->kode . ' telah dibatalkan.');
    }
}
