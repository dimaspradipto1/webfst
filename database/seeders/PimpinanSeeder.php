<?php

namespace Database\Seeders;

use App\Models\Pimpinan;
use Illuminate\Database\Seeder;

class PimpinanSeeder extends Seeder
{
    /**
     * Data awal Profil Pimpinan (foto & profil lengkap diisi lewat admin).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function items(): array
    {
        return [
            ['kelompok' => 'universitas', 'nama' => 'Drg. Andi Tenri Ummu, MM', 'jabatan' => 'Ketua Yayasan Pendidikan Ibnu Sina Batam (YAPISTA)', 'unit' => null],
            ['kelompok' => 'universitas', 'nama' => 'Assoc. Prof. Dr. Ir. Larisang, S.T., M.T., IPU., ASEAN Eng.', 'jabatan' => 'Rektor Universitas Ibnu Sina (UIS)', 'unit' => null],
            ['kelompok' => 'fakultas', 'nama' => 'Assoc. Prof Ir. Sanusi, ST., M.Eng., Ph.D., IPM', 'jabatan' => 'Dekan Fakultas Sains & Teknologi', 'unit' => 'Universitas Ibnu Sina'],
            ['kelompok' => 'fakultas', 'nama' => 'Assoc. Prof Dr. Okta Veza, S.Kom,. M.Kom', 'jabatan' => 'Wakil Dekan I Fakultas Sains & Teknologi', 'unit' => 'Universitas Ibnu Sina'],
            ['kelompok' => 'fakultas', 'nama' => 'Andi Hepy Susanti, S.E., MM', 'jabatan' => 'Wakil Dekan II Fakultas Sains & Teknologi', 'unit' => 'Universitas Ibnu Sina'],
            ['kelompok' => 'prodi', 'nama' => 'Ir. Herman, ST., MT', 'jabatan' => 'Ketua Program Studi Teknik Industri', 'unit' => 'Fakultas Sains & Teknologi Universitas Ibnu Sina'],
            ['kelompok' => 'prodi', 'nama' => 'Dr. Army Trilidia D, S.Kom,M.Pd.T', 'jabatan' => "Kaprodi Teknik Informatika &\n(PLT) Kaprodi Sistem Informasi", 'unit' => 'Fakultas Sains & Teknologi Universitas Ibnu Sina'],
            ['kelompok' => 'prodi', 'nama' => 'Dr. Albertus Laurensius S, S.T., M.T', 'jabatan' => "Kaprodi Teknik Logistik &\n(PLT) Kaprodi Teknik Perkapalan", 'unit' => 'Fakultas Sains & Teknologi Universitas Ibnu Sina'],
        ];
    }

    public function run(): void
    {
        if (Pimpinan::exists()) {
            return; // jangan timpa data yang sudah dikelola admin
        }

        foreach (self::items() as $i => $item) {
            Pimpinan::create($item + [
                'slug' => Pimpinan::uniqueSlug($item['nama']),
                'urutan' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
