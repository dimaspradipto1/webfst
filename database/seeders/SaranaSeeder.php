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
    public function run(): void
    {
        Sarana::truncate();

        $saranas = [
            [
                'icon' => 'bi-cpu',
                'nama' => 'Lab Komputer & Pemrograman',
                'deskripsi' => 'Workstation berspesifikasi tinggi untuk pemrograman, pengembangan aplikasi web & mobile, serta komputasi kecerdasan buatan dan data science.',
            ],
            [
                'icon' => 'bi-router',
                'nama' => 'Lab Jaringan & Keamanan Siber',
                'deskripsi' => 'Perangkat router & switch Cisco/MikroTik, server virtual, dan lingkungan simulasi serangan untuk praktik administrasi jaringan dan cyber security.',
            ],
            [
                'icon' => 'bi-gear-wide-connected',
                'nama' => 'Lab Sistem Produksi & Ergonomi',
                'deskripsi' => 'Simulasi lini produksi, alat ukur kerja & ergonomi, serta perangkat lunak perencanaan produksi dan pengendalian kualitas industri.',
            ],
            [
                'icon' => 'bi-box-seam',
                'nama' => 'Lab Logistik & Rantai Pasok',
                'deskripsi' => 'Simulasi pergudangan, sistem ERP, barcode/RFID, dan optimasi rute distribusi untuk riset manajemen rantai pasok modern.',
            ],
            [
                'icon' => 'bi-water',
                'nama' => 'Lab Desain & Konstruksi Kapal',
                'deskripsi' => 'Perancangan kapal berbasis CAD/CAE, pemodelan 3D lambung kapal, dan studi konstruksi bersama industri galangan kapal Batam.',
            ],
            [
                'icon' => 'bi-display',
                'nama' => 'Smart Classroom & Studio Multimedia',
                'deskripsi' => 'Ruang kuliah ber-AC dengan proyektor interaktif, internet fiber optik, serta studio rekaman untuk pembelajaran hybrid dan konten digital.',
            ],
        ];

        foreach ($saranas as $i => $s) {
            Sarana::create($s + ['urutan' => $i + 1, 'is_active' => true]);
        }
    }
}
