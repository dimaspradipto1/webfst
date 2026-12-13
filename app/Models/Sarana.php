<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Sarana extends Model
{
    protected $table = 'saranas';

    protected $fillable = [
        'icon',
        'nama',
        'slug',
        'deskripsi',
        'konten',
        'urutan',
        'is_active',
        // Modul Laboratorium
        'kapasitas',
        'lokasi',
        'jam_operasional',
        'kepala_lab',
        'laboran',
        'kontak_wa',
        'email',
        'tata_tertib',
        'bisa_dipinjam',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
        'kapasitas' => 'integer',
        'bisa_dipinjam' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Sarana $sarana) {
            if (empty($sarana->slug) || $sarana->isDirty('nama')) {
                $sarana->slug = static::uniqueSlug($sarana->nama, $sarana->id);
            }
        });
    }

    public static function uniqueSlug(?string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug((string) $nama) ?: 'fasilitas';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /**
     * Scope: hanya data aktif, urut tampil.
     */
    public function scopeAktif($query)
    {
        return $query->where('is_active', true)->orderBy('urutan');
    }

    public function images(): HasMany
    {
        return $this->hasMany(SaranaImage::class)->orderBy('urutan')->orderBy('id');
    }

    /** Foto pertama galeri sebagai sampul (null jika belum ada). */
    public function getCoverUrlAttribute(): ?string
    {
        $first = $this->relationLoaded('images') ? $this->images->first() : $this->images()->first();

        return $first?->url;
    }

    /**
     * Tata tertib sebagai daftar teks polos (tanpa tag HTML).
     * Mendukung isian editor (<ol><li>, <p>, <br>) maupun teks lama satu aturan per baris.
     */
    public function getTataTertibListAttribute(): \Illuminate\Support\Collection
    {
        $raw = (string) $this->tata_tertib;
        if (preg_match_all('#<li[^>]*>(.*?)</li>#is', $raw, $m)) {
            $baris = $m[1];
        } else {
            $raw = preg_replace('#<br\s*/?>|</p>|</div>|</h\d>#i', "\n", $raw);
            $baris = preg_split('/\r\n|\r|\n/', $raw);
        }

        return collect($baris)
            ->map(fn ($l) => trim(str_replace("\u{a0}", ' ', html_entity_decode(strip_tags($l), ENT_QUOTES | ENT_HTML5, 'UTF-8'))))
            ->map(fn ($l) => trim(preg_replace('/^\s*(\d+[.)]|[-*•])\s*/u', '', $l)))
            ->filter()->values();
    }

    /** Tata tertib untuk editor: teks lama (per baris) diubah menjadi daftar bernomor */
    public function getTataTertibEditorAttribute(): string
    {
        $raw = (string) $this->tata_tertib;
        if ($raw === '' || str_contains($raw, '<')) {
            return $raw;
        }

        return '<ol>' . $this->tata_tertib_list->map(fn ($l) => '<li>' . e($l) . '</li>')->join('') . '</ol>';
    }

    public function getDetailUrlAttribute(): string
    {
        return route('homepage.fasilitas.detail', $this->slug ?: $this->id);
    }

    // ── Modul Laboratorium ──

    public function jadwal(): HasMany
    {
        return $this->hasMany(LabJadwal::class)->orderBy('hari')->orderBy('jam_mulai');
    }

    public function inventaris(): HasMany
    {
        return $this->hasMany(LabInventaris::class)->orderBy('urutan')->orderBy('kategori')->orderBy('nama');
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(LabPeminjaman::class);
    }

    /** Akun pengelola (laboran) lab ini */
    public function pengelola(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'sarana_user');
    }

    /** Lab yang boleh dikelola user: admin = semua, laboran = yang ditugaskan */
    public static function kelolaanUntuk(?User $user)
    {
        $q = static::query()->orderBy('urutan')->orderBy('nama');
        if ($user && ! $user->isAdmin()) {
            $q->whereHas('pengelola', fn ($w) => $w->whereKey($user->id));
        }

        return $q;
    }

    public function bolehDikelola(?User $user): bool
    {
        return $user && ($user->isAdmin() || $this->pengelola()->whereKey($user->id)->exists());
    }

    /** Nomor WA format internasional */
    public function getWaNomorAttribute(): ?string
    {
        $n = preg_replace('/\D/', '', (string) $this->kontak_wa);
        if ($n === '') {
            return null;
        }

        return str_starts_with($n, '0') ? '62' . substr($n, 1) : $n;
    }

    /** Daftar [kalender, semester] yang periodenya mencakup tanggal ini */
    public static function semesterPada(Carbon $tgl): array
    {
        $out = [];
        foreach (KalenderAkademik::all() as $k) {
            foreach ([1, 2] as $sem) {
                [$a, $b] = $k->rentangSemester($sem);
                if ($tgl->betweenIncluded($a, $b)) {
                    $out[] = [$k, $sem];
                }
            }
        }

        return $out;
    }

    /** Jadwal praktikum yang berlaku pada tanggal tertentu (sesuai TA & semester). */
    public function jadwalPada(Carbon $tgl): Collection
    {
        $hari = $tgl->isoWeekday();
        $hasil = collect();
        foreach (static::semesterPada($tgl) as [$k, $sem]) {
            $hasil = $hasil->merge($this->jadwal()->where('kalender_akademik_id', $k->id)->where('semester', $sem)->where('hari', $hari)->get());
        }

        return $hasil->unique('id')->sortBy('jam_mulai')->values();
    }

    /**
     * Cek bentrok slot waktu dengan jadwal praktikum & peminjaman aktif.
     *
     * @return string|null pesan bentrok, null bila kosong
     */
    public function cekBentrok(Carbon $tgl, string $mulai, string $selesai, ?int $kecualiPeminjaman = null): ?string
    {
        foreach ($this->jadwalPada($tgl) as $j) {
            if ($mulai < substr($j->jam_selesai, 0, 5) && $selesai > substr($j->jam_mulai, 0, 5)) {
                return "Bentrok dengan jadwal praktikum {$j->mata_kuliah}" . ($j->kelas ? " ({$j->kelas})" : '') . " pukul {$j->jam}.";
            }
        }
        $p = $this->peminjaman()->aktif()->whereDate('tanggal', $tgl->toDateString())
            ->when($kecualiPeminjaman, fn ($q) => $q->whereKeyNot($kecualiPeminjaman))
            ->where('jam_mulai', '<', $selesai . ':00')->where('jam_selesai', '>', $mulai . ':00')
            ->orderBy('jam_mulai')->first();

        return $p ? "Sudah ada peminjaman lain pada pukul {$p->jam} ({$p->label_status})." : null;
    }
}
