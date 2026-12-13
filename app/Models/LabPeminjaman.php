<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/** Pengajuan peminjaman ruang laboratorium (dilacak dengan kode tiket). */
class LabPeminjaman extends Model
{
    protected $table = 'lab_peminjamans';

    public const STATUS = [
        'menunggu' => ['Menunggu Persetujuan', '#B54708', '#FEF0C7', 'bi-hourglass-split'],
        'disetujui' => ['Disetujui', '#046B26', '#D1FADF', 'bi-check-circle-fill'],
        'ditolak' => ['Ditolak', '#B42318', '#FEE4E2', 'bi-x-circle-fill'],
        'dibatalkan' => ['Dibatalkan', '#475467', '#EAECF0', 'bi-slash-circle'],
        'selesai' => ['Selesai', '#1849A9', '#D1E9FF', 'bi-flag-fill'],
    ];

    public const JENIS = ['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'tendik' => 'Tenaga Kependidikan', 'umum' => 'Tamu / Umum'];

    /** Status yang memblokir slot waktu */
    public const AKTIF = ['menunggu', 'disetujui'];

    protected $fillable = ['kode', 'sarana_id', 'nama', 'identitas', 'jenis_pemohon', 'prodi', 'no_hp', 'email', 'keperluan', 'jumlah_peserta', 'tanggal', 'jam_mulai', 'jam_selesai', 'status', 'catatan_admin', 'diproses_oleh', 'diproses_at', 'ip'];

    protected $casts = ['tanggal' => 'date', 'diproses_at' => 'datetime', 'jumlah_peserta' => 'integer'];

    protected static function booted(): void
    {
        static::creating(function (self $p) {
            if (! $p->kode) {
                do {
                    $kode = 'LAB-' . now(KalenderAkademik::TZ)->format('ym') . '-' . strtoupper(Str::random(5));
                } while (static::where('kode', $kode)->exists());
                $p->kode = $kode;
            }
        });
    }

    public function sarana(): BelongsTo
    {
        return $this->belongsTo(Sarana::class);
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function scopeAktif(Builder $q): Builder
    {
        return $q->whereIn('status', self::AKTIF);
    }

    public function getLabelStatusAttribute(): string
    {
        return self::STATUS[$this->status][0] ?? ucfirst($this->status);
    }

    public function getJamAttribute(): string
    {
        return substr($this->jam_mulai, 0, 5) . ' – ' . substr($this->jam_selesai, 0, 5);
    }

    public function getWaktuAttribute(): string
    {
        return $this->tanggal->translatedFormat('l, j F Y') . ' · ' . $this->jam . ' WIB';
    }

    /** Nomor HP format internasional untuk tautan WhatsApp */
    public function getWaNomorAttribute(): string
    {
        $n = preg_replace('/\D/', '', $this->no_hp);
        if (str_starts_with($n, '0')) {
            $n = '62' . substr($n, 1);
        }

        return $n;
    }

    public function getSudahLewatAttribute(): bool
    {
        $akhir = Carbon::parse($this->tanggal->toDateString() . ' ' . $this->jam_selesai, KalenderAkademik::TZ);

        return now(KalenderAkademik::TZ)->gt($akhir);
    }
}
