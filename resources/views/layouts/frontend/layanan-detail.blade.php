@extends('layouts.frontend.template')

@section('title', $layanan->judul . ' — Fakultas Sains dan Teknologi')
@section('meta_description', Str::limit(strip_tags(html_entity_decode($layanan->deskripsi ?? '')), 160))
@section('meta_keywords', 'fst, ' . strtolower($layanan->judul) . ', fakultas sains dan teknologi')

@push('schema')
<script type="application/ld+json">{!! json_encode(array_filter([
  '@'.'context' => // ditulis terpisah agar tidak dibaca Blade sebagai direktif 'context'
  'https://schema.org',
  '@type' => 'EducationalOccupationalProgram',
  'name' => $layanan->judul,
  'url' => url()->current(),
  'description' => \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode($layanan->deskripsi ?? ''))), 300) ?: null,
  'educationalCredentialAwarded' => $layanan->gelar ?: null,
  'educationalProgramMode' => 'full-time',
  'timeToComplete' => $layanan->masa_studi ?: null,
  'inLanguage' => 'id-ID',
  'provider' => ['@id' => route('homepage').'#organization'],
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
@php
  $layananKami = !empty($layanan->layanan_kami) ? $layanan->layanan_kami : \App\Models\Layanan::defaultLayananKami();
  $keunggulanStrip = !empty($layanan->keunggulan_strip) ? $layanan->keunggulan_strip : \App\Models\Layanan::defaultKeunggulanStrip();
  $fasilitasItems = !empty($layanan->fasilitas_items) ? $layanan->fasilitas_items : \App\Models\Layanan::defaultFasilitasItems();
  $epedomanItems = !empty($layanan->epedoman_items) ? $layanan->epedoman_items : \App\Models\Layanan::defaultEpedomanItems($layanan->judul);

  $pengumumanDisplay = !empty($layanan->pengumuman_items)
      ? collect($layanan->pengumuman_items)
      : (isset($fallbackAnnouncements) && $fallbackAnnouncements->count() > 0
          ? $fallbackAnnouncements->map(fn($n) => [
              'judul' => $n->title,
              'tanggal' => ($n->published_at ?? $n->created_at)?->translatedFormat('d F Y') ?? '',
              'url' => route('homepage.news.detail', $n->slug),
            ])
          : collect([
              ['judul' => 'Pengumuman UTS (Mahasiswa) T.A 2026/2027 Gasal', 'tanggal' => '17 Oktober 2026', 'url' => route('homepage.news')],
              ['judul' => 'Pengumuman UTS (Dosen) T.A 2026/2027 Gasal', 'tanggal' => '17 Oktober 2026', 'url' => route('homepage.news')],
            ]));

  $misiItems = !empty($layanan->misi)
      ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', strip_tags(html_entity_decode($layanan->misi))))))
      : [
          'Menyelenggarakan pendidikan tinggi sains dan teknologi berbasis kompetensi dan perkembangan ilmu pengetahuan.',
          'Melaksanakan penelitian terapan yang berkontribusi pada kemajuan industri dan masyarakat.',
          'Menyelenggarakan pengabdian kepada masyarakat melalui kolaborasi lintas sektor.',
        ];

  $tujuanItems = !empty($layanan->tujuan)
      ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', strip_tags(html_entity_decode($layanan->tujuan))))))
      : [
          'Menghasilkan lulusan profesional yang kompeten, beretika, dan siap bersaing di tingkat nasional maupun internasional.',
          'Meningkatkan publikasi ilmiah dan inovasi di bidang sains dan teknologi.',
          'Membangun jejaring kemitraan dengan industri, dunia usaha, dan instansi pemerintah.',
        ];

  $karirItems = !empty($layanan->peluang_karir)
      ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', strip_tags(html_entity_decode($layanan->peluang_karir))))))
      : [
          'Praktisi & Tenaga Profesional di Bidang Teknik',
          'Konsultan & Analis Sistem / Industri',
          'Peneliti & Akademisi Bidang Sains dan Teknologi',
          'Wirausaha Teknologi & Aparatur Instansi Pemerintah',
        ];

  $konsentrasiItems = !empty($layanan->konsentrasi)
      ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', strip_tags(html_entity_decode($layanan->konsentrasi))))))
      : [];

  $profilLulusanItems = !empty($layanan->profil_lulusan)
      ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', strip_tags(html_entity_decode($layanan->profil_lulusan))))))
      : [
          'Memiliki kompetensi akademik dan keterampilan praktis sesuai standar nasional pendidikan tinggi.',
          'Mampu menganalisis permasalahan rekayasa dan teknologi secara ilmiah serta merancang solusi berbasis bukti (evidence-based).',
          'Menjunjung tinggi etika profesi, integritas, dan jiwa kepemimpinan dalam pelayanan masyarakat.',
        ];

  $romawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII'];
@endphp

<style>
  .prodi-page-wrap { background: #f8fafc; }
  .prodi-intro-card {
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.07);
    overflow: hidden;
  }
  .prodi-intro-img {
    width: 100%;
    height: 100%;
    min-height: 240px;
    max-height: 320px;
    object-fit: cover;
    border-radius: 12px;
  }
  .prodi-layanan-tile {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 18px;
    border-radius: 12px;
    background: var(--uis-purple, #9f1521);
    color: #ffffff;
    text-decoration: none;
    font-weight: 600;
    font-size: 13.5px;
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
    transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease, box-shadow 0.25s ease;
  }
  .prodi-layanan-tile:hover {
    transform: translateY(-4px);
    background: var(--uis-purple-dark, #652c80);
    color: #ffffff;
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.16);
  }
  .prodi-layanan-tile i {
    font-size: 20px;
    color: var(--uis-yellow, #ff9c00);
    flex-shrink: 0;
  }
  .prodi-panel-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
  }
  .kaprodi-photo {
    width: 155px;
    height: 195px;
    object-fit: cover;
    border-radius: 14px;
    border: 3px solid var(--uis-purple, #9f1521);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  }
  .vmt-tab-bar {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 6px;
    background: #f1f5f9;
    padding: 5px;
    border-radius: 10px;
  }
  .vmt-tab-btn {
    border: none;
    background: transparent;
    color: #334155;
    font-weight: 700;
    font-size: 13.5px;
    padding: 10px 12px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.22s ease;
  }
  .vmt-tab-btn.active {
    background: var(--uis-yellow, #ff9c00);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
  }
  .vmt-tab-btn:not(.active):hover {
    background: rgba(159, 21, 33, 0.1);
    color: var(--uis-purple, #9f1521);
  }
  .prodi-strip-card {
    background: var(--uis-purple, #9f1521);
    color: #ffffff;
    border-radius: 14px;
    padding: 24px 18px;
    text-align: center;
    height: 100%;
    transition: transform 0.25s ease;
  }
  .prodi-strip-card:hover {
    transform: translateY(-4px);
  }
  .prodi-strip-card i {
    font-size: 30px;
    color: var(--uis-yellow, #ff9c00);
    margin-bottom: 10px;
    display: inline-block;
  }
  .prodi-cta-box {
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 24px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .fasilitas-tab-btn {
    width: 100%;
    text-align: left;
    border: none;
    background: var(--uis-purple, #9f1521);
    color: rgba(255,255,255,0.88);
    padding: 13px 16px;
    font-weight: 600;
    font-size: 13.5px;
    border-bottom: 1px solid rgba(255,255,255,0.12);
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .fasilitas-tab-btn:last-child { border-bottom: none; }
  .fasilitas-tab-btn.active {
    background: var(--uis-yellow, #ff9c00);
    color: #ffffff;
    font-weight: 700;
  }
  .fasilitas-tab-btn:not(.active):hover {
    background: var(--uis-purple-dark, #652c80);
    color: #ffffff;
  }
  .kurikulum-filter-bar {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    margin-bottom: 16px;
  }
  .kurikulum-filter-btn {
    border: none;
    padding: 11px 14px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 13.5px;
    background: var(--uis-purple, #9f1521);
    color: #ffffff;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .kurikulum-filter-btn.active {
    background: var(--uis-yellow, #ff9c00);
    color: #ffffff;
    box-shadow: 0 6px 14px rgba(0,0,0,0.12);
  }
  .prodi-page-wrap .table-kurikulum thead th {
    background: var(--uis-purple-dark, #652c80) !important;
    color: #ffffff !important;
  }
  .prodi-pengumuman-item {
    display: block;
    background: #e9ecef;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 12px 14px;
    text-decoration: none;
    transition: all 0.2s ease;
  }
  .prodi-pengumuman-item:hover {
    background: #f5ecf9;
    border-color: var(--uis-purple, #9f1521);
    transform: translateY(-2px);
  }
  .prodi-epedoman-list {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    overflow: hidden;
  }
  .prodi-epedoman-item {
    border-bottom: 1px solid #dee2e6;
  }
  .prodi-epedoman-item:last-child {
    border-bottom: none;
  }
  .prodi-epedoman-btn {
    width: 100%;
    text-align: left;
    background: #ffffff;
    border: none;
    padding: 11px 14px;
    font-weight: 700;
    font-size: 13.5px;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    transition: background-color 0.2s ease, color 0.2s ease;
  }
  .prodi-epedoman-btn:hover,
  .prodi-epedoman-btn.active {
    background: #fdf6f6;
    color: var(--uis-purple, #9f1521);
  }
  .prodi-epedoman-body {
    background: #f8fafc;
    padding: 12px 14px 14px 36px;
    font-size: 13px;
    color: #475569;
    border-top: 1px solid #edf2f7;
  }
  /* Fasilitas Slider & Lightbox Zoom */
  .fas-slider-wrap {
    position: relative;
  }
  .fas-slider-track {
    display: flex;
    gap: 14px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    scrollbar-width: none;
    padding-bottom: 4px;
  }
  .fas-slider-track::-webkit-scrollbar { display: none; }
  .fas-slide-card {
    position: relative;
    flex: 0 0 calc(50% - 7px);
    min-width: 240px;
    height: 250px;
    border-radius: 14px;
    overflow: hidden;
    scroll-snap-align: start;
    cursor: zoom-in;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
  }
  .fas-slide-card.single-slide {
    flex: 0 0 100%;
    height: 290px;
  }
  @media (max-width: 576px) {
    .fas-slide-card { flex: 0 0 100%; height: 220px; }
  }
  .fas-slide-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    display: block;
  }
  .fas-slide-card:hover img {
    transform: scale(1.06);
  }
  .fas-zoom-badge {
    position: absolute;
    right: 10px;
    bottom: 10px;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(15, 23, 42, 0.68);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    backdrop-filter: blur(4px);
    transition: background-color 0.2s ease, transform 0.2s ease;
  }
  .fas-slide-card:hover .fas-zoom-badge {
    background: var(--uis-purple, #9f1521);
    transform: scale(1.08);
  }
  .fas-slider-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 4;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 255, 255, 0.94);
    color: var(--uis-purple, #9f1521);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .fas-slider-btn:hover {
    background: var(--uis-purple, #9f1521);
    color: #ffffff;
    transform: translateY(-50%) scale(1.08);
  }
  .fas-slider-btn.prev { left: 10px; }
  .fas-slider-btn.next { right: 10px; }

  /* Fullscreen Lightbox Modal */
  #fasLightboxModal {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    z-index: 2147483640 !important;
    background: rgba(10, 12, 20, 0.92) !important;
    backdrop-filter: blur(6px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 64px 24px 64px 24px;
    box-sizing: border-box;
  }
  #fasLightboxModal.open { display: flex !important; }
  #fasLightboxImg {
    max-width: 86vw;
    max-height: 78vh;
    object-fit: contain;
    border-radius: 12px;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.65);
    position: relative;
    z-index: 2;
  }
  .fas-lb-ctrl {
    position: absolute !important;
    z-index: 10 !important;
    width: 46px;
    height: 46px;
    border-radius: 50%;
    border: 2px solid rgba(255,255,255,0.4);
    background: rgba(15, 23, 42, 0.85);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .fas-lb-ctrl:hover { background: var(--uis-yellow, #ff9c00); border-color: var(--uis-yellow, #ff9c00); color: #ffffff; transform: scale(1.06); }
  .fas-lb-close {
    top: 20px;
    right: 24px;
    width: auto;
    padding: 0 18px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    gap: 6px;
    background: #ef4444;
    border-color: #ef4444;
  }
  .fas-lb-close:hover { background: #dc2626; border-color: #dc2626; }
  .fas-lb-prev { left: 20px; top: 50%; transform: translateY(-50%); }
  .fas-lb-prev:hover { transform: translateY(-50%) scale(1.08); }
  .fas-lb-next { right: 20px; top: 50%; transform: translateY(-50%); }
  .fas-lb-next:hover { transform: translateY(-50%) scale(1.08); }
  .fas-lb-caption {
    position: absolute !important;
    z-index: 10 !important;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(15, 23, 42, 0.88);
    color: #ffffff;
    padding: 8px 18px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid rgba(255,255,255,0.2);
    white-space: nowrap;
    max-width: 90vw;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .prodi-fade-in {
    animation: prodiFadeSlide 0.25s ease both;
  }
  @keyframes prodiFadeSlide {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>

<!-- ═══════════════════════════════════════════════
     HERO BANNER PROGRAM STUDI (slider, dikelola di Admin → Program Studi → tab Banner Hero)
═══════════════════════════════════════════════ -->
@php
  $prodiHeroSlides = collect($layanan->hero_banners ?? [])
      ->filter(fn ($b) => !empty($b['gambar']) && ($b['aktif'] ?? true))
      ->sortBy('urutan')
      ->map(fn ($b) => (object) ['url' => $b['gambar'], 'judul' => ($b['judul'] ?? '') ?: $layanan->judul])
      ->values();
@endphp
@if($prodiHeroSlides->isNotEmpty())
  <section class="hero-slider-section p-0 prodi-hero-slider">
    @include('layouts.frontend.partials.hero-slider', [
      'slides' => $prodiHeroSlides,
      'sliderId' => 'prodiHeroCarousel',
      'effect' => $layanan->hero_effect ?: null,
      'interval' => $layanan->hero_interval ?: null,
      'speed' => $layanan->hero_speed ?: null,
    ])
  </section>
  @push('styles')
  <link rel="stylesheet" href="{{ asset('frontend/css/hero-slider.css') }}?v={{ filemtime(public_path('frontend/css/hero-slider.css')) }}">
  @endpush
  @push('scripts')
  <script src="{{ asset('frontend/js/hero-slider.js') }}?v={{ filemtime(public_path('frontend/js/hero-slider.js')) }}"></script>
  @endpush
@endif

<div class="layanan-hero{{ $prodiHeroSlides->isNotEmpty() ? ' has-slider' : '' }}">
  <div class="container">
    <div class="layanan-hero-content" data-aos="fade-up">
      <h1 class="layanan-hero-title">{{ $layanan->judul }}</h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <span>Program Studi</span>
        <span>/</span>
        <span class="active">{{ Str::limit($layanan->judul, 45) }}</span>
      </div>
    </div>
  </div>
</div>

<div class="prodi-page-wrap py-5">
  <div class="container">

    <!-- 1. PROFIL SINGKAT CARD (FOTO KIRI + DESKRIPSI KANAN) -->
    <div class="prodi-intro-card p-4 p-md-4 mb-5" data-aos="fade-up">
      <div class="row g-4 align-items-center">
        <div class="col-lg-5">
          @if(!empty($layanan->gambar_banner))
            <img src="{{ asset('storage/' . $layanan->gambar_banner) }}" alt="{{ $layanan->judul }}" class="prodi-intro-img">
          @else
            <div class="d-flex flex-column align-items-center justify-content-center text-white rounded-4 p-4" style="min-height: 240px; background: linear-gradient(135deg, var(--uis-purple, #9f1521), var(--uis-purple-dark, #652c80));">
              <i class="bi {{ $layanan->icon ?: 'bi-mortarboard-fill' }}" style="font-size: 56px; color: var(--uis-yellow, #ff9c00);"></i>
              <div class="fw-bold mt-3 text-center">{{ $layanan->judul }}</div>
              <small class="text-white-50">Fakultas Sains dan Teknologi</small>
            </div>
          @endif
        </div>
        <div class="col-lg-7">
          @if($layanan->dasar_hukum)
            <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(159, 21, 33, 0.12); color: var(--uis-purple, #9f1521); font-size: 12px;">
              <i class="bi bi-patch-check-fill me-1"></i>{{ $layanan->dasar_hukum }}
            </span>
          @endif
          <h2 class="fw-bold text-dark mb-3" style="font-size: 24px;">{{ $layanan->judul }}</h2>
          <div class="text-muted" style="line-height: 1.85; text-align: justify; font-size: 14.5px;">
            {!! $layanan->deskripsi !!}
          </div>
          <div class="mt-3 d-flex flex-wrap gap-2">
            @if(!empty($layanan->link))
              <a href="{{ $layanan->link }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background: var(--uis-purple, #9f1521);">
                <i class="bi bi-globe me-1"></i> Kunjungi Portal Prodi
              </a>
            @endif
            <a href="{{ route('homepage.saran', ['tujuan' => 'prodi', 'unit' => $layanan->slug]) }}#kirim" class="btn btn-sm rounded-pill px-3 fw-semibold" style="border: 1.5px solid var(--uis-purple, #9f1521); color: var(--uis-purple, #9f1521);">
              <i class="bi bi-chat-square-heart me-1"></i> Beri Saran untuk Prodi
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. LAYANAN KAMI (GRID 4 KOLOM × 2 BARIS) -->
    @if(!empty($layananKami))
    <div class="mb-5" data-aos="fade-up">
      <div class="text-center mb-4">
        <h3 class="fw-bold text-dark mb-1" style="font-size: 20px; letter-spacing: 0.5px;">LAYANAN KAMI</h3>
        <div class="divider-line centered"></div>
      </div>
      <div class="row g-3">
        @foreach($layananKami as $lk)
          @php
            $lkUrl = trim($lk['url'] ?? '#') ?: '#';
            $lkExt = str_starts_with($lkUrl, 'http://') || str_starts_with($lkUrl, 'https://');
          @endphp
          <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ $lkUrl }}" @if($lkExt) target="_blank" rel="noopener noreferrer" @endif class="prodi-layanan-tile">
              <span>{{ $lk['label'] }}</span>
              @if(!empty($lk['image']))
                <img src="{{ asset('storage/' . $lk['image']) }}" alt="{{ $lk['label'] }}" style="width: 34px; height: 34px; object-fit: contain; border-radius: 8px; background: rgba(255,255,255,0.95); padding: 3px; flex-shrink: 0;">
              @else
                <i class="bi {{ $lk['icon'] ?? 'bi-grid-fill' }}"></i>
              @endif
            </a>
          </div>
        @endforeach
      </div>
    </div>
    @endif

    <!-- 3. SAMBUTAN KAPRODI + VISI/MISI/TUJUAN (KIRI) & SIDEBAR INFORMASI PRODI (KANAN) -->
    <div class="row g-4 mb-5" data-aos="fade-up">
      <!-- KOLOM KIRI (8) -->
      <div class="col-lg-8">
        <div class="prodi-panel-card p-4 h-100">
          <!-- Profil & Sambutan Kaprodi -->
          <div class="row g-4 align-items-start mb-4 pb-4 border-bottom">
            <div class="col-sm-auto text-center">
              @if(!empty($layanan->foto_kaprodi))
                <img src="{{ asset('storage/' . $layanan->foto_kaprodi) }}" alt="{{ $layanan->nama_kaprodi ?? 'Ketua Program Studi' }}" class="kaprodi-photo">
              @else
                <div class="kaprodi-photo d-flex flex-column align-items-center justify-content-center mx-auto" style="background: #f5ecf9; color: var(--uis-purple, #9f1521);">
                  <i class="bi bi-person-badge-fill" style="font-size: 56px;"></i>
                  <small class="fw-semibold mt-1">Foto Kaprodi</small>
                </div>
              @endif
              <div class="mt-2 fw-bold text-dark small" style="max-width: 170px;">
                {{ $layanan->nama_kaprodi ?: 'Ketua Program Studi' }}
              </div>
              <div class="text-muted" style="font-size: 11.5px;">
                {{ $layanan->jabatan_kaprodi ?: 'Ketua Program Studi' }}
              </div>
            </div>
            <div class="col-sm">
              <div class="badge rounded-pill px-3 py-1 mb-2" style="background: rgba(255, 156, 0, 0.15); color: #b45309; font-size: 11.5px;">
                <i class="bi bi-chat-quote-fill me-1"></i> Sambutan Ketua Program Studi
              </div>
              <h4 class="fw-bold text-dark mb-2" style="font-size: 18px;">
                {{ $layanan->judul }}
              </h4>
              <div class="text-muted" style="font-size: 14px; line-height: 1.8; text-align: justify;">
                @if(!empty($layanan->sambutan_kaprodi))
                  @if(str_contains($layanan->sambutan_kaprodi, '<') && str_contains($layanan->sambutan_kaprodi, '>'))
                    {!! $layanan->sambutan_kaprodi !!}
                  @else
                    {!! nl2br(e($layanan->sambutan_kaprodi)) !!}
                  @endif
                @else
                  Selamat datang di {{ $layanan->judul }} Fakultas Sains dan Teknologi. Kami berkomitmen mencetak lulusan yang unggul, profesional, berintegritas, serta mampu berkontribusi nyata dalam pengembangan sains dan teknologi di tingkat nasional dan internasional.
                @endif
              </div>
            </div>
          </div>

          <!-- Interactive Tabs: Visi | Misi | Tujuan -->
          <div class="vmt-tab-bar mb-3" role="tablist">
            <button type="button" class="vmt-tab-btn active" data-vmt-target="vmt-visi">Visi</button>
            <button type="button" class="vmt-tab-btn" data-vmt-target="vmt-misi">Misi</button>
            <button type="button" class="vmt-tab-btn" data-vmt-target="vmt-tujuan">Tujuan</button>
          </div>

          <div class="p-3 rounded-3 bg-light border">
            <div id="vmt-visi" class="vmt-panel prodi-fade-in">
              <h6 class="fw-bold text-dark mb-2"><i class="bi bi-eye-fill me-1" style="color: var(--uis-purple, #9f1521);"></i> Visi Program Studi</h6>
              <div class="mb-0 text-dark" style="line-height: 1.8; font-size: 14.5px; text-align: justify;">
                @if(!empty($layanan->visi))
                  @if(str_contains($layanan->visi, '<') && str_contains($layanan->visi, '>'))
                    {!! $layanan->visi !!}
                  @else
                    <p class="mb-0">{!! nl2br(e($layanan->visi)) !!}</p>
                  @endif
                @else
                  <p class="mb-0">Menjadi program studi yang unggul, inovatif, dan berdaya saing global dalam pengembangan ilmu pengetahuan, teknologi, serta pengabdian kepada masyarakat.</p>
                @endif
              </div>
            </div>

            <div id="vmt-misi" class="vmt-panel d-none prodi-fade-in">
              <h6 class="fw-bold text-dark mb-2"><i class="bi bi-rocket-takeoff-fill me-1" style="color: var(--uis-purple, #9f1521);"></i> Misi Program Studi</h6>
              @if(!empty($layanan->misi) && str_contains($layanan->misi, '<') && str_contains($layanan->misi, '>'))
                <div class="text-dark" style="line-height: 1.8; font-size: 14px;">{!! $layanan->misi !!}</div>
              @else
                <ol class="mb-0 ps-3 text-dark" style="line-height: 1.8; font-size: 14px;">
                  @foreach($misiItems as $misi)
                    <li class="mb-1">{{ $misi }}</li>
                  @endforeach
                </ol>
              @endif
            </div>

            <div id="vmt-tujuan" class="vmt-panel d-none prodi-fade-in">
              <h6 class="fw-bold text-dark mb-2"><i class="bi bi-bullseye me-1" style="color: var(--uis-purple, #9f1521);"></i> Tujuan Program Studi</h6>
              @if(!empty($layanan->tujuan) && str_contains($layanan->tujuan, '<') && str_contains($layanan->tujuan, '>'))
                <div class="text-dark" style="line-height: 1.8; font-size: 14px;">{!! $layanan->tujuan !!}</div>
              @else
                <ul class="mb-0 ps-3 text-dark" style="line-height: 1.8; font-size: 14px;">
                  @foreach($tujuanItems as $tujuan)
                    <li class="mb-1">{{ $tujuan }}</li>
                  @endforeach
                </ul>
              @endif
            </div>
          </div>

          <!-- Profil Lulusan & Capaian Pembelajaran -->
          <div class="mt-4 pt-3 border-top">
            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
              <i class="bi bi-mortarboard-fill" style="color: var(--uis-purple, #9f1521);"></i> Profil Lulusan & Capaian Pembelajaran
            </h6>
            @if(!empty($layanan->profil_lulusan) && str_contains($layanan->profil_lulusan, '<') && str_contains($layanan->profil_lulusan, '>'))
              <div class="p-3 rounded-3 text-dark" style="background: #fdf6f6; border: 1px solid rgba(159, 21, 33, 0.14); font-size: 14px; line-height: 1.75;">
                {!! $layanan->profil_lulusan !!}
              </div>
            @else
              <div class="d-flex flex-column gap-2">
                @foreach($profilLulusanItems as $pl)
                  <div class="d-flex align-items-start gap-2 p-2 px-3 rounded-3" style="background: #fdf6f6; border: 1px solid rgba(159, 21, 33, 0.14); font-size: 13.5px; line-height: 1.65;">
                    <i class="bi bi-check2-circle mt-1 flex-shrink-0" style="color: var(--uis-purple, #9f1521);"></i>
                    <span class="text-dark">{{ $pl }}</span>
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>

      <!-- KOLOM KANAN (4) — SIDEBAR PENGUMUMAN, E-PEDOMAN & E-SURAT -->
      <div class="col-lg-4">
        <div class="prodi-panel-card p-4 h-100 d-flex flex-column gap-4">

          <!-- 1. Pengumuman -->
          <div>
            <h5 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2" style="font-size: 18px;">
              <i class="bi bi-file-earmark-text-fill" style="color: var(--uis-purple, #9f1521); font-size: 20px;"></i> Pengumuman
            </h5>
            <div class="d-flex flex-column gap-2">
              @foreach($pengumumanDisplay as $pg)
                @php
                  $pgUrl = trim($pg['url'] ?? '#') ?: '#';
                  $pgExt = str_starts_with($pgUrl, 'http://') || str_starts_with($pgUrl, 'https://');
                @endphp
                <a href="{{ $pgUrl }}" @if($pgExt) target="_blank" rel="noopener noreferrer" @endif class="prodi-pengumuman-item">
                  <div class="fw-semibold text-dark" style="font-size: 13px; line-height: 1.4;">{{ $pg['judul'] }}</div>
                  @if(!empty($pg['tanggal']))
                    <div class="text-muted mt-1" style="font-size: 11.5px;">{{ $pg['tanggal'] }}</div>
                  @endif
                </a>
              @endforeach
            </div>
          </div>

          <!-- 2. E-Pedoman dan Panduan -->
          <div>
            <h5 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2" style="font-size: 18px;">
              <i class="bi bi-file-earmark-richtext-fill" style="color: var(--uis-purple, #9f1521); font-size: 20px;"></i> E-Pedoman dan Panduan
            </h5>
            <div class="prodi-epedoman-list">
              @foreach($epedomanItems as $ei => $ep)
                @php
                  $epLink = !empty($ep['file']) ? asset('storage/' . $ep['file']) : trim($ep['url'] ?? '');
                  $epHasLink = !empty($epLink) && $epLink !== '#';
                @endphp
                <div class="prodi-epedoman-item">
                  <button type="button" class="prodi-epedoman-btn" data-ep-target="ep-body-{{ $ei }}">
                    <i class="bi bi-plus-lg ep-plus-icon flex-shrink-0" style="font-size: 13px;"></i>
                    <span>{{ $ep['judul'] }}</span>
                  </button>
                  <div id="ep-body-{{ $ei }}" class="prodi-epedoman-body d-none">
                    @if(!empty($ep['deskripsi']))
                      <p class="mb-2" style="line-height: 1.6;">{{ $ep['deskripsi'] }}</p>
                    @endif
                    @if($epHasLink)
                      <a href="{{ $epLink }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background: var(--uis-purple, #9f1521); font-size: 12px;">
                        <i class="bi bi-download me-1"></i> Unduh / Buka Dokumen
                      </a>
                    @else
                      <span class="text-muted small fst-italic">Dokumen segera tersedia.</span>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <!-- 3. E-Surat -->
          <div class="mt-auto">
            <h5 class="fw-bold text-dark mb-2 d-flex align-items-center gap-2" style="font-size: 18px;">
              <i class="bi bi-newspaper" style="color: var(--uis-purple, #9f1521); font-size: 20px;"></i> {{ $layanan->esurat_judul ?: 'E-Surat' }}
            </h5>
            <p class="small text-muted mb-3" style="line-height: 1.7;">
              {{ $layanan->esurat_deskripsi ?: 'Bagi mahasiswa Fakultas Sains dan Teknologi yang ingin mengajukan surat izin penelitian untuk Kerja Praktek (KP) serta pengajuan Judul Skripsi, silakan mengklik tautan di bawah ini.' }}
            </p>
            @php
              $esuratUrl = trim($layanan->esurat_url ?? '') ?: route('homepage.kontak');
              $esuratExt = str_starts_with($esuratUrl, 'http://') || str_starts_with($esuratUrl, 'https://');
            @endphp
            <a href="{{ $esuratUrl }}" @if($esuratExt) target="_blank" rel="noopener noreferrer" @endif class="btn btn-sm rounded-2 px-4 py-2 fw-bold text-white" style="background: var(--uis-purple, #9f1521);">
              {{ $layanan->esurat_button_text ?: 'Klik Disini >' }}
            </a>
          </div>

        </div>
      </div>
    </div>

    <!-- 4. STRIP 3 KEUNGGULAN + BOX CTA -->
    <div class="prodi-panel-card p-4 mb-5" data-aos="fade-up">
      <div class="row g-3 align-items-stretch">
        @foreach(array_slice($keunggulanStrip, 0, 3) as $ks)
          <div class="col-md-4 col-lg-3">
            <div class="prodi-strip-card">
              <i class="bi {{ $ks['icon'] ?? 'bi-award-fill' }}"></i>
              <h6 class="fw-bold text-white mb-1">{{ $ks['judul'] ?? '' }}</h6>
              <p class="small mb-0 text-white-50" style="font-size: 12.5px;">{{ $ks['subjudul'] ?? '' }}</p>
            </div>
          </div>
        @endforeach
        <div class="col-lg-3">
          <div class="prodi-cta-box">
            <h5 class="fw-bold text-dark mb-2" style="font-size: 17px;">
              {{ $layanan->cta_judul ?: 'Tertarik Bergabung Bersama Kami?' }}
            </h5>
            <p class="small text-muted mb-3">{{ $layanan->cta_deskripsi ?: 'Mulai langkah karir profesional Anda di Fakultas Sains dan Teknologi.' }}</p>
            <div>
              <a href="{{ $layanan->cta_button_url ?: route('homepage.kontak') }}"
                 @if(!empty($layanan->cta_button_url) && str_starts_with($layanan->cta_button_url, 'http')) target="_blank" rel="noopener noreferrer" @endif
                 class="btn btn-sm rounded-pill px-4 fw-bold text-white" style="background: var(--uis-purple, #9f1521);">
                {{ $layanan->cta_button_text ?: 'Daftar Sekarang' }} <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 5. FASILITAS & LABORATORIUM (VERTICAL TABS KIRI + GALERI KANAN) -->
    @if(!empty($fasilitasItems))
    <div id="fasilitas-prodi" class="mb-5" data-aos="fade-up">
      <div class="row g-3 align-items-end mb-4">
        <div class="col-lg-6">
          <span class="badge rounded-pill px-3 py-1 mb-2" style="background: rgba(159, 21, 33, 0.12); color: var(--uis-purple, #9f1521); font-size: 12px;">
            <i class="bi bi-building-check me-1"></i> Fasilitas & Laboratorium
          </span>
          <h3 class="fw-bold text-dark mb-0" style="font-size: 24px; line-height: 1.35;">
            {{ $layanan->fasilitas_judul ?: 'Tumbuh Bersama, Terhubung Lebih Erat, dan Berkembang Dalam Kebersamaan.' }}
          </h3>
        </div>
        <div class="col-lg-6">
          <p class="text-muted small mb-0" style="line-height: 1.75;">
            {{ $layanan->fasilitas_deskripsi ?: 'Berbagai fasilitas praktikum, laboratorium modern, dan ruang belajar disiapkan untuk menunjang kompetensi mahasiswa secara optimal.' }}
          </p>
        </div>
      </div>

      <div class="prodi-panel-card overflow-hidden">
        <div class="row g-0">
          <div class="col-md-4 col-lg-3" style="background: var(--uis-purple, #9f1521);">
            <div class="d-flex flex-column h-100">
              @foreach($fasilitasItems as $fi => $fas)
                <button type="button" class="fasilitas-tab-btn {{ $fi === 0 ? 'active' : '' }}" data-fas-target="fas-panel-{{ $fi }}">
                  <i class="bi bi-chevron-right me-1 small"></i> {{ $fas['nama'] }}
                </button>
              @endforeach
            </div>
          </div>
          <div class="col-md-8 col-lg-9 p-4 bg-white">
            @foreach($fasilitasItems as $fi => $fas)
              @php
                $fasFotos = !empty($fas['fotos']) && is_array($fas['fotos'])
                    ? array_values(array_filter($fas['fotos']))
                    : (!empty($fas['foto']) ? [$fas['foto']] : []);
                $fasUrls = array_map(fn($p) => asset('storage/' . $p), $fasFotos);
              @endphp
              <div id="fas-panel-{{ $fi }}" class="fas-panel {{ $fi === 0 ? '' : 'd-none' }} prodi-fade-in">
                @if(count($fasFotos) > 0)
                  <div class="fas-slider-wrap mb-3" data-fas-gallery='@json($fasUrls)' data-fas-title="{{ $fas['nama'] }}">
                    @if(count($fasFotos) > 1)
                      <button type="button" class="fas-slider-btn prev" data-slider-dir="-1" aria-label="Sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                      </button>
                      <button type="button" class="fas-slider-btn next" data-slider-dir="1" aria-label="Berikutnya">
                        <i class="bi bi-chevron-right"></i>
                      </button>
                    @endif
                    <div class="fas-slider-track">
                      @foreach($fasFotos as $fIdx => $fPath)
                        <div class="fas-slide-card {{ count($fasFotos) === 1 ? 'single-slide' : '' }}" data-zoom-index="{{ $fIdx }}" title="Klik untuk memperbesar">
                          <img src="{{ asset('storage/' . $fPath) }}" alt="{{ $fas['nama'] }} {{ $fIdx + 1 }}" loading="lazy">
                          <span class="fas-zoom-badge"><i class="bi bi-zoom-in"></i></span>
                        </div>
                      @endforeach
                    </div>
                  </div>
                  <div class="pt-1 d-flex flex-wrap align-items-start justify-content-between gap-2">
                    <div>
                      <span class="badge rounded-pill mb-2" style="background: rgba(255, 156, 0, 0.16); color: #b45309;">Fasilitas Prodi</span>
                      <h5 class="fw-bold text-dark mb-1">{{ $fas['nama'] }}</h5>
                      <p class="text-muted small mb-0" style="line-height: 1.75;">
                        {{ $fas['deskripsi'] ?: 'Fasilitas penunjang pembelajaran dan praktikum mahasiswa ' . $layanan->judul . '.' }}
                      </p>
                    </div>
                    <small class="text-muted"><i class="bi bi-images me-1"></i>{{ count($fasFotos) }} Foto &bull; Klik gambar untuk zoom</small>
                  </div>
                @else
                  <div class="row g-3 align-items-center">
                    <div class="col-lg-7">
                      <div class="w-100 rounded-3 d-flex flex-column align-items-center justify-content-center text-white" style="height: 260px; background: linear-gradient(135deg, var(--uis-purple, #9f1521), var(--uis-purple-dark, #652c80));">
                        <i class="bi bi-building-gear" style="font-size: 52px; color: var(--uis-yellow, #ff9c00);"></i>
                        <div class="fw-bold mt-2">{{ $fas['nama'] }}</div>
                      </div>
                    </div>
                    <div class="col-lg-5">
                      <span class="badge rounded-pill mb-2" style="background: rgba(255, 156, 0, 0.16); color: #b45309;">Fasilitas Prodi</span>
                      <h5 class="fw-bold text-dark mb-2">{{ $fas['nama'] }}</h5>
                      <p class="text-muted small mb-0" style="line-height: 1.8;">
                        {{ $fas['deskripsi'] ?: 'Fasilitas penunjang pembelajaran dan praktikum mahasiswa ' . $layanan->judul . '.' }}
                      </p>
                    </div>
                  </div>
                @endif
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
    @endif

    <!-- 6. KURIKULUM & MATA KULIAH PROGRAM STUDI (SINKRON OTOMATIS) -->
    <div id="kurikulum-prodi" class="mb-4" data-aos="fade-up">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
          <span class="badge rounded-pill px-3 py-1 mb-1" style="background: rgba(159, 21, 33, 0.12); color: var(--uis-purple, #9f1521); font-size: 12px;">
            <i class="bi bi-journal-bookmark-fill me-1"></i> Struktur Kurikulum
          </span>
          <h3 class="fw-bold text-dark mb-0" style="font-size: 22px;">Daftar Mata Kuliah {{ $layanan->judul }}</h3>
        </div>
        <div class="text-muted small fw-semibold">
          Total Beban Studi: <span class="text-dark">{{ $totalSks }} SKS</span> &bull; Total Mata Kuliah: <span class="text-dark">{{ $totalMatakuliah }} MK</span>
        </div>
      </div>

      <!-- Filter Kategori Mata Kuliah Tanpa Refresh -->
      <div class="kurikulum-filter-bar">
        <button type="button" class="kurikulum-filter-btn active" data-mk-filter="all">
          <i class="bi bi-grid-fill me-1"></i> Semua Mata Kuliah
        </button>
        <button type="button" class="kurikulum-filter-btn" data-mk-filter="wajib">
          <i class="bi bi-check-circle-fill me-1"></i> Mata Kuliah Wajib
        </button>
        <button type="button" class="kurikulum-filter-btn" data-mk-filter="pilihan">
          <i class="bi bi-bookmark-star-fill me-1"></i> Mata Kuliah Pilihan
        </button>
      </div>

      <div class="kurikulum-table-card">
        <div class="table-responsive">
          <table class="table table-kurikulum mb-0">
            <thead>
              <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 15%;">Kode MK</th>
                <th>Nama Matakuliah</th>
                <th style="width: 11%;">Semester</th>
                <th style="width: 11%;">Jumlah SKS</th>
                <th style="width: 14%;">RPS</th>
              </tr>
            </thead>
            <tbody>
              @if($coursesBySemester->count() > 0)
                @foreach($coursesBySemester as $sem => $courseList)
                  <tr class="semester-heading-row" data-sem-group="{{ $sem }}">
                    <td colspan="6">
                      <div class="d-flex align-items-center justify-content-between">
                        <span><i class="bi bi-calendar3 me-2 text-primary"></i>SEMESTER {{ $romawi[$sem] ?? $sem }}</span>
                        <span class="badge bg-secondary font-monospace fw-normal" style="font-size: 11px;">
                          Subtotal: {{ $courseList->sum('sks') }} SKS
                        </span>
                      </div>
                    </td>
                  </tr>

                  @foreach($courseList as $idx => $course)
                    @php
                      $katNorm = strtolower(trim($course->kategori ?? 'wajib'));
                      $katType = str_contains($katNorm, 'pilih') ? 'pilihan' : 'wajib';
                    @endphp
                    <tr class="mk-item-row" data-mk-type="{{ $katType }}" data-sem-parent="{{ $sem }}">
                      <td class="text-center fw-semibold text-muted">{{ $idx + 1 }}</td>
                      <td class="text-center font-monospace fw-bold text-dark">{{ $course->kode_mk }}</td>
                      <td>
                        <span class="fw-bold text-dark">{{ $course->nama_mk }}</span>
                        @if($course->kategori && $course->kategori !== 'Wajib')
                          <span class="badge bg-light text-secondary border ms-1" style="font-size: 10px;">{{ $course->kategori }}</span>
                        @endif
                        @if(!empty($course->deskripsi))
                          <small class="text-muted d-block mt-1" style="font-size: 11.5px;">{{ strip_tags(html_entity_decode($course->deskripsi)) }}</small>
                        @endif
                      </td>
                      <td class="text-center fw-bold">{{ $course->semester_romawi }}</td>
                      <td class="text-center">
                        <span class="badge bg-warning text-dark px-2 py-1 fw-bold" style="font-size: 12px;">{{ $course->sks }}</span>
                      </td>
                      <td class="text-center">
                        @if(!empty($course->rps_url))
                          <a href="{{ $course->rps_url }}" target="_blank" class="btn-rps-download">
                            <i class="bi bi-download"></i> Download
                          </a>
                        @else
                          <button class="btn btn-sm btn-light border text-muted rounded-pill px-3 py-1" style="font-size: 11px;" disabled>
                            <i class="bi bi-file-earmark-text me-1"></i> RPS
                          </button>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                @endforeach
              @else
                <tr>
                  <td colspan="6" class="text-center py-5">
                    <i class="bi bi-journal-x fs-1 text-muted d-block mb-2"></i>
                    <h6 class="fw-bold text-dark">Data Kurikulum Belum Tersedia</h6>
                    <p class="text-muted small mb-0">Daftar mata kuliah untuk {{ $layanan->judul }} akan segera diperbarui.</p>
                  </td>
                </tr>
              @endif
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  if (window.__prodiDetailDelegated) return;
  window.__prodiDetailDelegated = true;

  var lbImages = [];
  var lbTitle = '';
  var lbIndex = 0;

  function ensureLightboxModal() {
    var existing = document.getElementById('fasLightboxModal');
    if (existing) {
      if (existing.parentNode !== document.body) {
        document.body.appendChild(existing);
      }
      return existing;
    }
    var modal = document.createElement('div');
    modal.id = 'fasLightboxModal';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-label', 'Zoom Foto Fasilitas');
    modal.innerHTML =
      '<button type="button" class="fas-lb-ctrl fas-lb-close" id="fasLbClose" aria-label="Tutup"><i class="bi bi-x-lg"></i><span>Tutup</span></button>' +
      '<button type="button" class="fas-lb-ctrl fas-lb-prev" id="fasLbPrev" aria-label="Foto sebelumnya"><i class="bi bi-chevron-left"></i></button>' +
      '<img id="fasLightboxImg" src="" alt="Preview Zoom">' +
      '<button type="button" class="fas-lb-ctrl fas-lb-next" id="fasLbNext" aria-label="Foto berikutnya"><i class="bi bi-chevron-right"></i></button>' +
      '<div class="fas-lb-caption" id="fasLbCaption"></div>';
    document.body.appendChild(modal);
    return modal;
  }

  function renderLightbox() {
    if (!lbImages.length) return;
    var modal = ensureLightboxModal();
    var img = modal.querySelector('#fasLightboxImg');
    var cap = modal.querySelector('#fasLbCaption');
    var prev = modal.querySelector('#fasLbPrev');
    var next = modal.querySelector('#fasLbNext');

    img.src = lbImages[lbIndex];
    if (cap) cap.textContent = lbTitle + '  •  ' + (lbIndex + 1) + ' / ' + lbImages.length;
    var multi = lbImages.length > 1;
    if (prev) prev.style.display = multi ? 'flex' : 'none';
    if (next) next.style.display = multi ? 'flex' : 'none';
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    document.querySelectorAll('#fasLightboxModal').forEach(function (m) {
      m.classList.remove('open');
    });
    document.body.style.overflow = '';
  }

  document.addEventListener('keydown', function (e) {
    var modal = document.getElementById('fasLightboxModal');
    if (!modal || !modal.classList.contains('open')) return;
    if (e.key === 'Escape') closeLightbox();
    else if (e.key === 'ArrowRight' && lbImages.length > 1) { lbIndex = (lbIndex + 1) % lbImages.length; renderLightbox(); }
    else if (e.key === 'ArrowLeft' && lbImages.length > 1) { lbIndex = (lbIndex - 1 + lbImages.length) % lbImages.length; renderLightbox(); }
  });

  document.addEventListener('click', function (e) {
    // Lightbox controls & backdrop close
    if (e.target.closest('#fasLbClose') || e.target.id === 'fasLightboxModal') {
      closeLightbox();
      return;
    }
    if (e.target.closest('#fasLbPrev') && lbImages.length > 1) {
      lbIndex = (lbIndex - 1 + lbImages.length) % lbImages.length;
      renderLightbox();
      return;
    }
    if (e.target.closest('#fasLbNext') && lbImages.length > 1) {
      lbIndex = (lbIndex + 1) % lbImages.length;
      renderLightbox();
      return;
    }

    // Slider Prev/Next buttons
    var sliderBtn = e.target.closest('.fas-slider-btn[data-slider-dir]');
    if (sliderBtn) {
      e.preventDefault();
      var wrap = sliderBtn.closest('.fas-slider-wrap');
      var track = wrap ? wrap.querySelector('.fas-slider-track') : null;
      if (track) {
        var dir = parseInt(sliderBtn.getAttribute('data-slider-dir'), 10) || 1;
        var step = Math.max(260, track.clientWidth * 0.52);
        track.scrollBy({ left: dir * step, behavior: 'smooth' });
      }
      return;
    }

    // Click slide card to Zoom in Lightbox
    var zoomCard = e.target.closest('.fas-slide-card[data-zoom-index]');
    if (zoomCard) {
      var gWrap = zoomCard.closest('.fas-slider-wrap');
      if (gWrap) {
        try {
          lbImages = JSON.parse(gWrap.getAttribute('data-fas-gallery') || '[]');
          lbTitle = gWrap.getAttribute('data-fas-title') || 'Fasilitas';
          lbIndex = parseInt(zoomCard.getAttribute('data-zoom-index'), 10) || 0;
          renderLightbox();
        } catch (err) {}
      }
      return;
    }

    // 1. Interactive Visi / Misi / Tujuan Tabs
    var vmtBtn = e.target.closest('.vmt-tab-btn[data-vmt-target]');
    if (vmtBtn) {
      e.preventDefault();
      var vmtTarget = vmtBtn.getAttribute('data-vmt-target');
      document.querySelectorAll('.vmt-tab-btn').forEach(function (b) { b.classList.remove('active'); });
      vmtBtn.classList.add('active');
      document.querySelectorAll('.vmt-panel').forEach(function (p) {
        p.classList.toggle('d-none', p.id !== vmtTarget);
      });
      return;
    }

    // 2. Interactive E-Pedoman & Panduan Accordion
    var epBtn = e.target.closest('.prodi-epedoman-btn[data-ep-target]');
    if (epBtn) {
      e.preventDefault();
      var epId = epBtn.getAttribute('data-ep-target');
      var epBody = document.getElementById(epId);
      if (!epBody) return;
      var wasOpen = !epBody.classList.contains('d-none');

      document.querySelectorAll('.prodi-epedoman-body').forEach(function (b) { b.classList.add('d-none'); });
      document.querySelectorAll('.prodi-epedoman-btn').forEach(function (btnEl) {
        btnEl.classList.remove('active');
        var ic = btnEl.querySelector('.ep-plus-icon');
        if (ic) { ic.classList.remove('bi-dash-lg'); ic.classList.add('bi-plus-lg'); }
      });

      if (!wasOpen) {
        epBody.classList.remove('d-none');
        epBtn.classList.add('active');
        var icon = epBtn.querySelector('.ep-plus-icon');
        if (icon) { icon.classList.remove('bi-plus-lg'); icon.classList.add('bi-dash-lg'); }
      }
      return;
    }

    // 3. Interactive Fasilitas Vertical Tabs
    var fasBtn = e.target.closest('.fasilitas-tab-btn[data-fas-target]');
    if (fasBtn) {
      e.preventDefault();
      var fasTarget = fasBtn.getAttribute('data-fas-target');
      document.querySelectorAll('.fasilitas-tab-btn').forEach(function (b) { b.classList.remove('active'); });
      fasBtn.classList.add('active');
      document.querySelectorAll('.fas-panel').forEach(function (p) {
        p.classList.toggle('d-none', p.id !== fasTarget);
      });
      return;
    }

    // 3. Interactive Kurikulum Filter (Semua / Wajib / Pilihan)
    var mkBtn = e.target.closest('.kurikulum-filter-btn[data-mk-filter]');
    if (mkBtn) {
      e.preventDefault();
      var filter = mkBtn.getAttribute('data-mk-filter');
      document.querySelectorAll('.kurikulum-filter-btn').forEach(function (b) { b.classList.remove('active'); });
      mkBtn.classList.add('active');

      var rows = document.querySelectorAll('.mk-item-row');
      var visibleSems = {};
      rows.forEach(function (row) {
        var type = row.getAttribute('data-mk-type');
        var show = (filter === 'all' || type === filter);
        row.classList.toggle('d-none', !show);
        if (show) {
          visibleSems[row.getAttribute('data-sem-parent')] = true;
        }
      });

      document.querySelectorAll('.semester-heading-row[data-sem-group]').forEach(function (head) {
        var sem = head.getAttribute('data-sem-group');
        head.classList.toggle('d-none', !visibleSems[sem]);
      });
    }
  });
})();
</script>
@endpush
