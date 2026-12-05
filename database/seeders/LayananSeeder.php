<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Layanan::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 5 Program Studi Fakultas Sains dan Teknologi (FST)
        $layanans = Layanan::defaultProdis();

        foreach ($layanans as $l) {
            Layanan::create($l);
        }
    }
}
