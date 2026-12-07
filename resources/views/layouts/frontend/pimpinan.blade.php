@extends('layouts.frontend.template')

@section('title', 'Profil Pimpinan — Fakultas Sains dan Teknologi (FST) UIS')
@section('meta_description', 'Profil pimpinan Yayasan, Universitas, Dekanat, dan Ketua Program Studi Fakultas Sains dan Teknologi Universitas Ibnu Sina.')
@section('meta_keywords', 'profil pimpinan fst, dekan fst uis, wakil dekan fst, kaprodi fakultas sains dan teknologi, universitas ibnu sina batam')

@section('content')

<div class="rektor-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="rektor-hero-title">Profil <em>Pimpinan</em></h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.tentang') }}">Profil</a>
        <span>/</span>
        <span class="active">Profil Pimpinan</span>
      </div>
    </div>
  </div>
</div>

<section class="pmp-section">
  <div class="container">
    @forelse($kelompok as $key => $label)
      @php $list = $grouped[$key] ?? collect(); @endphp
      @if($list->count())
        <div class="pmp-group">
          <div class="pmp-group-head" data-aos="fade-up">
            <span class="pmp-group-label">{{ $label }}</span>
          </div>
          <div class="row g-4 justify-content-center">
            @foreach($list as $i => $p)
              <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($i % 4) * 80 }}">
                <div class="pmp-card">
                  @include('layouts.frontend.partials.pimpinan-photo', ['p' => $p])
                  <div class="pmp-body">
                    <div class="pmp-text">
                      <h3 class="pmp-name">{{ $p->nama }}</h3>
                      <p class="pmp-jabatan">{!! nl2br(e($p->jabatan)) !!}</p>
                      @if($p->unit)<p class="pmp-unit">{{ $p->unit }}</p>@endif
                    </div>
                    <a href="{{ route('homepage.pimpinan.detail', $p->slug) }}" class="pmp-btn">
                      Lihat Profil <i class="bi bi-arrow-right-short"></i>
                    </a>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    @empty
    @endforelse

    @if($grouped->flatten()->isEmpty())
      <div class="pmp-empty"><i class="bi bi-people"></i>Data pimpinan belum tersedia.</div>
    @endif
  </div>
</section>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/pimpinan.css') }}?v={{ @filemtime(public_path('frontend/css/pimpinan.css')) }}">
@endpush
