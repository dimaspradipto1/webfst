<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class ThemeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        // Frontend Brand & Header
        'primary_color',
        'primary_dark_color',
        'secondary_color',
        'secondary_dark_color',
        'header_bg_color',
        'header_text_color',
        'header_active_bg_color',
        'header_active_text_color',
        'header_pmb_bg_color',
        'header_pmb_text_color',
        'header_login_bg_color',
        'header_login_text_color',
        'header_lang_bg_color',
        'header_lang_text_color',
        'header_border_color',
        'header_height',
        'header_is_sticky',
        'hero_bg_color',
        'hero_border_color',

        // Frontend Footer
        'footer_bg_color',
        'footer_text_color',
        'footer_heading_color',
        'footer_border_top_color',
        'footer_link_color',
        'footer_link_hover_color',
        'footer_social_bg_color',
        'footer_social_text_color',

        // Admin / Dashboard
        'admin_primary_color',
        'admin_accent_color',
        'admin_header_bg_color',
        'admin_header_text_color',
        'admin_header_brand_color',
        'admin_header_border_color',
        'admin_header_height',
        'admin_sidebar_bg_color',
        'admin_sidebar_text_color',
        'admin_sidebar_active_bg_color',
        'admin_sidebar_active_text_color',
        'admin_sidebar_hover_bg_color',
        'admin_sidebar_hover_text_color',
        'sections_order',

        // Hero Slider Beranda
        'hero_slider_effect',
        'hero_slider_interval',
        'hero_slider_speed',
    ];

    protected $casts = [
        'header_is_sticky' => 'boolean',
        'sections_order' => 'array',
        'hero_slider_interval' => 'integer',
        'hero_slider_speed' => 'integer',
    ];

    /**
     * Model transisi slider hero beranda: key => [label, icon, deskripsi].
     */
    public static function heroSliderEffects(): array
    {
        return [
            'fade'       => ['label' => 'Fade Halus', 'icon' => 'bi-circle-half', 'desc' => 'Gambar memudar perlahan ke gambar berikutnya.'],
            'slide'      => ['label' => 'Geser Horizontal', 'icon' => 'bi-arrow-left-right', 'desc' => 'Gambar bergeser dari kanan ke kiri.'],
            'slide-up'   => ['label' => 'Geser Vertikal', 'icon' => 'bi-arrow-down-up', 'desc' => 'Gambar naik dari bawah ke atas.'],
            'zoom'       => ['label' => 'Zoom Masuk', 'icon' => 'bi-zoom-in', 'desc' => 'Gambar baru muncul dengan efek zoom dari dekat.'],
            'kenburns'   => ['label' => 'Ken Burns', 'icon' => 'bi-camera-reels', 'desc' => 'Fade + zoom pelan sinematik selama tampil.'],
            'blur'       => ['label' => 'Blur Dissolve', 'icon' => 'bi-droplet-half', 'desc' => 'Transisi lembut dengan efek kabur (blur).'],
            'flip'       => ['label' => 'Flip 3D', 'icon' => 'bi-symmetry-vertical', 'desc' => 'Gambar berputar seperti membalik kartu.'],
            'curtain'    => ['label' => 'Tirai (Wipe)', 'icon' => 'bi-layout-sidebar-inset-reverse', 'desc' => 'Gambar baru terbuka seperti tirai.'],
            'random'     => ['label' => 'Acak', 'icon' => 'bi-shuffle', 'desc' => 'Setiap pergantian memakai efek berbeda secara acak.'],
        ];
    }

    public static function sectionCatalog(): array
    {
        return [
            'hero-banner'          => ['label' => 'Banner Hero (Slider)', 'icon' => 'bi-images'],
            'profil-singkat'       => ['label' => 'Profil FST & Video', 'icon' => 'bi-building'],
            'statistik-fakultas'   => ['label' => 'Statistik FST', 'icon' => 'bi-bar-chart-line'],
            'keunggulan'           => ['label' => 'Keunggulan FST', 'icon' => 'bi-patch-check'],
            'pmb'                  => ['label' => 'Banner PMB & Pendaftaran', 'icon' => 'bi-pencil-square'],
            'fasilitas'            => ['label' => 'Sarana & Fasilitas Kampus', 'icon' => 'bi-cpu'],
            'prestasi'             => ['label' => 'Prestasi Mahasiswa', 'icon' => 'bi-trophy'],
            'organisasi-mahasiswa' => ['label' => 'Organisasi Mahasiswa', 'icon' => 'bi-people'],
            'galeri'               => ['label' => 'Galeri Kegiatan', 'icon' => 'bi-camera'],
            'media-sosial'         => ['label' => 'Media Sosial', 'icon' => 'bi-instagram'],
            'berita'               => ['label' => 'Berita Terkini', 'icon' => 'bi-newspaper'],
            'alumni'               => ['label' => 'Alumni & Testimoni', 'icon' => 'bi-mortarboard'],
            'layanan-terkait'      => ['label' => 'Layanan Terkait', 'icon' => 'bi-grid'],
            'mitra'                => ['label' => 'Mitra Kerjasama', 'icon' => 'bi-diagram-3'],
            'faq'                  => ['label' => 'Tanya Jawab (FAQ)', 'icon' => 'bi-question-circle'],
        ];
    }

    public static function defaultSections(): array
    {
        $sections = [];
        $i = 1;
        foreach (array_keys(self::sectionCatalog()) as $key) {
            $sections[$key] = [
                'order' => $i++,
                'visible' => true,
            ];
        }
        return $sections;
    }

    public function getLayoutSections(): array
    {
        $catalog = self::sectionCatalog();
        $defaults = self::defaultSections();
        $saved = is_array($this->sections_order) ? $this->sections_order : [];

        foreach ($saved as $key => $row) {
            if (isset($defaults[$key])) {
                $defaults[$key] = [
                    'order' => (int) ($row['order'] ?? $defaults[$key]['order']),
                    'visible' => (bool) ($row['visible'] ?? true),
                ];
            }
        }

        uasort($defaults, fn ($a, $b) => $a['order'] <=> $b['order']);

        $i = 1;
        foreach ($defaults as $k => &$item) {
            $item['order'] = $i++;
            $item['label'] = $catalog[$k]['label'] ?? $k;
            $item['icon'] = $catalog[$k]['icon'] ?? 'bi-square';
        }
        unset($item);

        return $defaults;
    }

    public static function defaultAttributes(): array
    {
        return [
            // Palet default: Merah Maroon #9F1521, Kuning #FED802, Putih #FFFFFF, Hitam #000000
            'primary_color'                  => '#9f1521',
            'primary_dark_color'             => '#7a1019',
            'secondary_color'                => '#fed802',
            'secondary_dark_color'           => '#e5c302',
            'header_bg_color'                => '#9f1521',
            'header_text_color'              => '#ffffff',
            'header_active_bg_color'         => '#fed802',
            'header_active_text_color'       => '#000000',
            'header_pmb_bg_color'            => '#fed802',
            'header_pmb_text_color'          => '#000000',
            'header_login_bg_color'          => '#ffffff',
            'header_login_text_color'        => '#9f1521',
            'header_lang_bg_color'           => '#7a1019',
            'header_lang_text_color'         => '#ffffff',
            'header_border_color'            => '#fed802',
            'header_height'                  => 90,
            'header_is_sticky'               => true,
            'hero_bg_color'                  => '#9f1521',
            'hero_border_color'              => '#fed802',

            'footer_bg_color'                => '#000000',
            'footer_text_color'              => '#ffffff',
            'footer_heading_color'           => '#fed802',
            'footer_border_top_color'        => '#9f1521',
            'footer_link_color'              => '#ffffff',
            'footer_link_hover_color'        => '#fed802',
            'footer_social_bg_color'         => '#9f1521',
            'footer_social_text_color'       => '#ffffff',

            'admin_primary_color'            => '#9f1521',
            'admin_accent_color'             => '#fed802',
            'admin_header_bg_color'          => '#9f1521',
            'admin_header_text_color'        => '#ffffff',
            'admin_header_brand_color'       => '#fed802',
            'admin_header_border_color'      => '#fed802',
            'admin_header_height'            => 78,
            'admin_sidebar_bg_color'         => '#ffffff',
            'admin_sidebar_text_color'       => '#000000',
            'admin_sidebar_active_bg_color'  => '#fbeaec',
            'admin_sidebar_active_text_color'=> '#9f1521',
            'admin_sidebar_hover_bg_color'   => '#fdf4f5',
            'admin_sidebar_hover_text_color' => '#9f1521',
            'sections_order'                 => self::defaultSections(),
            'hero_slider_effect'             => 'slide',
            'hero_slider_interval'           => 5000,
            'hero_slider_speed'              => 900,
        ];
    }

    public static function current(): self
    {
        try {
            if (!Schema::hasTable('theme_settings')) {
                return new self(self::defaultAttributes());
            }

            $setting = self::first();
            if (!$setting) {
                $setting = self::create(self::defaultAttributes());
            }

            return $setting;
        } catch (\Throwable $e) {
            return new self(self::defaultAttributes());
        }
    }
}
