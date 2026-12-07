@extends('layouts.frontend.template')

@section('title', $pimpinan->nama.' — Profil Pimpinan FST UIS')
@section('meta_description', 'Profil '.$pimpinan->nama.', '.trim(preg_replace('/\s+/', ' ', $pimpinan->jabatan)).' — Fakultas Sains dan Teknologi Universitas Ibnu Sina Batam: riwayat pendidikan, pengalaman kerja, dan organisasi.')
@section('og_image', $pimpinan->foto_url ?? asset('assets/img/logouis.png'))

@push('schema')
<script type="application/ld+json">{!! json_encode([
  '@'.'context' => // ditulis terpisah agar tidak dibaca Blade sebagai direktif 'context'
  'https://schema.org',
  '@type' => 'ProfilePage',
  'url' => url()->current(),
  'mainEntity' => array_filter([
    '@type' => 'Person',
    'name' => $pimpinan->nama,
    'jobTitle' => trim(preg_replace('/\s+/', ' ', $pimpinan->jabatan)),
    'image' => $pimpinan->foto_url,
    'worksFor' => ['@id' => route('homepage').'#organization'],
    'description' => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $pimpinan->profil))), 200) ?: null,
  ]),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

<div class="rektor-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="rektor-hero-title">Profil <em>Pimpinan</em></h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.pimpinan') }}">Profil Pimpinan</a>
        <span>/</span>
        <span class="active">{{ \Illuminate\Support\Str::limit($pimpinan->nama, 40) }}</span>
      </div>
    </div>
  </div>
</div>

<section class="pmp-detail">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4" data-aos="fade-right">
        <div class="pmp-side">
          @include('layouts.frontend.partials.pimpinan-photo', ['p' => $pimpinan])
          <h2 class="pmp-side-name">{{ $pimpinan->nama }}</h2>
          <p class="pmp-side-jabatan">{!! nl2br(e($pimpinan->jabatan)) !!}</p>
        </div>
      </div>

      <div class="col-lg-8" data-aos="fade-up">
        <div class="pmp-head-label">{{ \App\Models\Pimpinan::KELOMPOK[$pimpinan->kelompok] ?? 'Pimpinan' }}</div>
        <h2 class="pmp-head-name">{{ $pimpinan->nama }}</h2>
        <div class="pmp-head-badge">
          <i class="bi bi-award-fill"></i>
          <span>{!! nl2br(e($pimpinan->jabatan)) !!}@if($pimpinan->unit)<br><span class="fw-normal">{{ $pimpinan->unit }}</span>@endif</span>
        </div>

        @if($pimpinan->hasProfil())
          <div class="pmp-profil">{!! $pimpinan->profil !!}</div>
        @else
          <div class="pmp-empty"><i class="bi bi-file-earmark-person"></i>Profil lengkap belum tersedia.</div>
        @endif

        <div class="mt-4">
          <a href="{{ route('homepage.pimpinan') }}" class="pmp-btn"><i class="bi bi-arrow-left-short"></i> Semua Pimpinan</a>
        </div>
      </div>
    </div>

  </div>
</section>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/pimpinan.css') }}?v={{ @filemtime(public_path('frontend/css/pimpinan.css')) }}">
@endpush
