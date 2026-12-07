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

    protected $fillable = ['tahun_mulai', 'bulan_mulai', 'bulan_genap', 'gasal_mulai', 'gasal_selesai', 'genap_mulai', 'genap_selesai', 'keterangan', 'jadwal_rutin', 'file_pdf', 'file_nama', 'link_pdf', 'link_pdf_en', 'is_active'];

    protected $casts = [
        'tahun_mulai' => 'integer',
        'bulan_mulai' => 'integer',
        'bulan_genap' => 'integer',
        'gasal_mulai' => 'date',
        'gasal_selesai' => 'date',
        'genap_mulai' => 'date',
        'genap_selesai' => 'date',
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

    /** Periode semester diisi tanggal dari–sampai (bukan lagi sekadar bulan). */
    public function pakaiTanggal(): bool
    {
        return $this->gasal_mulai && $this->gasal_selesai && $this->genap_mulai && $this->genap_selesai;
    }

    /** Awal TA versi lama (bulan mulai). */
    private function awalBulan(): Carbon
    {
        return Carbon::create($this->tahun_mulai, $this->bulan_mulai ?: 9, 1, 0, 0, 0);
    }

    public function mulai(): Carbon
    {
        return $this->rentangSemester(1)[0]->copy();
    }

    public function selesai(): Carbon
    {
        [, $b1] = $this->rentangSemester(1);
        [, $b2] = $this->rentangSemester(2);

        return ($b2->gt($b1) ? $b2 : $b1)->copy();
    }

    public function getPeriodeAttribute(): string
    {
        return $this->mulai()->translatedFormat('F Y') . ' – ' . $this->selesai()->translatedFormat('F Y');
    }

    /** @return list<Carbon> awal tiap bulan dari awal Gasal s.d. akhir Genap (maks. 18 bulan) */
    public function bulan(): array
    {
        $m = $this->mulai()->startOfMonth();
        $akhir = $this->selesai()->startOfMonth();
        $out = [];
        for ($i = 0; $m->lte($akhir) && $i < 18; $i++, $m->addMonth()) {
            $out[] = $m->copy();
        }

        return $out;
    }

    /** Jumlah bulan Semester Gasal versi lama (1–11). Bawaan 6. */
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
        if ($this->pakaiTanggal()) {
            return $sem === 1
                ? [$this->gasal_mulai->copy(), $this->gasal_selesai->copy()]
                : [$this->genap_mulai->copy(), $this->genap_selesai->copy()];
        }
        $off = $this->offsetGenap();
        $awal = $this->awalBulan();

        return $sem === 1
            ? [$awal->copy(), $awal->copy()->addMonths($off)->subDay()]
            : [$awal->copy()->addMonths($off), $awal->copy()->addMonths(12)->subDay()];
    }

    /** Semester yang mencakup bulan ini: [1], [2] atau [1, 2] (bulan peralihan). */
    public function semesterBulan(Carbon $bulan): array
    {
        $a = $bulan->copy()->startOfMonth();
        $b = $bulan->copy()->endOfMonth()->startOfDay();
        $sem = array_values(array_filter([1, 2], function ($s) use ($a, $b) {
            [$x, $y] = $this->rentangSemester($s);

            return $x->lte($b) && $y->gte($a);
        }));

        return $sem ?: [$a->lt($this->rentangSemester(2)[0]) ? 1 : 2];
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

    /** "1 Agustus 2026 – 12 Februari 2027" */
    public function periodeSemester(int $sem): string
    {
        [$a, $b] = $this->rentangSemester($sem);

        return KalenderKegiatan::formatRentang($a, $b);
    }

    /** Semester yang sedang berjalan (1/2); bila TA belum/sudah lewat → 1. */
    public function semesterSekarang(): int
    {
        if ($this->status_waktu !== 'berjalan') {
            return 1;
        }
        $today = Carbon::parse(now(self::TZ)->toDateString());

        [$a1, $b1] = $this->rentangSemester(1);

        return $today->betweenIncluded($a1, $b1) || $today->lt($this->rentangSemester(2)[0]) ? 1 : 2;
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
