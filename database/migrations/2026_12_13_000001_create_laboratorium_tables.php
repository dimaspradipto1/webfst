<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Modul Laboratorium (berlaku untuk semua lab di Sarana, mis. Lab Komputer):
 * info operasional lab, jadwal praktikum, inventaris, peminjaman ruang, dan pengelola (laboran).
 * Non-destruktif: hanya menambah kolom/tabel.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('saranas', function (Blueprint $table) {
            $kolom = [
                'kapasitas' => fn () => $table->unsignedSmallInteger('kapasitas')->nullable(),
                'lokasi' => fn () => $table->string('lokasi', 150)->nullable(),
                'jam_operasional' => fn () => $table->string('jam_operasional', 150)->nullable(),
                'kepala_lab' => fn () => $table->string('kepala_lab', 150)->nullable(),
                'laboran' => fn () => $table->string('laboran', 150)->nullable(),
                'kontak_wa' => fn () => $table->string('kontak_wa', 30)->nullable(),
                'email' => fn () => $table->string('email', 150)->nullable(),
                'tata_tertib' => fn () => $table->longText('tata_tertib')->nullable(),
                'bisa_dipinjam' => fn () => $table->boolean('bisa_dipinjam')->default(false),
            ];
            foreach ($kolom as $nama => $buat) {
                if (! Schema::hasColumn('saranas', $nama)) {
                    $buat();
                }
            }
        });

        if (! Schema::hasTable('lab_jadwals')) {
            Schema::create('lab_jadwals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sarana_id')->constrained('saranas')->cascadeOnDelete();
                $table->foreignId('kalender_akademik_id')->nullable()->constrained('kalender_akademiks')->nullOnDelete();
                $table->unsignedTinyInteger('semester')->default(1); // 1 Gasal, 2 Genap
                $table->unsignedTinyInteger('hari'); // 1 Senin … 7 Minggu (ISO)
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->string('mata_kuliah', 150);
                $table->string('kelas', 50)->nullable();
                $table->string('prodi', 100)->nullable();
                $table->string('dosen', 150)->nullable();
                $table->string('keterangan', 255)->nullable();
                $table->timestamps();
                $table->index(['sarana_id', 'kalender_akademik_id', 'semester', 'hari'], 'lab_jadwal_cari');
            });
        }

        if (! Schema::hasTable('lab_inventaris')) {
            Schema::create('lab_inventaris', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sarana_id')->constrained('saranas')->cascadeOnDelete();
                $table->string('kode', 50)->nullable();
                $table->string('kategori', 40)->default('Perangkat Komputer');
                $table->string('nama', 150);
                $table->text('spesifikasi')->nullable();
                $table->unsignedSmallInteger('jumlah_baik')->default(0);
                $table->unsignedSmallInteger('jumlah_rusak_ringan')->default(0);
                $table->unsignedSmallInteger('jumlah_rusak_berat')->default(0);
                $table->string('satuan', 20)->default('unit');
                $table->unsignedSmallInteger('tahun_pengadaan')->nullable();
                $table->string('keterangan', 255)->nullable();
                $table->boolean('tampil_publik')->default(true);
                $table->unsignedSmallInteger('urutan')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('lab_peminjamans')) {
            Schema::create('lab_peminjamans', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 20)->unique();
                $table->foreignId('sarana_id')->constrained('saranas')->cascadeOnDelete();
                $table->string('nama', 150);
                $table->string('identitas', 40); // NIM / NIDN / NIP
                $table->string('jenis_pemohon', 20); // mahasiswa | dosen | tendik | umum
                $table->string('prodi', 100)->nullable();
                $table->string('no_hp', 20);
                $table->string('email', 150)->nullable();
                $table->text('keperluan');
                $table->unsignedSmallInteger('jumlah_peserta')->default(1);
                $table->date('tanggal');
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->string('status', 20)->default('menunggu'); // menunggu | disetujui | ditolak | dibatalkan | selesai
                $table->text('catatan_admin')->nullable();
                $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('diproses_at')->nullable();
                $table->string('ip', 45)->nullable();
                $table->timestamps();
                $table->index(['sarana_id', 'tanggal', 'status']);
            });
        }

        if (! Schema::hasTable('sarana_user')) {
            Schema::create('sarana_user', function (Blueprint $table) {
                $table->foreignId('sarana_id')->constrained('saranas')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->primary(['sarana_id', 'user_id']);
            });
        }

        // Lab Komputer dibuka untuk peminjaman (bisa diubah admin)
        DB::table('saranas')->where('slug', 'lab-komputer')->update(['bisa_dipinjam' => true]);
    }

    public function down(): void
    {
        Schema::dropIfExists('sarana_user');
        Schema::dropIfExists('lab_peminjamans');
        Schema::dropIfExists('lab_inventaris');
        Schema::dropIfExists('lab_jadwals');
        $ada = array_values(array_filter(
            ['kapasitas', 'lokasi', 'jam_operasional', 'kepala_lab', 'laboran', 'kontak_wa', 'email', 'tata_tertib', 'bisa_dipinjam'],
            fn ($k) => Schema::hasColumn('saranas', $k)
        ));
        if ($ada) {
            Schema::table('saranas', fn (Blueprint $t) => $t->dropColumn($ada));
        }
    }
};
