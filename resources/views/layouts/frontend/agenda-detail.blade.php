@extends('layouts.frontend.template')

@php
    [$stLabel, $stCls] = $agenda->status_label;
    $desc = \Illuminate\Support\Str::limit($agenda->cuplikan ?: $agenda->judul, 150) . ' — ' . $agenda->rentang_tanggal;
    $now = now(\App\Models\Agenda::TZ);
    $mapsUrl = $agenda->lokasi ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($agenda->lokasi) : null;
    $countText = match ($stCls) {
        'upcoming' => (function () use ($agenda, $now) {
            $days = (int) $now->copy()->startOfDay()->diffInDays($agenda->mulai()->copy()->startOfDay());
            return $days === 0 ? 'Hari ini' : ($days === 1 ? 'Besok' : $days . ' hari lagi');
        })(),
        'live' => 'Sedang berlangsung',
        default => 'Telah selesai',
    };
@endphp

@section('title', $agenda->judul . ' — Agenda FST UIS')
@section('meta_description', $desc)
@section('meta_keywords', 'agenda fst uis, ' . strtolower($agenda->kategori) . ', kegiatan fakultas sains dan teknologi universitas ibnu sina')
@if ($agenda->poster_url)
  @section('og_image', $agenda->poster_url)
@endif
@if ($preview)
  @section('robots', 'noindex, nofollow')
@endif

