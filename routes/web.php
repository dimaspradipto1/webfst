<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahasaSettingController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesainGrafisController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\EmagazineHumasController;
use App\Http\Controllers\FacultyStatController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HeroHumasController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\LayananHumasController;
use App\Http\Controllers\LayananTerkaitController;
use App\Http\Controllers\LoginSettingController;
use App\Http\Controllers\NavbarSettingController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\NewsCategoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NilaiPerusahaanController;
use App\Http\Controllers\OrganisasiMahasiswaController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PimpinanController;
use App\Http\Controllers\PmbSettingController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PublikasiController;
use App\Http\Controllers\PusatInformasiHumasController;
use App\Http\Controllers\SambutanDekanController;
use App\Http\Controllers\SaranaController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\LabPublikController;
use App\Http\Controllers\SaranController;
use App\Http\Controllers\SaranPublikController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\EDokumenController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\KalenderAkademikController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\StrukturOrganisasiController;
use App\Http\Controllers\TemplateDokumenController;
use App\Http\Controllers\TenagaPendidikController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ThemeSettingController;
use App\Http\Controllers\TopbarController;
use App\Http\Controllers\TriDharmaController;
use App\Http\Controllers\UnduhanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisiMisiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend / Public Routes — FST (Fakultas Sains dan Teknologi)
|--------------------------------------------------------------------------
*/
// SEO: sitemap & robots dinamis
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');

