<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul Saran & Masukan: kotak saran publik dengan tujuan unit (Fakultas/Prodi/Lab/Umum),
 * kode tiket + PIN, tanggapan resmi, log audit, dan penugasan pengelola prodi.
 * Hanya menambah tabel baru — tidak mengubah/menghapus data yang ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sarans')) {
            Schema::create('sarans', function (Blueprint $t) {
                $t->id();
                $t->string('kode', 20)->unique();
                $t->string('pin_hash');
                $t->string('tujuan', 20)->index();            // fakultas | prodi | lab | umum
                $t->foreignId('layanan_id')->nullable()->constrained('layanans')->nullOnDelete();
                $t->foreignId('sarana_id')->nullable()->constrained('saranas')->nullOnDelete();
                $t->string('jenis', 20);                       // saran | kritik | keluhan | apresiasi | pertanyaan
                $t->string('kategori', 40)->index();
                $t->string('judul', 150);
                $t->text('isi');
                $t->string('lampiran')->nullable();            // disimpan di disk privat
                $t->boolean('anonim')->default(false);
                $t->string('nama', 150)->nullable();
                $t->string('status_pelapor', 20)->default('umum');
                $t->string('identitas', 40)->nullable();
                $t->string('email', 150)->nullable();
                $t->string('no_hp', 20)->nullable();
                $t->boolean('izin_publik')->default(false);    // persetujuan pelapor untuk dipublikasikan
                $t->string('status', 20)->default('baru')->index(); // baru | diproses | selesai | ditolak
                $t->string('prioritas', 10)->default('normal');
                $t->text('balasan')->nullable();
                $t->foreignId('dibalas_oleh')->nullable()->constrained('users')->nullOnDelete();
                $t->timestamp('dibalas_at')->nullable();
                $t->text('catatan_internal')->nullable();
                $t->boolean('tampil_publik')->default(false);
                $t->unsignedTinyInteger('rating')->nullable();
                $t->string('rating_komentar', 500)->nullable();
                $t->timestamp('rating_at')->nullable();
                $t->timestamp('diproses_at')->nullable();
                $t->timestamp('selesai_at')->nullable();
                $t->string('ip', 45)->nullable();
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('saran_logs')) {
            Schema::create('saran_logs', function (Blueprint $t) {
                $t->id();
                $t->foreignId('saran_id')->constrained('sarans')->cascadeOnDelete();
                $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $t->string('aksi', 30);
                $t->string('keterangan', 500)->nullable();
                $t->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('layanan_user')) {
            Schema::create('layanan_user', function (Blueprint $t) {
                $t->foreignId('layanan_id')->constrained('layanans')->cascadeOnDelete();
                $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $t->primary(['layanan_id', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_user');
        Schema::dropIfExists('saran_logs');
        Schema::dropIfExists('sarans');
    }
};
