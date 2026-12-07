<?php

use App\Models\KalenderAkademik;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kalender_akademiks')) {
            Schema::create('kalender_akademiks', function (Blueprint $table) {
                $table->id();
                $table->unsignedSmallInteger('tahun_mulai')->unique(); // 2026 → TA 2026/2027
                $table->unsignedTinyInteger('bulan_mulai')->default(9);
                $table->longText('keterangan')->nullable();
                $table->string('file_pdf')->nullable();
                $table->string('file_nama')->nullable();
                $table->string('link_pdf', 500)->nullable();
                $table->string('link_pdf_en', 500)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('kalender_kegiatans')) {
            Schema::create('kalender_kegiatans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kalender_akademik_id')->constrained('kalender_akademiks')->cascadeOnDelete();
                $table->string('nama');
                $table->string('jenis', 30)->default('lainnya');
                $table->date('tanggal_mulai');
                $table->date('tanggal_selesai')->nullable();
                $table->string('keterangan', 500)->nullable();
                $table->timestamps();
                $table->index(['kalender_akademik_id', 'tanggal_mulai']);
            });
        }

        // Data awal (hanya bila masih kosong): TA 2026/2027 dari pengaturan Kalender Akademik lama
        if (DB::table('kalender_akademiks')->count() === 0) {
            $lama = Schema::hasTable('akademiks') ? DB::table('akademiks')->where('tipe', 'kalender')->first() : null;
            $ka = KalenderAkademik::create([
                'tahun_mulai' => 2026,
                'bulan_mulai' => 9,
                'keterangan' => $lama->deskripsi ?? '<p>Kalender Akademik memuat seluruh linimasa kegiatan perkuliahan Semester Ganjil dan Genap, termasuk masa registrasi ulang, pengisian KRS, ujian, hingga yudisium dan wisuda.</p>',
                'file_pdf' => $lama->file_dokumen ?? null,
                'file_nama' => $lama->file_nama ?? null,
                'link_pdf' => ! empty($lama->link_url) ? $lama->link_url : null,
                'is_active' => true,
            ]);
            $ka->isiLiburNasionalTetap();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kalender_kegiatans');
        Schema::dropIfExists('kalender_akademiks');
    }
};
