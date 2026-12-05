<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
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

    public function getDetailUrlAttribute(): string
    {
        return route('homepage.fasilitas.detail', $this->slug ?: $this->id);
    }
}
