<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Jejak audit penanganan saran (perubahan status, disposisi, tanggapan). */
class SaranLog extends Model
{
    public const UPDATED_AT = null;

    public const AKSI = [
        'dibuat' => ['Saran diterima', 'bi-inbox'],
        'status' => ['Status diubah', 'bi-arrow-repeat'],
        'disposisi' => ['Didisposisikan', 'bi-signpost-split'],
        'balasan' => ['Tanggapan resmi', 'bi-reply'],
        'catatan' => ['Catatan internal', 'bi-journal-text'],
        'publik' => ['Publikasi', 'bi-globe'],
        'prioritas' => ['Prioritas', 'bi-flag'],
        'rating' => ['Penilaian pelapor', 'bi-star'],
    ];

    protected $fillable = ['saran_id', 'user_id', 'aksi', 'keterangan', 'created_at'];

    protected $casts = ['created_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
