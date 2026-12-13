<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Saran;
use App\Models\Sarana;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Kotak Saran & Masukan publik: kirim saran (boleh anonim), lacak dengan kode tiket + PIN,
 * beri penilaian atas tanggapan, dan lihat saran yang telah ditanggapi.
 */
class SaranPublikController extends Controller
{
    /** Waktu minimal (detik) mengisi form — pengiriman lebih cepat dianggap bot */
    private const MIN_DETIK = 4;

    private function captcha(): string
    {
        $a = random_int(2, 15);
        $b = random_int(1, 9);
        [$q, $ans] = random_int(0, 1) && $a > $b ? ["{$a} − {$b} = ?", $a - $b] : ["{$a} + {$b} = ?", $a + $b];
        session(['saran_captcha_q' => $q, 'saran_captcha_a' => (string) $ans]);

        return $q;
    }

    public function index(Request $request): View
    {
        $prodi = Layanan::orderBy('id')->get(['id', 'judul', 'slug']);
        $labs = Sarana::where('is_active', true)->orderBy('urutan')->orderBy('nama')->get(['id', 'nama', 'slug']);

        // Prefill dari tautan "Beri saran" di halaman prodi/lab: ?tujuan=prodi&unit=teknik-informatika
        $preTujuan = array_key_exists($request->query('tujuan'), Saran::TUJUAN) ? $request->query('tujuan') : null;
        $preUnit = null;
        if ($preTujuan === 'prodi') {
            $preUnit = $prodi->firstWhere('slug', $request->query('unit'))?->id;
        } elseif ($preTujuan === 'lab') {
            $preUnit = $labs->firstWhere('slug', $request->query('unit'))?->id;
        }

        $fTujuan = array_key_exists($request->query('lihat'), Saran::TUJUAN) ? $request->query('lihat') : null;
        $publik = Saran::publik()->with('prodi:id,judul', 'lab:id,nama')
            ->when($fTujuan, fn ($q) => $q->where('tujuan', $fTujuan))
            ->latest('dibalas_at')->paginate(6, ['*'], 'hal')->withQueryString()->fragment('ditanggapi');

        // Transparansi kinerja 12 bulan terakhir
        $periode = Saran::where('created_at', '>=', now()->subYear())->where('status', '!=', 'ditolak');
        $total = (clone $periode)->count();
        $dibalas = (clone $periode)->whereNotNull('dibalas_at')->get(['created_at', 'dibalas_at']);
        $statistik = [
            'total' => $total,
            'persen' => $total ? round($dibalas->count() / $total * 100) : null,
            'hari' => $dibalas->count() ? round($dibalas->avg(fn ($s) => $s->created_at->diffInMinutes($s->dibalas_at) / 1440), 1) : null,
            'puas' => (clone $periode)->whereNotNull('rating')->avg('rating'),
        ];

        if (! session('saran_form_at')) {
            session(['saran_form_at' => now()->timestamp]);
        }

        return view('layouts.frontend.saran', [
            'prodi' => $prodi, 'labs' => $labs, 'preTujuan' => $preTujuan, 'preUnit' => $preUnit,
            'publik' => $publik, 'fTujuan' => $fTujuan, 'statistik' => $statistik,
            // Sinkronisasi live (fetch latar) tidak boleh mengganti soal yang sedang dijawab pengguna
            'captchaQuestion' => $request->header('X-Requested-With') === 'LiveSync' && session('saran_captcha_q') ? session('saran_captcha_q') : $this->captcha(),
        ]);
    }

