<?php

use Database\Seeders\SaranaSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Ganti 6 sarana contoh lama dengan laboratorium FST yang ada:
     * Software, Multimedia, Hardware, Manufaktur & Sistem Produksi, Fisika, Komputer.
     * Hanya baris yang namanya persis nama contoh lama yang diubah (foto lab tetap).
     */
    public function up(): void
    {
        if (! Schema::hasTable('saranas')) return;

        $new = SaranaSeeder::items();
        foreach (SaranaSeeder::OLD_NAMES as $i => $old) {
            $row = DB::table('saranas')->where('nama', $old)->first();
            if (! $row) continue;
            $slug = Str::slug($new[$i]['nama']);
            if (DB::table('saranas')->where('slug', $slug)->where('id', '!=', $row->id)->exists()) {
                $slug .= '-' . $row->id;
            }
            DB::table('saranas')->where('id', $row->id)->update([
                'icon' => $new[$i]['icon'],
                'nama' => $new[$i]['nama'],
                'slug' => $slug,
                'deskripsi' => $new[$i]['deskripsi'],
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
    }
};
