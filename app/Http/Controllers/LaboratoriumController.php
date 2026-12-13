<?php

namespace App\Http\Controllers;

use App\Models\KalenderAkademik;
use App\Models\LabInventaris;
use App\Models\LabJadwal;
use App\Models\LabPeminjaman;
use App\Models\Layanan;
use App\Models\Sarana;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Admin Modul Laboratorium: pengaturan lab, jadwal praktikum, inventaris, peminjaman.
 * Admin mengelola semua lab; akun "laboran" hanya lab yang ditugaskan kepadanya.
 */
class LaboratoriumController extends Controller
{
    use \App\Http\Controllers\Concerns\KelolaGaleriSarana;

    private function izin(Sarana $sarana): void
    {
        abort_unless($sarana->bolehDikelola(auth()->user()), 403, 'Anda tidak ditugaskan mengelola laboratorium ini.');
    }

    private function labIds(): array
    {
        return Sarana::kelolaanUntuk(auth()->user())->pluck('id')->all();
    }

    public static function jumlahMenunggu(): int
    {
        $user = auth()->user();
        if (! $user) {
            return 0;
        }

        return LabPeminjaman::where('status', 'menunggu')
            ->when(! $user->isAdmin(), fn ($q) => $q->whereIn('sarana_id', Sarana::kelolaanUntuk($user)->pluck('id')))
            ->count();
    }

    // ── Ringkasan ──

    public function index(): View
    {
        $kal = KalenderAkademik::berjalan();
        $sem = $kal?->semesterSekarang() ?? 1;
        $labs = Sarana::kelolaanUntuk(auth()->user())
            ->withCount([
                'jadwal as jadwal_berjalan' => fn ($q) => $q->where('kalender_akademik_id', $kal?->id)->where('semester', $sem),
                'peminjaman as menunggu' => fn ($q) => $q->where('status', 'menunggu'),
                'peminjaman as mendatang' => fn ($q) => $q->where('status', 'disetujui')->whereDate('tanggal', '>=', now(KalenderAkademik::TZ)->toDateString()),
            ])
            ->withCount('images')
            ->withSum('inventaris as unit_baik', 'jumlah_baik')
            ->withSum('inventaris as unit_rr', 'jumlah_rusak_ringan')
            ->withSum('inventaris as unit_rb', 'jumlah_rusak_berat')
            ->with('pengelola:id,name')
            ->get();

        $antrian = LabPeminjaman::with('sarana:id,nama,icon')->whereIn('sarana_id', $labs->pluck('id'))
            ->where('status', 'menunggu')->orderBy('tanggal')->orderBy('jam_mulai')->limit(6)->get();

        return view('pages.laboratorium.index', compact('labs', 'antrian', 'kal', 'sem'));
    }

    // ── Pengaturan lab ──

    public function edit(Sarana $sarana): View
    {
        $this->izin($sarana);
        $sarana->load('pengelola:id,name,email');

        return view('pages.laboratorium.pengaturan', compact('sarana'));
    }

    public function update(Request $request, Sarana $sarana): RedirectResponse
    {
        $this->izin($sarana);
        $data = $request->validate([
            'kapasitas' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'jam_operasional' => ['nullable', 'string', 'max:150'],
            'kepala_lab' => ['nullable', 'string', 'max:150'],
            'laboran' => ['nullable', 'string', 'max:150'],
            'kontak_wa' => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'tata_tertib' => ['nullable', 'string', 'max:10000'],
        ], ['kontak_wa.regex' => 'Nomor WhatsApp hanya angka, 8–20 digit.']);
        $data += array_fill_keys(['kapasitas', 'lokasi', 'jam_operasional', 'kepala_lab', 'laboran', 'kontak_wa', 'email', 'tata_tertib'], null);
        $data['bisa_dipinjam'] = $request->boolean('bisa_dipinjam');
        $data['tata_tertib'] = self::bersihkanHtml($data['tata_tertib']);
        $sarana->update($data);

        return back()->with('success', "Pengaturan {$sarana->nama} disimpan.");
    }

    // ── Profil, konten & galeri (terpadu; dahulu di Konten Beranda › Sarana Kampus) ──

