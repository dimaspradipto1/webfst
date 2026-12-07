<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    /**
     * Data awal staf sesuai bagan struktur organisasi (foto & detail dilengkapi lewat admin).
     *
     * @return array<int, array<string, string|null>>
     */
    public static function items(): array
    {
        return [
            ['nama' => 'M. Ansar, S.E., M.M', 'jabatan' => 'Staff Tata Usaha', 'unit' => 'Tata Usaha'],
            ['nama' => 'Mutiara Ayu Mawaddah, S.Kom., M.InfoTech', 'jabatan' => 'Ka. Humas dan Publikasi', 'unit' => 'Humas dan Publikasi'],
            ['nama' => 'Andi Amin Amirul M, S.Kom., M.Kom', 'jabatan' => 'Staff Humas dan Publikasi', 'unit' => 'Humas dan Publikasi'],
            ['nama' => 'Afrina, S.Kom., M.Si', 'jabatan' => 'Unit Penjaminan Mutu Internal (UPMI)', 'unit' => 'UPMI'],
            ['nama' => 'Atman Lucky Fernandes, S.Kom., M.Kom', 'jabatan' => "Sekretaris Prodi Teknik Informatika &\n(PLT) Sekretaris Prodi Sistem Informasi", 'unit' => 'Program Studi'],
            ['nama' => 'Amelia Rachmi Nasution, S.T., M.T', 'jabatan' => "Sekretaris Prodi Teknik Logistik &\n(PLT) Sekretaris Prodi Teknik Perkapalan", 'unit' => 'Program Studi'],
        ];
    }

    public function run(): void
    {
        if (Staff::exists()) {
            return; // jangan timpa data yang sudah dikelola admin
        }

        foreach (self::items() as $i => $item) {
            Staff::create($item + ['urutan' => $i + 1, 'is_active' => true]);
        }
    }
}
