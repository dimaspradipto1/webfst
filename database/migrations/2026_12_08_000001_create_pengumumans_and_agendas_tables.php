<?php

use Database\Seeders\InformasiSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumumans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kategori', 50)->default('Akademik');
            $table->string('ringkasan', 300)->nullable();
            $table->longText('isi')->nullable();
            $table->string('lampiran_url', 500)->nullable();   // link Google Drive
            $table->string('lampiran_label', 120)->nullable();
            $table->timestamp('terbit_at')->nullable()->index();
            $table->date('berlaku_hingga')->nullable();
            $table->boolean('is_penting')->default(false);
            $table->string('status', 20)->default('terbit')->index(); // terbit | draft
            $table->unsignedInteger('dilihat')->default(0);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kategori', 50)->default('Akademik');
            $table->string('ringkasan', 300)->nullable();
            $table->longText('deskripsi')->nullable();
            $table->date('tanggal_mulai')->index();
            $table->date('tanggal_selesai')->nullable();
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            $table->string('mode', 20)->default('luring'); // luring | daring | hybrid
            $table->string('lokasi')->nullable();
            $table->string('link_daring', 500)->nullable();
            $table->string('link_pendaftaran', 500)->nullable();
            $table->string('penyelenggara')->nullable();
            $table->string('kontak')->nullable();
            $table->string('poster')->nullable();
            $table->boolean('is_penting')->default(false);
            $table->string('status', 20)->default('terbit')->index(); // terbit | draft
            $table->unsignedInteger('dilihat')->default(0);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        (new InformasiSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('agendas');
        Schema::dropIfExists('pengumumans');
    }
};
