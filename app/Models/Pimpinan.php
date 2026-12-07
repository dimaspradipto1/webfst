<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pimpinan extends Model
{
    protected $table = 'pimpinans';

    protected $fillable = [
        'kelompok',
        'nama',
        'slug',
        'jabatan',
        'unit',
        'foto',
        'profil',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Kelompok tampilan (urutan = urutan baris di frontend).
     */
    public const KELOMPOK = [
        'universitas' => 'Pimpinan Yayasan & Universitas',
        'fakultas' => 'Pimpinan Fakultas (Dekanat)',
        'prodi' => 'Ketua Program Studi',
    ];

    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('urutan')->orderBy('id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    public function getInisialAttribute(): string
    {
        $namaSaja = explode(',', (string) $this->nama)[0]; // buang gelar di belakang koma
        $clean = preg_replace('/\b(assoc|prof|dr|drg|ir|hj?)\.?\s/i', '', $namaSaja);
        $words = preg_split('/[\s,]+/', trim((string) $clean));

        return Str::upper(collect($words)->filter()->take(2)->map(fn ($w) => Str::substr($w, 0, 1))->implode(''));
    }

    public function hasProfil(): bool
    {
        return trim(strip_tags((string) $this->profil)) !== '';
    }

    public static function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug(Str::limit($nama, 60, '')) ?: 'pimpinan';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