    public function captchaRefresh(): JsonResponse
    {
        return response()->json(['question' => $this->captcha()])->header('Cache-Control', 'no-store');
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot & waktu pengisian minimum → diam-diam abaikan bot
        $mulai = (int) session('saran_form_at');
        if (filled($request->input('website')) || ($mulai && now()->timestamp - $mulai < self::MIN_DETIK)) {
            return redirect()->route('homepage.saran')->with('saran_ok', 'Terima kasih, saran Anda telah kami terima.');
        }

        $anonim = $request->boolean('anonim');
        // Uraian dari editor TinyMCE disimpan sebagai teks polos (tanpa tag HTML)
        $request->merge(['isi' => Saran::teksPolos($request->input('isi')), 'kategori_lain' => trim((string) $request->input('kategori_lain')) ?: null]);
        $v = $request->validate([
            'tujuan' => ['required', Rule::in(array_keys(Saran::TUJUAN))],
            'layanan_id' => ['nullable', 'required_if:tujuan,prodi', 'exists:layanans,id'],
            'sarana_id' => ['nullable', 'required_if:tujuan,lab', 'exists:saranas,id'],
            'jenis' => ['required', Rule::in(array_keys(Saran::JENIS))],
            'kategori' => ['required', Rule::in(Saran::KATEGORI)],
            'kategori_lain' => ['nullable', 'required_if:kategori,Lainnya', 'string', 'max:60'],
            'judul' => ['required', 'string', 'min:5', 'max:150'],
            'isi' => ['required', 'string', 'min:20', 'max:3000'],
            'lampiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
            'status_pelapor' => ['required', Rule::in(array_keys(Saran::PELAPOR))],
            'nama' => [$anonim ? 'nullable' : 'required', 'string', 'max:150'],
            'identitas' => ['nullable', 'string', 'max:40', 'regex:/^[A-Za-z0-9.\-\/ ]+$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'no_hp' => ['nullable', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'captcha' => ['required', 'string'],
        ], [
            'layanan_id.required_if' => 'Pilih program studi yang dituju.',
            'sarana_id.required_if' => 'Pilih laboratorium yang dituju.',
            'kategori_lain.required_if' => 'Tuliskan kategori lainnya.',
            'kategori_lain.max' => 'Kategori lainnya maksimal 60 karakter.',
            'isi.required' => 'Uraian saran/masukan wajib diisi.',
            'isi.max' => 'Uraian maksimal 3000 karakter.',
            'judul.min' => 'Judul minimal 5 karakter.',
            'isi.min' => 'Uraikan saran/masukan Anda minimal 20 karakter agar dapat ditindaklanjuti.',
            'lampiran.mimes' => 'Lampiran harus berupa gambar (JPG/PNG/WEBP) atau PDF.',
            'lampiran.max' => 'Ukuran lampiran maksimal 2 MB.',
            'nama.required' => 'Nama wajib diisi, atau centang "Kirim sebagai anonim".',
            'identitas.regex' => 'NIM / NIP hanya berisi huruf, angka, titik, atau strip.',
            'no_hp.regex' => 'Nomor HP/WhatsApp tidak valid (contoh: 081234567890).',
            'captcha.required' => 'Jawab soal verifikasi.',
        ]);

        if (trim($v['captcha']) !== (string) session('saran_captcha_a')) {
            $this->captcha();
            throw ValidationException::withMessages(['captcha' => 'Jawaban verifikasi salah. Silakan coba lagi.']);
        }
        if (preg_match_all('~https?://|www\.~i', $v['isi'] . ' ' . $v['judul']) > 2) {
            throw ValidationException::withMessages(['isi' => 'Terlalu banyak tautan dalam pesan.']);
        }
        // Cegah kiriman ganda (klik dua kali / kirim ulang)
        if (Saran::where('ip', $request->ip())->where('judul', $v['judul'])->where('created_at', '>=', now()->subMinutes(30))->exists()) {
            throw ValidationException::withMessages(['judul' => 'Saran dengan judul yang sama baru saja Anda kirim.']);
        }

        $pin = Saran::buatPin();
        $data = [
            'tujuan' => $v['tujuan'],
            'layanan_id' => $v['tujuan'] === 'prodi' ? $v['layanan_id'] : null,
            'sarana_id' => $v['tujuan'] === 'lab' ? $v['sarana_id'] : null,
            'jenis' => $v['jenis'],
            'kategori' => $v['kategori'],
            'kategori_lain' => $v['kategori'] === 'Lainnya' ? $v['kategori_lain'] : null,
            'judul' => trim($v['judul']),
            'isi' => trim($v['isi']),
            'anonim' => $anonim,
            'status_pelapor' => $v['status_pelapor'],
            // Anonim: identitas tidak disimpan sama sekali
            'nama' => $anonim ? null : $v['nama'],
            'identitas' => $anonim ? null : ($v['identitas'] ?? null),
            'email' => $anonim ? null : ($v['email'] ?? null),
            'no_hp' => $anonim ? null : ($v['no_hp'] ?? null),
            'izin_publik' => $request->boolean('izin_publik'),
            'status' => 'baru',
            'prioritas' => $v['jenis'] === 'keluhan' ? 'tinggi' : 'normal',
            'pin_hash' => Hash::make($pin),
            'ip' => $request->ip(),
        ];
        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('saran/' . now()->format('Y/m'), 'local');
        }

        $s = Saran::create($data);
        $s->catat('dibuat', 'Dikirim melalui website' . ($anonim ? ' (anonim)' : ''), null);
        session()->forget(['saran_captcha_q', 'saran_captcha_a', 'saran_form_at']);
        $this->ingat($s->kode);

        // PIN ditampilkan selama 30 menit di sesi ini (tetap terlihat walau halaman diperbarui otomatis)
        session(['saran_pin_baru' => ['kode' => $s->kode, 'pin' => $pin, 'sampai' => now()->addMinutes(30)->timestamp]]);

        return redirect()->route('homepage.saran.tiket', $s->kode);
    }

