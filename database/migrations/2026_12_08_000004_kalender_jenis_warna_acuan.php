<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Keterangan warna Kalender Akademik mengikuti acuan:
 * Libur · KRS · Kuliah · UTS/UAS · Nilai · Libur Kuliah (+ Sabtu/Ahad abu-abu, aturan tampilan).
 * Tidak menghapus kegiatan; jenis lama hanya dihapus bila tidak dipakai.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kalender_jenis')) {
            return;
        }

        $acuan = [
            'libur' => ['Libur', '#E53935', 10],
            'ujian' => ['UTS/UAS', '#F6A23A', 20],
            'nilai' => ['Nilai', '#F06EAA', 30],
            'registrasi' => ['KRS', '#3D85C6', 40],
            'cuti' => ['Libur Kuliah', '#DCE6F1', 50],
            'perkuliahan' => ['Kuliah', '#8BC34A', 70],
        ];
        foreach ($acuan as $kode => [$nama, $warna, $urutan]) {
            $ada = DB::table('kalender_jenis')->where('kode', $kode)->exists();
            $row = ['nama' => $nama, 'warna' => $warna, 'urutan' => $urutan, 'updated_at' => now()];
            $ada
                ? DB::table('kalender_jenis')->where('kode', $kode)->update($row)
                : DB::table('kalender_jenis')->insert($row + ['kode' => $kode, 'created_at' => now()]);
        }

        // Jenis bawaan yang tidak ada di acuan: hapus bila tidak dipakai, selain itu taruh di bawah
        foreach (['wisuda', 'lainnya'] as $kode) {
            $dipakai = Schema::hasTable('kalender_kegiatans') && DB::table('kalender_kegiatans')->where('jenis', $kode)->exists();
            $dipakai
                ? DB::table('kalender_jenis')->where('kode', $kode)->update(['urutan' => 80])
                : DB::table('kalender_jenis')->where('kode', $kode)->delete();
        }
    }

    public function down(): void
    {
        // data keterangan tidak dikembalikan
    }
};
