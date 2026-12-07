<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class KalenderAkademik extends Model
{
    public const TZ = 'Asia/Jakarta';

    protected $table = 'kalender_akademiks';

    protected $fillable = ['tahun_mulai', 'bulan_mulai', 'bulan_genap', 'keterangan', 'jadwal_rutin', 'file_pdf', 'file_nama', 'link_pdf', 'link_pdf_en', 'is_active'];

    protected $casts = [
        'tahun_mulai' => 'integer',
        'bulan_mulai' => 'integer',
        'bulan_genap' => 'integer',
        'is_active' => 'boolean',
        'jadwal_rutin' => 'array',
    ];

    public function kegiatan(): HasMany
    {
        return $this->hasMany(KalenderKegiatan::class)->orderBy('tanggal_mulai')->orderBy('id');
    }

    public function scopeAktif(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'tahun_mulai';
    }

    /** TA yang tampil default: aktif & mencakup hari ini, selain itu TA aktif terbaru. */
    public static function berjalan(?Collection $daftar = null): ?self
    {
        $daftar ??= static::aktif()->orderByDesc('tahun_mulai')->get();
        $today = Carbon::parse(now(self::TZ)->toDateString());

        return $daftar->first(fn ($k) => $today->betweenIncluded($k->mulai(), $k->selesai()))
            ?? $daftar->sortByDesc('tahun_mulai')->first();
    }

    public function getLabelAttribute(): string
    {
        return $this->tahun_mulai . '/' . ($this->tahun_mulai + 1);
    }

    public function getJudulAttribute(): string
    {
        return 'Kalender Akademik ' . $this->label;
    }

    public function mulai(): Carbon
    {
        return Carbon::create($this->tahun_mulai, $this->bulan_mulai ?: 9, 1, 0, 0, 0);
    }

    public function selesai(): Carbon
    {
        return $this->mulai()->addMonths(12)->subDay();
    }

    public function getPeriodeAttribute(): string
    {
        return $this->mulai()->translatedFormat('F Y') . ' – ' . $this->selesai()->translatedFormat('F Y');
    }

    /** @return list<Carbon> awal tiap bulan (12 bulan) */
    public function bulan(): array
    {
        $m = $this->mulai();

        return array_map(fn ($i) => $m->copy()->addMonths($i), range(0, 11));
    }

    /** Jumlah bulan Semester Gasal (1–11); Genap dimulai setelahnya. Bawaan 6. */
    public function offsetGenap(): int
    {
        if (! $this->bulan_genap) {
            return 6;
        }
        $off = ($this->bulan_genap - ($this->bulan_mulai ?: 9) + 12) % 12;

        return $off >= 1 ? $off : 6;
    }

    /** [awal, akhir] semester 1 (Gasal) / 2 (Genap) */
    public function rentangSemester(int $sem): array
    {
        $off = $this->offsetGenap();
        $a = $this->mulai()->addMonths($sem === 1 ? 0 : $off);
        $b = $sem === 1 ? $this->mulai()->addMonths($off)->subDay() : $this->selesai();

        return [$a, $b];
    }

    public static function namaSemester(int $sem): string
    {
        return $sem === 1 ? 'Gasal' : 'Genap';
    }

    /** "Gasal (Sept - Feb)" / "Genap (Mar - Agt)" */
    public function labelSemester(int $sem): string
    {
        [$a, $b] = $this->rentangSemester($sem);
        $pendek = fn ($d) => $d->month === 9 ? 'Sept' : $d->translatedFormat('M');

        return self::namaSemester($sem) . ' (' . $pendek($a) . ' - ' . $pendek($b) . ')';
    }

    /** "September 2026 – Februari 2027" */
    public function periodeSemester(int $sem): string
    {
        [$a, $b] = $this->rentangSemester($sem);

        return $a->translatedFormat('F Y') . ' – ' . $b->translatedFormat('F Y');
    }

    /** Semester yang sedang berjalan (1/2); bila TA belum/sudah lewat → 1. */
    public function semesterSekarang(): int
    {
        if ($this->status_waktu !== 'berjalan') {
            return 1;
        }
        $today = Carbon::parse(now(self::TZ)->toDateString());

        return $today->lt($this->rentangSemester(2)[0]) ? 1 : 2;
    }

    public function getPdfUrlAttribute(): ?string
    {
        if ($this->file_pdf) {
            return asset('storage/' . $this->file_pdf);
        }

        return $this->link_pdf ?: null;
    }

    public function getStatusWaktuAttribute(): string
    {
        $today = Carbon::parse(now(self::TZ)->toDateString());
        if ($today->lt($this->mulai())) {
            return 'mendatang';
        }

        return $today->gt($this->selesai()) ? 'selesai' : 'berjalan';
    }

    /**
     * Peta tanggal → daftar kegiatan (sudah urut prioritas).
     *
     * @return array<string, list<KalenderKegiatan>>
     */
    public static function petaHari(iterable $kegiatan): array
    {
        $map = [];
        foreach ($kegiatan as $k) {
            $d = $k->tanggal_mulai->copy();
            $end = $k->akhir();
            for ($i = 0; $d->lte($end) && $i < 400; $i++, $d->addDay()) {
                $map[$d->format('Y-m-d')][] = $k;
            }
        }
        foreach ($map as &$list) {
            usort($list, fn ($a, $b) => $a->prioritas <=> $b->prioritas);
        }

        return $map;
    }

    /** Tambahkan libur nasional bertanggal tetap yang jatuh di periode TA ini (tidak dobel). */
    public function isiLiburNasionalTetap(): int
    {
        $tetap = [
            '01-01' => 'Tahun Baru Masehi',
            '05-01' => 'Hari Buruh Internasional',
            '06-01' => 'Hari Lahir Pancasila',
            '08-17' => 'Hari Kemerdekaan Republik Indonesia',
            '12-25' => 'Hari Raya Natal',
        ];
        $n = 0;
        foreach ([$this->tahun_mulai, $this->tahun_mulai + 1] as $y) {
            foreach ($tetap as $md => $nama) {
                $tgl = Carbon::parse("$y-$md");
                if (! $tgl->betweenIncluded($this->mulai(), $this->selesai())) {
                    continue;
                }
                $ada = $this->kegiatan()->where('jenis', 'libur')->whereDate('tanggal_mulai', $tgl->toDateString())->exists();
                if (! $ada) {
                    $this->kegiatan()->create(['nama' => $nama, 'jenis' => 'libur', 'tanggal_mulai' => $tgl->toDateString()]);
                    $n++;
                }
            }
        }

        return $n;
    }
}
