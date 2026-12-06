<?php

use Database\Seeders\VisiMisiSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ganti contoh Visi/Misi bertema kesehatan dengan Visi/Misi FST,
     * lalu isi Tujuan & Sasaran bila belum ada. Data yang sudah diubah admin tidak disentuh.
     */
    public function up(): void
    {
        if (! DB::getSchemaBuilder()->hasTable('visi_misis')) {
            return;
        }

        DB::table('visi_misis')->whereIn('isi', VisiMisiSeeder::OLD_TEXTS)->delete();

        $now = now();
        foreach (VisiMisiSeeder::items() as $tipe => $poin) {
            if (DB::table('visi_misis')->where('tipe', $tipe)->exists()) {
                continue;
            }
            foreach ($poin as $i => $isi) {
                DB::table('visi_misis')->insert([
                    'tipe' => $tipe,
                    'isi' => $isi,
                    'urutan' => $i + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('visi_misis')->whereIn('tipe', ['tujuan', 'sasaran'])->delete();
    }
};
