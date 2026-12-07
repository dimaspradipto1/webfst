<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class KalenderKegiatan extends Model
{
    protected $table = 'kalender_kegiatans';

    /** Ikon bawaan untuk jenis standar */
    public const IKON = [
        'libur' => 'bi-flag-fill', 'cuti' => 'bi-cup-hot-fill', 'ujian' => 'bi-clipboard-check-fill',
        'wisuda' => 'bi-mortarboard-fill', 'registrasi' => 'bi-pencil-square', 'perkuliahan' => 'bi-book-fill',
    ];

    public const JENJANG = [
        'semua' => 'Semua Jenjang',
        's1' => 'Sarjana & Diploma (S1 / D3)',
        's2' => 'Pascasarjana (S2 / S3)',
    ];

    protected $fillable = ['kalender_akademik_id', 'nama', 'jenis', 'jenjang', 'tanggal_mulai', 'tanggal_selesai', 'keterangan'];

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

    public function getJenisModelAttribute(): ?KalenderJenis
    {
        return KalenderJenis::cari($this->jenis);
    }

    public function getLabelJenisAttribute(): string
    {
        return $this->jenis_model?->nama ?? ucfirst((string) $this->jenis);
    }

    public function getWarnaAttribute(): string
    {
        return $this->jenis_model?->warna ?? '#98A2B3';
    }

    public function getWarnaTeksAttribute(): string
    {
        return KalenderJenis::kontras($this->warna);
    }

    public function getIkonAttribute(): string
    {
        return self::IKON[$this->jenis] ?? 'bi-calendar-event-fill';
    }

    public function getPrioritasAttribute(): int
    {
        return $this->jenis_model?->urutan ?? 9999;
    }

    public function getLabelJenjangAttribute(): ?string
    {
        return $this->jenjang && $this->jenjang !== 'semua' ? (self::JENJANG[$this->jenjang] ?? null) : null;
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