Route::controller(FrontendController::class)->group(function () {
    Route::get('/', 'homepage')->name('homepage');
    Route::get('/tentang', 'tentang')->name('homepage.tentang');
    Route::get('/sambutan-rektor', 'sambutanDekan')->name('homepage.sambutan-rektor');
    Route::get('/sambutan-dekan', fn () => redirect()->route('homepage.sambutan-rektor', [], 301))->name('homepage.sambutan-dekan');
    Route::get('/visi-misi', 'visiMisi')->name('homepage.visi-misi');
    Route::get('/profil-pimpinan', 'pimpinan')->name('homepage.pimpinan');
    Route::get('/profil-pimpinan/{slug}', 'pimpinanDetail')->name('homepage.pimpinan.detail');
    Route::get('/sejarah', 'sejarah')->name('homepage.sejarah');
    Route::get('/organisasi', 'strukturOrganisasi')->name('homepage.struktur-organisasi');
    Route::get('/kurikulum', 'kurikulum')->name('homepage.kurikulum');
    Route::get('/kalender-akademik', 'kalenderAkademik')->name('homepage.kalender-akademik');
    Route::get('/pedoman-akademik', 'pedomanAkademik')->name('homepage.pedoman-akademik');
    Route::permanentRedirect('/sistem-akademik', '/kurikulum'); // menu Sistem Akademik dihapus
    Route::get('/layanan', 'layanan')->name('homepage.layanan');
    Route::get('/layanan/{slug}', 'layananDetail')->name('homepage.layanan.detail');
    Route::get('/fasilitas/{slug}', 'fasilitasDetail')->name('homepage.fasilitas.detail');
    Route::get('/galeri', 'galeri')->name('homepage.galeri');
    Route::get('/galeri/humas', 'galeriHumas')->name('homepage.galeri.humas');
    Route::get('/galeri/universitas', 'galeriUniversitas')->name('homepage.galeri.universitas');
    Route::get('/galeri/{slug}', 'galeriDetail')->name('homepage.galeri.detail');
    Route::get('/prestasi-mahasiswa', 'prestasi')->name('homepage.prestasi');
    Route::get('/prestasi-mahasiswa/{slug}', 'prestasiDetail')->name('homepage.prestasi.detail');
    Route::get('/organisasi-mahasiswa/lini', 'organisasiLini')->name('homepage.organisasi.lini');
    Route::get('/organisasi-mahasiswa', 'organisasiMahasiswa')->name('homepage.organisasi');
    Route::get('/organisasi-mahasiswa/{slug}', 'organisasiMahasiswaDetail')->name('homepage.organisasi.detail');
    Route::redirect('/dosen', '/layanan')->name('homepage.dosen');
    Route::get('/testimoni', 'testimoni')->name('homepage.testimoni');
    Route::get('/alumni', 'testimoni')->name('homepage.alumni');
    Route::get('/alumni/kirim-testimoni', 'alumniCreateTestimoni')->name('homepage.alumni.create');
    Route::get('/alumni/captcha-refresh', 'refreshAlumniCaptcha')->name('homepage.alumni.captcha-refresh')->middleware('throttle:20,1');
    Route::post('/alumni/kirim-testimoni', 'storeTestimonial')->name('homepage.alumni.store')->middleware('throttle:3,10');
    Route::get('/berita', 'news')->name('homepage.news');
    Route::get('/berita/kategori/{categorySlug}', 'newsCategory')->name('homepage.news.category');
    Route::get('/berita/{slug}', 'newsDetail')->name('homepage.news.detail');
    Route::get('/faq', 'faq')->name('homepage.faq');
    Route::get('/humas', 'humas')->name('homepage.humas');
    Route::get('/unduhan', 'unduhan')->name('homepage.unduhan');
    Route::get('/unduhan/{kategori}', 'unduhan')->name('homepage.unduhan.kategori');
    Route::get('/desain-grafis', 'desainGrafis')->name('homepage.desain-grafis');
    Route::get('/template-dokumen', 'templateDokumen')->name('homepage.template-dokumen');
    Route::get('/permintaan-rilis', 'permintaanRilis')->name('homepage.permintaan-rilis');
    Route::get('/pendampingan-acara', 'pendampinganAcara')->name('homepage.pendampingan-acara');
    Route::get('/survey-layanan', 'surveyLayanan')->name('homepage.survey-layanan');
    Route::get('/kontak', 'kontak')->name('homepage.kontak');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
// Pengumuman & Agenda (publik)
Route::controller(InformasiController::class)->group(function () {
    Route::get('/pengumuman', 'pengumuman')->name('homepage.pengumuman');
    Route::get('/pengumuman/{slug}', 'pengumumanDetail')->name('homepage.pengumuman.detail');
    Route::get('/agenda', 'agenda')->name('homepage.agenda');
    Route::get('/agenda/{slug}', 'agendaDetail')->name('homepage.agenda.detail');
    Route::get('/agenda/{slug}/kalender.ics', 'agendaIcs')->name('homepage.agenda.ics');
});

// Portal: E-Dokumen (publik)
Route::get('/e-dokumen', [EDokumenController::class, 'publik'])->name('homepage.e-dokumen');
Route::get('/e-dokumen/{dokumen}/buka', [EDokumenController::class, 'buka'])->whereNumber('dokumen')->name('homepage.e-dokumen.buka');

// Laboratorium: ketersediaan, peminjaman ruang & pelacakan tiket (publik)
Route::controller(LabPublikController::class)->group(function () {
    Route::get('/laboratorium', 'daftar')->name('homepage.laboratorium');
    Route::get('/fasilitas/{slug}/ketersediaan', 'ketersediaan')->name('homepage.lab.ketersediaan')->middleware('throttle:60,1');
    Route::post('/fasilitas/{slug}/pinjam', 'pinjam')->name('homepage.lab.pinjam')->middleware('throttle:5,10');
    Route::get('/peminjaman-lab', 'cek')->name('homepage.lab.cek');
    Route::post('/peminjaman-lab/cek', 'verifikasi')->name('homepage.lab.verifikasi')->middleware('throttle:10,1');
    Route::get('/peminjaman-lab/{kode}', 'tiket')->name('homepage.lab.tiket')->where('kode', '[A-Za-z0-9\-]+');
    Route::post('/peminjaman-lab/{kode}/batal', 'batal')->name('homepage.lab.batal')->middleware('throttle:10,1')->where('kode', '[A-Za-z0-9\-]+');
});

// Saran & Masukan: kirim (boleh anonim), lacak dengan kode + PIN, penilaian (publik)
Route::controller(SaranPublikController::class)->group(function () {
    Route::get('/saran', 'index')->name('homepage.saran');
    Route::post('/saran', 'store')->name('homepage.saran.store')->middleware('throttle:3,10');
    Route::get('/saran/captcha', 'captchaRefresh')->name('homepage.saran.captcha')->middleware('throttle:20,1');
    Route::get('/saran/lacak', 'lacak')->name('homepage.saran.lacak');
    Route::post('/saran/lacak', 'verifikasi')->name('homepage.saran.verifikasi')->middleware('throttle:10,1');
    Route::get('/saran/tiket/{kode}', 'tiket')->name('homepage.saran.tiket')->where('kode', '[A-Za-z0-9\-]+');
    Route::post('/saran/tiket/{kode}/nilai', 'nilai')->name('homepage.saran.nilai')->middleware('throttle:10,1')->where('kode', '[A-Za-z0-9\-]+');
});

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/loginproses', 'loginproses')->name('loginproses');
    Route::get('/logout', 'logout')->name('logout');
});

