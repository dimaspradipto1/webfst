<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faculty_stats', function (Blueprint $table) {
            if (! Schema::hasColumn('faculty_stats', 'display_mode')) {
                // ringkas = 4 angka di latar warna tema | tab = tab Mahasiswa/Prestasi/Kerjasama dengan foto
                $table->string('display_mode', 20)->default('ringkas');
            }
            foreach ([
                'prodi_label' => 'Program Studi',
                'mahasiswa_label' => 'Total Mahasiswa',
                'dosen_label' => 'Dosen',
                'alumni_label' => 'Alumni',
            ] as $col => $default) {
                if (! Schema::hasColumn('faculty_stats', $col)) {
                    $table->string($col, 100)->default($default);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('faculty_stats', function (Blueprint $table) {
            foreach (['display_mode', 'prodi_label', 'mahasiswa_label', 'dosen_label', 'alumni_label'] as $col) {
                if (Schema::hasColumn('faculty_stats', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
