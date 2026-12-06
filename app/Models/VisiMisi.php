<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisiMisi extends Model
{
    protected $table = 'visi_misis';

    protected $fillable = [
        'tipe',
        'isi',
        'urutan',
    ];

    /**
     * Bagian yang dikelola, sesuai urutan tampil di frontend.
     */
    public const SECTIONS = [
        'visi' => ['label' => 'Visi', 'icon' => 'bi-eye-fill', 'hint' => 'Biasanya cukup 1 poin.'],
        'misi' => ['label' => 'Misi', 'icon' => 'bi-bullseye', 'hint' => 'Satu kotak untuk satu poin misi.'],
        'tujuan' => ['label' => 'Tujuan', 'icon' => 'bi-flag-fill', 'hint' => 'Turunan dari misi — hasil yang ingin dicapai.'],
        'sasaran' => ['label' => 'Sasaran', 'icon' => 'bi-crosshair', 'hint' => 'Target terukur untuk mencapai tujuan.'],
    ];
}
