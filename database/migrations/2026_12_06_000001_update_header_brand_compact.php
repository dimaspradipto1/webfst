<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Header lebih ringkas: tinggi lama 90 (default) -> 68
        if (Schema::hasTable('theme_settings') && Schema::hasColumn('theme_settings', 'header_height')) {
            DB::table('theme_settings')->where('header_height', '>=', 80)->update(['header_height' => 68]);
        }

        // Brand: judul Universitas Ibnu Sina + subjudul Fakultas Sains dan Teknologi
        if (Schema::hasTable('navbar_settings')) {
            DB::table('navbar_settings')
                ->where(function ($q) {
                    $q->where('frontend_title', 'FAKULTAS SAINS DAN TEKNOLOGI')
                      ->orWhere('frontend_title', 'UNIVERSITAS IBNU SINA');
                })
                ->update([
                    'frontend_title'    => 'UNIVERSITAS IBNU SINA',
                    'frontend_subtitle' => 'FAKULTAS SAINS DAN TEKNOLOGI',
                ]);
        }
    }

    public function down(): void
    {
    }
};
