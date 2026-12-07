<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StrukturOrganisasi extends Model
{
    protected $table = 'struktur_organisasis';

    protected $fillable = [
        'url_struktur',
        'hotspots',
    ];

    protected $casts = [
        'hotspots' => 'array',
    ];

    /**
     * Daftar orang yang bisa dihubungkan ke kotak bagan: ['pimpinan:1' => [...], 'staff:3' => [...]].
     *
     * @return array<string, array<string, mixed>>
     */
    public static function people(): array
    {
        $out = [];

        foreach (Pimpinan::orderBy('urutan')->orderBy('id')->get() as $p) {
            $out['pimpinan:'.$p->id] = [
                'tipe' => 'Pimpinan',
                'nama' => $p->nama,
                'jabatan' => $p->jabatan,
                'unit' => $p->unit,
                'foto' => $p->foto_url,
                'inisial' => $p->inisial,
                // profil pimpinan berupa tabel/daftar panjang: tidak diringkas, cukup ambil email-nya
                'ringkas' => '',
                'email' => preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', html_entity_decode(strip_tags((string) $p->profil)), $m) ? strtolower($m[0]) : null,
                'url' => $p->is_active ? route('homepage.pimpinan.detail', $p->slug) : null,
                'aktif' => (bool) $p->is_active,
            ];
        }

        foreach (Staff::orderBy('urutan')->orderBy('id')->get() as $s) {
            $out['staff:'.$s->id] = [
                'tipe' => 'Staff',
                'nama' => $s->nama,
                'jabatan' => $s->jabatan,
                'unit' => $s->unit,
                'foto' => $s->foto_url,
                'inisial' => $s->inisial,
                'ringkas' => Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags((string) $s->deskripsi))), 170),
                'email' => $s->email,
                'url' => null,
                'aktif' => (bool) $s->is_active,
            ];
        }

        return $out;
    }

    /**
     * Kotak bagan + data orangnya, siap dipakai frontend (yang orangnya hilang/nonaktif dilewati).
     *
     * @return array<int, array<string, mixed>>
     */
    public function resolvedHotspots(): array
    {
        $people = static::people();

        return collect($this->hotspots ?? [])
            ->map(function ($h) use ($people) {
                $box = [
                    'x' => (float) $h['x'], 'y' => (float) $h['y'],
                    'w' => (float) $h['w'], 'h' => (float) $h['h'],
                ];
                $p = $people[$h['ref'] ?? ''] ?? null;
                if ($p && $p['aktif']) {
                    return $box + $p;
                }

                // kotak tanpa orang (mis. SENAT, HIMA, Mahasiswa) cukup tampil dengan labelnya
                $label = trim((string) ($h['label'] ?? ''));

                return $label === '' ? null : $box + [
                    'tipe' => 'Info', 'nama' => $label, 'jabatan' => '', 'unit' => null, 'foto' => null,
                    'inisial' => null, 'ringkas' => '', 'url' => null, 'email' => null, 'aktif' => true,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
