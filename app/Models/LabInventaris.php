<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Inventaris (perangkat/alat) laboratorium beserta kondisinya. */
class LabInventaris extends Model
{
    protected $table = 'lab_inventaris';

    public const KATEGORI = ['Perangkat Komputer', 'Monitor & Periferal', 'Jaringan', 'Audio Visual', 'Perangkat Lunak', 'Alat Praktikum', 'Mebel & Ruang', 'Lainnya'];

    public const IKON = [
        'Perangkat Komputer' => 'bi-pc-display', 'Monitor & Periferal' => 'bi-display', 'Jaringan' => 'bi-router',
        'Audio Visual' => 'bi-projector', 'Perangkat Lunak' => 'bi-window-stack', 'Alat Praktikum' => 'bi-tools',
        'Mebel & Ruang' => 'bi-easel', 'Lainnya' => 'bi-box-seam',
    ];

    protected $fillable = ['sarana_id', 'kode', 'kategori', 'nama', 'spesifikasi', 'jumlah_baik', 'jumlah_rusak_ringan', 'jumlah_rusak_berat', 'satuan', 'tahun_pengadaan', 'keterangan', 'tampil_publik', 'urutan'];

    protected $casts = [
        'jumlah_baik' => 'integer', 'jumlah_rusak_ringan' => 'integer', 'jumlah_rusak_berat' => 'integer',
        'tahun_pengadaan' => 'integer', 'tampil_publik' => 'boolean', 'urutan' => 'integer',
    ];

    public function sarana(): BelongsTo
    {
        return $this->belongsTo(Sarana::class);
    }

    public function getTotalAttribute(): int
    {
        return $this->jumlah_baik + $this->jumlah_rusak_ringan + $this->jumlah_rusak_berat;
    }

    /** Persentase kondisi baik (0–100) */
    public function getPersenBaikAttribute(): int
    {
        return $this->total ? (int) round($this->jumlah_baik / $this->total * 100) : 0;
    }

    public function getIkonAttribute(): string
    {
        return self::IKON[$this->kategori] ?? 'bi-box-seam';
    }
}
