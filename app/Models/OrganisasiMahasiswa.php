<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class OrganisasiMahasiswa extends Model
{
    protected $table = 'organisasi_mahasiswas';

    protected $fillable = [
        'nama_organisasi',
        'singkatan',
        'slug',
        'kategori',
        'deskripsi',
        'visi',
        'misi',
        'nama_ketua',
        'nama_wakil',
        'pembina',
        'periode',
        'logo',
        'foto_kegiatan',
        'instagram',
        'email',
        'link_pendaftaran',
        'urutan',
        'is_active',
        'tagline',
        'tech_stack',
        'jumlah_anggota',
        'github',
        'website',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
        'jumlah_anggota' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $base = ! empty($model->singkatan) ? $model->singkatan : $model->nama_organisasi;
                $slug = Str::slug($base);
                $originalSlug = $slug;
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$originalSlug}-{$count}";
                    $count++;
                }
                $model->slug = $slug;
            }
        });
    }

    public function images(): HasMany
    {
        return $this->hasMany(OrganisasiMahasiswaImage::class)->orderBy('urutan')->orderBy('id');
    }

    /** Foto sampul: foto kegiatan utama, atau foto pertama galeri. */
    public function getCoverUrlAttribute(): ?string
    {
        if ($this->foto_kegiatan) {
            return asset('storage/'.$this->foto_kegiatan);
        }
        $first = $this->relationLoaded('images') ? $this->images->first() : $this->images()->first();

        return $first?->url;
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/'.$this->logo) : null;
    }

    /** Tech stack sebagai array, mis. "Laravel, Flutter" → ['Laravel', 'Flutter']. */
    public function getTechListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->tech_stack))));
    }

    /** Nama pendek untuk prompt terminal, mis. "hima-ti". */
    public function getHandleAttribute(): string
    {
        return Str::slug($this->singkatan ?: $this->nama_organisasi) ?: 'ormawa';
    }

    /** Tanda tangan data lini produksi: berubah bila ormawa ditambah/diubah/dihapus. */
    public static function liniSignature($organisasis, $setting = null): string
    {
        $parts = $organisasis->map(fn ($o) => $o->id . ':' . optional($o->updated_at)->timestamp . ':' . $o->images->count())->implode('|');

        return md5($parts . '#' . optional($setting?->updated_at)->timestamp);
    }
}