/*
|--------------------------------------------------------------------------
| Dashboard / Admin Routes (Auth Protected)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'checkrole'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // My Profile & Self Password Management
    Route::get('/my-profile', [UserController::class, 'myProfile'])->name('user.my-profile');
    Route::patch('/my-profile', [UserController::class, 'updateMyProfile'])->name('user.update-my-profile');
    Route::patch('/my-profile/password', [UserController::class, 'updateMyPassword'])->name('user.update-my-password');

    Route::get('/user/{user}/update-password', [UserController::class, 'updatePasswordForm'])
        ->name('user.updatePasswordForm');
    Route::patch('/user/{user}/update-password', [UserController::class, 'updatePassword'])
        ->name('user.updatePassword');

    Route::resource('user', UserController::class);
    Route::resource('gallery', GalleryController::class);
    Route::resource('profil', ProfilController::class);
    Route::resource('contact', ContactController::class);
    Route::post('news/upload-image', [NewsController::class, 'uploadImage'])->name('news.upload-image');
    Route::get('news/download-template', [NewsController::class, 'downloadTemplate'])->name('news.download-template');
    Route::get('news/export-excel', [NewsController::class, 'exportExcel'])->name('news.export-excel');
    Route::post('news/import-excel', [NewsController::class, 'importExcel'])->name('news.import-excel');
    Route::resource('news', NewsController::class);

    // Pengumuman & Agenda
    // Portal: E-Dokumen
    // Laboratorium (admin & laboran)
    Route::controller(LaboratoriumController::class)->prefix('admin-laboratorium')->name('lab.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('peminjaman', 'peminjaman')->name('peminjaman');
        Route::get('peminjaman/{peminjaman}', 'showPeminjaman')->name('peminjaman.show');
        Route::patch('peminjaman/{peminjaman}/status', 'statusPeminjaman')->name('peminjaman.status');
        Route::delete('peminjaman/{peminjaman}', 'destroyPeminjaman')->name('peminjaman.destroy');
        Route::get('tambah', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{sarana}/profil', 'profil')->name('profil');
        Route::put('{sarana}/profil', 'updateProfil')->name('profil.update');
        Route::delete('{sarana}', 'destroy')->name('destroy');
        Route::get('{sarana}/pengaturan', 'edit')->name('edit');
        Route::put('{sarana}/pengaturan', 'update')->name('update');
        Route::get('{sarana}/jadwal', 'jadwal')->name('jadwal');
        Route::post('{sarana}/jadwal', 'storeJadwal')->name('jadwal.store');
        Route::post('{sarana}/jadwal/salin', 'salinJadwal')->name('jadwal.salin');
        Route::put('{sarana}/jadwal/{jadwal}', 'updateJadwal')->name('jadwal.update');
        Route::delete('{sarana}/jadwal/{jadwal}', 'destroyJadwal')->name('jadwal.destroy');
        Route::get('{sarana}/inventaris', 'inventaris')->name('inventaris');
        Route::post('{sarana}/inventaris', 'storeInventaris')->name('inventaris.store');
        Route::put('{sarana}/inventaris/{inventaris}', 'updateInventaris')->name('inventaris.update');
        Route::delete('{sarana}/inventaris/{inventaris}', 'destroyInventaris')->name('inventaris.destroy');
    });

    // Saran & Masukan (admin, pengelola saran, pengelola prodi, laboran — sesuai unit)
    Route::controller(SaranController::class)->prefix('admin-saran')->name('saran.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('rekap', 'rekap')->name('rekap');
        Route::controller(\App\Http\Controllers\JabatanController::class)->prefix('jabatan')->name('jabatan.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('{jabatan}', 'update')->whereNumber('jabatan')->name('update');
            Route::delete('{jabatan}', 'destroy')->whereNumber('jabatan')->name('destroy');
            Route::post('{jabatan}/akun', 'akun')->whereNumber('jabatan')->name('akun');
            Route::delete('{jabatan}/akun/{user}', 'lepas')->whereNumber(['jabatan', 'user'])->name('lepas');
            Route::post('akun/{user}/reset-sandi', 'resetSandi')->whereNumber('user')->name('reset');
        });
        Route::get('{saran}', 'show')->whereNumber('saran')->name('show');
        Route::patch('{saran}', 'update')->whereNumber('saran')->name('update');
        Route::patch('{saran}/disposisi', 'disposisi')->whereNumber('saran')->name('disposisi');
        Route::get('{saran}/lampiran', 'lampiran')->whereNumber('saran')->name('lampiran');
        Route::delete('{saran}', 'destroy')->whereNumber('saran')->name('destroy');
    });

    Route::patch('admin-e-dokumen/{dokumen}/aktif', [EDokumenController::class, 'toggle'])->name('e-dokumen.toggle');
    Route::resource('admin-e-dokumen', EDokumenController::class)
        ->parameters(['admin-e-dokumen' => 'dokumen'])->names('e-dokumen')->except('show');

    Route::resource('admin-pengumuman', PengumumanController::class)
        ->parameters(['admin-pengumuman' => 'pengumuman'])->names('pengumuman')->except('show');
    Route::resource('admin-agenda', AgendaController::class)
        ->parameters(['admin-agenda' => 'agenda'])->names('agenda')->except('show');

    // Kategori Berita
    Route::get('admin-news-category', [NewsCategoryController::class, 'index'])->name('news-category.index');
    Route::post('admin-news-category', [NewsCategoryController::class, 'store'])->name('news-category.store');
    Route::put('admin-news-category/{newsCategory}', [NewsCategoryController::class, 'update'])->name('news-category.update');
    Route::post('admin-news-category/{newsCategory}/toggle', [NewsCategoryController::class, 'toggle'])->name('news-category.toggle');
    Route::delete('admin-news-category/{newsCategory}', [NewsCategoryController::class, 'destroy'])->name('news-category.destroy');
    Route::resource('admin-faq', FaqController::class)
        ->parameters(['admin-faq' => 'faq'])
        ->names('faq');
    Route::resource('about', AboutController::class);
    Route::get('sambutan-rektor-admin', [SambutanDekanController::class, 'index'])->name('sambutan-rektor.index');
    Route::put('sambutan-rektor-admin', [SambutanDekanController::class, 'update'])->name('sambutan-rektor.update');
    Route::get('sambutan-dekan-admin', [SambutanDekanController::class, 'index'])->name('sambutan-dekan.index');
    Route::put('sambutan-dekan-admin', [SambutanDekanController::class, 'update'])->name('sambutan-dekan.update');
    Route::get('pmb-setting-admin', [PmbSettingController::class, 'index'])->name('pmb-setting.index');
    Route::put('pmb-setting-admin', [PmbSettingController::class, 'update'])->name('pmb-setting.update');
    Route::get('admin-hero-humas', [HeroHumasController::class, 'index'])->name('hero-humas.index');
    Route::put('admin-hero-humas', [HeroHumasController::class, 'update'])->name('hero-humas.update');
    Route::resource('admin-unduhan', UnduhanController::class)
        ->parameters(['admin-unduhan' => 'unduhan'])
        ->names('unduhan');
    Route::put('admin-desain-grafis-setting', [DesainGrafisController::class, 'updateSetting'])->name('desain-grafis.update-setting');
    Route::resource('admin-desain-grafis', DesainGrafisController::class)
        ->parameters(['admin-desain-grafis' => 'desainGrafis'])
        ->names('desain-grafis');
    Route::put('admin-pusat-informasi/setting', [PusatInformasiHumasController::class, 'updateSetting'])->name('pusat-informasi.update-setting');
    Route::resource('admin-pusat-informasi', PusatInformasiHumasController::class)
        ->parameters(['admin-pusat-informasi' => 'pusatInformasi'])
        ->names('pusat-informasi');
    Route::get('admin-emagazine-humas', [EmagazineHumasController::class, 'index'])->name('emagazine-humas.index');
    Route::put('admin-emagazine-humas', [EmagazineHumasController::class, 'update'])->name('emagazine-humas.update');
    Route::get('admin-layanan-humas', [LayananHumasController::class, 'index'])->name('layanan-humas.index');
    Route::get('admin-layanan-humas/{kode}', [LayananHumasController::class, 'editItem'])->name('layanan-humas.edit-item');
    Route::put('admin-layanan-humas/{kode}', [LayananHumasController::class, 'updateItem'])->name('layanan-humas.update-item');
    Route::put('admin-template-dokumen/setting', [TemplateDokumenController::class, 'updateSetting'])->name('template-dokumen.update-setting');
    Route::resource('admin-template-dokumen', TemplateDokumenController::class)
        ->parameters(['admin-template-dokumen' => 'templateDokumen'])
        ->names('template-dokumen');

    // Akademik Routes
    Route::prefix('admin-akademik')->name('akademik.')->group(function () {
        Route::get('kurikulum', [AkademikController::class, 'kurikulum'])->name('kurikulum');
        Route::get('kalender', [KalenderAkademikController::class, 'index'])->name('kalender');
        Route::get('kalender/tambah', [KalenderAkademikController::class, 'create'])->name('kalender.create');
        Route::get('kalender/keterangan', [KalenderAkademikController::class, 'jenis'])->name('kalender.jenis');
        Route::post('kalender/keterangan', [KalenderAkademikController::class, 'simpanJenis'])->name('kalender.jenis.simpan');
        Route::delete('kalender/keterangan/{jenis}', [KalenderAkademikController::class, 'hapusJenis'])->name('kalender.jenis.hapus');
        Route::post('kalender', [KalenderAkademikController::class, 'store'])->name('kalender.store');
        Route::get('kalender/{kalender}/edit', [KalenderAkademikController::class, 'edit'])->name('kalender.edit');
        Route::put('kalender/{kalender}', [KalenderAkademikController::class, 'update'])->name('kalender.update');
        Route::delete('kalender/{kalender}', [KalenderAkademikController::class, 'destroy'])->name('kalender.destroy');
        Route::patch('kalender/{kalender}/aktif', [KalenderAkademikController::class, 'toggle'])->name('kalender.toggle');
        Route::post('kalender/{kalender}/libur-nasional', [KalenderAkademikController::class, 'isiLibur'])->name('kalender.libur');
        Route::post('kalender/{kalender}/kegiatan', [KalenderAkademikController::class, 'storeKegiatan'])->name('kalender.kegiatan.store');
        Route::put('kalender/{kalender}/kegiatan/{kegiatan}', [KalenderAkademikController::class, 'updateKegiatan'])->name('kalender.kegiatan.update');
        Route::delete('kalender/{kalender}/kegiatan/{kegiatan}', [KalenderAkademikController::class, 'destroyKegiatan'])->name('kalender.kegiatan.destroy');
        Route::get('pedoman', [AkademikController::class, 'pedoman'])->name('pedoman');
        Route::put('{tipe}', [AkademikController::class, 'update'])->name('update');
    });

    Route::resource('milestone', MilestoneController::class);
    Route::get('admin-kurikulum/template-import', [KurikulumController::class, 'downloadTemplate'])->name('kurikulum.template');
    Route::post('admin-kurikulum/import', [KurikulumController::class, 'importExcel'])->name('kurikulum.import');
    Route::resource('admin-kurikulum', KurikulumController::class)
        ->parameters(['admin-kurikulum' => 'kurikulum'])
        ->names('kurikulum');
    Route::put('banner-slider-setting', [BannerController::class, 'updateSlider'])->name('banner.slider-setting');
    Route::resource('banner', BannerController::class);
    Route::post('layanan-terkait/setting', [LayananTerkaitController::class, 'updateSetting'])->name('layanan-terkait.update-setting');
    Route::resource('layanan-terkait', LayananTerkaitController::class);
    Route::post('social-media/setting', [SocialMediaController::class, 'updateSetting'])->name('social-media.update-setting');
    Route::resource('social-media', SocialMediaController::class)
        ->parameters(['social-media' => 'socialMedia']);
    Route::resource('feature', FeatureController::class);
    Route::resource('sarana', SaranaController::class);
    Route::resource('tridharma', TriDharmaController::class);
    Route::resource('tenaga-pendidik', TenagaPendidikController::class);
    Route::resource('testimonial', TestimonialController::class);
    Route::resource('prestasi', PrestasiController::class);
    Route::post('admin-organisasi-mahasiswa/setting', [OrganisasiMahasiswaController::class, 'updateSetting'])->name('organisasi-mahasiswa.update-setting');
    Route::post('admin-organisasi-mahasiswa/tech-suggestions', [OrganisasiMahasiswaController::class, 'updateTechSuggestions'])->name('organisasi-mahasiswa.tech-suggestions');
    Route::resource('admin-organisasi-mahasiswa', OrganisasiMahasiswaController::class)
        ->parameters(['admin-organisasi-mahasiswa' => 'organisasi-mahasiswa'])
        ->names('organisasi-mahasiswa');
    Route::get('admin-program-studi', [LayananController::class, 'index'])->name('layanan.index');
    Route::post('admin-program-studi', [LayananController::class, 'updateAll'])->name('layanan.update-all');
    Route::get('admin-program-studi/{layanan}/kelola', [LayananController::class, 'editDetail'])->name('layanan.edit-detail');
    Route::put('admin-program-studi/{layanan}/kelola', [LayananController::class, 'updateDetail'])->name('layanan.update-detail');
    Route::get('admin-publikasi', [PublikasiController::class, 'index'])->name('publikasi.index');
    Route::post('admin-publikasi', [PublikasiController::class, 'updateAll'])->name('publikasi.update-all');

    // Dosen Bulk Actions & Excel Import / Template
    Route::post('admin-dosen/bulk-delete', [DosenController::class, 'bulkDelete'])->name('dosen.bulk-delete');
    Route::post('admin-dosen/delete-all', [DosenController::class, 'deleteAll'])->name('dosen.delete-all');
    Route::get('admin-dosen/download-template', [DosenController::class, 'downloadTemplate'])->name('dosen.download-template');
    Route::post('admin-dosen/import-excel', [DosenController::class, 'importExcel'])->name('dosen.import-excel');
    Route::resource('admin-dosen', DosenController::class)
        ->parameters(['admin-dosen' => 'dosen'])
        ->names('dosen');
    Route::resource('admin-topbar', TopbarController::class)
        ->parameters(['admin-topbar' => 'topbar'])
        ->names('topbar');
    Route::resource('admin-pimpinan', PimpinanController::class)
        ->parameters(['admin-pimpinan' => 'pimpinan'])
        ->names('pimpinan')
        ->except('show');
    Route::resource('admin-staff', StaffController::class)
        ->parameters(['admin-staff' => 'staff'])
        ->names('staff')
        ->except('show');
    Route::post('struktur-organisasi/hotspots', [StrukturOrganisasiController::class, 'saveHotspots'])->name('struktur-organisasi.hotspots');
    Route::post('struktur-organisasi/deteksi', [StrukturOrganisasiController::class, 'detectHotspots'])->name('struktur-organisasi.detect');
    Route::resource('struktur-organisasi', StrukturOrganisasiController::class);
    Route::resource('partner', PartnerController::class);
    Route::resource('visimisi', VisiMisiController::class);
    Route::resource('nilaiperusahaan', NilaiPerusahaanController::class);
    Route::resource('faculty-stat', FacultyStatController::class);

    // Pengaturan Bahasa (Multi-Language)
    Route::get('admin-bahasa', [BahasaSettingController::class, 'index'])->name('bahasa.index');
    Route::post('admin-bahasa', [BahasaSettingController::class, 'store'])->name('bahasa.store');
    Route::post('admin-bahasa/update-all', [BahasaSettingController::class, 'updateAll'])->name('bahasa.update-all');
    Route::put('admin-bahasa/{id}', [BahasaSettingController::class, 'update'])->name('bahasa.update');
    Route::post('admin-bahasa/{id}/toggle', [BahasaSettingController::class, 'toggle'])->name('bahasa.toggle');
    Route::post('admin-bahasa/{id}/set-default', [BahasaSettingController::class, 'setDefault'])->name('bahasa.set-default');
    Route::delete('admin-bahasa/{id}', [BahasaSettingController::class, 'destroy'])->name('bahasa.destroy');

    // Pengaturan Warna Frontend, Admin & Tata Letak Beranda
    Route::get('admin-theme', [ThemeSettingController::class, 'index'])->name('theme.index');
    Route::post('admin-theme', [ThemeSettingController::class, 'update'])->name('theme.update');
    Route::post('admin-theme/layout', [ThemeSettingController::class, 'updateLayout'])->name('theme.update-layout');
    Route::post('admin-theme/reset-layout', [ThemeSettingController::class, 'resetLayout'])->name('theme.reset-layout');
    Route::post('admin-theme/reset', [ThemeSettingController::class, 'reset'])->name('theme.reset');

    // Pengaturan Halaman Login
    Route::get('admin-login-setting', [LoginSettingController::class, 'index'])->name('login-setting.index');
    Route::post('admin-login-setting', [LoginSettingController::class, 'update'])->name('login-setting.update');
    Route::post('admin-login-setting/reset', [LoginSettingController::class, 'reset'])->name('login-setting.reset');

    // Pengaturan Navbar Frontend & Admin
    Route::get('admin-navbar-setting', [NavbarSettingController::class, 'index'])->name('navbar-setting.index');
    Route::post('admin-navbar-setting', [NavbarSettingController::class, 'update'])->name('navbar-setting.update');
    Route::post('admin-navbar-setting/reset', [NavbarSettingController::class, 'reset'])->name('navbar-setting.reset');

    // Backup Database & Storage (Drive D: / C: & Otomatis Harian)
    Route::prefix('admin-backup')->name('backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])->name('index');
        Route::post('/database', [BackupController::class, 'backupDatabase'])->name('database');
        Route::post('/storage', [BackupController::class, 'backupStorage'])->name('storage');
        Route::post('/all', [BackupController::class, 'backupAll'])->name('all');
        Route::get('/download/{filename}', [BackupController::class, 'download'])->name('download');
        Route::get('/download-sync-script', [BackupController::class, 'downloadSyncScript'])->name('download-sync-script');
        Route::delete('/{filename}', [BackupController::class, 'destroy'])->name('destroy');
    });
});

// Endpoint API Sinkronisasi Otomatis cPanel -> Laptop (Diproteksi Token Rahasia Tanpa GDrive)
Route::get('/api/backup-sync/download', [BackupController::class, 'syncDownload'])->name('backup.sync-download');

// Endpoint Live Sync (Auto-Update Frontend Tanpa Reload Saat Ada Perubahan di Admin)
Route::get('/api/live-state', [ThemeSettingController::class, 'liveState'])->name('api.live-state');