@push('schema')
<script type="application/ld+json">{!! json_encode(array_filter([
  '@'.'context' => 'https://schema.org',
  '@type' => 'Event',
  'name' => $agenda->judul,
  'description' => $agenda->cuplikan ?: $agenda->judul,
  'startDate' => $agenda->sehari_penuh ? $agenda->tanggal_mulai->format('Y-m-d') : $agenda->mulai()->toAtomString(),
  'endDate' => $agenda->sehari_penuh ? ($agenda->tanggal_selesai ?? $agenda->tanggal_mulai)->format('Y-m-d') : $agenda->selesai()->toAtomString(),
  'eventStatus' => 'https://schema.org/EventScheduled',
  'eventAttendanceMode' => ['luring' => 'https://schema.org/OfflineEventAttendanceMode', 'daring' => 'https://schema.org/OnlineEventAttendanceMode', 'hybrid' => 'https://schema.org/MixedEventAttendanceMode'][$agenda->mode] ?? null,
  'location' => array_values(array_filter([
      $agenda->mode !== 'daring' && $agenda->lokasi ? ['@type' => 'Place', 'name' => $agenda->lokasi, 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Batam', 'addressRegion' => 'Kepulauan Riau', 'addressCountry' => 'ID']] : null,
      $agenda->mode !== 'luring' ? ['@type' => 'VirtualLocation', 'url' => $agenda->link_daring ?: url()->current()] : null,
  ])),
  'image' => $agenda->poster_url ? [$agenda->poster_url] : null,
  'organizer' => ['@type' => 'Organization', 'name' => $agenda->penyelenggara ?: 'Fakultas Sains dan Teknologi Universitas Ibnu Sina', 'url' => route('homepage')],
  'url' => url()->current(),
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
<div class="about-hero">
  <div class="container">
    <div class="about-hero-content" data-aos="fade-up">
      <h1 class="about-hero-title" style="font-size:clamp(26px,3.4vw,40px)"><em>Agenda</em> Kegiatan</h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.agenda') }}">Agenda</a>
        <span>/</span>
        <span class="active">{{ \Illuminate\Support\Str::limit($agenda->judul, 48) }}</span>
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
            <div class="inf-note draft"><i class="bi bi-eye-fill"></i><div><strong>Mode pratinjau.</strong> Agenda ini masih draft dan belum terlihat oleh pengunjung.</div></div>
          @endif
          <div class="inf-badges">
            <span class="inf-badge {{ $stCls }}">{{ $stLabel }}</span>
            <span class="inf-badge"><i class="bi {{ $agenda->ikon }}"></i>{{ $agenda->kategori }}</span>
            @if ($agenda->is_penting)<span class="inf-badge pin"><i class="bi bi-star-fill"></i>Unggulan</span>@endif
          </div>
          <h1>{{ $agenda->judul }}</h1>
          <div class="inf-article-meta">
            <span><i class="bi bi-calendar3"></i>{{ $agenda->rentang_tanggal }}</span>
            <span><i class="bi bi-clock"></i>{{ $agenda->rentang_waktu ?? 'Sepanjang hari' }}</span>
            <span><i class="bi {{ $agenda->mode_label[1] }}"></i>{{ $agenda->mode_label[0] }}</span>
          </div>

          @if ($agenda->poster_url)
            <div class="inf-poster-full"><img src="{{ $agenda->poster_url }}" alt="Poster {{ $agenda->judul }}"></div>
          @endif

          @if ($agenda->ringkasan && trim(strip_tags(html_entity_decode((string) $agenda->deskripsi))) !== trim($agenda->ringkasan))
            <div class="inf-lead">{{ $agenda->ringkasan }}</div>
          @endif

          <div class="inf-content">{!! $agenda->deskripsi !!}</div>

          @include('layouts.frontend.partials.inf-share', ['title' => $agenda->judul . ' — ' . $agenda->rentang_tanggal])
        </article>
      </div>

      <div class="col-lg-4">
        <aside class="inf-side">
          <div class="inf-box">
            <h3 class="inf-box-title"><i class="bi bi-info-circle"></i> Detail Agenda</h3>
            <div class="inf-count {{ $stCls === 'live' ? 'live' : ($stCls === 'done' ? 'done' : '') }}">
              <b>{{ $countText }}</b>
              <span>{{ $stCls === 'upcoming' ? 'menuju ' . $agenda->tanggal_mulai->translatedFormat('l, d F Y') : ($stCls === 'live' ? 'hingga ' . $agenda->selesai()->translatedFormat('d F Y') : 'pada ' . $agenda->selesai()->translatedFormat('d F Y')) }}</span>
            </div>
            <ul class="inf-facts">
              <li><i class="bi bi-calendar3"></i><div><small>Tanggal</small><b>{{ $agenda->rentang_tanggal }}</b>@if ($agenda->durasi_hari > 1)<small>{{ $agenda->durasi_hari }} hari</small>@endif</div></li>
              <li><i class="bi bi-clock"></i><div><small>Waktu</small><b>{{ $agenda->rentang_waktu ?? 'Sepanjang hari' }}</b></div></li>
              <li><i class="bi {{ $agenda->mode_label[1] }}"></i><div><small>Pelaksanaan</small><b>{{ $agenda->mode_label[0] }}</b></div></li>
              @if ($agenda->lokasi && $agenda->mode !== 'daring')
                <li><i class="bi bi-geo-alt"></i><div><small>Lokasi</small><b>{{ $agenda->lokasi }}</b><br><a href="{{ $mapsUrl }}" target="_blank" rel="noopener">Buka di Google Maps <i class="bi bi-box-arrow-up-right"></i></a></div></li>
              @endif
              @if ($agenda->link_daring && $stCls !== 'done')
                <li><i class="bi bi-camera-video"></i><div><small>Link Daring</small><a href="{{ $agenda->link_daring }}" target="_blank" rel="noopener">{{ \Illuminate\Support\Str::limit(preg_replace('#^https?://#', '', $agenda->link_daring), 34) }}</a></div></li>
              @endif
              @if ($agenda->penyelenggara)
                <li><i class="bi bi-building"></i><div><small>Penyelenggara</small><b>{{ $agenda->penyelenggara }}</b></div></li>
              @endif
              @if ($agenda->kontak)
                <li><i class="bi bi-telephone"></i><div><small>Narahubung</small><b>{{ $agenda->kontak }}</b></div></li>
              @endif
            </ul>
            <div class="inf-actions">
              @if ($agenda->link_pendaftaran && $stCls !== 'done')
                <a href="{{ $agenda->link_pendaftaran }}" target="_blank" rel="noopener" class="inf-btn inf-btn-yellow"><i class="bi bi-pencil-square"></i> Daftar Sekarang</a>
              @endif
              @if ($stCls !== 'done')
                <a href="{{ $agenda->googleCalendarUrl() }}" target="_blank" rel="noopener" class="inf-btn inf-btn-main"><i class="bi bi-google"></i> Tambah ke Google Calendar</a>
                @unless ($preview)
                  <a href="{{ route('homepage.agenda.ics', $agenda->slug) }}" class="inf-btn inf-btn-ghost"><i class="bi bi-calendar-plus"></i> Unduh ke Kalender (.ics)</a>
                @endunless
              @endif
            </div>
          </div>

          @if ($lainnya->count())
            <div class="inf-box">
              <h3 class="inf-box-title"><i class="bi bi-calendar4-week"></i> Agenda Lainnya</h3>
              @foreach ($lainnya as $o)
                <a href="{{ route('homepage.agenda.detail', $o->slug) }}" class="inf-mini">
                  <div class="inf-mini-date"><b>{{ $o->tanggal_mulai->format('d') }}</b><span>{{ $o->tanggal_mulai->translatedFormat('M') }}</span></div>
                  <div>
                    <div class="inf-mini-title">{{ $o->judul }}</div>
                    <div class="inf-mini-meta">{{ $o->rentang_tanggal }}</div>
                  </div>
                </a>
              @endforeach
              <a href="{{ route('homepage.agenda') }}" class="inf-btn inf-btn-ghost inf-btn-block mt-3"><i class="bi bi-arrow-left"></i> Semua Agenda</a>
            </div>
          @endif
        </aside>
      </div>
    </div>
  </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/informasi.css') }}?v={{ @filemtime(public_path('frontend/css/informasi.css')) }}">
@endpush
