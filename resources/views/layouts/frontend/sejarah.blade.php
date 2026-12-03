@extends('layouts.frontend.template')

@section('title', 'Sejarah & Milestone — Fakultas Sains dan Teknologi')
@section('meta_description', 'Sejarah perjalanan, pendirian, dan tonggak sejarah milestone Fakultas Sains dan Teknologi.')
@section('meta_keywords', 'sejarah uis, milestone fakultas sains dan teknologi ibnu sina, pendirian fakultas sains dan teknologi ibnu sina')

@section('content')

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="sejarah-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="sejarah-hero-title">
        Sejarah & <em>Milestone</em>
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.tentang') }}">Profil</a>
        <span>/</span>
        <span class="active">Sejarah FST</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     SEJARAH NARASI SECTION
═══════════════════════════════════════════════ -->
<section class="section-bg-white py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <div class="section-label">Jejak Langkah Fakultas Sains dan Teknologi</div>
        <h2 class="section-title">Perjalanan Berkelanjutan <em>Mencetak Profesional Muda</em></h2>
        <div class="divider-line"></div>
        <div class="section-desc" style="text-align: justify; line-height: 1.8; color: #4a5568;">
          <p>
            Fakultas Sains dan Teknologi berdiri dari tonggak sejarah panjang pengabdian Yayasan Pendidikan Ibnu Sina Batam (YAPISNA) sejak tahun 1993 dalam memajukan kualitas sumber daya manusia di kawasan strategis perbatasan Kepulauan Riau.
          </p>
          <p>
            Melalui penggabungan tiga institusi pendidikan tinggi terkemuka—Sekolah Tinggi Teknik (STT), Sekolah Tinggi Ilmu Ekonomi (STIE), dan Sekolah Tinggi Ilmu Kesehatan (STIKES)—lembaga ini resmi bertransformasi menjadi <strong>Fakultas Sains dan Teknologi</strong> berdasarkan Surat Keputusan Menristekdikti RI. Kini UIS menaungi Fakultas Teknik, Fakultas Ekonomi & Bisnis (FEB), Fakultas Sains dan Teknologi (FST), dan Program Pascasarjana.
          </p>
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-left">
        <div class="card border-0 rounded-4 shadow-sm h-100 position-relative overflow-hidden" 
             style="background: #ffffff; border: 1px solid rgba(4, 107, 38, 0.16) !important; border-top: 5px solid var(--uis-green, #046B26) !important; box-shadow: 0 10px 30px rgba(4, 107, 38, 0.06) !important;">
          <div class="card-body p-4 p-md-5">
            {{-- Header Card --}}
            <div class="d-flex align-items-center gap-3 mb-4">
              <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" 
                   style="width: 52px; height: 52px; background: #edf6f0; color: #046B26; font-size: 24px; border: 1px solid #cce5d4;">
                <i class="bi bi-mortarboard-fill"></i>
              </div>
              <div>
                <h5 class="fw-bold mb-1" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 18px; color: #0a2313; letter-spacing: -0.2px;">
                  Kampusnya Profesional Muda
                </h5>
                <div class="fw-semibold" style="font-size: 13px; color: #046B26;">
                  Pendidikan, Riset Terapan & Kemitraan Industri Global
                </div>
              </div>
            </div>

            {{-- Narasi Utama --}}
            <div class="p-3 rounded-3 mb-4" style="background: #f8faf9; border-left: 4px solid #046B26; border-top: 1px solid #eef5f0; border-right: 1px solid #eef5f0; border-bottom: 1px solid #eef5f0;">
              <p class="mb-0" style="font-size: 14.5px; line-height: 1.85; color: #2d3748; text-align: justify;">
                Setiap fase perkembangan Fakultas Sains dan Teknologi diarahkan untuk memperkuat mutu pembelajaran berbasis teknologi informasi, riset terapan bernilai guna bagi industri manufaktur dan maritim, serta membentuk lulusan berjiwa entrepreneur berbasis Imtaq.
              </p>
            </div>

            {{-- Pilar Fokus Institusi --}}
            <div class="d-flex flex-wrap gap-2 pt-2 border-top" style="border-color: #edf2f7 !important;">
              <span class="badge px-3 py-2 rounded-pill fw-semibold" style="background: #edf6f0; color: #046B26; border: 1px solid #d0e7d7; font-size: 11.5px;">
                <i class="bi bi-laptop me-1"></i> Teknologi Informasi
              </span>
              <span class="badge px-3 py-2 rounded-pill fw-semibold" style="background: #edf6f0; color: #046B26; border: 1px solid #d0e7d7; font-size: 11.5px;">
                <i class="bi bi-gear-fill me-1"></i> Industri & Maritim
              </span>
              <span class="badge px-3 py-2 rounded-pill fw-semibold" style="background: #fffbeb; color: #92400e; border: 1px solid #fef3c7; font-size: 11.5px;">
                <i class="bi bi-star-fill me-1 text-warning"></i> Entrepreneur & Imtaq
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     TIMELINE MILESTONES
═══════════════════════════════════════════════ -->
<section class="section-bg-sand py-5">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto">Linimasa Perkembangan</div>
      <h2 class="section-title">Milestone & <em>Tonggak Sejarah</em></h2>
      <div class="divider-line centered"></div>
      <p class="section-desc mx-auto">
        Catatan pencapaian dan peristiwa penting dalam perjalanan Fakultas Sains dan Teknologi UIS.
      </p>
    </div>

    @if(isset($milestones) && $milestones->count() > 0)
      <div class="timeline-container">
        @foreach($milestones as $index => $m)
          <div class="timeline-item" data-aos="{{ $index % 2 == 0 ? 'fade-right' : 'fade-left' }}">
            <div class="timeline-badge">
              {{ $m->tahun ?: ($index + 1) }}
            </div>
            <div class="timeline-content">
              <span class="timeline-year-tag"><i class="bi bi-calendar-event me-1"></i> {{ $m->tahun }}</span>
              <h4 class="fw-bold text-dark mb-2">{{ $m->judul }}</h4>
              <p class="text-muted small mb-0" style="line-height: 1.7; text-align: justify;">
                {{ strip_tags(html_entity_decode($m->deskripsi ?? '')) }}
              </p>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="p-5 text-center bg-white rounded-4 shadow-sm">
        <i class="bi bi-hourglass fs-1 text-muted mb-3 d-block"></i>
        <h5 class="fw-bold text-dark">Data Milestone Belum Tersedia</h5>
        <p class="text-muted small">Data linimasa sejarah dapat ditambahkan melalui panel admin di menu <strong>Sejarah & Milestone</strong>.</p>
      </div>
    @endif

  </div>
</section>

@endsection
