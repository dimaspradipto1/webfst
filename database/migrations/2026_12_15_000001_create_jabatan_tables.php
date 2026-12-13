<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Jabatan struktural FST sebagai tujuan disposisi Saran & Masukan.
 * Setiap jabatan dapat dipegang satu/lebih akun; Tata Usaha sebagai pengelola (akses penuh).
 * Non-destruktif: hanya membuat tabel/kolom baru dan mengisi data awal bila belum ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('jabatans')) {
            Schema::create('jabatans', function (Blueprint $t) {
                $t->id();
                $t->string('nama', 150);
                $t->string('singkatan', 40)->nullable();
                $t->string('grup', 20)->default('unit'); // pimpinan | prodi | unit | lab
                $t->boolean('akses_penuh')->default(false); // melihat & mengelola semua saran (mis. Tata Usaha)
                $t->unsignedSmallInteger('urutan')->default(0);
                $t->boolean('is_active')->default(true);
                $t->timestamps();
            });
        }
        if (! Schema::hasTable('jabatan_user')) {
            Schema::create('jabatan_user', function (Blueprint $t) {
                $t->foreignId('jabatan_id')->constrained()->cascadeOnDelete();
                $t->foreignId('user_id')->constrained()->cascadeOnDelete();
                $t->primary(['jabatan_id', 'user_id']);
            });
        }
        if (! Schema::hasTable('jabatan_layanan')) {
            Schema::create('jabatan_layanan', function (Blueprint $t) {
                $t->foreignId('jabatan_id')->constrained()->cascadeOnDelete();
                $t->foreignId('layanan_id')->constrained()->cascadeOnDelete();
                $t->primary(['jabatan_id', 'layanan_id']);
            });
        }
        if (! Schema::hasTable('jabatan_sarana')) {
            Schema::create('jabatan_sarana', function (Blueprint $t) {
                $t->foreignId('jabatan_id')->constrained()->cascadeOnDelete();
                $t->foreignId('sarana_id')->constrained()->cascadeOnDelete();
                $t->primary(['jabatan_id', 'sarana_id']);
            });
        }
        if (! Schema::hasColumn('sarans', 'jabatan_id')) {
            Schema::table('sarans', function (Blueprint $t) {
                $t->foreignId('jabatan_id')->nullable()->after('sarana_id')->constrained()->nullOnDelete();
                $t->timestamp('disposisi_at')->nullable()->after('jabatan_id');
            });
        }

        $this->isiAwal();
    }

    private function isiAwal(): void
    {
        if (DB::table('jabatans')->exists()) {
            return;
        }
        $prodi = DB::table('layanans')->pluck('id', 'judul');
        $lab = DB::table('saranas')->pluck('id', 'nama');
        $p = fn (array $n) => collect($n)->map(fn ($x) => $prodi[$x] ?? null)->filter()->values()->all();
        $l = fn (array $n) => collect($n)->map(fn ($x) => $lab[$x] ?? null)->filter()->values()->all();

        // [nama, singkatan, grup, akses_penuh, prodi[], lab[]]
        $data = [
            ['Dekan', 'Dekan', 'pimpinan', true, [], []],
            ['Wakil Dekan I (Akademik, Kemahasiswaan dan Pusat Karir)', 'WD I', 'pimpinan', false, [], []],
            ['Wakil Dekan II (Administrasi dan SDM)', 'WD II', 'pimpinan', false, [], []],
            ['Ketua Program Studi Teknik Industri', 'Kaprodi TI', 'prodi', false, $p(['Teknik Industri']), []],
            ['Sekretaris Program Studi Teknik Industri', 'Sekprodi TI', 'prodi', false, $p(['Teknik Industri']), []],
            ['Ketua Program Studi Teknik Informatika dan Sistem Informasi', 'Kaprodi TIF & SI', 'prodi', false, $p(['Teknik Informatika', 'Sistem Informasi']), []],
            ['Sekretaris Program Studi Teknik Informatika dan Sistem Informasi', 'Sekprodi TIF & SI', 'prodi', false, $p(['Teknik Informatika', 'Sistem Informasi']), []],
            ['Ketua Program Studi Teknik Logistik dan Perkapalan', 'Kaprodi TL & TP', 'prodi', false, $p(['Teknik Logistik', 'Teknik Perkapalan']), []],
            ['Sekretaris Program Studi Teknik Logistik dan Perkapalan', 'Sekprodi TL & TP', 'prodi', false, $p(['Teknik Logistik', 'Teknik Perkapalan']), []],
            ['Tata Usaha', 'TU', 'unit', true, [], []],
            ['UPMI (Unit Penjaminan Mutu Internal)', 'UPMI', 'unit', false, [], []],
            ['Kepala UPPM', 'Ka. UPPM', 'unit', false, [], []],
            ['Staf UPPM', 'Staf UPPM', 'unit', false, [], []],
            ['Kepala Humas dan Publikasi', 'Ka. Humas', 'unit', false, [], []],
            ['Staf Humas dan Publikasi', 'Staf Humas', 'unit', false, [], []],
            ['LPTI', 'LPTI', 'unit', false, [], []],
            ['Kepala Laboratorium Fakultas', 'Ka. Lab', 'lab', false, [], array_values($lab->all())],
            ['Staf Laboratorium Teknik Industri', 'Staf Lab TI', 'lab', false, [], []],
            ['Staf Laboratorium Teknik Komputer', 'Staf Lab TK', 'lab', false, [], $l(['Lab Software', 'Lab Multimedia', 'Lab Hardware', 'Lab Komputer'])],
            ['Staf Laboratorium Proses Produksi', 'Staf Lab PP', 'lab', false, [], $l(['Lab Manufaktur & Sistem Produksi'])],
        ];
        $now = now();
        foreach ($data as $i => [$nama, $singkat, $grup, $penuh, $prodiIds, $labIds]) {
            $id = DB::table('jabatans')->insertGetId([
                'nama' => $nama, 'singkatan' => $singkat, 'grup' => $grup, 'akses_penuh' => $penuh,
                'urutan' => $i + 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
            foreach ($prodiIds as $pid) {
                DB::table('jabatan_layanan')->insert(['jabatan_id' => $id, 'layanan_id' => $pid]);
            }
            foreach ($labIds as $lid) {
                DB::table('jabatan_sarana')->insert(['jabatan_id' => $id, 'sarana_id' => $lid]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('sarans', 'jabatan_id')) {
            Schema::table('sarans', function (Blueprint $t) {
                $t->dropConstrainedForeignId('jabatan_id');
                $t->dropColumn('disposisi_at');
            });
        }
        Schema::dropIfExists('jabatan_sarana');
        Schema::dropIfExists('jabatan_layanan');
        Schema::dropIfExists('jabatan_user');
        Schema::dropIfExists('jabatans');
    }
};
