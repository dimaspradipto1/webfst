<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 1. Periode Semester Gasal & Genap memakai tanggal dari–sampai.
 * 2. Jenis "Kegiatan Kampus" (kegiatan non-akademik/administrasi).
 * 3. Data Kalender Akademik UIS 2026/2027 sesuai dokumen resmi.
 * Tidak menghapus/mengubah kegiatan yang sudah ada; kegiatan hanya ditambahkan bila belum ada (nama + tanggal mulai).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kalender_akademiks', function (Blueprint $table) {
            foreach (['gasal_mulai', 'gasal_selesai', 'genap_mulai', 'genap_selesai'] as $i => $kol) {
                if (! Schema::hasColumn('kalender_akademiks', $kol)) {
                    $table->date($kol)->nullable()->after($i ? ['gasal_mulai', 'gasal_selesai', 'genap_mulai'][$i - 1] : 'bulan_genap');
                }
            }
        });

        if (Schema::hasTable('kalender_jenis') && ! DB::table('kalender_jenis')->where('kode', 'kegiatan')->exists()) {
            DB::table('kalender_jenis')->insert(['kode' => 'kegiatan', 'nama' => 'Kegiatan Kampus', 'warna' => '#0E9384', 'urutan' => 80, 'created_at' => now(), 'updated_at' => now()]);
        }

        // ── TA 2026/2027 ──
        $ka = DB::table('kalender_akademiks')->where('tahun_mulai', 2026)->first();
        if (! $ka) {
            $id = DB::table('kalender_akademiks')->insertGetId([
                'tahun_mulai' => 2026, 'bulan_mulai' => 8, 'bulan_genap' => 2, 'is_active' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $ka = DB::table('kalender_akademiks')->find($id);
        }
        if (! $ka->gasal_mulai) {
            DB::table('kalender_akademiks')->where('id', $ka->id)->update([
                'gasal_mulai' => '2026-08-01', 'gasal_selesai' => '2027-02-12',
                'genap_mulai' => '2027-02-01', 'genap_selesai' => '2027-09-03',
                'bulan_mulai' => 8, 'bulan_genap' => 2,
            ]);
        }

        $jenisAda = DB::table('kalender_jenis')->pluck('kode')->all();
        $j = fn ($kode) => in_array($kode, $jenisAda, true) ? $kode : 'kegiatan';
        $sebulan = fn ($bln) => 'Sepanjang bulan ' . $bln;

        // [nama, jenis, mulai, selesai|null, keterangan|null]
        $data = [
            // ── Semester Gasal 2026/2027 ──
            ['Family Gathering', 'kegiatan', '2026-08-01', '2026-08-02'],
            ['Evaluasi RKAT 2025', 'kegiatan', '2026-08-03', '2026-08-06'],
            ['Registrasi Ulang dan Pengisian KRS, Pembimbingan Akademik (Penasehat Akademik)', 'registrasi', '2026-08-05', '2026-08-14', 'Semester Gasal'],
            ['Sosialisasi IKU Perencanaan 1 Tahun', 'kegiatan', '2026-08-11'],
            ['Penyusunan RKAT Fakultas & Unit/Biro', 'kegiatan', '2026-08-12'],
            ['Pengajuan Cuti Kuliah', 'kegiatan', '2026-08-17', '2026-09-11', 'Semester Gasal'],
            ['Pengumpulan Draft Penyusunan RKAT Fakultas dan Unit', 'kegiatan', '2026-08-18'],
            ['Presentasi RKAT Fakultas dan Unit', 'kegiatan', '2026-08-19', '2026-08-20'],
            ['Pengenalan Kehidupan Kampus bagi Mahasiswa Baru', 'kegiatan', '2026-08-21', '2026-08-23'],
            ['Rapat Pimpinan Proker RKAT', 'kegiatan', '2026-08-24'],
            ['Penggantian/Pembatalan Mata Kuliah', 'registrasi', '2026-08-24', '2026-08-28', 'Semester Gasal'],
            ['Pleno Rencana Kerja Anggaran Tahunan UIS', 'kegiatan', '2026-08-26'],
            ['Milad ke-7 UIS', 'kegiatan', '2026-08-26'],
            ['Perayaan Milad ke-7 UIS', 'kegiatan', '2026-08-29', '2026-08-30'],
            ['Rapat Pertemuan Dosen Semester Gasal', 'kegiatan', '2026-08-31', '2026-09-04'],
            ['AMI dan IKU TW 3 Tahun 2026', 'kegiatan', '2026-09-01', '2026-09-30', $sebulan('September 2026')],
            ['Training Character Building', 'kegiatan', '2026-09-01', '2026-09-03'],
            ['Kuliah Umum', 'kegiatan', '2026-09-06'],
            ['Perkuliahan Semester Gasal', 'perkuliahan', '2026-09-07', '2027-01-16'],
            ['TOEFL', 'kegiatan', '2026-09-20', '2026-10-18'],
            ['Conference Liga Ilmu Serantau', 'kegiatan', '2026-09-21'],
            ['Coaching Clinic Penelitian dan PKM', 'kegiatan', '2026-10-21', '2026-10-22'],
            ['Pleno Penyerahan Data Peserta Calon Yudisium UIS untuk Wisuda XV', 'kegiatan', '2026-10-24'],
            ['Ujian Tengah Semester', 'ujian', '2026-10-26', '2026-10-31', 'Semester Gasal'],
            ['UTS Susulan', 'ujian', '2026-11-02', '2026-11-06', 'Semester Gasal'],
            ['Kuliah Pengabdian Masyarakat (KPM)', 'kegiatan', '2026-11-09', '2026-12-06', 'Semester Gasal'],
            ['AMI dan IKU TW 4 Tahun 2026', 'kegiatan', '2026-12-01', '2026-12-31', $sebulan('Desember 2026')],
            ['Wisuda XV', 'kegiatan', '2026-12-05'],
            ['Rektor Cup', 'kegiatan', '2026-12-07', '2026-12-11'],
            ['Libur Natal dan Tahun Baru', 'cuti', '2026-12-21', '2027-01-02'],
            ['Hibah Internal', 'kegiatan', '2027-01-07'],
            ['Ujian Akhir Semester', 'ujian', '2027-01-11', '2027-01-16', 'Semester Gasal'],
            ['UAS Susulan', 'ujian', '2027-01-18', '2027-01-22', 'Semester Gasal'],
            ['Monev Gasal', 'kegiatan', '2027-01-18', '2027-02-19'],
            ['Pengumpulan Nilai Akhir Semester Gasal', 'nilai', '2027-01-18', '2027-01-29'],
            ['Batas Pelaporan PDDIKTI Gasal', 'kegiatan', '2027-02-12'],

            // ── Semester Genap 2026/2027 ──
            ['Registrasi Ulang dan Pengisian KRS, Pembimbingan Akademik (Penasehat Akademik)', 'registrasi', '2027-02-01', '2027-02-12', 'Semester Genap'],
            ['Libur Puasa dan Hari Raya', 'cuti', '2027-02-08', '2027-03-13'],
            ['Rapat Pertemuan Dosen Semester Genap', 'kegiatan', '2027-02-15', '2027-02-19'],
            ['Penggantian/Pembatalan Mata Kuliah', 'registrasi', '2027-02-15', '2027-02-19', 'Semester Genap'],
            ['Pengajuan Cuti Kuliah', 'kegiatan', '2027-02-15', '2027-03-19', 'Semester Genap'],
            ['Coaching Clinic KI', 'kegiatan', '2027-02-20', '2027-02-21'],
            ['AMI dan IKU TW 1 Tahun 2027', 'kegiatan', '2027-03-01', '2027-03-31', $sebulan('Maret 2027')],
            ['Perkuliahan Semester Genap', 'perkuliahan', '2027-03-15', '2027-07-10'],
            ['Bimbingan Karir', 'kegiatan', '2027-04-01', '2027-04-30', $sebulan('April 2027')],
            ['Reword', 'kegiatan', '2027-04-15', '2027-05-01'],
            ['Pleno Penyerahan Data Peserta Calon Yudisium UIS untuk Wisuda XVI', 'kegiatan', '2027-04-24'],
            ['Workshop Kewirausahaan', 'kegiatan', '2027-05-01', '2027-05-31', $sebulan('Mei 2027')],
            ['Ujian Tengah Semester', 'ujian', '2027-05-03', '2027-05-08', 'Semester Genap'],
            ['UTS Susulan', 'ujian', '2027-05-10', '2027-05-14', 'Semester Genap'],
            ['Kuliah Pengabdian Masyarakat (KPM)', 'kegiatan', '2027-05-24', '2027-06-25', 'Semester Genap'],
            ['AMI dan IKU TW 2 Tahun 2027', 'kegiatan', '2027-06-01', '2027-06-30', $sebulan('Juni 2027')],
            ['Wisuda XVI UIS', 'kegiatan', '2027-06-05'],
            ['Bazar Kewirausahaan', 'kegiatan', '2027-06-21', '2027-06-25'],
            ['Ujian Akhir Semester', 'ujian', '2027-07-05', '2027-07-10', 'Semester Genap'],
            ['UAS Susulan', 'ujian', '2027-07-12', '2027-07-16', 'Semester Genap'],
            ['Pengumpulan Nilai Akhir Semester Genap', 'nilai', '2027-07-12', '2027-07-23'],
            ['Pendaftaran Semester Antara', 'registrasi', '2027-07-12', '2027-07-23'],
            ['Perkuliahan Semester Antara', 'perkuliahan', '2027-07-26', '2027-08-27'],
            ['Monev Genap', 'kegiatan', '2027-08-01', '2027-08-31'],
            ['Batas Pelaporan PDDIKTI Genap', 'kegiatan', '2027-08-20'],
            ['Penyerahan Nilai Semester Antara', 'nilai', '2027-08-30', '2027-09-03'],

            // Libur nasional bertanggal tetap yang kini masuk periode (Agustus 2026)
            ['Hari Kemerdekaan Republik Indonesia', 'libur', '2026-08-17'],
        ];

        foreach ($data as $row) {
            [$nama, $jenis, $mulai] = $row;
            $ada = DB::table('kalender_kegiatans')->where('kalender_akademik_id', $ka->id)
                ->where('nama', $nama)->whereDate('tanggal_mulai', $mulai)->exists();
            if ($ada) {
                continue;
            }
            DB::table('kalender_kegiatans')->insert([
                'kalender_akademik_id' => $ka->id,
                'nama' => $nama,
                'jenis' => $j($jenis),
                'jenjang' => 'semua',
                'tanggal_mulai' => $mulai,
                'tanggal_selesai' => $row[3] ?? null,
                'keterangan' => $row[4] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Data kalender tidak dihapus. Kolom tanggal semester dilepas (kembali ke pengaturan bulan).
        $kol = array_values(array_filter(['gasal_mulai', 'gasal_selesai', 'genap_mulai', 'genap_selesai'], fn ($k) => Schema::hasColumn('kalender_akademiks', $k)));
        if ($kol) {
            Schema::table('kalender_akademiks', fn (Blueprint $t) => $t->dropColumn($kol));
        }
    }
};
