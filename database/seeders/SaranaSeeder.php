<?php

namespace Database\Seeders;

use App\Models\Sarana;
use Illuminate\Database\Seeder;

/**
 * Sarana & Fasilitas Fakultas Sains dan Teknologi (FST).
 * Mengganti seluruh data sarana: php artisan db:seed --class=SaranaSeeder --force
 */
class SaranaSeeder extends Seeder
{
    /** Contoh sarana lama (sebelum disesuaikan dengan lab FST yang ada). */
    public const OLD_NAMES = [
        'Lab Komputer & Pemrograman',
        'Lab Jaringan & Keamanan Siber',
        'Lab Sistem Produksi & Ergonomi',
        'Lab Logistik & Rantai Pasok',
        'Lab Desain & Konstruksi Kapal',
        'Smart Classroom & Studio Multimedia',
    ];

    /** Laboratorium yang ada di Fakultas Sains dan Teknologi. */
    public static function items(): array
    {
        return [
            [
                'icon' => 'bi-code-slash',
                'nama' => 'Lab Software',
                'deskripsi' => 'Pengembangan perangkat lunak: pemrograman web & mobile, basis data, rekayasa perangkat lunak, version control, dan pengujian aplikasi.',
            ],
            [
                'icon' => 'bi-camera-reels',
                'nama' => 'Lab Multimedia',
                'deskripsi' => 'Desain grafis, animasi, fotografi, serta produksi dan penyuntingan video untuk konten digital dan pembelajaran.',
            ],
            [
                'icon' => 'bi-motherboard',
                'nama' => 'Lab Hardware',
                'deskripsi' => 'Perakitan dan perawatan komputer, elektronika digital, mikrokontroler, serta prototipe Internet of Things (IoT).',
            ],
            [
                'icon' => 'bi-gear-wide-connected',
                'nama' => 'Lab Manufaktur & Sistem Produksi',
                'deskripsi' => 'Simulasi lini produksi, proses manufaktur, pengukuran kerja dan ergonomi, serta perencanaan dan pengendalian kualitas produksi.',
            ],
            [
                'icon' => 'bi-magnet',
                'nama' => 'Lab Fisika',
                'deskripsi' => 'Praktikum fisika dasar: mekanika, listrik dan magnet, gelombang, optik, serta pengukuran dan analisis data eksperimen.',
            ],
            [
                'icon' => 'bi-pc-display',
                'nama' => 'Lab Komputer',
                'deskripsi' => 'Ruang praktikum komputer dengan jaringan internet untuk perkuliahan, ujian berbasis komputer, dan pelatihan aplikasi.',
            ],
        ];
    }

    public function run(): void
    {
        Sarana::truncate();

        $saranas = self::items();

        foreach ($saranas as $i => $s) {
            Sarana::create($s + ['urutan' => $i + 1, 'is_active' => true]);
        }
    }
}
