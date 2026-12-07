<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Pengumuman extends Model
{
    protected $table = 'pengumumans';

    public const KATEGORI = [
        'Akademik' => 'bi-mortarboard',
        'Kemahasiswaan' => 'bi-people',
        'Beasiswa' => 'bi-award',
        'Keuangan' => 'bi-wallet2',
        'Karier & Magang' => 'bi-briefcase',
        'Umum' => 'bi-megaphone',
    ];

    protected $fillable = [
        'judul', 'slug', 'kategori', 'ringkasan', 'isi', 'lampiran_url', 'lampiran_label',
        'terbit_at', 'berlaku_hingga', 'is_penting', 'status', 'dilihat', 'user_id',
    ];

    protected $casts = [
        'terbit_at' => 'datetime',
        'berlaku_hingga' => 'date',
        'is_penting' => 'boolean',
        'dilihat' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Pengumuman yang tampil di website (terbit & tanggal terbit sudah lewat). */
    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('status', 'terbit')->where(fn ($w) => $w->whereNull('terbit_at')->orWhere('terbit_at', '<=', now()));
    }

    /** Masih berlaku (belum melewati batas berlaku). */
    public function scopeAktif(Builder $q): Builder
    {
        return $q->where(fn ($w) => $w->whereNull('berlaku_hingga')->orWhereDate('berlaku_hingga', '>=', today()));
    }

    public function scopeUrut(Builder $q): Builder
    {
        return $q->orderByDesc('is_penting')->orderByDesc('terbit_at')->orderByDesc('id');
    }

    public function getKedaluwarsaAttribute(): bool
    {
        return $this->berlaku_hingga !== null && $this->berlaku_hingga->lt(today());
    }

    public function getTanggalAttribute(): \Illuminate\Support\Carbon
    {
        return $this->terbit_at ?? $this->created_at ?? now();
    }

    public function getIkonAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? 'bi-megaphone';
    }

    public function getCuplikanAttribute(): string
    {
        $text = $this->ringkasan ?: trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $this->isi))));

        return Str::limit($text, 180);
    }

    public static function uniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($judul), 90, '') ?: 'pengumuman';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
