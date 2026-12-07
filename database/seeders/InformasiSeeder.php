<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\News;
use App\Models\Pengumuman;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Data awal Pengumuman & Agenda (hanya bila tabel masih kosong; tidak menimpa data admin).
 */
class InformasiSeeder extends Seeder
{
    public function run(): void
    {
        $this->pengumuman();
        $this->agenda();
    }

    private function pengumuman(): void
    {
        if (Pengumuman::exists()) {
            return;
        }

        // 1) salin pengumuman yang selama ini ditulis sebagai Berita (berita aslinya tetap ada)
        $copied = 0;
        if (Schema::hasTable('news')) {
            $news = News::where('status', 'published')
                ->where(fn ($q) => $q->where('category', 'like', '%Pengumuman%')->orWhere('title', 'like', '%Pengumuman%'))
                ->latest()->take(30)->get();
            foreach ($news as $n) {
                Pengumuman::create([
                    'judul' => Str::limit($n->title, 250, ''),
                    'slug' => Pengumuman::uniqueSlug($n->title),
                    'kategori' => 'Akademik',
                    'ringkasan' => $n->description ? Str::limit(strip_tags($n->description), 290) : null,
                    'isi' => $n->content,
                    'terbit_at' => $n->published_at ?? $n->created_at,
                    'status' => 'terbit',
                    'user_id' => $n->user_id,
                ]);
                $copied++;
            }
        }
        if ($copied) {
            return;
        }

        // 2) bila belum ada, isi dengan pengumuman yang selama ini tampil di beranda
        $items = [
            ['Pengumuman Pengisian KRS dan Validasi KRS Tahun Akademik 2026/2027 Gasal', '2026-08-15 08:00:00', true,
                'Informasi jadwal pengisian dan validasi Kartu Rencana Studi (KRS) Semester Gasal Tahun Akademik 2026/2027.',
                '<p>Diberitahukan kepada seluruh mahasiswa Fakultas Sains dan Teknologi Universitas Ibnu Sina bahwa pengisian dan validasi Kartu Rencana Studi (KRS) Semester Gasal Tahun Akademik 2026/2027 dilaksanakan sesuai kalender akademik.</p><p>Mahasiswa diharapkan berkonsultasi dengan Dosen Pembimbing Akademik sebelum melakukan validasi KRS. Informasi lebih lanjut dapat ditanyakan ke bagian Tata Usaha Fakultas.</p>'],
            ['Pengumuman Semester Antara TA. 2025-2026', '2026-08-01 08:00:00', false,
                'Informasi pelaksanaan Semester Antara Tahun Akademik 2025/2026.',
                '<p>Fakultas Sains dan Teknologi menyelenggarakan Semester Antara Tahun Akademik 2025/2026. Jadwal pendaftaran, perkuliahan, dan penyerahan nilai dapat dilihat pada menu Agenda.</p>'],
        ];
        foreach ($items as [$judul, $tgl, $penting, $ringkas, $isi]) {
            Pengumuman::create([
                'judul' => $judul, 'slug' => Pengumuman::uniqueSlug($judul), 'kategori' => 'Akademik',
                'ringkasan' => $ringkas, 'isi' => $isi, 'terbit_at' => $tgl, 'is_penting' => $penting, 'status' => 'terbit',
            ]);
        }
    }

    private function agenda(): void
    {
        if (Agenda::exists()) {
            return;
        }

        $items = [
            ['Pendaftaran Semester Antara', '2026-07-20', '2026-07-31', 'Pendaftaran mata kuliah Semester Antara TA. 2025/2026 bagi mahasiswa FST.'],
            ['Perkuliahan Semester Antara', '2026-08-03', '2026-08-28', 'Pelaksanaan perkuliahan Semester Antara TA. 2025/2026.'],
            ['Penyerahan Nilai Semester Antara', '2026-08-31', '2026-09-05', 'Batas penyerahan nilai Semester Antara oleh dosen pengampu.'],
        ];
        foreach ($items as [$judul, $mulai, $selesai, $ringkas]) {
            Agenda::create([
                'judul' => $judul, 'slug' => Agenda::uniqueSlug($judul), 'kategori' => 'Akademik',
                'ringkasan' => $ringkas, 'deskripsi' => '<p>'.e($ringkas).'</p>',
                'tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai, 'mode' => 'luring',
                'lokasi' => 'Fakultas Sains dan Teknologi, Universitas Ibnu Sina', 'penyelenggara' => 'Fakultas Sains dan Teknologi',
                'status' => 'terbit',
            ]);
        }
    }
}
