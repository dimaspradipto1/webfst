<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlumniTestimonialRequest;
use App\Models\About;
use App\Models\Akademik;
use App\Models\Banner;
use App\Models\Contact;
use App\Models\DesainGrafis;
use App\Models\DesainGrafisSetting;
use App\Models\Dosen;
use App\Models\EmagazineHumas;
use App\Models\FacultyStat;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\Gallery;
use App\Models\HeroHumas;
use App\Models\Kurikulum;
use App\Models\Layanan;
use App\Models\LayananHumasItem;
use App\Models\LayananTerkait;
use App\Models\LayananTerkaitSetting;
use App\Models\Milestone;
use App\Models\News;
use App\Models\NilaiPerusahaan;
use App\Models\OrganisasiMahasiswa;
use App\Models\OrganisasiMahasiswaSetting;
use App\Models\Partner;
use App\Models\Pimpinan;
use App\Models\PendampinganAcaraSetting;
use App\Models\PermintaanRilisSetting;
use App\Models\PmbSetting;
use App\Models\Prestasi;
use App\Models\PusatInformasiHumas;
use App\Models\PusatInformasiHumasSetting;
use App\Models\SambutanDekan;
use App\Models\Sarana;
use App\Models\SocialMedia;
use App\Models\SocialMediaSetting;
use App\Models\StrukturOrganisasi;
use App\Models\SurveyLayananButton;
use App\Models\SurveyLayananSetting;
use App\Models\TemplateDokumen;
use App\Models\TemplateDokumenSetting;
use App\Models\TenagaPendidik;
use App\Models\Testimonial;
use App\Models\Unduhan;
use App\Models\VisiMisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FrontendController extends Controller
{
    public function homepage(Request $request)
    {
        $banners = Banner::where('aktif', true)->orderBy('urutan')->get();
        $saranas = Sarana::where('is_active', true)->withCount('images')->with('images')->orderBy('urutan')->get();
        $tenagaPendidiks = TenagaPendidik::with('layanan')->where('is_active', true)->orderBy('urutan')->get();
        $layanans = Layanan::where('aktif', true)->orderBy('urutan')->get();
        $partners = Partner::where('aktif', true)->orderBy('urutan')->get();
        $visiMisis = VisiMisi::orderBy('urutan')->get()->groupBy('tipe');
        $nilaiPerusahaans = NilaiPerusahaan::orderBy('urutan')->get();
        $testimonials = Testimonial::where('aktif', true)->orderByDesc('id')->get();

        $search = trim($request->query('q') ?? $request->query('search') ?? '');
        $newsQuery = News::where('status', 'published');
        if (! empty($search)) {
            $newsQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }
        $latestNews = $newsQuery->latest()->paginate(10, ['*'], 'page_berita')->withQueryString();

        if ($request->ajax()) {
            $html = view('layouts.frontend.partials.homepage-news-grid', compact('latestNews', 'search'))->render();

            return response()->json([
                'html' => $html,
                'count' => $latestNews->total(),
                'hasPages' => $latestNews->hasPages(),
            ]);
        }

        // Pengumuman & Agenda dari modul khusus (fallback ke berita berkategori Pengumuman)
        $announcements = \App\Models\Pengumuman::tampil()->aktif()->urut()->take(3)->get();
        if ($announcements->isEmpty()) {
            $announcements = News::where('status', 'published')
                ->where(function ($q) {
                    $q->where('category', 'like', '%Pengumuman%')
                        ->orWhere('title', 'like', '%Pengumuman%');
                })
                ->latest()
                ->take(3)
                ->get();
        }
        $agendas = \App\Models\Agenda::tampil()->belumSelesai()
            ->orderBy('tanggal_mulai')->orderBy('waktu_mulai')->take(3)->get();
        $agendaSelesai = false;
        if ($agendas->isEmpty()) {
            $agendas = \App\Models\Agenda::tampil()->sudahSelesai()
                ->orderByDesc('tanggal_mulai')->take(3)->get();
            $agendaSelesai = $agendas->isNotEmpty();
        }
        $faqs = Faq::take(6)->get();
        $galeriQuery = fn () => Gallery::where(function ($q) {
            $q->where('kategori', 'universitas')->orWhereNull('kategori');
        });
        $galleries = $galeriQuery()->latest()->take(9)->get();
        // Statistik untuk dashboard "Sistem Informasi Galeri"
        $galeriBulan = collect(range(5, 0))->map(function ($i) use ($galeriQuery) {
            $m = now()->startOfMonth()->subMonths($i);
            return [
                'label' => $m->translatedFormat('M'),
                'total' => $galeriQuery()->whereBetween('created_at', [$m->copy(), $m->copy()->endOfMonth()])->count(),
            ];
        });
        $galeriStats = [
            'total'     => $galeriQuery()->count(),
            'bulanIni'  => $galeriBulan->last()['total'],
            'terakhir'  => $galeriQuery()->max('updated_at'),
            'bulan'     => $galeriBulan,
        ];
        $prestasis = News::with('user')
            ->where('status', 'published')
            ->where('category', 'like', '%Prestasi%')
            ->latest('published_at')
            ->latest('id')
            ->take(6)
            ->get();
        $organisasis = OrganisasiMahasiswa::with('images')->where('is_active', true)->orderBy('urutan')->get();
        $organisasiSetting = OrganisasiMahasiswaSetting::first();
        $prestasiMahasiswas = Prestasi::where('is_active', true)->orderBy('urutan')->latest('id')->take(12)->get();
        $about = About::first();
        $sambutanDekan = SambutanDekan::first();
        $struktur = StrukturOrganisasi::first();
        $pmbSetting = PmbSetting::first();
        $facultyStat = FacultyStat::where('is_active', true)->latest('id')->first();
        $layananTerkaits = LayananTerkait::where('is_active', true)->orderBy('urutan')->get();
        $layananTerkaitSetting = LayananTerkaitSetting::first();
        $socialMedias = SocialMedia::where('is_active', true)
            ->where(function ($q) {
                $q->where('kategori', 'universitas')->orWhereNull('kategori');
            })
            ->orderBy('urutan')
            ->get();
        $socialMediaSetting = SocialMediaSetting::first();

        if (! $facultyStat) {
            $facultyStat = (object) [
                'title' => 'FST UIS Dalam Angka',
                'jumlah_prodi' => 0,
                'total_mahasiswa' => 0,
                'total_dosen' => 0,
                'total_alumni' => 0,
                'image' => null,
            ];
        }

        return view('layouts.frontend.homepage', compact(
            'banners',
            'saranas',
            'tenagaPendidiks',
            'layanans',
            'partners',
            'visiMisis',
            'nilaiPerusahaans',
            'testimonials',
            'latestNews',
            'search',
            'announcements',
            'agendas',
            'agendaSelesai',
            'faqs',
            'galleries',
            'galeriStats',
            'prestasis',
            'organisasis',
            'organisasiSetting',
            'prestasiMahasiswas',
            'about',
            'sambutanDekan',
            'struktur',
            'pmbSetting',
            'facultyStat',
            'layananTerkaits',
            'layananTerkaitSetting',
            'socialMedias',
            'socialMediaSetting'
        ));
    }

    public function kurikulum(Request $request)
    {
        $prodis = Layanan::where('aktif', true)->orderBy('urutan')->get();

        $selectedProdiId = $request->query('prodi');
        if ($selectedProdiId) {
            $currentProdi = $prodis->firstWhere('id', $selectedProdiId) ?? $prodis->first();
        } else {
            $currentProdi = $prodis->first();
        }

        $allCourses = Kurikulum::where('is_active', true)
            ->orderBy('semester')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $kurikulumByProdi = [];
        foreach ($prodis as $prodi) {
            $prodiCourses = $allCourses->where('layanan_id', $prodi->id)->values();
            $kurikulumByProdi[$prodi->id] = [
                'prodi' => $prodi,
                'coursesBySemester' => $prodiCourses->groupBy('semester'),
                'totalSks' => $prodiCourses->sum('sks'),
                'totalMatakuliah' => $prodiCourses->count(),
            ];
        }

        if ($currentProdi && isset($kurikulumByProdi[$currentProdi->id])) {
            $coursesBySemester = $kurikulumByProdi[$currentProdi->id]['coursesBySemester'];
            $totalSks = $kurikulumByProdi[$currentProdi->id]['totalSks'];
            $totalMatakuliah = $kurikulumByProdi[$currentProdi->id]['totalMatakuliah'];
        } else {
            $coursesBySemester = $allCourses->groupBy('semester');
            $totalSks = $allCourses->sum('sks');
            $totalMatakuliah = $allCourses->count();
        }

        $pageTitle = 'Kurikulum '.($currentProdi?->judul ?? 'Program Studi FST');

        return view('layouts.frontend.kurikulum', compact(
            'prodis',
            'currentProdi',
            'kurikulumByProdi',
            'coursesBySemester',
            'totalSks',
            'totalMatakuliah',
            'pageTitle'
        ));
    }

    public function kalenderAkademik(Request $request)
    {
        $daftar = \App\Models\KalenderAkademik::aktif()->orderByDesc('tahun_mulai')->get();
        $kalender = $daftar->firstWhere('tahun_mulai', (int) $request->query('ta'))
            ?? \App\Models\KalenderAkademik::berjalan($daftar);
        $semuaKegiatan = $kalender ? $kalender->kegiatan()->get() : collect();
        // FST hanya jenjang Sarjana (S1)
        $jenjangTab = ['s1'];
        $jenjang = 's1';
        $kegiatan = $semuaKegiatan;
        $peta = \App\Models\KalenderAkademik::petaHari($kegiatan);
        $pageTitle = 'Kalender Akademik';

        return view('layouts.frontend.kalender-akademik', compact('daftar', 'kalender', 'kegiatan', 'peta', 'pageTitle', 'jenjang', 'jenjangTab'));
    }

    public function pedomanAkademik()
    {
        $item = Akademik::firstOrCreate(['tipe' => 'pedoman'], [
            'judul' => 'Pedoman & Panduan Akademik Mahasiswa',
            'subjudul' => 'Buku panduan tata tertib, prosedur skripsi, magang/PKL, dan etika akademik.',
            'deskripsi' => '<p>Buku Pedoman Akademik merupakan acuan utama bagi seluruh civitas akademika FST UIS dalam menjalankan aktivitas belajar-mengajar, tata tertib perkuliahan, evaluasi hasil belajar, dan layanan kemahasiswaan.</p>',
            'link_url' => '',
            'is_active' => true,
        ]);
        $pageTitle = 'Pedoman Akademik';

        return view('layouts.frontend.akademik', compact('item', 'pageTitle'));
    }

    public function dosen(Request $request)
    {
        $prodis = Layanan::where('aktif', true)->orderBy('urutan')->get();

        $selectedProdiId = $request->query('prodi');
        if ($selectedProdiId) {
            $currentProdi = $prodis->firstWhere('id', $selectedProdiId) ?? $prodis->first();
        } else {
            $currentProdi = $prodis->first();
        }

        $search = trim($request->query('q', ''));

        $query = Dosen::where('is_active', true);
        if ($currentProdi) {
            $query->where('layanan_id', $currentProdi->id);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_dosen', 'like', "%{$search}%")
                    ->orWhere('nidn', 'like', "%{$search}%")
                    ->orWhere('nuptk', 'like', "%{$search}%")
                    ->orWhere('jabatan_fungsional', 'like', "%{$search}%");
            });
        }

        $totalDosen = (clone $query)->count();
        $dosens = $query->orderBy('urutan')->orderBy('nama_dosen')->paginate(10)->withQueryString();

        $pageTitle = 'Dosen '.($currentProdi?->judul ?? 'Program Studi FST UIS');

        return view('layouts.frontend.dosen', compact('prodis', 'currentProdi', 'dosens', 'totalDosen', 'search', 'pageTitle'));
    }

    public function layanan()
    {
        $layanans = Layanan::where('aktif', true)->orderBy('urutan')->get();

        return view('layouts.frontend.layanan', compact('layanans'));
    }

    public function layananDetail($slug)
    {
        $layanan = Layanan::where(function ($q) use ($slug) {
            $q->where('slug', $slug)
                ->orWhere('id', $slug);
        })
            ->firstOrFail();

        // Redirect numeric ID to slug if available
        if (is_numeric($slug) && ! empty($layanan->slug)) {
            return redirect()->route('homepage.layanan.detail', $layanan->slug, 301);
        }

        $layanans = Layanan::where('aktif', true)->orderBy('urutan')->get();

        $courses = Kurikulum::where('is_active', true)
            ->where('layanan_id', $layanan->id)
            ->orderBy('semester')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $coursesBySemester = $courses->groupBy('semester');
        $totalSks = $courses->sum('sks');
        $totalMatakuliah = $courses->count();

        $fallbackAnnouncements = News::where('status', 'published')
            ->where(function ($q) {
                $q->where('category', 'like', '%Pengumuman%')
                    ->orWhere('title', 'like', '%Pengumuman%');
            })
            ->latest('published_at')
            ->latest('id')
            ->take(4)
            ->get();

        return view('layouts.frontend.layanan-detail', compact(
            'layanan',
            'layanans',
            'courses',
            'coursesBySemester',
            'totalSks',
            'totalMatakuliah',
            'fallbackAnnouncements'
        ));
    }

    public function galeri(Request $request, $kategori = null)
    {
        // Jika ada query param ?kategori=humas, redirect 301 ke URL slug /galeri/humas
        if ($request->has('kategori') && empty($kategori)) {
            $cat = $request->query('kategori');
            if (in_array($cat, ['humas', 'universitas'])) {
                return redirect()->route('homepage.galeri.'.$cat, [], 301);
            }
        }

        $kategori = $kategori ?? $request->query('kategori');

        $query = Gallery::query();
        if ($kategori === 'humas') {
            $query->where('kategori', 'humas');
        } else {
            // Default untuk /galeri atau /galeri/universitas: khusus galeri universitas
            $query->where(function ($q) {
                $q->where('kategori', 'universitas')->orWhereNull('kategori');
            });
            $kategori = 'universitas';
        }

        $galleries = $query->latest()->paginate(12)->withPath(
            $kategori === 'humas' ? url('/galeri/humas') : url('/galeri')
        );

        return view('layouts.frontend.galeri', compact('galleries', 'kategori'));
    }

    public function galeriHumas(Request $request)
    {
        return $this->galeri($request, 'humas');
    }

    public function galeriUniversitas(Request $request)
    {
        return $this->galeri($request, 'universitas');
    }

    public function galeriDetail($slug)
    {
        if ($slug === 'humas') {
            return redirect()->route('homepage.galeri.humas', [], 301);
        }
        if ($slug === 'universitas') {
            return redirect()->route('homepage.galeri.universitas', [], 301);
        }

        $gallery = Gallery::where(function ($q) use ($slug) {
            $q->where('slug', $slug)
                ->orWhere('id', $slug);
        })
            ->firstOrFail();

        // Redirect numeric ID to slug if available
        if (is_numeric($slug) && ! empty($gallery->slug)) {
            return redirect()->route('homepage.galeri.detail', $gallery->slug, 301);
        }

        $otherGalleries = Gallery::where('id', '!=', $gallery->id)
            ->when(! empty($gallery->kategori), fn ($q) => $q->where('kategori', $gallery->kategori))
            ->latest('id')
            ->take(6)
            ->get();

        return view('layouts.frontend.galeri-detail', compact('gallery', 'otherGalleries'));
    }

    public function tentang()
    {
        $about = About::first();
        $features = Feature::orderBy('urutan')->get();
        $milestones = Milestone::orderBy('tahun')->get();
        $partners = Partner::orderBy('urutan')->get();
        $contact = Contact::first();

        return view('layouts.frontend.about', compact('about', 'features', 'milestones', 'partners', 'contact'));
    }

    public function sambutanDekan()
    {
        $sambutanDekan = SambutanDekan::first();
        $contact = Contact::first();

        return view('layouts.frontend.sambutan-dekan', compact('sambutanDekan', 'contact'));
    }

    public function pimpinan()
    {
        $grouped = Pimpinan::tampil()->get()->groupBy('kelompok');
        $kelompok = Pimpinan::KELOMPOK;

        return view('layouts.frontend.pimpinan', compact('grouped', 'kelompok'));
    }

    public function pimpinanDetail(string $slug)
    {
        $pimpinan = Pimpinan::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('layouts.frontend.pimpinan-detail', compact('pimpinan'));
    }

    public function visiMisi()
    {
        $about = About::first();
        $grouped = VisiMisi::orderBy('urutan')->orderBy('id')->get()->groupBy('tipe');
        $fallback = \Database\Seeders\VisiMisiSeeder::items();

        $sections = [];
        foreach (VisiMisi::SECTIONS as $tipe => $meta) {
            $items = ($grouped[$tipe] ?? collect())
                ->map(fn ($v) => trim(strip_tags(html_entity_decode($v->isi ?? ''))))
                ->filter()->values()->all();
            if (! $items && in_array($tipe, ['visi', 'misi'], true)) {
                $items = $fallback[$tipe];
            }
            $sections[$tipe] = $meta + ['items' => $items];
        }

        return view('layouts.frontend.visi-misi', compact('about', 'sections'));
    }

    public function sejarah()
    {
        $about = About::first();
        $milestones = Milestone::orderBy('tahun')->get();

        return view('layouts.frontend.sejarah', compact('about', 'milestones'));
    }

    public function faq()
    {
        $faqs = Faq::all();

        return view('layouts.frontend.faq', compact('faqs'));
    }

    public function strukturOrganisasi()
    {
        $struktur = StrukturOrganisasi::first();
        $hotspots = $struktur?->resolvedHotspots() ?? [];

        return view('layouts.frontend.struktur-organisasi', compact('struktur', 'hotspots'));
    }

    public function kontak()
    {
        return view('layouts.frontend.contact');
    }

    public function humas()
    {
        $contact = Contact::first();
        $about = About::first();
        $pmbSetting = PmbSetting::first();

        // Ambil berita khusus yang berkategori 'Berita Humas' saja
        $latestNews = News::where('status', 'published')
            ->where('category', 'Berita Humas')
            ->latest()
            ->take(3)
            ->get();

        $faqs = Faq::take(6)->get();
        $socialMedias = SocialMedia::where('is_active', true)
            ->where('kategori', 'humas')
            ->orderBy('urutan')
            ->get();
        $banners = Banner::where('aktif', true)->orderBy('urutan')->get();
        $galleries = Gallery::where('kategori', 'humas')->latest()->take(6)->get();
        $heroHumas = HeroHumas::first();
        $pusatInformasis = PusatInformasiHumas::active()->get();
        $pusatInformasiSetting = PusatInformasiHumasSetting::first();
        $emagazine = EmagazineHumas::first();
        $layananHumasItems = LayananHumasItem::active()->get()->keyBy('kode');

        return view('layouts.frontend.humas', compact(
            'contact', 'about', 'pmbSetting', 'latestNews', 'faqs',
            'socialMedias', 'banners', 'galleries', 'heroHumas',
            'pusatInformasis', 'pusatInformasiSetting', 'emagazine', 'layananHumasItems'
        ));
    }

    public function unduhan(Request $request, $kategori = null)
    {
        // Jika ada ?kategori=image, redirect 301 ke /unduhan/image
        if ($request->has('kategori') && empty($kategori)) {
            $cat = $request->query('kategori');

            return redirect()->route('homepage.unduhan.kategori', $cat, 301);
        }

        $contact = Contact::first();
        $pmbSetting = PmbSetting::first();
        $selectedCat = $kategori ?? $request->query('kategori', 'image');
        $unduhans = Unduhan::where('is_active', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('layouts.frontend.unduhan', compact('unduhans', 'selectedCat', 'contact', 'pmbSetting'));
    }

    public function desainGrafis()
    {
        $contact = Contact::first();
        $pmbSetting = PmbSetting::first();

        $categoryConfigs = [
            'audit' => [
                'id' => 'audit',
                'name' => 'Auditorium lt. 4 Rektorat',
                'specs' => 'Ukuran: LED TENGAH untuk gedung Auditorium lt. 4 gedung H. Rasit Kurnain (Format 704 x 320 px / Landscape)',
            ],
            'sidang' => [
                'id' => 'sidang',
                'name' => 'Ruang Sidang lt. 2 Rektorat',
                'specs' => 'Ukuran Layar LCD & Proyektor Ruang Sidang Utama lt. 2 (Format 1920 x 1080 px / 16:9 Full HD)',
            ],
            'dekanat' => [
                'id' => 'dekanat',
                'name' => 'Ruang Rapat Dekanat',
                'specs' => 'Format Display TV Ruang Rapat Fakultas / Dekanat (Format 1920 x 1080 px / Full HD)',
            ],
            'spanduk' => [
                'id' => 'spanduk',
                'name' => 'Banner & Spanduk Outdoor',
                'specs' => 'Spanduk Gerbang Depan & Backdrop Panggung Utama (Format 3 x 1 meter & 4 x 2 meter)',
            ],
        ];

        $dbTemplates = DesainGrafis::where('is_active', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $categories = [];
        foreach ($categoryConfigs as $catKey => $config) {
            $matched = $dbTemplates->where('kategori', $catKey);
            $categories[$catKey] = [
                'id' => $config['id'],
                'name' => $config['name'],
                'specs' => $matched->first()?->spesifikasi ?: $config['specs'],
                'templates' => $matched->map(function ($item) {
                    return [
                        'title' => $item->judul,
                        'desc' => $item->deskripsi,
                        'badge' => $item->badge_teks ?: 'Landscape',
                        'url' => $item->canva_url ?: 'https://www.canva.com',
                        'color' => $item->warna_gradient ?: 'linear-gradient(135deg, #0b6828 0%, #15803d 100%)',
                        'gambar_preview' => $item->preview_url,
                    ];
                })->values()->toArray(),
            ];
        }

        $setting = DesainGrafisSetting::firstOrCreate([], [
            'hero_title' => 'Desain Mudah,',
            'hero_highlight' => 'Siap Digunakan !',
            'hero_subtitle' => 'Kami menyediakan template desain resmi untuk keperluan presentasi LED, ruang sidang, agenda rapat, dan spanduk acara di lingkungan Universitas Ibnu Sina.',
            'order_box_title' => 'Pesan desain disini',
            'order_box_text' => 'Butuh desain yang belum tersedia dalam template? Sampaikan kebutuhan acara Anda, dan tim Humas & Promosi UIS siap membantu mewujudkannya.',
            'order_box_btn_text' => 'Pesan Sekarang',
            'track_bar_text' => 'Lacak progress pesanan desain kamu disini!',
            'stat_total' => 82,
            'stat_selesai' => 74,
            'stat_dikerjakan' => 2,
            'stat_menunggu' => 5,
            'guide_title' => 'Langkah Menggunakan Templat Desain',
            'guide_steps' => "1. Pilih Templat\n2. Masuk ke Canva\n3. Edit Teks/Elemen Templat\n4. Desain Siap\n5. Export Desain format .JPG\n6. Klik tombol Share (kanan atas)\n7. Klik Download\n8. Pilih Format .JPG\n9. Atur Quality Spasi ke 100% untuk kualitas terbaik\n10. Klik Download",
        ]);

        $stats = [
            'total' => $setting->stat_total ?? 82,
            'selesai' => $setting->stat_selesai ?? 74,
            'dikerjakan' => $setting->stat_dikerjakan ?? 2,
            'menunggu' => $setting->stat_menunggu ?? 5,
        ];

        return view('layouts.frontend.desain-grafis', compact('contact', 'pmbSetting', 'categories', 'stats', 'setting'));
    }

    public function templateDokumen()
    {
        $contact = Contact::first();
        $pmbSetting = PmbSetting::first();
        $setting = TemplateDokumenSetting::firstOrCreate(
            ['id' => 1],
            [
                'judul_seksi' => 'TEMPLAT DOKUMEN',
                'deskripsi_seksi' => 'Kami menyediakan Templat untuk Desain, Ms. Power Point, Ms. Word dan berbagai format lainnya. Guna menyeragamkan tampilan desain di lingkungan Universitas Ibnu Sina.',
            ]
        );
        $templates = TemplateDokumen::active()->get();

        return view('layouts.frontend.template-dokumen', compact('contact', 'pmbSetting', 'setting', 'templates'));
    }

    public function permintaanRilis()
    {
        $contact = Contact::first();
        $pmbSetting = PmbSetting::first();
        $item = LayananHumasItem::where('kode', 'permintaan-rilis')->first();
        $setting = PermintaanRilisSetting::firstOrCreate(
            ['id' => 1],
            [
                'judul_hero' => 'Permintaan Rilis',
                'subjudul_hero' => 'Panduan & Layanan Pengajuan Siaran Pers Resmi Universitas Ibnu Sina',
                'badge_label' => 'LAYANAN PUBLIKASI & SIARAN PERS',
                'judul_seksi' => 'Ketentuan Permintaan Rilis Berita',
                'deskripsi_seksi' => 'Layanan ini disediakan oleh Biro Humas Universitas Ibnu Sina (UIS) guna memfasilitasi sivitas akademika dalam mengajukan rilis berita kegiatan atau siaran pers untuk dipublikasikan pada portal berita resmi uis.ac.id dan media massa mitra universitas.',
                'link_form' => null,
                'email_tujuan' => 'info@uis.ac.id',
                'no_wa' => $contact->no_wa ?? '081234567890',
                'min_kata' => 250,
                'min_paragraf' => 4,
                'is_active' => true,
            ]
        );

        // Nomor WA bersih untuk wa.me link
        $waRaw = $setting->no_wa ?: ($contact->no_wa ?? '');
        $cleanWa = preg_replace('/[^0-9]/', '', $waRaw);
        if (str_starts_with($cleanWa, '08')) {
            $cleanWa = '628'.substr($cleanWa, 2);
        }

        return view('layouts.frontend.permintaan-rilis', compact('contact', 'pmbSetting', 'item', 'setting', 'cleanWa'));
    }

    public function pendampinganAcara()
    {
        $contact = Contact::first();
        $pmbSetting = PmbSetting::first();
        $item = LayananHumasItem::where('kode', 'pendampingan-acara')->first();
        $setting = PendampinganAcaraSetting::firstOrCreate(
            ['id' => 1],
            [
                'judul_hero' => 'Pendampingan Acara',
                'subjudul_hero' => 'Layanan Konsultasi Protokol & Pendampingan Acara Resmi Universitas Ibnu Sina',
                'judul_seksi' => 'Pendampingan Acara',
                'sapaan' => 'Halo, Civitas Akademika Universitas Ibnu Sina dan Mitra Eksternal!',
                'paragraf_1' => 'Kami hadir untuk mendukung kesuksesan acara dan kegiatan Anda melalui layanan konsultasi yang profesional, terstruktur, dan sesuai dengan Standar Operasional Prosedur (SOP) Universitas Ibnu Sina.',
                'paragraf_2' => 'Apakah Anda sedang merencanakan seminar, workshop, kegiatan sosial, atau event lainnya? Tim kami siap membantu dalam hal:',
                'poin_bantuan' => "Perencanaan dan konsep acara,\nStrategi promosi dan publikasi,\nPengelolaan logistik,\nPengurusan SOP dan perizinan, serta\nPendampingan selama pelaksanaan acara.",
                'paragraf_3' => 'Untuk memulai, silakan isi formulir konsultasi melalui tombol “Ajukan Permohonan” berikut:',
                'link_form' => null,
                'tombol_teks' => 'Ajukan Permohonan',
                'no_wa' => '081234567890',
                'is_active' => true,
            ]
        );

        $waRaw = ! empty($setting->no_wa) ? $setting->no_wa : '081234567890';
        $cleanWa = preg_replace('/[^0-9]/', '', $waRaw);
        if (str_starts_with($cleanWa, '08')) {
            $cleanWa = '628'.substr($cleanWa, 2);
        } elseif (str_starts_with($cleanWa, '8')) {
            $cleanWa = '628'.substr($cleanWa, 1);
        }

        return view('layouts.frontend.pendampingan-acara', compact('contact', 'pmbSetting', 'item', 'setting', 'cleanWa'));
    }

    public function surveyLayanan()
    {
        $contact = Contact::first();
        $pmbSetting = PmbSetting::first();
        $item = LayananHumasItem::where('kode', 'survey-layanan')->first();
        $setting = SurveyLayananSetting::firstOrCreate(
            ['id' => 1],
            [
                'judul_hero' => 'Survey Layanan',
                'subjudul_hero' => 'Kuesioner Evaluasi Kepuasan & Mutu Pelayanan Humas Universitas Ibnu Sina',
                'judul_seksi' => 'Survei Evaluasi',
                'deskripsi_seksi' => 'Silakan isi formulir evaluasi kepuasan layanan berikut untuk membantu kami meningkatkan kualitas mutu pelayanan Humas Universitas Ibnu Sina.',
                'is_active' => true,
            ]
        );

        $buttons = SurveyLayananButton::where('is_active', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('layouts.frontend.survey-layanan', compact('contact', 'pmbSetting', 'item', 'setting', 'buttons'));
    }

    public function news(Request $request, $categorySlug = null)
    {
        // Jika ada query param ?category=..., redirect 301 ke slug URL
        if ($request->has('category') && empty($categorySlug)) {
            $catParam = $request->query('category');
            $slug = Str::slug($catParam);

            return redirect()->route('homepage.news.category', $slug, 301);
        }

        $search = $request->query('q');
        $query = News::where('status', 'published');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Resolving category slug
        $selectedCat = null;
        if (! empty($categorySlug)) {
            $knownCategories = News::whereNotNull('category')->pluck('category')->unique();
            foreach ($knownCategories as $cat) {
                if (Str::slug($cat) === $categorySlug) {
                    $selectedCat = $cat;
                    break;
                }
            }
            if (! $selectedCat) {
                if (str_contains($categorySlug, 'pengumuman') || str_contains($categorySlug, 'agenda')) {
                    $selectedCat = 'Pengumuman & Agenda';
                } elseif (str_contains($categorySlug, 'berita') || str_contains($categorySlug, 'kampus')) {
                    $selectedCat = 'Berita Universitas';
                } elseif (str_contains($categorySlug, 'humas')) {
                    $selectedCat = 'Berita Humas';
                } else {
                    $selectedCat = str_replace('-', ' ', $categorySlug);
                }
            }
            $query->where('category', 'like', "%{$selectedCat}%");
        }

        $featured = null;
        if (empty($search) && empty($categorySlug)) {
            $featured = News::where('status', 'published')
                ->where('is_featured', true)
                ->latest()
                ->first();

            if (! $featured) {
                $featured = News::where('status', 'published')
                    ->latest()
                    ->first();
            }
        }

        $newsList = $query
            ->when($featured, fn ($q) => $q->where('id', '!=', $featured->id))
            ->latest()
            ->paginate(10)
            ->withPath($categorySlug ? url('/berita/kategori/'.$categorySlug) : url('/berita'));

        $categories = News::where('status', 'published')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        return view('layouts.frontend.news', compact('featured', 'newsList', 'search', 'categories', 'selectedCat', 'categorySlug'));
    }

    public function newsCategory(Request $request, $categorySlug)
    {
        return $this->news($request, $categorySlug);
    }

    public function newsDetail($slug)
    {
        $news = News::where('status', 'published')
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                    ->orWhere('id', $slug);
            })
            ->firstOrFail();

        // Redirect numeric ID to slug if available
        if (is_numeric($slug) && ! empty($news->slug)) {
            return redirect()->route('homepage.news.detail', $news->slug, 301);
        }

        $relatedNews = News::where('status', 'published')
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(4)
            ->get();

        $categories = News::where('status', 'published')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        return view('layouts.frontend.news-detail', compact('news', 'relatedNews', 'categories'));
    }

    public function prestasi(Request $request)
    {
        $search = $request->query('q');
        $selectedTahun = $request->query('tahun');

        $baseQuery = News::with('user')
            ->where('status', 'published')
            ->where('category', 'like', '%Prestasi%');

        $tahunList = (clone $baseQuery)
            ->selectRaw('YEAR(COALESCE(published_at, created_at)) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->filter()
            ->values();

        $query = clone $baseQuery;

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if (! empty($selectedTahun)) {
            $query->whereRaw('YEAR(COALESCE(published_at, created_at)) = ?', [$selectedTahun]);
        }

        $prestasiList = $query->latest('published_at')->latest('id')->paginate(9)->withQueryString();

        // Data dari menu admin "Prestasi Mahasiswa"
        $hallQuery = Prestasi::where('is_active', true);
        if (! empty($search)) {
            $hallQuery->where(function ($q) use ($search) {
                $q->where('judul_prestasi', 'like', "%{$search}%")
                    ->orWhere('nama_mahasiswa', 'like', "%{$search}%")
                    ->orWhere('penyelenggara', 'like', "%{$search}%");
            });
        }
        if (! empty($selectedTahun)) {
            $hallQuery->where('tahun', $selectedTahun);
        }
        $hallOfFame = $hallQuery->orderBy('urutan')->latest('id')->get();
        $tahunList = $tahunList->merge(Prestasi::where('is_active', true)->whereNotNull('tahun')->pluck('tahun'))
            ->filter()->unique()->sortDesc()->values();

        return view('layouts.frontend.prestasi', compact('prestasiList', 'search', 'selectedTahun', 'tahunList', 'hallOfFame'));
    }

    /**
     * Section lini produksi Ormawa (tanpa layout) untuk sinkron otomatis di beranda.
     * ?sig=1 hanya mengembalikan tanda tangan data agar ringan.
     */
    public function organisasiLini(\Illuminate\Http\Request $request)
    {
        $organisasis = OrganisasiMahasiswa::with('images')->where('is_active', true)->orderBy('urutan')->get();
        $organisasiSetting = OrganisasiMahasiswaSetting::first();
        $sig = OrganisasiMahasiswa::liniSignature($organisasis, $organisasiSetting);

        if ($request->boolean('sig')) {
            return response()->json(['sig' => $sig])->header('Cache-Control', 'no-store');
        }

        return response()
            ->view('layouts.frontend.partials.ormawa-lini-produksi', compact('organisasis', 'organisasiSetting'))
            ->header('Cache-Control', 'no-store');
    }

    public function prestasiDetail($slug)
    {
        $prestasi = Prestasi::where('is_active', true)->where('slug', $slug)->first();
        if ($prestasi) {
            $others = Prestasi::where('is_active', true)->where('id', '!=', $prestasi->id)
                ->orderBy('urutan')->latest('id')->take(5)->get();

            return view('layouts.frontend.prestasi-mahasiswa-detail', compact('prestasi', 'others'));
        }

        $news = News::where('status', 'published')
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                    ->orWhere('id', $slug);
            })
            ->first();

        if ($news) {
            return redirect()->route('homepage.news.detail', $news->slug);
        }

        abort(404);
    }

    public function organisasiMahasiswa(Request $request)
    {
        $search = $request->query('q');
        $selectedKategori = $request->query('kategori');

        $query = OrganisasiMahasiswa::where('is_active', true);

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_organisasi', 'like', "%{$search}%")
                    ->orWhere('singkatan', 'like', "%{$search}%")
                    ->orWhere('nama_ketua', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if (! empty($selectedKategori)) {
            $query->where('kategori', $selectedKategori);
        }

        $organisasiList = $query->orderBy('urutan')->latest('id')->paginate(9)->withQueryString();

        $kategoriList = ['BEM / DPM', 'Himpunan Mahasiswa (HIMA)', 'Unit Kegiatan Mahasiswa (UKM)', 'Komunitas Minat Bakat'];

        return view('layouts.frontend.organisasi', compact('organisasiList', 'search', 'selectedKategori', 'kategoriList'));
    }

    public function organisasiMahasiswaDetail($slug)
    {
        $organisasi = OrganisasiMahasiswa::with('images')->where('is_active', true)
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                    ->orWhere('id', $slug);
            })
            ->firstOrFail();

        $otherOrganisasis = OrganisasiMahasiswa::where('is_active', true)
            ->where('id', '!=', $organisasi->id)
            ->orderBy('urutan')
            ->latest('id')
            ->take(5)
            ->get();

        return view('layouts.frontend.organisasi-detail', compact('organisasi', 'otherOrganisasis'));
    }

    public function testimoni(Request $request)
    {
        $search = $request->query('q');
        $selectedKategori = $request->query('kategori');
        $selectedRating = $request->query('rating');

        $query = Testimonial::where('aktif', true);

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('pekerjaan', 'like', "%{$search}%")
                    ->orWhere('pesan', 'like', "%{$search}%");
            });
        }

        if (! empty($selectedKategori)) {
            $query->where('kategori', $selectedKategori);
        }

        if (! empty($selectedRating)) {
            $query->where('bintang', $selectedRating);
        }

        $testimonials = $query->orderByDesc('id')->paginate(10)->withQueryString();

        // Rating Stats for Analytics Chart & Summary
        $allActive = Testimonial::where('aktif', true)->get();
        $totalCount = $allActive->count();
        $avgScore = $totalCount > 0 ? round($allActive->avg('bintang'), 1) : 5.0;

        $ratingCounts = [
            5 => $allActive->where('bintang', 5)->count(),
            4 => $allActive->where('bintang', 4)->count(),
            3 => $allActive->where('bintang', 3)->count(),
            2 => $allActive->where('bintang', 2)->count(),
            1 => $allActive->where('bintang', 1)->count(),
        ];

        $ratingPercentages = [];
        foreach ($ratingCounts as $star => $count) {
            $ratingPercentages[$star] = $totalCount > 0 ? round(($count / $totalCount) * 100) : 0;
        }

        $categories = $allActive->pluck('kategori')->filter()->unique()->values();

        return view('layouts.frontend.testimoni', compact(
            'testimonials',
            'search',
            'selectedKategori',
            'selectedRating',
            'totalCount',
            'avgScore',
            'ratingCounts',
            'ratingPercentages',
            'categories'
        ));
    }

    protected function generateAlumniCaptcha(): string
    {
        $a = random_int(2, 15);
        $b = random_int(1, 9);
        $useMinus = (bool) random_int(0, 1);

        if ($useMinus && $a > $b) {
            $question = "{$a} − {$b} = ?";
            $answer = $a - $b;
        } else {
            $question = "{$a} + {$b} = ?";
            $answer = $a + $b;
        }

        session([
            'alumni_captcha_question' => $question,
            'alumni_captcha_answer'   => (string) $answer,
        ]);

        return $question;
    }

    public function alumniCreateTestimoni()
    {
        $captchaQuestion = $this->generateAlumniCaptcha();

        return view('layouts.frontend.alumni-form', compact('captchaQuestion'));
    }

    public function refreshAlumniCaptcha()
    {
        return response()->json([
            'question' => $this->generateAlumniCaptcha(),
        ])->header('Cache-Control', 'no-store');
    }

    public function storeTestimonial(AlumniTestimonialRequest $request)
    {
        $validated = $request->safe()->only(['nama', 'pekerjaan', 'kategori', 'bintang', 'pesan']);
        $validated['aktif'] = false; // Pending moderasi admin

        Testimonial::create($validated);

        // Hapus captcha setelah berhasil agar tidak bisa dipakai ulang (anti-replay)
        session()->forget(['alumni_captcha_question', 'alumni_captcha_answer']);

        return redirect()
            ->route('homepage.alumni.create')
            ->with('success', 'Terima kasih atas kontribusi Anda! Testimoni & kisah sukses Anda telah berhasil kami terima dan akan segera ditinjau oleh admin.');
    }

    /**
     * Halaman detail Sarana & Fasilitas: konten + galeri foto.
     */
    public function fasilitasDetail(string $slug)
    {
        $sarana = Sarana::with('images')
            ->where('is_active', true)
            ->where(fn ($q) => $q->where('slug', $slug)->orWhere('id', ctype_digit($slug) ? (int) $slug : 0))
            ->firstOrFail();

        $others = Sarana::where('is_active', true)
            ->where('id', '!=', $sarana->id)
            ->withCount('images')
            ->orderBy('urutan')
            ->get();

        $position = Sarana::where('is_active', true)->where('urutan', '<', $sarana->urutan)->count() + 1;

        // Modul Laboratorium: jadwal semester berjalan, pemakaian terdekat, spesifikasi & tata tertib
        $kal = \App\Models\KalenderAkademik::berjalan();
        $sem = $kal?->semesterSekarang() ?? 1;
        $jadwal = $kal ? $sarana->jadwal()->where('kalender_akademik_id', $kal->id)->where('semester', $sem)->get() : collect();
        $today = now(\App\Models\KalenderAkademik::TZ)->toDateString();
        $pemakaian = $sarana->peminjaman()->where('status', 'disetujui')
            ->whereDate('tanggal', '>=', $today)->whereDate('tanggal', '<=', now(\App\Models\KalenderAkademik::TZ)->addDays(14)->toDateString())
            ->orderBy('tanggal')->orderBy('jam_mulai')->get(['tanggal', 'jam_mulai', 'jam_selesai', 'keperluan', 'jumlah_peserta']);
        $inventaris = $sarana->inventaris()->where('tampil_publik', true)->get()->groupBy('kategori');
        $tataTertib = collect(preg_split('/\r\n|\r|\n/', (string) $sarana->tata_tertib))
            ->map(fn ($l) => trim(preg_replace('/^\s*(\d+[.)]|[-*•])\s*/u', '', $l)))->filter()->values();

        return view('layouts.frontend.fasilitas-detail', compact('sarana', 'others', 'position', 'kal', 'sem', 'jadwal', 'pemakaian', 'inventaris', 'tataTertib'));
    }
}
