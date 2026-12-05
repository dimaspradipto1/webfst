@extends('layouts.frontend.template')

@section('title', $prestasi->judul_prestasi . ' | Prestasi Mahasiswa FST')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($prestasi->deskripsi ?: $prestasi->judul_prestasi . ' — ' . $prestasi->nama_mahasiswa)), 155))

@section('content')
<section class="detail-hero">
  <div class="container">
    <div class="breadcrumb-custom mb-3" data-aos="fade-up">
      <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
      <span>/</span>
      <a href="{{ route('homepage.prestasi') }}">Prestasi Mahasiswa</a>
      <span>/</span>
      <span class="active">{{ \Illuminate\Support\Str::limit($prestasi->judul_prestasi, 40) }}</span>
    </div>
    <div class="d-flex flex-wrap gap-2 mb-2" data-aos="fade-up">
      <span class="badge" style="background:#FED802; color:#1a0528; font-size:12px; font-weight:700; padding:6px 14px;">{{ $prestasi->tingkat }}</span>
      @if($prestasi->peringkat)
        <span class="badge" style="background:rgba(255,255,255,.14); color:#fff; font-size:12px; font-weight:700; padding:6px 14px;"><i class="bi bi-award-fill me-1"></i>{{ $prestasi->peringkat }}</span>
      @endif
    </div>
    <h1 class="fw-bold text-white mb-2" style="font-size: clamp(24px, 3vw, 36px); line-height: 1.25;" data-aos="fade-up">{{ $prestasi->judul_prestasi }}</h1>
    <div class="text-white-50 fs-6" data-aos="fade-up"><i class="bi bi-person-fill me-1"></i>{{ $prestasi->nama_mahasiswa }}@if($prestasi->prodi) · {{ $prestasi->prodi }}@endif</div>
  </div>
</section>

<section class="py-5" style="background-color: #fbf9fc;">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8" data-aos="fade-up">
        <div class="detail-card">
          @if($prestasi->foto)
            <div class="mb-4 rounded-4 overflow-hidden shadow-sm">
              <img src="{{ asset('storage/' . $prestasi->foto) }}" alt="{{ $prestasi->judul_prestasi }}" class="w-100" style="max-height: 460px; object-fit: cover;">
            </div>
          @endif

          <div class="row g-3 mb-4">
            <div class="col-sm-6">
              <div class="info-badge-box">
                <div class="info-badge-icon"><i class="bi bi-person-fill"></i></div>
                <div>
                  <small class="text-muted d-block">Mahasiswa / Tim</small>
                  <strong class="text-dark">{{ $prestasi->nama_mahasiswa }}</strong>
                  @if($prestasi->nim)<small class="d-block text-muted">NIM {{ $prestasi->nim }}</small>@endif
                </div>
              </div>
            </div>
            @if($prestasi->prodi)
              <div class="col-sm-6">
                <div class="info-badge-box">
                  <div class="info-badge-icon" style="background:#16161f; color:#FED802;"><i class="bi bi-mortarboard-fill"></i></div>
                  <div><small class="text-muted d-block">Program Studi</small><strong class="text-dark">{{ $prestasi->prodi }}</strong></div>
                </div>
              </div>
            @endif
            @if($prestasi->penyelenggara)
              <div class="col-sm-6">
                <div class="info-badge-box">
                  <div class="info-badge-icon" style="background:#FED802; color:#1a0528;"><i class="bi bi-building"></i></div>
                  <div><small class="text-muted d-block">Penyelenggara</small><strong class="text-dark">{{ $prestasi->penyelenggara }}</strong></div>
                </div>
              </div>
            @endif
            @if($prestasi->tahun)
              <div class="col-sm-6">
                <div class="info-badge-box">
                  <div class="info-badge-icon"><i class="bi bi-calendar-check"></i></div>
                  <div><small class="text-muted d-block">Tahun</small><strong class="text-dark">{{ $prestasi->tahun }}</strong></div>
                </div>
              </div>
            @endif
          </div>

          <h3 class="section-subtitle"><i class="bi bi-card-text text-primary"></i> Tentang Prestasi</h3>
          <div class="rich-content mb-4">
            {!! $prestasi->deskripsi ?: '<p>Belum ada deskripsi untuk prestasi ini.</p>' !!}
          </div>

          <div class="pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="{{ route('homepage.prestasi') }}" class="btn btn-outline-secondary btn-sm px-3">
              <i class="bi bi-arrow-left me-1"></i> Kembali ke Prestasi Mahasiswa
            </a>
            @if($prestasi->sosmed)
              <a href="{{ $prestasi->sosmed['url'] }}" target="_blank" rel="noopener" class="btn btn-sm px-4 fw-semibold text-white" style="background: var(--uis-purple);">
                <i class="bi {{ $prestasi->sosmed['icon'] }} me-1"></i> {{ $prestasi->sosmed['label'] }}
              </a>
            @endif
          </div>
        </div>
      </div>

      <div class="col-lg-4" data-aos="fade-left">
        @if($others->count())
          <div class="bg-white p-4 rounded-4 shadow-sm border">
            <h4 class="h6 fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-trophy-fill me-2 text-warning"></i>Prestasi Lainnya</h4>
            @foreach($others as $o)
              <a href="{{ route('homepage.prestasi.detail', $o->slug) }}" class="sidebar-ormawa-item">
                <div style="width:46px;height:46px;border-radius:10px;overflow:hidden;flex-shrink:0;background:var(--uis-purple);display:flex;align-items:center;justify-content:center;">
                  @if($o->foto)
                    <img src="{{ asset('storage/' . $o->foto) }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                  @else
                    <i class="bi bi-trophy-fill" style="color:#FED802;"></i>
                  @endif
                </div>
                <div class="overflow-hidden">
                  <div class="fw-bold text-dark text-truncate" style="font-size: 13.5px;">{{ $o->judul_prestasi }}</div>
                  <small class="text-muted d-block text-truncate">{{ $o->peringkat ? $o->peringkat . ' · ' : '' }}{{ $o->tingkat }}</small>
                </div>
              </a>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
</section>
@endsection
