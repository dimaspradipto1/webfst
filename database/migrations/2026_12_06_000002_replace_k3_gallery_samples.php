<?php

use Database\Seeders\GallerySeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Ganti contoh galeri lama bertema kesehatan/K3 dengan contoh kegiatan
     * Fakultas Sains dan Teknologi. Hanya baris yang judulnya persis judul
     * contoh lama yang diubah; galeri unggahan admin tidak disentuh.
     */
    public function up(): void
    {
        if (! Schema::hasTable('galleries')) return;

        $new = GallerySeeder::items();
        foreach (GallerySeeder::OLD_TITLES as $i => $old) {
            $row = DB::table('galleries')->where('judul', $old)->first();
            if (! $row) continue;
            $slug = Str::slug($new[$i]['judul']);
            if (DB::table('galleries')->where('slug', $slug)->where('id', '!=', $row->id)->exists()) {
                $slug .= '-' . $row->id;
            }
            DB::table('galleries')->where('id', $row->id)->update([
                'judul'     => $new[$i]['judul'],
                'slug'      => $slug,
                'deskripsi' => $new[$i]['deskripsi'],
                'updated_at'=> now(),
            ]);
        }
    }

    public function down(): void
    {
    }
};
