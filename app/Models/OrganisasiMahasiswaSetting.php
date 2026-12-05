<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganisasiMahasiswaSetting extends Model
{
    use HasFactory;

    protected $table = 'organisasi_mahasiswa_settings';

    protected $fillable = [
        'badge_teks',
        'judul',
        'judul_highlight',
        'deskripsi',
        'tombol_teks',
        'tombol_url',
        'hint_teks',
        'terminal_host',
        'tech_suggestions',
    ];

    protected $casts = [
        'tech_suggestions' => 'array',
    ];

    public const DEFAULT_TECH_SUGGESTIONS = [
        'Laravel', 'React', 'Vue.js', 'Flutter', 'Python', 'Machine Learning', 'IoT', 'UI/UX', 'Cyber Security',
        'Cloud', 'Robotika', 'Data Science', 'Game Dev', 'Arduino', 'CAD/CAE', 'Lean Six Sigma', 'Supply Chain', 'ERP',
    ];

    /** Daftar saran tag Tech Stack (bisa diatur admin; null = default). */
    public static function techSuggestionList(): array
    {
        $row = static::find(1);
        $list = $row?->tech_suggestions;

        return is_array($list) ? array_values($list) : self::DEFAULT_TECH_SUGGESTIONS;
    }
}
