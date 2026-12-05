<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganisasiMahasiswaImage extends Model
{
    protected $fillable = ['organisasi_mahasiswa_id', 'path', 'caption', 'urutan'];

    protected $casts = ['urutan' => 'integer'];

    public function organisasi(): BelongsTo
    {
        return $this->belongsTo(OrganisasiMahasiswa::class, 'organisasi_mahasiswa_id');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/'.$this->path);
    }
}
