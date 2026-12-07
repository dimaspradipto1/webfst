<?php

use App\Models\Pimpinan;
use App\Models\Staff;
use App\Models\StrukturOrganisasi;
use Database\Seeders\StaffSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

/**
 * 1) Lengkapi Data Staff sesuai bagan (hanya yang belum ada, dicocokkan dari nama).
 * 2) Isi kotak detail bagan untuk gambar struktur organisasi FST yang sedang dipakai
 *    (2040x1228 px) — hanya bila kotak bagan masih kosong, agar hasil admin tidak tertimpa.
 */
return new class extends Migration
{
    private const IMG_W = 2040;

    private const IMG_H = 1228;

    /** [x, y, w, h (persen), 'p:nama pimpinan' | 's:nama staf' | 'l:label kotak'] */
    private const SPOTS = [
            [38.824, 3.583, 15.049, 5.782, 'p:Sanusi'],
            [17.059, 7.248, 10.931, 5.782, 's:Afrina'],
            [66.275, 7.248, 10.98, 5.782, 'l:Senat Fakultas'],
            [32.108, 10.912, 14.216, 5.7, 'p:Okta Veza'],
            [47.157, 10.912, 14.167, 5.782, 'p:Hepy'],
            [49.02, 20.277, 10.931, 5.782, 's:Ansar'],
            [49.02, 27.606, 10.931, 5.863, 's:Mutiara'],
            [49.02, 34.691, 10.931, 5.863, 's:Andi Amin'],
            [3.775, 49.756, 10.882, 5.782, 'p:Herman'],
            [18.971, 49.756, 10.882, 5.782, 'p:Army'],
            [34.118, 49.756, 10.882, 5.782, 'p:Albertus'],
            [49.314, 49.756, 10.833, 5.782, 'p:Army'],
            [64.461, 49.756, 10.882, 5.782, 'p:Albertus'],
            [79.608, 49.756, 10.882, 5.782, 's:Lutfia'],
            [86.863, 59.121, 10.931, 5.782, 's:Isra Nur'],
            [11.078, 60.586, 10.882, 5.782, 's:Rizki Prakasa'],
            [26.225, 60.586, 10.931, 5.782, 's:Atman'],
            [41.373, 60.586, 10.98, 5.782, 's:Amelia'],
            [56.569, 60.586, 10.98, 5.782, 's:Atman'],
            [71.716, 60.586, 10.98, 5.782, 's:Amelia'],
            [86.863, 65.961, 10.931, 5.782, 's:Mardinur'],
            [86.863, 72.72, 10.931, 5.863, 's:Isra Nur'],
            [2.255, 74.104, 5.392, 5.049, 'l:Dosen Bidang Ilmu (Team Teaching) — Prodi Teknik Industri'],
            [8.088, 74.104, 8.186, 5.049, 'l:HIMATRI — Himpunan Mahasiswa Teknik Industri'],
            [17.402, 74.104, 5.441, 5.049, 'l:Dosen Bidang Ilmu (Team Teaching) — Prodi Teknik Informatika'],
            [23.235, 74.104, 8.235, 5.049, 'l:HMTI — Himpunan Mahasiswa Teknik Informatika'],
            [32.598, 74.104, 5.392, 5.049, 'l:Dosen Bidang Ilmu (Team Teaching) — Prodi Teknik Logistik'],
            [38.431, 74.104, 8.186, 5.049, 'l:HIMANISTIK — Himpunan Mahasiswa Teknik Logistik'],
            [47.745, 74.104, 5.392, 5.049, 'l:Dosen Bidang Ilmu (Team Teaching) — Prodi Sistem Informasi'],
            [53.578, 74.104, 8.235, 5.049, 'l:HIMASI — Himpunan Mahasiswa Sistem Informasi'],
            [62.892, 74.104, 5.441, 5.049, 'l:Dosen Bidang Ilmu (Team Teaching) — Prodi Teknik Perkapalan'],
            [68.775, 74.104, 8.186, 5.049, 'l:HMTP — Himpunan Mahasiswa Teknik Perkapalan'],
            [2.157, 81.922, 14.118, 3.827, 'l:Mahasiswa Prodi Teknik Industri'],
            [17.353, 81.922, 14.118, 3.827, 'l:Mahasiswa Prodi Teknik Informatika'],
            [32.5, 81.922, 14.118, 3.827, 'l:Mahasiswa Prodi Teknik Logistik'],
            [47.696, 81.922, 14.069, 3.827, 'l:Mahasiswa Prodi Sistem Informasi'],
            [62.843, 81.922, 14.118, 3.827, 'l:Mahasiswa Prodi Teknik Perkapalan'],
            [77.99, 81.922, 14.118, 3.827, 'l:Mahasiswa Fakultas Sains dan Teknologi'],
    ];

    public function up(): void
    {
        $urut = (int) Staff::max('urutan');
        foreach (StaffSeeder::items() as $item) {
            $key = trim(Str::before($item['nama'], ','));
            if (! Staff::where('nama', 'like', $key.'%')->exists()) {
                Staff::create($item + ['urutan' => ++$urut, 'is_active' => true]);
            }
        }

        $struktur = StrukturOrganisasi::first();
        if (! $struktur || ! $struktur->url_struktur || ! empty($struktur->hotspots)) {
            return;
        }

        $file = public_path($struktur->url_struktur);
        $size = is_file($file) ? @getimagesize($file) : false;
        if (! $size || $size[0] !== self::IMG_W || $size[1] !== self::IMG_H) {
            return; // gambar lain: kotak dibuat admin (bisa dengan Deteksi Otomatis)
        }

        $spots = [];
        foreach (self::SPOTS as [$x, $y, $w, $h, $who]) {
            [$type, $name] = explode(':', $who, 2);
            $spot = ['x' => $x, 'y' => $y, 'w' => $w, 'h' => $h];
            if ($type === 'l') {
                $spots[] = $spot + ['label' => $name];

                continue;
            }
            $model = $type === 'p' ? Pimpinan::class : Staff::class;
            $id = $model::where('nama', 'like', '%'.$name.'%')->orderBy('id')->value('id');
            if ($id) {
                $spots[] = $spot + ['ref' => ($type === 'p' ? 'pimpinan:' : 'staff:').$id];
            }
        }

        $struktur->hotspots = $spots;
        $struktur->save();
    }

    public function down(): void
    {
        // data dibiarkan
    }
};
