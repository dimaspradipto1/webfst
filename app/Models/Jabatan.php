<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Jabatan struktural FST — tujuan disposisi Saran & Masukan.
 * Pemegang jabatan (akun) melihat saran yang didisposisikan kepadanya serta saran
 * untuk prodi/laboratorium dalam cakupan jabatannya.
 */
class Jabatan extends Model
{
    public const GRUP = [
        'pimpinan' => ['Pimpinan Fakultas', 'bi-award'],
        'prodi' => ['Program Studi', 'bi-mortarboard'],
        'unit' => ['Unit & Layanan', 'bi-building'],
        'lab' => ['Laboratorium', 'bi-pc-display'],
    ];

    protected $fillable = ['nama', 'singkatan', 'grup', 'akses_penuh', 'urutan', 'is_active'];

    protected $casts = ['akses_penuh' => 'boolean', 'is_active' => 'boolean'];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->orderBy('name');
    }

    public function prodi(): BelongsToMany
    {
        return $this->belongsToMany(Layanan::class, 'jabatan_layanan')->orderBy('layanans.id');
    }

    public function labs(): BelongsToMany
    {
        return $this->belongsToMany(Sarana::class, 'jabatan_sarana')->orderBy('saranas.nama');
    }

    public function sarans(): HasMany
    {
        return $this->hasMany(Saran::class);
    }

    public function scopeUrut(Builder $q): Builder
    {
        return $q->orderByRaw("CASE grup WHEN 'pimpinan' THEN 0 WHEN 'prodi' THEN 1 WHEN 'unit' THEN 2 ELSE 3 END")->orderBy('urutan')->orderBy('nama');
    }

    public function getLabelAttribute(): string
    {
        return $this->singkatan ?: $this->nama;
    }

    /** Ringkasan cakupan unit, mis. "Prodi Teknik Informatika, Sistem Informasi" */
    public function getCakupanAttribute(): ?string
    {
        $parts = [];
        if ($this->relationLoaded('prodi') && $this->prodi->isNotEmpty()) {
            $parts[] = 'Prodi '.$this->prodi->pluck('judul')->join(', ');
        }
        if ($this->relationLoaded('labs') && $this->labs->isNotEmpty()) {
            $parts[] = $this->labs->pluck('nama')->join(', ');
        }

        return $parts ? implode(' · ', $parts) : null;
    }
}
