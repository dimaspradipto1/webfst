<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Prestasi extends Model
{
    protected $table = 'prestasis';

    protected $fillable = [
        'foto',
        'judul_prestasi',
        'slug',
        'nama_mahasiswa',
        'nim',
        'prodi',
        'tingkat',
        'peringkat',
        'penyelenggara',
        'link_sosmed',
        'tahun',
        'deskripsi',
        'is_active',
        'urutan',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Platform sosial media dari link_sosmed: ['label' => ..., 'icon' => ...] atau null.
     */
    public function getSosmedAttribute(): ?array
    {
        if (empty($this->link_sosmed)) {
            return null;
        }
        $host = strtolower((string) parse_url($this->link_sosmed, PHP_URL_HOST));
        $map = [
            'instagram' => ['Lihat di Instagram', 'bi-instagram'],
            'tiktok' => ['Lihat di TikTok', 'bi-tiktok'],
            'facebook' => ['Lihat di Facebook', 'bi-facebook'],
            'fb.' => ['Lihat di Facebook', 'bi-facebook'],
            'youtu' => ['Tonton di YouTube', 'bi-youtube'],
            'linkedin' => ['Lihat di LinkedIn', 'bi-linkedin'],
            'twitter' => ['Lihat di X', 'bi-twitter-x'],
            'x.com' => ['Lihat di X', 'bi-twitter-x'],
            'threads' => ['Lihat di Threads', 'bi-threads'],
        ];
        foreach ($map as $key => [$label, $icon]) {
            if (str_contains($host, $key)) {
                return ['label' => $label, 'icon' => $icon, 'url' => $this->link_sosmed];
            }
        }

        return ['label' => 'Lihat Postingan', 'icon' => 'bi-box-arrow-up-right', 'url' => $this->link_sosmed];
    }

    protected static function booted()
    {
        static::saving(function ($prestasi) {
            if (empty($prestasi->slug) || $prestasi->isDirty('judul_prestasi')) {
                $baseSlug = Str::slug($prestasi->judul_prestasi);
                $slug = $baseSlug;
                $counter = 1;

                while (static::where('slug', $slug)->where('id', '!=', $prestasi->id ?? 0)->exists()) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }

                $prestasi->slug = $slug;
            }
        });
    }
}
