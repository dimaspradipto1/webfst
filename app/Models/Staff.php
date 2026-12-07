<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Staff extends Model
{
    protected $table = 'staffs';

    protected $fillable = [
        'nama',
        'jabatan',
        'unit',
        'foto',
        'email',
        'deskripsi',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    public function getInisialAttribute(): string
    {
        $nama = explode(',', (string) $this->nama)[0];
        $clean = preg_replace('/\b(assoc|prof|dr|drg|ir|hj?|m)\.?\s/i', '', $nama);
        $words = preg_split('/\s+/', trim((string) $clean));

        return Str::upper(collect($words)->filter()->take(2)->map(fn ($w) => Str::substr($w, 0, 1))->implode(''));
    }
}
