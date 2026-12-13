@extends('layouts.frontend.template')

{{-- Daftar seluruh laboratorium FST. Variabel: $labs, $kal, $sem, $now --}}
@section('title', 'Laboratorium — Fakultas Sains dan Teknologi')
@section('meta_description', 'Daftar laboratorium Fakultas Sains dan Teknologi Universitas Ibnu Sina: fasilitas, jadwal praktikum, spesifikasi, dan peminjaman ruang laboratorium.')

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/tech-lab.css') }}?v={{ filemtime(public_path('frontend/css/tech-lab.css')) }}">
<link rel="stylesheet" href="{{ asset('frontend/css/lab.css') }}?v={{ filemtime(public_path('frontend/css/lab.css')) }}">
@endpush

@php
    $totUnit = (int) $labs->sum('unit');
    $bisaPinjam = $labs->where('bisa_dipinjam', true)->count();
    $dipakai = $labs->filter(fn ($l) => $l->dipakai)->count();
@endphp

@section('content')
<section class="tech-lab lx-hero">
  <div class="tech-lab-floor" aria-hidden="true"></div>
  <div class="container">
    <nav class="lx-crumb" aria-label="breadcrumb">
      <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill"></i> Beranda</a><span>/</span>
      <span>Portal</span><span>/</span>
      <span class="active">Laboratorium</span>
    </nav>
    <div class="row align-items-end g-4">
      <div class="col-lg-7" data-aos="fade-right">
        <span class="tech-lab-badge"><i class="bi bi-cpu-fill"></i> {{ str_pad($labs->count(), 2, '0', STR_PAD_LEFT) }} LABORATORIUM</span>
        <h1 class="lx-title">Laboratorium <span>FST</span></h1>
        <p class="lx-lead">Fasilitas praktikum, riset, dan pengembangan keterampilan mahasiswa Fakultas Sains dan Teknologi. Lihat jadwal pemakaian, spesifikasi peralatan, dan ajukan peminjaman ruang secara daring.</p>
      </div>
      <div class="col-lg-5" data-aos="fade-left">
        <div class="lx-stats">
          <div><b>{{ $labs->count() }}</b><span>Laboratorium</span></div>
          <div><b>{{ $totUnit ?: '—' }}</b><span>Unit peralatan</span></div>
          <div><b>{{ $bisaPinjam }}</b><span>Bisa dipinjam</span></div>
          <div><b>{{ $dipakai }}</b><span>Sedang dipakai</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="lx-body">
  <div class="container">
    <div class="lx-bar" data-aos="fade-up">
      <span><i class="bi bi-clock"></i> Status pukul {{ $now->format('H:i') }} WIB, {{ $now->translatedFormat('l, j F Y') }}{{ $kal ? ' · Semester ' . \App\Models\KalenderAkademik::namaSemester($sem) . ' ' . $kal->label : '' }}</span>
      <a href="{{ route('homepage.lab.cek') }}"><i class="bi bi-search"></i> Lacak pengajuan peminjaman</a>
    </div>

    @if ($labs->isEmpty())
      <div class="lt-card text-center text-muted py-5"><i class="bi bi-pc-display fs-1 d-block mb-2"></i>Data laboratorium belum tersedia.</div>
    @else
      <div class="row g-4">
        @foreach ($labs as $i => $l)
          @php
            $cover = $l->images->first();
            $desk = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $l->deskripsi), ENT_QUOTES | ENT_HTML5, 'UTF-8'))), 150);
          @endphp
          <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
            <article class="lx-card">
              <a href="{{ $l->detail_url }}" class="lx-cover" aria-label="{{ $l->nama }}">
                @if ($cover)
                  <img src="{{ $cover->url }}" alt="{{ $l->nama }}" loading="lazy">
                @else
                  <span class="lx-cover-ic"><i class="bi {{ $l->icon ?: 'bi-cpu' }}"></i></span>
                @endif
                <span class="lx-code">LAB.{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="lx-live {{ $l->dipakai ? 'busy' : '' }}" title="{{ $l->dipakai ?: 'Tidak ada jadwal saat ini' }}">{{ $l->dipakai ? 'Sedang dipakai' : 'Tersedia' }}</span>
              </a>
              <div class="lx-in">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="lx-ic"><i class="bi {{ $l->icon ?: 'bi-cpu' }}"></i></span>
                  <h2><a href="{{ $l->detail_url }}">{{ $l->nama }}</a></h2>
                </div>
                <p>{{ $desk ?: 'Fasilitas penunjang praktikum dan riset mahasiswa Fakultas Sains dan Teknologi.' }}</p>
                <ul class="lx-meta">
                  @if ($l->lokasi)<li><i class="bi bi-geo-alt"></i>{{ $l->lokasi }}</li>@endif
                  @if ($l->kapasitas)<li><i class="bi bi-people"></i>{{ $l->kapasitas }} orang</li>@endif
                  @if ($l->sesi)<li><i class="bi bi-calendar-week"></i>{{ $l->sesi }} sesi praktikum/minggu</li>@endif
                  @if ($l->unit)<li><i class="bi bi-box-seam"></i>{{ (int) $l->unit }} unit alat</li>@endif
                  @if ($l->images->count())<li><i class="bi bi-images"></i>{{ $l->images->count() }} foto</li>@endif
                </ul>
                @if ($l->dipakai)<div class="lx-now"><i class="bi bi-broadcast"></i> {{ $l->dipakai }}</div>@endif
                <div class="lx-act">
                  <a href="{{ $l->detail_url }}" class="lx-btn">Lihat Detail <i class="bi bi-arrow-right"></i></a>
                  @if ($l->bisa_dipinjam)
                    <a href="{{ $l->detail_url }}#pinjam" class="lx-btn ghost"><i class="bi bi-calendar-plus"></i> Pinjam</a>
                  @endif
                </div>
              </div>
            </article>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection
