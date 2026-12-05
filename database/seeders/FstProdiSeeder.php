<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Mengganti daftar Program Studi menjadi 5 prodi FST tanpa menghapus baris lama
 * (menghapus akan ikut menghapus dosen & kurikulum terkait karena cascade).
 * Baris lama diperbarui sesuai urutan; prodi yang belum ada dibuat; kelebihan baris dinonaktifkan.
 *
 * php artisan db:seed --class=FstProdiSeeder --force
 */
class FstProdiSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = Layanan::defaultProdis();
        $titles = array_column($defaults, 'judul');
        $remaining = Layanan::orderBy('urutan')->orderBy('id')->get();

        foreach ($defaults as $i => $data) {
            $data['slug'] = Str::slug($data['judul']);

            // 1) prodi dengan nama sama, 2) baris lama (non-FST) berikutnya, 3) buat baru
            $row = $remaining->firstWhere('judul', $data['judul'])
                ?? $remaining->first(fn ($r) => ! in_array($r->judul, $titles, true));

            if ($row) {
                $row->update($data);
                $remaining = $remaining->reject(fn ($r) => $r->id === $row->id);
            } else {
                $row = Layanan::create($data);
            }

            $this->command?->info(($i + 1).'. '.$row->judul.' (id '.$row->id.', /layanan/'.$row->slug.')');
        }

        foreach ($remaining as $extra) {
            $extra->update(['aktif' => false, 'urutan' => 99]);
            $this->command?->warn('Dinonaktifkan: '.$extra->judul.' (id '.$extra->id.')');
        }
    }
}
