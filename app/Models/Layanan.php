<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Layanan extends Model
{
    protected $table = 'layanans';

    protected $fillable = [
        'icon',
        'judul',
        'slug',
        'dasar_hukum',
        'link',
        'deskripsi',
        'rincian',
        'urutan',
        'aktif',
        'gambar_banner',
        'hero_banners',
        'hero_effect',
        'hero_interval',
        'hero_speed',
        'layanan_kami',
        'foto_kaprodi',
        'nama_kaprodi',
        'jabatan_kaprodi',
        'sambutan_kaprodi',
        'visi',
        'misi',
        'tujuan',
        'profil_lulusan',
        'pengumuman_items',
        'epedoman_items',
        'esurat_judul',
        'esurat_deskripsi',
        'esurat_button_text',
        'esurat_url',
        'akreditasi_status',
        'akreditasi_sk',
        'akreditasi_link',
        'jenjang',
        'gelar',
        'masa_studi',
        'konsentrasi',
        'peluang_karir',
        'info_kontak_deskripsi',
        'kontak_email',
        'kontak_telepon',
        'link_pendaftaran',
        'keunggulan_strip',
        'cta_judul',
        'cta_deskripsi',
        'cta_button_text',
        'cta_button_url',
        'fasilitas_judul',
        'fasilitas_deskripsi',
        'fasilitas_items',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'layanan_kami' => 'array',
        'hero_banners' => 'array',
        'keunggulan_strip' => 'array',
        'fasilitas_items' => 'array',
        'pengumuman_items' => 'array',
        'epedoman_items' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($layanan) {
            if (empty($layanan->slug) && ! empty($layanan->judul)) {
                $layanan->slug = Str::slug($layanan->judul);
            }
        });
    }

    public function kurikulums(): HasMany
    {
        return $this->hasMany(Kurikulum::class, 'layanan_id');
    }

    /**
     * Daftar Program Studi bawaan Fakultas Sains dan Teknologi (FST).
     */
    public static function defaultProdis(): array
    {
        $prodis = [
            [
                'icon' => 'bi-pc-display',
                'judul' => 'Teknik Informatika',
                'jenjang' => 'Sarjana (S1)',
                'gelar' => 'S.Kom.',
                'deskripsi' => 'Program Studi S1 Teknik Informatika mencetak sarjana komputer yang kompeten dalam rekayasa perangkat lunak, pengembangan aplikasi web & mobile, kecerdasan buatan, jaringan komputer, dan keamanan siber.',
                'rincian' => "Kurikulum OBE selaras standar KKNI & kebutuhan industri digital\nPeminatan: Rekayasa Perangkat Lunak, Kecerdasan Buatan & Data Science, Jaringan & Keamanan Siber\nLaboratorium komputer, jaringan, dan pemrograman modern\nPeluang karir: Software Engineer, Data Scientist, Network Engineer, IT Consultant",
            ],
            [
                'icon' => 'bi-gear-wide-connected',
                'judul' => 'Teknik Industri',
                'jenjang' => 'Sarjana (S1)',
                'gelar' => 'S.T.',
                'deskripsi' => 'Program Studi S1 Teknik Industri menghasilkan sarjana teknik yang mampu merancang, memperbaiki, dan mengintegrasikan sistem produksi, manajemen mutu, ergonomi, serta optimasi proses di kawasan industri Batam.',
                'rincian' => "Kurikulum berbasis sistem produksi, manajemen mutu, dan riset operasi\nPraktik kerja di kawasan industri manufaktur Batam\nLaboratorium sistem produksi, ergonomi, dan perancangan\nPeluang karir: Production Planner, Quality Engineer, Process Improvement, Konsultan Industri",
            ],
            [
                'icon' => 'bi-truck',
                'judul' => 'Teknik Logistik',
                'jenjang' => 'Sarjana (S1)',
                'gelar' => 'S.T.',
                'deskripsi' => 'Program Studi S1 Teknik Logistik mendidik sarjana yang ahli dalam manajemen rantai pasok, transportasi, pergudangan, dan sistem distribusi untuk mendukung posisi strategis Batam sebagai kawasan perdagangan bebas.',
                'rincian' => "Kurikulum manajemen rantai pasok, transportasi, dan pergudangan\nKemitraan dengan perusahaan pelabuhan, ekspedisi, dan freight forwarder\nSimulasi sistem logistik & aplikasi ERP\nPeluang karir: Supply Chain Analyst, Logistics Planner, Warehouse Manager, Konsultan Logistik",
            ],
            [
                'icon' => 'bi-tsunami',
                'judul' => 'Teknik Perkapalan',
                'jenjang' => 'Sarjana (S1)',
                'gelar' => 'S.T.',
                'deskripsi' => 'Program Studi S1 Teknik Perkapalan menghasilkan sarjana teknik yang kompeten dalam desain, konstruksi, produksi, dan perawatan kapal serta bangunan lepas pantai, didukung industri galangan kapal di Batam.',
                'rincian' => "Kurikulum desain kapal, konstruksi, dan sistem permesinan kapal\nPraktik lapangan di galangan kapal dan industri maritim Batam\nLaboratorium gambar teknik & perancangan kapal berbasis software\nPeluang karir: Naval Architect, Shipyard Engineer, Surveyor Klasifikasi, Marine Consultant",
            ],
            [
                'icon' => 'bi-diagram-3-fill',
                'judul' => 'Sistem Informasi',
                'jenjang' => 'Sarjana (S1)',
                'gelar' => 'S.Kom.',
                'deskripsi' => 'Program Studi S1 Sistem Informasi mencetak sarjana yang mampu menganalisis, merancang, dan mengelola sistem informasi untuk mendukung proses bisnis, transformasi digital, dan pengambilan keputusan organisasi.',
                'rincian' => "Kurikulum analisis bisnis, basis data, dan tata kelola TI\nPeminatan: Sistem Informasi Bisnis, Business Intelligence, E-Business\nLaboratorium basis data, ERP, dan pengembangan sistem\nPeluang karir: System Analyst, Business Analyst, Database Administrator, IT Project Manager",
            ],
        ];

        foreach ($prodis as $i => &$p) {
            $p += [
                'dasar_hukum' => 'SK Kemendikbudristek & BAN-PT',
                'link' => null,
                'masa_studi' => '4 Tahun (8 Semester)',
                'urutan' => $i + 1,
                'aktif' => true,
            ];
        }
        unset($p);

        return $prodis;
    }

    public static function defaultLayananKami(): array
    {
        return [
            ['icon' => 'bi-mortarboard-fill', 'label' => 'SIAKAD', 'url' => '#'],
            ['icon' => 'bi-book-half', 'label' => 'Kurikulum', 'url' => '#kurikulum-prodi'],
            ['icon' => 'bi-calendar-check-fill', 'label' => 'Kalender Akademik', 'url' => '/kalender-akademik'],
            ['icon' => 'bi-file-earmark-text-fill', 'label' => 'Pedoman Akademik', 'url' => '/pedoman-akademik'],
            ['icon' => 'bi-journal-bookmark-fill', 'label' => 'E-Learning', 'url' => '#'],
            ['icon' => 'bi-people-fill', 'label' => 'Dosen & Tendik', 'url' => '/dosen'],
            ['icon' => 'bi-building-check', 'label' => 'Fasilitas & Lab', 'url' => '#fasilitas-prodi'],
            ['icon' => 'bi-person-plus-fill', 'label' => 'Pendaftaran PMB', 'url' => '/kontak'],
        ];
    }

    public static function defaultKeunggulanStrip(): array
    {
        return [
            ['icon' => 'bi-award-fill', 'judul' => 'Kurikulum OBE', 'subjudul' => 'Berbasis capaian & standar KKNI'],
            ['icon' => 'bi-cpu-fill', 'judul' => 'Praktikum Terpadu', 'subjudul' => 'Laboratorium modern & kemitraan industri'],
            ['icon' => 'bi-briefcase-fill', 'judul' => 'Siap Berkarir', 'subjudul' => 'Lulusan terserap di industri, teknologi & pemerintahan'],
        ];
    }

    public static function defaultEpedomanItems(string $prodiName = 'Program Studi'): array
    {
        return [
            ['judul' => 'Pedoman Akademik FST', 'deskripsi' => 'Buku pedoman resmi penyelenggaraan pendidikan dan tata tertib akademik Fakultas Sains dan Teknologi.', 'file' => null, 'url' => '/pedoman-akademik'],
            ['judul' => 'Pedoman PMB', 'deskripsi' => 'Panduan penerimaan mahasiswa baru, jalur seleksi, dan registrasi ulang.', 'file' => null, 'url' => '#'],
            ['judul' => 'Buku Kurikulum ' . $prodiName, 'deskripsi' => 'Struktur kurikulum lengkap, capaian pembelajaran lulusan, dan sebaran mata kuliah.', 'file' => null, 'url' => '#kurikulum-prodi'],
            ['judul' => 'Panduan Penasehat Akademik (PA)', 'deskripsi' => 'Prosedur bimbingan akademik mahasiswa bersama dosen pembimbing akademik.', 'file' => null, 'url' => '#'],
            ['judul' => 'Panduan Kerja Praktek (KP) / Magang', 'deskripsi' => 'Ketentuan pelaksanaan magang, praktik kerja lapangan, dan penyusunan laporan.', 'file' => null, 'url' => '#'],
            ['judul' => 'Panduan Kuliah Pengabdian Masyarakat (KPM)', 'deskripsi' => 'Pedoman kegiatan pengabdian masyarakat mahasiswa di lingkungan mitra.', 'file' => null, 'url' => '#'],
            ['judul' => 'Panduan Penulisan Skripsi / Tugas Akhir', 'deskripsi' => 'Format penulisan, tata cara pengajuan judul, seminar proposal, dan sidang akhir.', 'file' => null, 'url' => '#'],
            ['judul' => 'Panduan Laporan Praktikum', 'deskripsi' => 'Tata tertib laboratorium dan sistematika penyusunan laporan praktikum.', 'file' => null, 'url' => '#'],
        ];
    }

    public static function defaultFasilitasItems(): array
    {
        return [
            ['nama' => 'Laboratorium Terpadu', 'deskripsi' => 'Dilengkapi peralatan praktikum sains dan teknologi modern sesuai standar kompetensi nasional.', 'foto' => null],
            ['nama' => 'Ruang Kuliah Nyaman', 'deskripsi' => 'Ruang kelas ber-AC dengan dukungan multimedia interaktif untuk pembelajaran aktif.', 'foto' => null],
            ['nama' => 'Perpustakaan & E-Journal', 'deskripsi' => 'Akses koleksi buku sains & teknologi, jurnal nasional terakreditasi, dan repositori digital.', 'foto' => null],
            ['nama' => 'Ruang Diskusi & Riset', 'deskripsi' => 'Area kolaborasi mahasiswa dan dosen untuk bimbingan tugas akhir dan penelitian.', 'foto' => null],
        ];
    }
}
