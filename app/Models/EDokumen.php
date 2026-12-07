<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class EDokumen extends Model
{
    protected $table = 'e_dokumens';

    /** kategori => ikon */
    public const KATEGORI = [
        'Pedoman' => 'bi-journal-bookmark',
        'Panduan' => 'bi-book',
        'SOP' => 'bi-diagram-3',
        'Formulir' => 'bi-ui-checks',
        'Surat Keputusan' => 'bi-file-earmark-ruled',
        'Lainnya' => 'bi-folder2',
    ];

    protected $fillable = ['nama', 'kategori', 'deskripsi', 'link_url', 'file_path', 'file_nama', 'file_size', 'urutan', 'is_active', 'dilihat'];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
        'dilihat' => 'integer',
        'file_size' => 'integer',
    ];

    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('is_active', true)->where(fn ($w) => $w->whereNotNull('file_path')->orWhere('link_url', '!=', ''));
    }

    public function scopeUrut(Builder $q): Builder
    {
        return $q->orderBy('urutan')->orderBy('nama');
    }

    /** URL tujuan dokumen (file unggahan diutamakan). */
    public function getUrlAttribute(): ?string
    {
        if ($this->file_path) {
            return asset('storage/' . $this->file_path);
        }

        return $this->link_url ?: null;
    }

    public function getIkonAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? 'bi-file-earmark-text';
    }

    /** PDF / Google Drive / Tautan */
    public function getSumberAttribute(): string
    {
        if ($this->file_path) {
            return strtoupper(pathinfo($this->file_path, PATHINFO_EXTENSION) ?: 'File');
        }
        if ($this->link_url && str_contains($this->link_url, 'drive.google.com')) {
            return 'Google Drive';
        }
        if ($this->link_url && str_contains($this->link_url, 'docs.google.com')) {
            return 'Google Docs';
        }

        return $this->link_url ? 'Tautan' : '–';
    }

    public function getUkuranAttribute(): ?string
    {
        if (! $this->file_size) {
            return null;
        }
        $kb = $this->file_size / 1024;

        return $kb >= 1024 ? number_format($kb / 1024, 1, ',', '.') . ' MB' : number_format($kb, 0, ',', '.') . ' KB';
    }
}
