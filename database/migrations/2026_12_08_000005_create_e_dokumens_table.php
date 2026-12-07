<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('e_dokumens')) {
            Schema::create('e_dokumens', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('kategori', 60)->default('Panduan');
                $table->string('deskripsi', 500)->nullable();
                $table->string('link_url', 500)->nullable();
                $table->string('file_path')->nullable();
                $table->string('file_nama')->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->unsignedInteger('urutan')->default(0);
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('dilihat')->default(0);
                $table->timestamps();
            });
        }

        // Daftar awal dari website lama (link belum ada → disimpan nonaktif, admin tinggal menempel link)
        if (DB::table('e_dokumens')->count() === 0) {
            $awal = [
                ['Pedoman Akademik FST', 'Pedoman'],
                ['Pedoman PMB', 'Pedoman'],
                ['Panduan Akademik FST', 'Panduan'],
                ['Panduan Kerja Praktek (KP)', 'Panduan'],
                ['Panduan Kuliah Pengabdian Masyarakat (KPM)', 'Panduan'],
                ['Panduan Penulisan Skripsi', 'Panduan'],
                ['Panduan Laporan Praktikum', 'Panduan'],
            ];
            foreach ($awal as $i => [$nama, $kat]) {
                DB::table('e_dokumens')->insert([
                    'nama' => $nama, 'kategori' => $kat, 'urutan' => $i + 1, 'is_active' => false,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('e_dokumens');
    }
};
