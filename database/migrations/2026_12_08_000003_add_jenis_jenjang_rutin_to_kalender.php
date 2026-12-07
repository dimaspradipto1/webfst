<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kalender_jenis')) {
            Schema::create('kalender_jenis', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 40)->unique();
                $table->string('nama', 100);
                $table->string('warna', 7)->default('#0E9384');
                $table->unsignedSmallInteger('urutan')->default(0); // kecil = prioritas warna di sel tanggal
                $table->timestamps();
            });
        }

        if (DB::table('kalender_jenis')->count() === 0) {
            $default = [
                ['libur', 'Libur Nasional', '#D92D20'],
                ['cuti', 'Cuti Bersama / Libur Semester', '#FDA4AF'],
                ['ujian', 'Ujian Semester (Tengah & Akhir)', '#F79009'],
                ['wisuda', 'Yudisium & Wisuda', '#1570EF'],
                ['registrasi', 'Registrasi & KRS', '#046B26'],
                ['lainnya', 'Kegiatan Akademik Lain', '#0E9384'],
                ['perkuliahan', 'Perkuliahan', '#FED802'],
            ];
            foreach ($default as $i => [$kode, $nama, $warna]) {
                DB::table('kalender_jenis')->insert(['kode' => $kode, 'nama' => $nama, 'warna' => $warna, 'urutan' => ($i + 1) * 10, 'created_at' => now(), 'updated_at' => now()]);
            }
        }

        if (! Schema::hasColumn('kalender_kegiatans', 'jenjang')) {
            Schema::table('kalender_kegiatans', function (Blueprint $table) {
                $table->string('jenjang', 10)->default('semua')->after('jenis');
            });
        }

        if (! Schema::hasColumn('kalender_akademiks', 'jadwal_rutin')) {
            Schema::table('kalender_akademiks', function (Blueprint $table) {
                $table->json('jadwal_rutin')->nullable()->after('keterangan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kalender_akademiks', 'jadwal_rutin')) {
            Schema::table('kalender_akademiks', fn (Blueprint $t) => $t->dropColumn('jadwal_rutin'));
        }
        if (Schema::hasColumn('kalender_kegiatans', 'jenjang')) {
            Schema::table('kalender_kegiatans', fn (Blueprint $t) => $t->dropColumn('jenjang'));
        }
        Schema::dropIfExists('kalender_jenis');
    }
};
