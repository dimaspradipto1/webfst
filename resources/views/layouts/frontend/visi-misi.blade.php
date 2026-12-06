@extends('layouts.frontend.template')

@section('title', 'Visi, Misi, Tujuan & Sasaran — Fakultas Sains dan Teknologi')
@section('meta_description', 'Visi, Misi, Tujuan, dan Sasaran Fakultas Sains dan Teknologi Universitas Ibnu Sina Batam.')
@section('meta_keywords', 'visi misi fst, tujuan dan sasaran fakultas sains dan teknologi, fakultas sains dan teknologi ibnu sina batam')

@section('content')

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="visimisi-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="visimisi-hero-title">
        Visi, Misi, Tujuan &amp; <em>Sasaran</em>
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.tentang') }}">Profil</a>
        <span>/</span>
        <span class="active">Visi, Misi, Tujuan &amp; Sasaran</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     VISI • MISI • TUJUAN • SASARAN
═══════════════════════════════════════════════ -->
@include('layouts.frontend.partials.visi-misi-stage', ['sections' => $sections])

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/visi-misi.css') }}?v={{ @filemtime(public_path('frontend/css/visi-misi.css')) }}">
@endpush
