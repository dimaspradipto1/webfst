<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Keunggulan Kami (beranda) dikelola dari admin.
 * Non-destruktif: menambah kolom is_active, mengisi 6 keunggulan FST yang sebelumnya
 * tertulis langsung di beranda, dan menonaktifkan (tidak menghapus) data contoh lama
 * bertema kesehatan yang tidak sesuai FST.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('features', 'is_active')) {
            Schema::table('features', function (Blueprint $t) {
                $t->boolean('is_active')->default(true)->after('urutan');
            });
        }

        if (DB::table('features')->where('judul', 'Kurikulum Berbasis Industri')->exists()) {
            return;
        }

        DB::table('features')->whereIn('judul', ['Akreditasi Unggul', 'Laboratorium Terpadu Modern', 'Dosen Ahli & Berpengalaman', 'Jejaring Rumah Sakit Luas'])
            ->where(fn ($q) => $q->where('deskripsi', 'like', '%kesehatan%')->orWhere('deskripsi', 'like', '%rumah sakit%')->orWhere('deskripsi', 'like', '%klinik%'))
            ->update(['is_active' => false]);

        $now = now();
        $data = [
            ['bi-book-half', 'Kurikulum Berbasis Industri', 'Materi kuliah diselaraskan dengan kebutuhan kompetensi industri, Permenaker, dan standar sertifikasi internasional.'],
            ['bi-person-video3', 'Dosen Ahli & Praktisi', 'Diajar langsung oleh akademisi bergelar doktor (S3) dan praktisi industri berpengalaman di bidang IT, manufaktur, bisnis, dan K3.'],
            ['bi-cpu-fill', 'Laboratorium Mutakhir', 'Peralatan komputasi AI, laboratorium jaringan Cisco, studio teknik industri, perancangan logistik, dan pengujian K3 lingkungan.'],
            ['bi-buildings-fill', '100+ Mitra Industri & Korporasi', 'Kerjasama magang dan penempatan kerja luas di kawasan industri Batamindo, Panbil, BUMN, galangan kapal, dan instansi perbankan.'],
            ['bi-stars', 'Karakter Imtaq & Entrepreneur', 'Pembinaan karakter profesional muda yang jujur, amanah, berjiwa wirausaha mandiri, dan berlandaskan keimanan dan ketaqwaan.'],
            ['bi-award-fill', 'Sertifikasi Kompetensi SKPI', 'Kesempatan memperoleh Surat Keterangan Pendamping Ijazah (SKPI) dan sertifikasi kompetensi keahlian BNSP berstandar internasional.'],
        ];
        foreach ($data as $i => [$icon, $judul, $desk]) {
            DB::table('features')->insert([
                'icon' => $icon, 'judul' => $judul, 'deskripsi' => $desk, 'urutan' => $i + 1,
                'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('features', 'is_active')) {
            Schema::table('features', fn (Blueprint $t) => $t->dropColumn('is_active'));
        }
    }
};
