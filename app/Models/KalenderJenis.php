<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/** Jenis kegiatan / keterangan warna Kalender Akademik (dikelola admin). */
class KalenderJenis extends Model
{
    protected $table = 'kalender_jenis';

    protected $fillable = ['kode', 'nama', 'warna', 'urutan'];

    protected $casts = ['urutan' => 'integer'];

    /** Jenis yang tidak mewarnai sel tanggal (hanya titik penanda), mis. kegiatan kampus/administrasi */
    public const TANPA_WARNA_SEL = ['kegiatan'];

    private static ?Collection $cache = null;

    /** @return Collection<int, self> urut prioritas */
    public static function semua(): Collection
    {
        return self::$cache ??= static::orderBy('urutan')->orderBy('id')->get();
    }

    public static function lupakan(): void
    {
        self::$cache = null;
    }

    public static function cari(?string $kode): ?self
    {
        return static::semua()->firstWhere('kode', $kode);
    }

    /** Warna teks kontras (hitam/putih) untuk latar warna ini. */
    public function getWarnaTeksAttribute(): string
    {
        return self::kontras($this->warna);
    }

    public static function kontras(string $hex): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) !== 6) {
            return '#ffffff';
        }
        [$r, $g, $b] = array_map(fn ($c) => hexdec($c) / 255, str_split($hex, 2));
        $lin = fn ($c) => $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        $l = 0.2126 * $lin($r) + 0.7152 * $lin($g) + 0.0722 * $lin($b);

        return $l > 0.45 ? '#2b2100' : '#ffffff';
    }
}
