<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class KalenderKegiatan extends Model
{
    protected $table = 'kalender_kegiatans';

    /** jenis => [label, warna latar, warna teks, ikon]; urutan = prioritas tampil di sel tanggal */
    public const JENIS = [
        'libur' => ['Libur Nasional', '#D92D20', '#ffffff', 'bi-flag-fill'],
        'cuti' => ['Cuti Bersama / Libur Semester', '#FDA4AF', '#7a0f19', 'bi-cup-hot-fill'],
        'ujian' => ['UTS / UAS', '#F79009', '#ffffff', 'bi-clipboard-check-fill'],
        'wisuda' => ['Yudisium & Wisuda', '#1570EF', '#ffffff', 'bi-mortarboard-fill'],
        'registrasi' => ['Registrasi & KRS', '#046B26', '#ffffff', 'bi-pencil-square'],
        'lainnya' => ['Kegiatan Akademik Lain', '#0E9384', '#ffffff', 'bi-star-fill'],
        'perkuliahan' => ['Perkuliahan', '#FED802', '#3b2a00', 'bi-book-fill'],
    ];

    protected $fillable = ['kalender_akademik_id', 'nama', 'jenis', 'tanggal_mulai', 'tanggal_selesai', 'keterangan'];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function kalender(): BelongsTo
    {
        return $this->belongsTo(KalenderAkademik::class, 'kalender_akademik_id');
    }

    public function akhir(): Carbon
    {
        return ($this->tanggal_selesai ?? $this->tanggal_mulai)->copy();
    }

    public function getInfoAttribute(): array
    {
        return self::JENIS[$this->jenis] ?? self::JENIS['lainnya'];
    }

    public function getLabelJenisAttribute(): string
    {
        return $this->info[0];
    }

    public function getWarnaAttribute(): string
    {
        return $this->info[1];
    }

    public function getWarnaTeksAttribute(): string
    {
        return $this->info[2];
    }

    public function getIkonAttribute(): string
    {
        return $this->info[3];
    }

    public function getPrioritasAttribute(): int
    {
        $i = array_search($this->jenis, array_keys(self::JENIS), true);

        return $i === false ? 99 : $i;
    }

    public function getJumlahHariAttribute(): int
    {
        return (int) $this->tanggal_mulai->diffInDays($this->akhir()) + 1;
    }

    /** "20 – 31 Juli 2026", "31 Agustus – 5 September 2026", "12 Maret 2027" */
    public function getRentangAttribute(): string
    {
        return self::formatRentang($this->tanggal_mulai, $this->akhir());
    }

    /** Versi ringkas tanpa tahun: "20–31 Jul", "31 Agu – 5 Sep" */
    public function getRentangPendekAttribute(): string
    {
        $a = $this->tanggal_mulai;
        $b = $this->akhir();
        if ($a->isSameDay($b)) {
            return $a->translatedFormat('j M');
        }
        if ($a->isSameMonth($b)) {
            return $a->format('j') . '–' . $b->translatedFormat('j M');
        }

        return $a->translatedFormat('j M') . ' – ' . $b->translatedFormat('j M');
    }

    public static function formatRentang(Carbon $a, Carbon $b): string
    {
        if ($a->isSameDay($b)) {
            return $a->translatedFormat('j F Y');
        }
        if ($a->isSameMonth($b)) {
            return $a->format('j') . ' – ' . $b->translatedFormat('j F Y');
        }
        if ($a->year === $b->year) {
            return $a->translatedFormat('j F') . ' – ' . $b->translatedFormat('j F Y');
        }

        return $a->translatedFormat('j F Y') . ' – ' . $b->translatedFormat('j F Y');
    }

    /** mendatang | berlangsung | selesai */
    public function getStatusWaktuAttribute(): string
    {
        $today = Carbon::parse(now(KalenderAkademik::TZ)->toDateString());
        if ($today->lt($this->tanggal_mulai)) {
            return 'mendatang';
        }

        return $today->gt($this->akhir()) ? 'selesai' : 'berlangsung';
    }
}
