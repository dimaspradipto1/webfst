<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Pisahkan jabatan Kaprodi/Sekprodi gabungan (TIF & SI, TL & TP) menjadi per program studi.
 * Non-destruktif: jabatan gabungan diganti nama menjadi prodi pertama (akun & disposisi tetap),
 * jabatan prodi kedua dibuat baru dan pemegang akunnya disalin agar aksesnya tidak hilang.
 */
return new class extends Migration
{
    public function up(): void
    {
        $prodi = DB::table('layanans')->pluck('id', 'judul');
        $now = now();

        // [nama gabungan, [nama baru, singkatan, prodi], [nama baru, singkatan, prodi]]
        $pisah = [
            ['Ketua Program Studi Teknik Informatika dan Sistem Informasi', ['Ketua Program Studi Teknik Informatika', 'Kaprodi TIF', 'Teknik Informatika'], ['Ketua Program Studi Sistem Informasi', 'Kaprodi SI', 'Sistem Informasi']],
            ['Sekretaris Program Studi Teknik Informatika dan Sistem Informasi', ['Sekretaris Program Studi Teknik Informatika', 'Sekprodi TIF', 'Teknik Informatika'], ['Sekretaris Program Studi Sistem Informasi', 'Sekprodi SI', 'Sistem Informasi']],
            ['Ketua Program Studi Teknik Logistik dan Perkapalan', ['Ketua Program Studi Teknik Logistik', 'Kaprodi TL', 'Teknik Logistik'], ['Ketua Program Studi Teknik Perkapalan', 'Kaprodi TP', 'Teknik Perkapalan']],
            ['Sekretaris Program Studi Teknik Logistik dan Perkapalan', ['Sekretaris Program Studi Teknik Logistik', 'Sekprodi TL', 'Teknik Logistik'], ['Sekretaris Program Studi Teknik Perkapalan', 'Sekprodi TP', 'Teknik Perkapalan']],
        ];

        foreach ($pisah as [$gabung, [$nama1, $sing1, $p1], [$nama2, $sing2, $p2]]) {
            $lama = DB::table('jabatans')->where('nama', $gabung)->first();
            if (! $lama) {
                continue; // sudah dipisah / diubah manual
            }
            DB::table('jabatans')->where('id', $lama->id)->update(['nama' => $nama1, 'singkatan' => $sing1, 'updated_at' => $now]);
            DB::table('jabatan_layanan')->where('jabatan_id', $lama->id)->delete();
            if (isset($prodi[$p1])) {
                DB::table('jabatan_layanan')->insert(['jabatan_id' => $lama->id, 'layanan_id' => $prodi[$p1]]);
            }

            if (DB::table('jabatans')->where('nama', $nama2)->exists()) {
                continue;
            }
            $baru = DB::table('jabatans')->insertGetId([
                'nama' => $nama2, 'singkatan' => $sing2, 'grup' => 'prodi', 'akses_penuh' => $lama->akses_penuh,
                'urutan' => $lama->urutan, 'is_active' => $lama->is_active, 'created_at' => $now, 'updated_at' => $now,
            ]);
            if (isset($prodi[$p2])) {
                DB::table('jabatan_layanan')->insert(['jabatan_id' => $baru, 'layanan_id' => $prodi[$p2]]);
            }
            foreach (DB::table('jabatan_user')->where('jabatan_id', $lama->id)->pluck('user_id') as $uid) {
                DB::table('jabatan_user')->insert(['jabatan_id' => $baru, 'user_id' => $uid]);
            }
        }

        // Urutan jabatan prodi: per prodi, Ketua lalu Sekretaris
        $urut = ['Teknik Industri', 'Teknik Informatika', 'Sistem Informasi', 'Teknik Logistik', 'Teknik Perkapalan'];
        $n = 1;
        foreach ($urut as $p) {
            foreach (['Ketua', 'Sekretaris'] as $jab) {
                DB::table('jabatans')->where('nama', "{$jab} Program Studi {$p}")->update(['urutan' => $n++]);
            }
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan (menghindari kehilangan data akun/disposisi).
    }
};
