<?php

namespace Database\Seeders;

use App\Models\VisiMisi;
use Illuminate\Database\Seeder;

class VisiMisiSeeder extends Seeder
{
    /**
     * Isi contoh lama (bertema kesehatan) yang diganti oleh migrasi.
     */
    public const OLD_TEXTS = [
        'Menjadi Fakultas Sains dan Teknologi yang unggul, terkemuka, dan berdaya saing global dalam penyelenggaraan Tri Dharma Perguruan Tinggi di bidang ilmu kesehatan yang berlandaskan nilai integritas dan kemanusiaan.',
        'Menyelenggarakan pendidikan akademik dan profesi kesehatan yang berkualitas dan berstandar nasional/internasional.',
        'Mengembangkan penelitian terapan dan inovatif di bidang ilmu kesehatan yang bermanfaat bagi masyarakat.',
        'Melaksanakan pengabdian kepada masyarakat secara berkelanjutan demi meningkatkan derajat kesehatan publik.',
        'Menjalin kerjasama strategis dengan institusi pelayanan kesehatan, rumah sakit, dan mitra global.',
    ];

    /**
     * Visi, Misi, Tujuan & Sasaran Fakultas Sains dan Teknologi.
     *
     * @return array<string, array<int, string>>
     */
    public static function items(): array
    {
        return [
            'visi' => [
                'Menjadi Fakultas Sains dan Teknologi Unggul, Bermartabat, Bereputasi Nasional dan Internasional serta berjiwa Entrepreneur berbasis Imtaq tahun 2029.',
            ],
            'misi' => [
                'Menyelenggarakan pendidikan dan pengajaran berkualitas berbasis teknologi informasi dan komunikasi untuk menghasilkan lulusan yang kompeten, profesional, berjiwa entrepreneur, dan berakhlak mulia.',
                'Melaksanakan penelitian yang inovatif, terapan, dan bernilai guna bagi pengembangan ilmu pengetahuan, teknologi, dan industri di tingkat nasional maupun internasional.',
                'Melaksanakan pengabdian kepada masyarakat berbasis riset yang berdaya guna dalam meningkatkan kesejahteraan masyarakat dan kemajuan bangsa.',
                'Menjalin kerja sama yang strategis, luas, dan berkelanjutan dengan institusi dalam dan luar negeri, dunia usaha, dan industri (DUDI).',
                'Mengembangkan tata kelola fakultas yang transparan, akuntabel, kredibel, dan berintegritas berlandaskan nilai-nilai iman dan taqwa (Imtaq).',
            ],
            'tujuan' => [
                'Menghasilkan lulusan sains dan teknologi yang kompeten, profesional, berjiwa entrepreneur, dan berakhlak mulia berlandaskan Imtaq.',
                'Menghasilkan penelitian inovatif dan terapan di bidang sains dan teknologi yang bermanfaat bagi industri dan masyarakat serta terpublikasi secara nasional dan internasional.',
                'Menghasilkan karya pengabdian kepada masyarakat berbasis riset dan teknologi tepat guna yang meningkatkan kesejahteraan masyarakat.',
                'Terwujudnya kerja sama yang strategis dan berkelanjutan dengan institusi dalam dan luar negeri serta dunia usaha dan industri (DUDI).',
                'Terwujudnya tata kelola fakultas yang transparan, akuntabel, kredibel, dan berintegritas.',
            ],
            'sasaran' => [
                'Meningkatnya mutu dan relevansi kurikulum berbasis Outcome Based Education (OBE) yang selaras dengan kebutuhan industri dan perkembangan teknologi.',
                'Meningkatnya persentase lulusan tepat waktu yang memiliki sertifikasi kompetensi dan terserap di dunia kerja atau berwirausaha.',
                'Meningkatnya jumlah penelitian, publikasi ilmiah, dan Hak Kekayaan Intelektual (HKI) dosen dan mahasiswa.',
                'Meningkatnya jumlah kegiatan pengabdian kepada masyarakat dan penerapan teknologi tepat guna.',
                'Meningkatnya jumlah dan kualitas kerja sama dengan mitra DUDI, pemerintah, dan institusi pendidikan.',
                'Meningkatnya peringkat akreditasi program studi dan kualitas layanan akademik berbasis sistem informasi.',
            ],
        ];
    }

    public function run(): void
    {
        VisiMisi::truncate();

        foreach (self::items() as $tipe => $poin) {
            foreach ($poin as $i => $isi) {
                VisiMisi::create(['tipe' => $tipe, 'isi' => $isi, 'urutan' => $i + 1]);
            }
        }
    }
}
