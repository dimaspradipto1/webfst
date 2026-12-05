<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organisasi_mahasiswas', function (Blueprint $table) {
            foreach ([
                'tagline' => fn () => $table->string('tagline', 200)->nullable(),
                'tech_stack' => fn () => $table->string('tech_stack', 255)->nullable(),
                'jumlah_anggota' => fn () => $table->unsignedInteger('jumlah_anggota')->nullable(),
                'github' => fn () => $table->string('github', 255)->nullable(),
                'website' => fn () => $table->string('website', 255)->nullable(),
            ] as $col => $add) {
                if (! Schema::hasColumn('organisasi_mahasiswas', $col)) {
                    $add();
                }
            }
        });

        if (! Schema::hasTable('organisasi_mahasiswa_images')) {
            Schema::create('organisasi_mahasiswa_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organisasi_mahasiswa_id')->constrained('organisasi_mahasiswas')->cascadeOnDelete();
                $table->string('path');
                $table->string('caption', 200)->nullable();
                $table->unsignedSmallInteger('urutan')->default(0);
                $table->timestamps();
            });
        }

        Schema::table('organisasi_mahasiswa_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('organisasi_mahasiswa_settings', 'terminal_host')) {
                $table->string('terminal_host', 60)->nullable();
            }
        });

        // Sesuaikan teks bawaan lama (UIS umum) ke FST bila belum pernah diubah admin
        DB::table('organisasi_mahasiswa_settings')->where('judul', 'Kiprah & Kepemimpinan Mahasiswa UIS')->update([
            'badge_teks' => 'LEMBAGA KEMAHASISWAAN · FST',
            'judul' => 'Kiprah & Inovasi Mahasiswa FST',
            'judul_highlight' => 'Inovasi',
            'deskripsi' => 'Himpunan program studi, komunitas developer, dan unit kegiatan mahasiswa Fakultas Sains dan Teknologi. Tempat mahasiswa belajar memimpin, berkolaborasi, dan membangun solusi teknologi nyata.',
            'hint_teks' => 'Klik kartu untuk melihat profil & galeri kegiatan',
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('organisasi_mahasiswa_images');
        Schema::table('organisasi_mahasiswas', function (Blueprint $table) {
            foreach (['tagline', 'tech_stack', 'jumlah_anggota', 'github', 'website'] as $col) {
                if (Schema::hasColumn('organisasi_mahasiswas', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
        Schema::table('organisasi_mahasiswa_settings', function (Blueprint $table) {
            if (Schema::hasColumn('organisasi_mahasiswa_settings', 'terminal_host')) {
                $table->dropColumn('terminal_host');
            }
        });
    }
};