    private function ingat(string $kode): void
    {
        $t = session('saran_tiket', []);
        if (! in_array($kode, $t, true)) {
            $t[] = $kode;
        }
        session(['saran_tiket' => array_slice($t, -10)]);
    }

    private function milikSesi(string $kode): bool
    {
        return in_array($kode, session('saran_tiket', []), true);
    }

    private function tiketSesi()
    {
        return Saran::with('prodi:id,judul', 'lab:id,nama')->whereIn('kode', session('saran_tiket', []))->latest()->get();
    }

    public function lacak(Request $request): View
    {
        return view('layouts.frontend.saran-tiket', ['s' => null, 'tiket' => $this->tiketSesi(), 'kodeAwal' => $request->query('kode')]);
    }

    public function verifikasi(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'kode' => ['required', 'string', 'max:20'],
            'pin' => ['required', 'digits:6'],
        ], ['pin.digits' => 'PIN terdiri dari 6 angka.']);
        $s = Saran::where('kode', strtoupper(trim($v['kode'])))->first();
        if (! $s || ! Hash::check($v['pin'], $s->pin_hash)) {
            throw ValidationException::withMessages(['kode' => 'Kode tiket atau PIN tidak cocok.']);
        }
        $this->ingat($s->kode);

        return redirect()->route('homepage.saran.tiket', $s->kode);
    }

    public function tiket(string $kode): View|RedirectResponse
    {
        $kode = strtoupper($kode);
        if (! $this->milikSesi($kode)) {
            return redirect()->route('homepage.saran.lacak', ['kode' => $kode]);
        }
        $s = Saran::with('prodi:id,judul', 'lab:id,nama')->where('kode', $kode)->firstOrFail();

        $baru = session('saran_pin_baru');
        $pin = $baru && $baru['kode'] === $s->kode && $baru['sampai'] > now()->timestamp ? $baru['pin'] : null;

        return view('layouts.frontend.saran-tiket', ['s' => $s, 'tiket' => $this->tiketSesi(), 'kodeAwal' => null, 'pin' => $pin]);
    }

    public function nilai(Request $request, string $kode): RedirectResponse
    {
        $kode = strtoupper($kode);
        abort_unless($this->milikSesi($kode), 403);
        $s = Saran::where('kode', $kode)->firstOrFail();
        if (! $s->balasan || $s->rating) {
            return back()->with('saran_err', 'Penilaian tidak dapat diberikan untuk tiket ini.');
        }
        $v = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'rating_komentar' => ['nullable', 'string', 'max:500'],
        ], ['rating.required' => 'Pilih jumlah bintang.']);
        $s->update(['rating' => $v['rating'], 'rating_komentar' => $v['rating_komentar'] ?? null, 'rating_at' => now()]);
        $s->catat('rating', $v['rating'] . ' bintang' . (filled($v['rating_komentar'] ?? null) ? ' — ' . $v['rating_komentar'] : ''), null);

        return back()->with('saran_ok', 'Terima kasih atas penilaian Anda.');
    }
}