    public function create(): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('pages.laboratorium.profil', ['sarana' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $request->validate($this->aturanProfilSarana());
        $sarana = Sarana::create($this->dataProfil($request) + ['urutan' => (int) $request->input('urutan', Sarana::max('urutan') + 1)]);
        $n = $this->syncGallery($request, $sarana);

        return redirect()->route('lab.profil', $sarana)->with('success', "Laboratorium {$sarana->nama} ditambahkan" . ($n ? " beserta {$n} foto" : '') . '. Lengkapi pengaturan, jadwal & inventaris melalui tab di atas.');
    }

    public function profil(Sarana $sarana): View
    {
        $this->izin($sarana);
        $sarana->load('images');

        return view('pages.laboratorium.profil', compact('sarana'));
    }

    public function updateProfil(Request $request, Sarana $sarana): RedirectResponse
    {
        $this->izin($sarana);
        $request->validate($this->aturanProfilSarana());
        $data = $this->dataProfil($request);
        if (! auth()->user()->isAdmin()) {
            unset($data['is_active']); // tampil/sembunyi lab hanya oleh admin
        } else {
            $data['urutan'] = (int) $request->input('urutan', $sarana->urutan);
        }
        $sarana->update($data);
        $n = $this->syncGallery($request, $sarana);

        return redirect()->route('lab.profil', $sarana)->with('success', "Profil {$sarana->nama} disimpan" . ($n ? " ({$n} foto baru)" : '') . '.');
    }

    public function destroy(Sarana $sarana): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $nama = $sarana->nama;
        $this->hapusSarana($sarana);

        return redirect()->route('lab.index')->with('success', "Laboratorium {$nama} dihapus.");
    }

