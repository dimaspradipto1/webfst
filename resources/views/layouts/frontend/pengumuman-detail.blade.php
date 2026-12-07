@extends('layouts.frontend.template')

@php
    $tgl = $pengumuman->tanggal->timezone('Asia/Jakarta');
    $desc = \Illuminate\Support\Str::limit($pengumuman->cuplikan ?: $pengumuman->judul, 158);
@endphp

@section('title', $pengumuman->judul . ' — Pengumuman FST UIS')
@section('meta_description', $desc)
@section('meta_keywords', 'pengumuman fst uis, ' . strtolower($pengumuman->kategori) . ', fakultas sains dan teknologi universitas ibnu sina')
@section('og_type', 'article')
@section('article_published', $tgl->toAtomString())
@section('article_modified', optional($pengumuman->updated_at)->toAtomString())
@section('article_section', 'Pengumuman ' . $pengumuman->kategori)

@if ($preview)
  @section('robots', 'noindex, nofollow')
@endif

@push('schema')
<script type="application/ld+json">{!! json_encode([
  '@'.'context' => 'https://schema.org',
  '@type' => 'NewsArticle',
  'headline' => \Illuminate\Support\Str::limit($pengumuman->judul, 110, ''),
  'description' => $desc,
  'datePublished' => $tgl->toAtomString(),
  'dateModified' => optional($pengumuman->updated_at)->toAtomString(),
  'articleSection' => 'Pengumuman',
  'mainEntityOfPage' => url()->current(),
  'image' => asset('assets/img/logouis.png'),
  'author' => ['@type' => 'Organization', 'name' => 'Fakultas Sains dan Teknologi Universitas Ibnu Sina', 'url' => route('homepage')],
  'publisher' => ['@type' => 'Organization', 'name' => 'Fakultas Sains dan Teknologi Universitas Ibnu Sina', 'logo' => ['@type' => 'ImageObject', 'url' => asset('assets/img/logouis.png')]],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
<div class="about-hero">
  <div class="container">
    <div class="about-hero-content" data-aos="fade-up">
      <h1 class="about-hero-title" style="font-size:clamp(26px,3.4vw,40px)"><em>Pengumuman</em></h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.pengumuman') }}">Pengumuman</a>
        <span>/</span>
        <span class="active">{{ \Illuminate\Support\Str::limit($pengumuman->judul, 48) }}</span>
      </div>
    </div>
  </div>
</div>

<section class="inf-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <article class="inf-article" data-aos="fade-up">
          @if ($preview)
            <div class="inf-note draft"><i class="bi bi-eye-fill"></i><div><strong>Mode pratinjau.</strong> Pengumuman ini {{ $pengumuman->status === 'draft' ? 'masih draft' : 'terjadwal tayang ' . $tgl->translatedFormat('d F Y, H.i') . ' WIB' }} dan belum terlihat oleh pengunjung.</div></div>
          @elseif ($pengumuman->kedaluwarsa)
            <div class="inf-note warn"><i class="bi bi-exclamation-triangle-fill"></i><div>Pengumuman ini telah berakhir pada {{ $pengumuman->berlaku_hingga->translatedFormat('d F Y') }} dan disimpan sebagai arsip.</div></div>
          @endif

          <div class="inf-badges">
            <span class="inf-badge"><i class="bi {{ $pengumuman->ikon }}"></i>{{ $pengumuman->kategori }}</span>
            @if ($pengumuman->is_penting && ! $pengumuman->kedaluwarsa)<span class="inf-badge pin"><i class="bi bi-pin-angle-fill"></i>Penting</span>@endif
          </div>
          <h1>{{ $pengumuman->judul }}</h1>
          <div class="inf-article-meta">
            <span><i class="bi bi-calendar3"></i>{{ $tgl->translatedFormat('l, d F Y') }}</span>
            <span><i class="bi bi-clock"></i>{{ $tgl->format('H.i') }} WIB</span>
            @if ($pengumuman->berlaku_hingga)<span><i class="bi bi-hourglass-split"></i>Berlaku s.d. {{ $pengumuman->berlaku_hingga->translatedFormat('d F Y') }}</span>@endif
            <span><i class="bi bi-eye"></i>{{ number_format($pengumuman->dilihat, 0, ',', '.') }} kali dilihat</span>
          </div>

          @if ($pengumuman->ringkasan && trim(strip_tags(html_entity_decode((string) $pengumuman->isi))) !== trim($pengumuman->ringkasan))
            <div class="inf-lead">{{ $pengumuman->ringkasan }}</div>
          @endif

          <div class="inf-content">{!! $pengumuman->isi !!}</div>

          @if ($pengumuman->lampiran_url)
            <div class="inf-attach">
              <div class="inf-attach-ic"><i class="bi bi-file-earmark-text"></i></div>
              <div class="inf-attach-body">
                <b>{{ $pengumuman->lampiran_label ?: 'Dokumen Lampiran' }}</b>
                <span>Dokumen resmi terlampir (Google Drive)</span>
              </div>
              <a href="{{ $pengumuman->lampiran_url }}" target="_blank" rel="noopener" class="inf-btn inf-btn-main"><i class="bi bi-box-arrow-up-right"></i> Buka</a>
            </div>
          @endif

          @include('layouts.frontend.partials.inf-share', ['title' => $pengumuman->judul])
        </article>
      </div>

      <div class="col-lg-4">
        <aside class="inf-side">
          <div class="inf-box">
            <h3 class="inf-box-title"><i class="bi bi-megaphone"></i> Pengumuman Lainnya</h3>
            @forelse ($lainnya as $o)
              @php $ot = $o->tanggal->timezone('Asia/Jakarta'); @endphp
              <a href="{{ route('homepage.pengumuman.detail', $o->slug) }}" class="inf-mini">
                <div class="inf-mini-date"><b>{{ $ot->format('d') }}</b><span>{{ $ot->translatedFormat('M') }}</span></div>
                <div>
                  <div class="inf-mini-title">{{ $o->judul }}</div>
                  <div class="inf-mini-meta">{{ $o->kategori }}</div>
                </div>
              </a>
            @empty
              <p class="text-muted small mb-0">Belum ada pengumuman lain.</p>
            @endforelse
            <a href="{{ route('homepage.pengumuman') }}" class="inf-btn inf-btn-ghost inf-btn-block mt-3"><i class="bi bi-arrow-left"></i> Semua Pengumuman</a>
          </div>
        </aside>
      </div>
    </div>
  </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/informasi.css') }}?v={{ @filemtime(public_path('frontend/css/informasi.css')) }}">
@endpush
