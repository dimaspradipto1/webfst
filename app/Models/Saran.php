<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/** Saran & masukan publik (dilacak dengan kode tiket + PIN). */
class Saran extends Model
{
    public const TUJUAN = [
        'fakultas' => ['Fakultas (FST)', 'bi-building'],
        'prodi' => ['Program Studi', 'bi-mortarboard'],
        'lab' => ['Laboratorium', 'bi-pc-display'],
        'umum' => ['Umum / Lainnya', 'bi-chat-square-dots'],
    ];

    public const JENIS = [
        'saran' => ['Saran', 'bi-lightbulb', '#1849A9'],
        'kritik' => ['Kritik', 'bi-chat-left-quote', '#B54708'],
        'keluhan' => ['Keluhan', 'bi-exclamation-octagon', '#B42318'],
        'apresiasi' => ['Apresiasi', 'bi-heart', '#046B26'],
        'pertanyaan' => ['Pertanyaan', 'bi-question-circle', '#475467'],
    ];

    public const KATEGORI = [
        'Akademik & Perkuliahan', 'Dosen & Pembelajaran', 'Layanan Administrasi', 'Sarana & Prasarana',
        'Laboratorium', 'Kemahasiswaan', 'Keuangan', 'Website & Sistem Informasi', 'Kebersihan & Keamanan', 'Lainnya',
    ];

    public const PELAPOR = [
        'mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'tendik' => 'Tenaga Kependidikan', 'alumni' => 'Alumni',
        'orang_tua' => 'Orang Tua / Wali', 'mitra' => 'Mitra / Pengguna Lulusan', 'umum' => 'Masyarakat Umum',
    ];

    /** [label, warna teks, warna latar, ikon] */
    public const STATUS = [
        'baru' => ['Diterima', '#B54708', '#FEF0C7', 'bi-inbox-fill'],
        'diproses' => ['Ditindaklanjuti', '#1849A9', '#D1E9FF', 'bi-arrow-repeat'],
        'selesai' => ['Selesai', '#046B26', '#D1FADF', 'bi-check-circle-fill'],
        'ditolak' => ['Tidak Diproses', '#475467', '#EAECF0', 'bi-slash-circle'],
    ];

    public const PRIORITAS = ['rendah' => 'Rendah', 'normal' => 'Normal', 'tinggi' => 'Tinggi'];

    /** Target waktu tanggapan (hari) — dipakai untuk penanda SLA & rekap */
    public const SLA_HARI = 7;

    protected $fillable = [
        'kode', 'pin_hash', 'tujuan', 'layanan_id', 'sarana_id', 'jabatan_id', 'disposisi_at', 'jenis', 'kategori', 'kategori_lain', 'judul', 'isi', 'lampiran',
        'anonim', 'nama', 'status_pelapor', 'identitas', 'email', 'no_hp', 'izin_publik', 'status', 'prioritas',
        'balasan', 'dibalas_oleh', 'dibalas_at', 'catatan_internal', 'tampil_publik', 'rating', 'rating_komentar',
        'rating_at', 'diproses_at', 'selesai_at', 'ip',
    ];

    protected $hidden = ['pin_hash', 'ip'];

