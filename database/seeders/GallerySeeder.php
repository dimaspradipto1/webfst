<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /** Judul contoh lama (bertema kesehatan/K3) yang tidak dipakai lagi. */
    public const OLD_TITLES = [
        'Praktikum Uji Higiene Industri & Deteksi Kebisingan',
        'Studi Lapangan & Pengambilan Sampel Air Limbah Pesisir',
        'Seminar Nasional Kebijakan Kesehatan Masyarakat & Epidemiologi',
        'Pelatihan Tanggap Darurat & Simulasi Pemadam Kebakaran',
        'Bakti Sosial & Pemeriksaan Kesehatan Gratis Masyarakat',
        'Kunjungan Industri & Audit K3 di Galangan Kapal Terkemuka',
    ];

    /** Contoh dokumentasi kegiatan Fakultas Sains dan Teknologi. */
    public static function items(): array
    {
        $a = 'news/gallery/Efovwdh2GyB9NOLgACPf218cw7N7MeDXFAUDBnih.jpg';
        $b = 'news/gallery/HFKUfCcjAxO1drsegABwhs8L3G5zH3LX4G7CpUS5.jpg';

        return [
            ['judul' => 'Praktikum Basis Data & Perancangan ERD Sistem Informasi', 'deskripsi' => 'Mahasiswa S1 Sistem Informasi merancang ERD, normalisasi tabel, dan query SQL untuk studi kasus sistem informasi akademik di laboratorium komputer.', 'url' => $a],
            ['judul' => 'Kunjungan Industri ke Kawasan Manufaktur Elektronik Batam', 'deskripsi' => 'Mahasiswa S1 Teknik Industri mengamati lini perakitan, tata letak fasilitas, dan pengendalian kualitas di kawasan industri Batam.', 'url' => $b],
            ['judul' => 'Seminar Nasional Transformasi Digital & Industri 4.0', 'deskripsi' => 'Diseminasi riset dosen dan mahasiswa FST tentang IoT, otomasi, dan analitik data bersama praktisi industri.', 'url' => $a],
            ['judul' => 'Workshop Desain Kapal Berbasis CAD & Simulasi Stabilitas', 'deskripsi' => 'Pelatihan pemodelan lambung kapal dengan perangkat lunak CAD serta simulasi stabilitas dan hambatan kapal.', 'url' => $b],
            ['judul' => 'Hackathon FST: Membangun Aplikasi Digital untuk UMKM', 'deskripsi' => 'Kompetisi 24 jam tim mahasiswa membangun prototipe aplikasi kasir, stok, dan pemasaran digital untuk UMKM Batam.', 'url' => $a],
            ['judul' => 'Pengabdian Masyarakat: Digitalisasi Pencatatan Usaha Nelayan', 'deskripsi' => 'Dosen dan mahasiswa FST mendampingi kelompok nelayan pesisir Batam menggunakan aplikasi pencatatan hasil tangkapan dan keuangan.', 'url' => $b],
            ['judul' => 'Praktikum Ergonomi & Pengukuran Waktu Kerja', 'deskripsi' => 'Mahasiswa S1 Teknik Industri mengukur waktu baku, antropometri, dan beban kerja di laboratorium sistem kerja.', 'url' => $a],
            ['judul' => 'Studi Lapangan Galangan Kapal & Proses Fabrikasi Lambung', 'deskripsi' => 'Mahasiswa mempelajari alur produksi kapal, pengelasan blok lambung, dan manajemen proyek di galangan kapal Batam.', 'url' => $b],
            ['judul' => 'Pelatihan Data Analytics & Visualisasi Dashboard', 'deskripsi' => 'Pelatihan pengolahan data, pembuatan dashboard interaktif, dan storytelling data untuk mahasiswa lintas program studi FST.', 'url' => $a],
        ];
    }

    public function run(): void
    {
        Gallery::whereIn('judul', self::OLD_TITLES)->delete();

        foreach (self::items() as $i => $item) {
            $g = Gallery::updateOrCreate(['judul' => $item['judul']], $item + ['kategori' => 'universitas']);
            // sebar tanggal agar grafik aktivitas bulanan terisi
            $g->created_at = now()->subDays($i * 18);
            $g->save();
        }
    }
}
