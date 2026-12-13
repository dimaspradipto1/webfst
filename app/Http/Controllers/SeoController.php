<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Layanan;
use App\Models\News;
use App\Models\OrganisasiMahasiswa;
use App\Models\Pimpinan;
use App\Models\Prestasi;
use App\Models\Sarana;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

class SeoController extends Controller
{
    /**
     * sitemap.xml dinamis — semua halaman publik + konten (berita, prodi, galeri, dst.).
     */
    public function sitemap(): Response
    {
        $urls = [];
        $add = function (string $loc, $lastmod = null, string $freq = 'weekly', string $priority = '0.6', ?string $image = null) use (&$urls) {
            $urls[$loc] = [
                'loc' => $loc,
                'lastmod' => $lastmod ? $lastmod->toAtomString() : null,
                'changefreq' => $freq,
                'priority' => $priority,
                'image' => $image,
            ];
        };

        // Halaman statis (prioritas sesuai pentingnya)
        $static = [
            'homepage' => ['daily', '1.0'],
            'homepage.layanan' => ['weekly', '0.9'],
            'homepage.tentang' => ['monthly', '0.8'],
            'homepage.visi-misi' => ['monthly', '0.8'],
            'homepage.sambutan-rektor' => ['monthly', '0.7'],
            'homepage.pimpinan' => ['monthly', '0.7'],
            'homepage.struktur-organisasi' => ['monthly', '0.6'],
            'homepage.sejarah' => ['yearly', '0.6'],
            'homepage.kurikulum' => ['monthly', '0.7'],
            'homepage.kalender-akademik' => ['monthly', '0.6'],
            'homepage.pedoman-akademik' => ['monthly', '0.6'],
            'homepage.news' => ['daily', '0.9'],
            'homepage.pengumuman' => ['daily', '0.8'],
            'homepage.agenda' => ['daily', '0.8'],
            'homepage.galeri' => ['weekly', '0.6'],
            'homepage.prestasi' => ['weekly', '0.7'],
            'homepage.organisasi' => ['monthly', '0.6'],
            'homepage.testimoni' => ['monthly', '0.5'],
            'homepage.faq' => ['monthly', '0.6'],
            'homepage.unduhan' => ['monthly', '0.5'],
            'homepage.e-dokumen' => ['monthly', '0.6'],
            'homepage.laboratorium' => ['weekly', '0.7'],
            'homepage.humas' => ['monthly', '0.4'],
            'homepage.kontak' => ['yearly', '0.7'],
            'homepage.saran' => ['weekly', '0.6'],
        ];
        foreach ($static as $name => [$freq, $prio]) {
            if (Route::has($name)) {
                $add(route($name), null, $freq, $prio);
            }
        }

        $img = fn ($path) => $path ? asset('storage/'.$path) : null;

        $this->safe(function () use ($add, $img) {
            foreach (News::where('status', 'published')->latest('published_at')->get(['id', 'slug', 'thumbnail', 'updated_at']) as $n) {
                $add(route('homepage.news.detail', $n->slug ?: $n->id), $n->updated_at, 'monthly', '0.7', $img($n->thumbnail));
            }
        });

        $this->safe(function () use ($add) {
            foreach (\App\Models\Pengumuman::tampil()->latest('terbit_at')->get(['slug', 'updated_at']) as $p) {
                $add(route('homepage.pengumuman.detail', $p->slug), $p->updated_at, 'monthly', '0.6');
            }
            foreach (\App\Models\Agenda::tampil()->latest('tanggal_mulai')->get() as $a) {
                $add(route('homepage.agenda.detail', $a->slug), $a->updated_at, 'weekly', '0.6', $a->poster_url);
            }
        });

        $this->safe(function () use ($add, $img) {
            foreach (Layanan::where('aktif', true)->whereNotNull('slug')->orderBy('urutan')->get(['slug', 'gambar_banner', 'updated_at']) as $l) {
                $add(route('homepage.layanan.detail', $l->slug), $l->updated_at, 'weekly', '0.9', $img($l->gambar_banner));
            }
        });

        $this->safe(function () use ($add) {
            foreach (Sarana::where('is_active', true)->whereNotNull('slug')->orderBy('urutan')->get(['slug', 'updated_at']) as $s) {
                $add(route('homepage.fasilitas.detail', $s->slug), $s->updated_at, 'monthly', '0.6');
            }
        });

        $this->safe(function () use ($add, $img) {
            foreach (Gallery::whereNotNull('slug')->latest()->get(['slug', 'url', 'updated_at']) as $g) {
                $add(route('homepage.galeri.detail', $g->slug), $g->updated_at, 'monthly', '0.5', $img($g->url));
            }
        });

        $this->safe(function () use ($add, $img) {
            foreach (Prestasi::where('is_active', true)->whereNotNull('slug')->get(['slug', 'foto', 'updated_at']) as $p) {
                $add(route('homepage.prestasi.detail', $p->slug), $p->updated_at, 'monthly', '0.6', $img($p->foto));
            }
        });

        $this->safe(function () use ($add, $img) {
            foreach (OrganisasiMahasiswa::where('is_active', true)->whereNotNull('slug')->get(['slug', 'logo', 'updated_at']) as $o) {
                $add(route('homepage.organisasi.detail', $o->slug), $o->updated_at, 'monthly', '0.5', $img($o->logo));
            }
        });

        $this->safe(function () use ($add, $img) {
            foreach (Pimpinan::where('is_active', true)->orderBy('urutan')->get(['slug', 'foto', 'updated_at']) as $p) {
                $add(route('homepage.pimpinan.detail', $p->slug), $p->updated_at, 'monthly', '0.6', $img($p->foto));
            }
        });

        return response()
            ->view('seo.sitemap', ['urls' => array_values($urls)])
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('X-Robots-Tag', 'noindex');
    }

    /**
     * robots.txt dinamis (alamat sitemap mengikuti domain yang aktif).
     */
    public function robots(): Response
    {
        $lines = ['User-agent: *', 'Allow: /'];
        foreach (config('seo.robots_disallow', []) as $path) {
            $lines[] = 'Disallow: '.$path;
        }
        $lines[] = '';
        $lines[] = 'Sitemap: '.route('seo.sitemap');

        return response(implode("\n", $lines)."\n", 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    private function safe(callable $fn): void
    {
        try {
            $fn();
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
