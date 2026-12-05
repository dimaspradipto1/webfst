<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ganti warna ungu lama yang tersimpan di database dengan warna FST (merah maroon).
     */
    public function up(): void
    {
        $purples = ['#823ca2', '#823CA2', '#6f42c1', '#6F42C1', '#7c3aed', '#7C3AED', 'var(--fst-purple)'];

        if (Schema::hasTable('tri_dharmas') && Schema::hasColumn('tri_dharmas', 'warna')) {
            DB::table('tri_dharmas')->whereIn('warna', $purples)->update(['warna' => '#9f1521']);
        }

        if (Schema::hasTable('news_categories') && Schema::hasColumn('news_categories', 'color')) {
            DB::table('news_categories')->whereIn('color', $purples)->update(['color' => '#9f1521']);
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan ke ungu.
    }
};