    protected $casts = [
        'anonim' => 'boolean', 'izin_publik' => 'boolean', 'tampil_publik' => 'boolean', 'rating' => 'integer',
        'dibalas_at' => 'datetime', 'disposisi_at' => 'datetime', 'rating_at' => 'datetime', 'diproses_at' => 'datetime', 'selesai_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $s) {
            if (! $s->kode) {
                do {
                    $kode = 'SRN-'.now(KalenderAkademik::TZ)->format('ym').'-'.strtoupper(Str::random(5));
                } while (static::where('kode', $kode)->exists());
                $s->kode = $kode;
            }
        });
    }

    /** PIN 6 digit untuk melacak tiket (hanya ditampilkan sekali ke pelapor) */
    public static function buatPin(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    public function lab(): BelongsTo
    {
        return $this->belongsTo(Sarana::class, 'sarana_id');
    }

    /** Jabatan penanggung jawab (hasil disposisi) */
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function pembalas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibalas_oleh');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(SaranLog::class)->latest('id');
    }

    public function catat(string $aksi, ?string $ket = null, ?int $userId = null): void
    {
        $this->logs()->create(['aksi' => $aksi, 'keterangan' => $ket ? Str::limit($ket, 490) : null, 'user_id' => $userId ?? auth()->id(), 'created_at' => now()]);
    }

    /** Akses penuh (lintas unit): admin & Pengelola Saran fakultas */
    public static function aksesPenuh(?User $u): bool
    {
        return $u && ($u->isAdmin() || $u->hasExactRole('saran') || ($u->exists && $u->jabatanAktif()->contains('akses_penuh', true)));
    }

    /** Batasi daftar saran sesuai unit yang dikelola pengguna */
    public function scopeUntuk(Builder $q, ?User $u): Builder
    {
        if (self::aksesPenuh($u)) {
            return $q;
        }
        $prodi = $u && $u->hasExactRole('prodi') ? $u->prodiKelolaan()->pluck('layanans.id')->all() : [];
        $lab = $u && $u->hasExactRole('laboran') ? $u->laboratorium()->pluck('saranas.id')->all() : [];
        $jabatan = [];
        if ($u && $u->exists) {
            $jb = $u->jabatanAktif();
            $jabatan = $jb->pluck('id')->all();
            // Cakupan jabatan: Kaprodi/Sekprodi -> saran prodinya; staf lab -> saran labnya
            $prodi = array_values(array_unique(array_merge($prodi, $jb->flatMap->prodi->pluck('id')->all())));
            $lab = array_values(array_unique(array_merge($lab, $jb->flatMap->labs->pluck('id')->all())));
        }

        return $q->where(function ($w) use ($prodi, $lab, $jabatan) {
            $w->whereRaw('1 = 0');
            if ($jabatan) {
                $w->orWhereIn('jabatan_id', $jabatan);
            }
            if ($prodi) {
                $w->orWhere(fn ($x) => $x->where('tujuan', 'prodi')->whereIn('layanan_id', $prodi));
            }
            if ($lab) {
                $w->orWhere(fn ($x) => $x->where('tujuan', 'lab')->whereIn('sarana_id', $lab));
            }
        });
    }

    public function bolehDikelola(?User $u): bool
    {
        return static::untuk($u)->whereKey($this->id)->exists();
    }

    public function scopePublik(Builder $q): Builder
    {
        return $q->where('tampil_publik', true)->where('izin_publik', true)->whereNotNull('balasan')->whereIn('status', ['diproses', 'selesai']);
    }

    /** Nama unit tujuan, mis. "Program Studi Teknik Informatika" */
    public function getUnitAttribute(): string
    {
        return match ($this->tujuan) {
            'prodi' => 'Prodi '.($this->prodi->judul ?? '-'),
            'lab' => $this->lab->nama ?? 'Laboratorium',
            'fakultas' => 'Fakultas Sains dan Teknologi',
            default => 'Umum',
        };
    }

    public function getNamaTampilAttribute(): string
    {
        return $this->anonim || ! $this->nama ? 'Anonim' : $this->nama;
    }

    public function getWaNomorAttribute(): ?string
    {
        if (! $this->no_hp) {
            return null;
        }
        $n = preg_replace('/\D/', '', $this->no_hp);

        return str_starts_with($n, '0') ? '62'.substr($n, 1) : $n;
    }

    /** Lama (hari) hingga tanggapan pertama; null bila belum ditanggapi */
    public function getLamaTanggapAttribute(): ?float
    {
        return $this->dibalas_at ? round($this->created_at->diffInMinutes($this->dibalas_at) / 1440, 1) : null;
    }

    /** Belum ditanggapi melewati target SLA */
    public function getLewatSlaAttribute(): bool
    {
        return ! $this->dibalas_at && in_array($this->status, ['baru', 'diproses'], true)
            && $this->created_at->lt(now()->subDays(self::SLA_HARI));
    }

    /** Kategori untuk ditampilkan, mis. "Lainnya: Parkir" */
    public function getKategoriLabelAttribute(): string
    {
        return $this->kategori === 'Lainnya' && filled($this->kategori_lain) ? 'Lainnya: '.$this->kategori_lain : (string) $this->kategori;
    }

    /**
     * Isi editor (HTML TinyMCE) → teks polos rapi tanpa tag HTML.
     * Paragraf jadi baris kosong, daftar jadi "•" / "1.", tautan jadi "teks (url)".
     * Teks yang sudah polos dikembalikan apa adanya.
     */
    public static function teksPolos(?string $html): string
    {
        $html = (string) $html;
        if (! str_contains($html, '<')) {
            return trim(str_replace("\u{a0}", ' ', html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        }
        $html = preg_replace('#<(script|style)[^>]*>.*?</\1>#is', '', $html);
        $html = preg_replace_callback('#<a\s[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)</a>#is', function ($m) {
            $teks = trim(strip_tags($m[2]));

            return $teks === '' || $teks === $m[1] ? $m[1] : "{$teks} ({$m[1]})";
        }, $html);
        $html = preg_replace_callback('#<ol[^>]*>(.*?)</ol>#is', function ($m) {
            $i = 0;

            return "\n".preg_replace_callback('#<li[^>]*>#i', function () use (&$i) {
                return "\n".(++$i).'. ';
            }, $m[1])."\n\n";
        }, $html);
        $html = preg_replace('#<ul[^>]*>#i', "\n", $html);
        $html = preg_replace('#</ul>#i', "\n\n", $html);
        $html = preg_replace('#<li[^>]*>#i', "\n• ", $html);
        $html = preg_replace('#<br\s*/?>#i', "\n", $html);
        $html = preg_replace('#</(p|div|h[1-6]|blockquote|pre)>#i', "\n\n", $html);
        $teks = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $teks = str_replace(["\u{a0}", "\r"], [' ', ''], $teks);
        $teks = implode("\n", array_map('rtrim', explode("\n", $teks)));
        $teks = preg_replace("/[ \t]+\n/", "\n", $teks);
        $teks = preg_replace("/\n{3,}/", "\n\n", $teks);

        return trim($teks);
    }

    /** Teks polos → HTML sederhana untuk dibuka kembali di editor TinyMCE */
    public static function keEditor(?string $teks): string
    {
        $teks = (string) $teks;
        if ($teks === '' || preg_match('#<(p|ol|ul|br|strong|em)\b#i', $teks)) {
            return $teks;
        }

        return collect(preg_split("/\n{2,}/", trim($teks)))
            ->map(fn ($p) => '<p>'.nl2br(e($p), false).'</p>')->join('');
    }

    /** Judul tersamar untuk publik: hilangkan nomor telepon/email bila ada */
    public static function samarkan(string $t): string
    {
        $t = preg_replace('/[\w.+-]+@[\w-]+\.[\w.]+/', '[email]', $t);

        return preg_replace('/(\+?62|0)8[\d\s-]{7,14}/', '[nomor]', $t);
    }
}
