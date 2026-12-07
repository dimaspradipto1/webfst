@extends('layouts.frontend.template')

@section('title', $pimpinan->nama.' — Profil Pimpinan FST UIS')
@section('meta_description', \Illuminate\Support\Str::limit($pimpinan->nama.' — '.str_replace("\n", ' ', $pimpinan->jabatan).'. '.strip_tags((string) $pimpinan->profil), 155))
@section('og_image', $pimpinan->foto_url ?? asset('assets/img/logouis.png'))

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

    @if($lainnya->count())
      <div class="pmp-others">
        <h3>Pimpinan Lainnya</h3>
        <div class="row g-3">
          @foreach($lainnya as $p)
            <div class="col-6 col-md-4 col-lg-2">
              <a href="{{ route('homepage.pimpinan.detail', $p->slug) }}" class="pmp-mini">
                @include('layouts.frontend.partials.pimpinan-photo', ['p' => $p])
                <div class="pmp-mini-name">{{ $p->nama }}</div>
                <div class="pmp-mini-jab">{{ \Illuminate\Support\Str::limit(str_replace("\n", ' ', $p->jabatan), 60) }}</div>
              </a>
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</section>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/pimpinan.css') }}?v={{ @filemtime(public_path('frontend/css/pimpinan.css')) }}">
@endpush
