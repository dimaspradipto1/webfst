<?php

/*
|--------------------------------------------------------------------------
| SEO — Fakultas Sains dan Teknologi Universitas Ibnu Sina
|--------------------------------------------------------------------------
| Dipakai oleh partial layouts.frontend.partials.seo, sitemap.xml & robots.txt.
| Kode verifikasi Google Search Console / Bing cukup diisi di .env.
*/

return [
    'site_name' => 'Fakultas Sains dan Teknologi Universitas Ibnu Sina',
    'short_name' => 'FST UIS',
    'alternate_names' => ['FST UIS', 'Fakultas Sains & Teknologi UIS', 'Fakultas Sains dan Teknologi UIS Batam'],

    'default_title' => 'Fakultas Sains dan Teknologi Universitas Ibnu Sina Batam',
    'default_description' => 'Website resmi Fakultas Sains dan Teknologi (FST) Universitas Ibnu Sina Batam — program studi Teknik Informatika, Sistem Informasi, Teknik Industri, Teknik Logistik, dan Teknik Perkapalan. Info PMB, akademik, riset, dan kegiatan mahasiswa.',
    'default_keywords' => 'fakultas sains dan teknologi, fst uis, universitas ibnu sina, kampus batam, teknik informatika batam, sistem informasi batam, teknik industri batam, teknik logistik, teknik perkapalan, pmb uis',
    'default_image' => 'assets/img/logouis.png',

    'locale' => 'id_ID',
    'language' => 'id-ID',
    'theme_color' => '#9f1521',

    // Lokasi untuk structured data (Google Knowledge Panel / Maps)
    'address' => [
        'locality' => 'Batam',
        'region' => 'Kepulauan Riau',
        'postal_code' => '29444',
        'country' => 'ID',
    ],

    'parent_organization' => [
        'name' => 'Universitas Ibnu Sina',
        'url' => env('SEO_PARENT_URL', 'https://uis.ac.id'),
    ],

    'verification' => [
        'google' => env('GOOGLE_SITE_VERIFICATION'),
        'bing' => env('BING_SITE_VERIFICATION'),
    ],

    // Route yang tidak perlu diindeks (formulir, captcha, dll.)
    'noindex_routes' => [
        'homepage.alumni.create',
        'homepage.alumni.captcha-refresh',
        'homepage.survey-layanan',
        'homepage.permintaan-rilis',
        'homepage.pendampingan-acara',
    ],

    // Path yang diblokir untuk crawler di robots.txt
    'robots_disallow' => [
        '/dashboard',
        '/login',
        '/logout',
        '/my-profile',
        '/alumni/captcha-refresh',
        '/livewire/',
        '/*?q=',
    ],
];
