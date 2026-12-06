<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Konten default mitra kerja sama berupa placeholder "#" (tanpa logo).
     * Admin mengganti nama & logo mitra asli melalui panel admin.
     */
    public function run(): void
    {
        Partner::truncate();

        for ($i = 1; $i <= 8; $i++) {
            Partner::create([
                'nama' => '#',
                'logo' => null,
                'urutan' => $i,
                'aktif' => true,
            ]);
        }
    }
}