    private function dataProfil(Request $request): array
    {
        return [
            'icon' => trim($request->input('icon')) ?: 'bi-cpu',
            'nama' => trim($request->input('nama')),
            'deskripsi' => self::bersihkanHtml($request->input('deskripsi')),
            'konten' => self::bersihkanHtml($request->input('konten')),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /** Kosongkan isian editor yang hanya berisi tag kosong (mis. "<p>&nbsp;</p>") */
    public static function bersihkanHtml(?string $html): ?string
    {
        $html = trim((string) $html);
        $teks = trim(str_replace("\u{a0}", ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return $teks === '' && ! str_contains($html, '<img') ? null : $html;
    }

    // ── Jadwal praktikum ──

    /** TA & semester yang dipilih (bawaan: yang sedang berjalan) */
    private function periode(Request $request): array
    {
        $daftar = KalenderAkademik::orderByDesc('tahun_mulai')->get();
        $kal = $daftar->firstWhere('id', (int) $request->query('ta')) ?? KalenderAkademik::berjalan($daftar) ?? $daftar->first();
        $sem = in_array((int) $request->query('sem'), [1, 2], true) ? (int) $request->query('sem') : ($kal?->semesterSekarang() ?? 1);

        return [$daftar, $kal, $sem];
    }

    public function jadwal(Request $request, Sarana $sarana): View
    {
        $this->izin($sarana);
        [$daftar, $kal, $sem] = $this->periode($request);
        $items = $sarana->jadwal()->where('kalender_akademik_id', $kal?->id)->where('semester', $sem)->get();
        $prodi = Layanan::orderBy('id')->pluck('judul');
        $labs = Sarana::kelolaanUntuk(auth()->user())->get(['id', 'nama']);

        // Sumber salin: periode lain yang punya jadwal
        $sumber = LabJadwal::where('sarana_id', $sarana->id)
            ->selectRaw('kalender_akademik_id, semester, count(*) as n')->groupBy('kalender_akademik_id', 'semester')->get()
            ->reject(fn ($r) => $r->kalender_akademik_id == $kal?->id && $r->semester == $sem)
            ->map(function ($r) use ($daftar) {
                $k = $daftar->firstWhere('id', $r->kalender_akademik_id);

                return ['ta' => $r->kalender_akademik_id, 'sem' => $r->semester, 'n' => $r->n, 'label' => ($k ? 'TA ' . $k->label : 'Tanpa TA') . ' · ' . KalenderAkademik::namaSemester($r->semester)];
            })->values();

        return view('pages.laboratorium.jadwal', compact('sarana', 'daftar', 'kal', 'sem', 'items', 'prodi', 'labs', 'sumber'));
    }

    private function validatedJadwal(Request $request, Sarana $sarana, ?LabJadwal $jadwal = null): array
    {
        $data = $request->validate([
            'kalender_akademik_id' => ['required', 'exists:kalender_akademiks,id'],
            'semester' => ['required', Rule::in([1, 2])],
            'hari' => ['required', 'integer', 'between:1,7'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'mata_kuliah' => ['required', 'string', 'max:150'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'prodi' => ['nullable', 'string', 'max:100'],
            'dosen' => ['nullable', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'mata_kuliah.required' => 'Mata kuliah / kegiatan wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);
        $data += array_fill_keys(['kelas', 'prodi', 'dosen', 'keterangan'], null);

        $bentrok = $sarana->jadwal()
            ->where('kalender_akademik_id', $data['kalender_akademik_id'])->where('semester', $data['semester'])->where('hari', $data['hari'])
            ->when($jadwal, fn ($q) => $q->whereKeyNot($jadwal->id))
            ->where('jam_mulai', '<', $data['jam_selesai'] . ':00')->where('jam_selesai', '>', $data['jam_mulai'] . ':00')
            ->first();
        if ($bentrok) {
            throw ValidationException::withMessages(['jam_mulai' => "Bentrok dengan {$bentrok->mata_kuliah}" . ($bentrok->kelas ? " ({$bentrok->kelas})" : '') . " pukul {$bentrok->jam}."]);
        }

        return $data;
    }

    public function storeJadwal(Request $request, Sarana $sarana): RedirectResponse
    {
        $this->izin($sarana);
        $data = $this->validatedJadwal($request, $sarana);
        $sarana->jadwal()->create($data);

        return redirect()->route('lab.jadwal', [$sarana, 'ta' => $data['kalender_akademik_id'], 'sem' => $data['semester']])->with('success', 'Jadwal ditambahkan.');
    }

    public function updateJadwal(Request $request, Sarana $sarana, LabJadwal $jadwal): RedirectResponse
    {
        $this->izin($sarana);
        abort_unless($jadwal->sarana_id === $sarana->id, 404);
        $data = $this->validatedJadwal($request, $sarana, $jadwal);
        $jadwal->update($data);

        return redirect()->route('lab.jadwal', [$sarana, 'ta' => $data['kalender_akademik_id'], 'sem' => $data['semester']])->with('success', 'Jadwal diperbarui.');
    }

    public function destroyJadwal(Sarana $sarana, LabJadwal $jadwal): RedirectResponse
    {
        $this->izin($sarana);
        abort_unless($jadwal->sarana_id === $sarana->id, 404);
        $jadwal->delete();

        return back()->with('success', 'Jadwal dihapus.');
    }

    /** Salin seluruh jadwal dari periode lain ke periode yang sedang dibuka (lewati yang bentrok). */
    public function salinJadwal(Request $request, Sarana $sarana): RedirectResponse
    {
        $this->izin($sarana);
        $v = $request->validate([
            'dari_ta' => ['nullable', 'integer'], 'dari_sem' => ['required', Rule::in([1, 2])],
            'ke_ta' => ['required', 'exists:kalender_akademiks,id'], 'ke_sem' => ['required', Rule::in([1, 2])],
        ]);
        $ada = $sarana->jadwal()->where('kalender_akademik_id', $v['ke_ta'])->where('semester', $v['ke_sem'])->get();
        $n = 0;
        $lewati = 0;
        $sumber = $sarana->jadwal()->where('semester', $v['dari_sem'])
            ->when($v['dari_ta'] ?? null, fn ($q, $ta) => $q->where('kalender_akademik_id', $ta), fn ($q) => $q->whereNull('kalender_akademik_id'))->get();
        foreach ($sumber as $j) {
            $tabrak = $ada->first(fn ($x) => $x->hari === $j->hari && $x->jam_mulai < $j->jam_selesai && $x->jam_selesai > $j->jam_mulai);
            if ($tabrak) {
                $lewati++;

                continue;
            }
            $baru = $sarana->jadwal()->create(array_merge($j->only(['hari', 'jam_mulai', 'jam_selesai', 'mata_kuliah', 'kelas', 'prodi', 'dosen', 'keterangan']), ['kalender_akademik_id' => $v['ke_ta'], 'semester' => $v['ke_sem']]));
            $ada->push($baru);
            $n++;
        }

        return redirect()->route('lab.jadwal', [$sarana, 'ta' => $v['ke_ta'], 'sem' => $v['ke_sem']])
            ->with('success', "{$n} jadwal disalin" . ($lewati ? ", {$lewati} dilewati karena bentrok" : '') . '.');
    }

    // ── Inventaris ──

    public function inventaris(Request $request, Sarana $sarana): View
    {
        $this->izin($sarana);
        $kat = $request->query('kategori');
        $q = trim((string) $request->query('q'));
        $semua = $sarana->inventaris()->get();
        $items = $semua->when($kat, fn ($c) => $c->where('kategori', $kat))
            ->when($q !== '', fn ($c) => $c->filter(fn ($i) => stripos($i->nama . ' ' . $i->kode . ' ' . $i->spesifikasi, $q) !== false))->values();
        $stat = [
            'jenis' => $semua->count(),
            'baik' => $semua->sum('jumlah_baik'),
            'rr' => $semua->sum('jumlah_rusak_ringan'),
            'rb' => $semua->sum('jumlah_rusak_berat'),
        ];
        $stat['total'] = $stat['baik'] + $stat['rr'] + $stat['rb'];
        $labs = Sarana::kelolaanUntuk(auth()->user())->get(['id', 'nama']);

        return view('pages.laboratorium.inventaris', compact('sarana', 'items', 'stat', 'kat', 'q', 'labs', 'semua'));
    }

    private function validatedInventaris(Request $request): array
    {
        $data = $request->validate([
            'kode' => ['nullable', 'string', 'max:50'],
            'kategori' => ['required', Rule::in(LabInventaris::KATEGORI)],
            'nama' => ['required', 'string', 'max:150'],
            'spesifikasi' => ['nullable', 'string', 'max:2000'],
            'jumlah_baik' => ['required', 'integer', 'min:0', 'max:60000'],
            'jumlah_rusak_ringan' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'jumlah_rusak_berat' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'satuan' => ['nullable', 'string', 'max:20'],
            'tahun_pengadaan' => ['nullable', 'integer', 'between:1990,' . (now()->year + 1)],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:60000'],
        ], ['nama.required' => 'Nama barang wajib diisi.']);
        $data['jumlah_rusak_ringan'] = (int) ($data['jumlah_rusak_ringan'] ?? 0);
        $data['jumlah_rusak_berat'] = (int) ($data['jumlah_rusak_berat'] ?? 0);
        $data['satuan'] = $data['satuan'] ?: 'unit';
        $data['urutan'] = (int) ($data['urutan'] ?? 0);
        $data += array_fill_keys(['kode', 'spesifikasi', 'tahun_pengadaan', 'keterangan'], null);
        $data['tampil_publik'] = $request->boolean('tampil_publik');

        return $data;
    }

    public function storeInventaris(Request $request, Sarana $sarana): RedirectResponse
    {
        $this->izin($sarana);
        $sarana->inventaris()->create($this->validatedInventaris($request));

        return back()->with('success', 'Inventaris ditambahkan.');
    }

    public function updateInventaris(Request $request, Sarana $sarana, LabInventaris $inventaris): RedirectResponse
    {
        $this->izin($sarana);
        abort_unless($inventaris->sarana_id === $sarana->id, 404);
        $inventaris->update($this->validatedInventaris($request));

        return back()->with('success', 'Inventaris diperbarui.');
    }

    public function destroyInventaris(Sarana $sarana, LabInventaris $inventaris): RedirectResponse
    {
        $this->izin($sarana);
        abort_unless($inventaris->sarana_id === $sarana->id, 404);
        $inventaris->delete();

        return back()->with('success', 'Inventaris dihapus.');
    }

    // ── Peminjaman ──

    public function peminjaman(Request $request): View
    {
        $ids = $this->labIds();
        $status = array_key_exists((string) $request->query('status'), LabPeminjaman::STATUS) ? $request->query('status') : null;
        $lab = in_array((int) $request->query('lab'), $ids, true) ? (int) $request->query('lab') : null;
        $q = trim((string) $request->query('q'));
        $waktu = in_array($request->query('waktu'), ['mendatang', 'lewat'], true) ? $request->query('waktu') : null;
        $today = now(KalenderAkademik::TZ)->toDateString();

        $base = LabPeminjaman::whereIn('sarana_id', $lab ? [$lab] : $ids);
        $hitung = (clone $base)->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');
        $items = (clone $base)->with('sarana:id,nama,icon')
            ->when($status, fn ($w) => $w->where('status', $status))
            ->when($waktu === 'mendatang', fn ($w) => $w->whereDate('tanggal', '>=', $today))
            ->when($waktu === 'lewat', fn ($w) => $w->whereDate('tanggal', '<', $today))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('kode', 'like', "%{$q}%")->orWhere('nama', 'like', "%{$q}%")->orWhere('identitas', 'like', "%{$q}%")))
            ->orderByRaw("FIELD(status, 'menunggu') DESC")
            ->orderBy('tanggal', $status === 'menunggu' || $waktu === 'mendatang' ? 'asc' : 'desc')->orderBy('jam_mulai')
            ->paginate(20)->withQueryString();
        $labs = Sarana::whereIn('id', $ids)->orderBy('urutan')->get(['id', 'nama']);

        return view('pages.laboratorium.peminjaman', compact('items', 'hitung', 'status', 'lab', 'q', 'waktu', 'labs'));
    }

    public function showPeminjaman(LabPeminjaman $peminjaman): View
    {
        $this->izin($peminjaman->sarana);
        $peminjaman->load('sarana', 'pemroses:id,name');
        $bentrok = in_array($peminjaman->status, LabPeminjaman::AKTIF, true)
            ? $peminjaman->sarana->cekBentrok($peminjaman->tanggal->copy(), substr($peminjaman->jam_mulai, 0, 5), substr($peminjaman->jam_selesai, 0, 5), $peminjaman->id)
            : null;
        $lainHariItu = LabPeminjaman::where('sarana_id', $peminjaman->sarana_id)->whereKeyNot($peminjaman->id)
            ->whereDate('tanggal', $peminjaman->tanggal->toDateString())->aktif()->orderBy('jam_mulai')->get();
        $jadwalHariItu = $peminjaman->sarana->jadwalPada($peminjaman->tanggal->copy());

        return view('pages.laboratorium.peminjaman-show', compact('peminjaman', 'bentrok', 'lainHariItu', 'jadwalHariItu'));
    }

    public function statusPeminjaman(Request $request, LabPeminjaman $peminjaman): RedirectResponse
    {
        $this->izin($peminjaman->sarana);
        $v = $request->validate([
            'status' => ['required', Rule::in(['disetujui', 'ditolak', 'selesai', 'dibatalkan', 'menunggu'])],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);
        if ($v['status'] === 'ditolak' && trim((string) ($v['catatan_admin'] ?? '')) === '') {
            throw ValidationException::withMessages(['catatan_admin' => 'Tuliskan alasan penolakan agar pemohon mengetahuinya.']);
        }
        if ($v['status'] === 'disetujui') {
            $bentrok = $peminjaman->sarana->cekBentrok($peminjaman->tanggal->copy(), substr($peminjaman->jam_mulai, 0, 5), substr($peminjaman->jam_selesai, 0, 5), $peminjaman->id);
            // Bentrok dengan peminjaman lain yang juga masih "menunggu" tidak menghalangi; yang disetujui & jadwal praktikum menghalangi
            $tabrakSetuju = $peminjaman->sarana->peminjaman()->where('status', 'disetujui')->whereKeyNot($peminjaman->id)
                ->whereDate('tanggal', $peminjaman->tanggal->toDateString())
                ->where('jam_mulai', '<', $peminjaman->jam_selesai)->where('jam_selesai', '>', $peminjaman->jam_mulai)->exists();
            $tabrakJadwal = $peminjaman->sarana->jadwalPada($peminjaman->tanggal->copy())
                ->first(fn ($j) => $j->jam_mulai < $peminjaman->jam_selesai && $j->jam_selesai > $peminjaman->jam_mulai);
            if ($bentrok && ($tabrakSetuju || $tabrakJadwal)) {
                throw ValidationException::withMessages(['status' => 'Tidak dapat disetujui: ' . $bentrok]);
            }
        }
        $peminjaman->update([
            'status' => $v['status'],
            'catatan_admin' => $v['catatan_admin'] ?? $peminjaman->catatan_admin,
            'diproses_oleh' => auth()->id(),
            'diproses_at' => now(),
        ]);

        return back()->with('success', "Status peminjaman {$peminjaman->kode} diubah menjadi \"{$peminjaman->label_status}\".");
    }

    public function destroyPeminjaman(LabPeminjaman $peminjaman): RedirectResponse
    {
        $this->izin($peminjaman->sarana);
        $kode = $peminjaman->kode;
        $peminjaman->delete();

        return redirect()->route('lab.peminjaman')->with('success', "Peminjaman {$kode} dihapus.");
    }
}
