@extends('layouts.frontend.template')

@section('title', 'Agenda Kegiatan — Fakultas Sains dan Teknologi UIS')
@section('meta_description', 'Agenda dan kalender kegiatan Fakultas Sains dan Teknologi Universitas Ibnu Sina Batam: jadwal akademik, seminar, workshop, kemahasiswaan, dan acara fakultas.')
@section('meta_keywords', 'agenda fst uis, jadwal kegiatan kampus, seminar teknologi batam, kalender kegiatan universitas ibnu sina')

@section('content')
<div class="about-hero">
  <div class="container">
    <div class="about-hero-content" data-aos="fade-up">
      <h1 class="about-hero-title">Agenda <em>Kegiatan</em></h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <span>Informasi</span>
        <span>/</span>
        <span class="active">Agenda</span>
      </div>
    </div>
  </div>
</div>

<section class="inf-section">
  <div class="container">
    @if ($berlangsung->count() && $tab === 'mendatang' && ! $q && ! $kategori)
      <div class="inf-live" data-aos="fade-up">
        <span class="inf-badge live">Sedang Berlangsung</span>
        @foreach ($berlangsung as $b)
          <a href="{{ route('homepage.agenda.detail', $b->slug) }}">{{ $b->judul }}</a>@if (! $loop->last)<span class="text-muted">·</span>@endif
        @endforeach
      </div>
    @endif

    <form class="inf-toolbar" method="GET" action="{{ route('homepage.agenda') }}">
      <div class="inf-tabs">
        <a href="{{ request()->fullUrlWithQuery(['tab' => null, 'page' => null]) }}" class="{{ $tab === 'mendatang' ? 'active' : '' }}">Mendatang <small>({{ $jumlah['mendatang'] }})</small></a>
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'selesai', 'page' => null]) }}" class="{{ $tab === 'selesai' ? 'active' : '' }}">Telah Selesai <small>({{ $jumlah['selesai'] }})</small></a>
      </div>
      @if ($tab === 'selesai')<input type="hidden" name="tab" value="selesai">@endif
      @if ($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
      <div class="inf-search ms-auto">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari agenda atau lokasi..." aria-label="Cari agenda">
        <button type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
      </div>
    </form>

    <div class="inf-chips">
      <a href="{{ request()->fullUrlWithQuery(['kategori' => null, 'page' => null]) }}" class="inf-chip {{ ! $kategori ? 'active' : '' }}">Semua</a>
      @foreach (\App\Models\Agenda::KATEGORI as $k => $ic)
        <a href="{{ request()->fullUrlWithQuery(['kategori' => $k, 'page' => null]) }}" class="inf-chip {{ $kategori === $k ? 'active' : '' }}"><i class="bi {{ $ic }}"></i>{{ $k }}</a>
      @endforeach
    </div>

    @if ($q)
      <div class="inf-result">Menampilkan {{ $items->total() }} agenda untuk “<strong>{{ $q }}</strong>”. <a href="{{ request()->fullUrlWithQuery(['q' => null, 'page' => null]) }}">Hapus pencarian</a></div>
    @endif

    <div class="row g-4">
      <div class="col-lg-9">
        @forelse ($items->groupBy(fn ($a) => $a->tanggal_mulai->translatedFormat('F Y')) as $bulan => $list)
          <div class="inf-month">{{ $bulan }}</div>
          @foreach ($list as $a)
            @php [$stLabel, $stCls] = $a->status_label; @endphp
            <a href="{{ route('homepage.agenda.detail', $a->slug) }}" class="inf-ev {{ $stCls === 'done' ? 'is-done' : '' }}" data-aos="fade-up">
              <div class="inf-ev-date">
                <small>{{ $a->tanggal_mulai->translatedFormat('D') }}</small>
                <b>{{ $a->tanggal_mulai->format('d') }}</b>
                <span>{{ $a->tanggal_mulai->translatedFormat('M Y') }}</span>
              </div>
              @if ($a->poster_url)
                <div class="inf-ev-poster"><img src="{{ $a->poster_url }}" alt="" loading="lazy"></div>
              @endif
              <div class="inf-ev-body">
                <div class="inf-badges">
                  <span class="inf-badge {{ $stCls }}">{{ $stLabel }}</span>
                  <span class="inf-badge"><i class="bi {{ $a->ikon }}"></i>{{ $a->kategori }}</span>
                  @if ($a->is_penting)<span class="inf-badge pin"><i class="bi bi-star-fill"></i>Unggulan</span>@endif
                </div>
                <h2 class="inf-ev-title">{{ $a->judul }}</h2>
                <div class="inf-ev-meta">
                  <span><i class="bi bi-calendar3"></i>{{ $a->rentang_tanggal }}</span>
                  <span><i class="bi bi-clock"></i>{{ $a->rentang_waktu ?? 'Sepanjang hari' }}</span>
                  <span><i class="bi {{ $a->mode_label[1] }}"></i>{{ $a->mode === 'daring' ? 'Daring (Online)' : \Illuminate\Support\Str::limit($a->lokasi, 48) }}</span>
                </div>
              </div>
              <span class="inf-ev-go"><i class="bi bi-arrow-right"></i></span>
            </a>
          @endforeach
        @empty
          <div class="inf-empty">
            <i class="bi bi-calendar-x"></i>
            <h5>{{ $q || $kategori ? 'Agenda tidak ditemukan' : ($tab === 'selesai' ? 'Belum ada agenda yang selesai' : 'Belum ada agenda mendatang') }}</h5>
            <p class="mb-0">
              @if ($tab === 'mendatang' && $jumlah['selesai'] && ! $q && ! $kategori)
                Lihat <a href="{{ route('homepage.agenda', ['tab' => 'selesai']) }}" class="fw-semibold" style="color:#9f1521">agenda yang telah selesai</a>.
              @else
                Agenda kegiatan fakultas akan tampil di sini.
              @endif
            </p>
          </div>
        @endforelse

        @if ($items->hasPages())
          <div class="mt-4 d-flex justify-content-center">{{ $items->links('pagination::bootstrap-5') }}</div>
        @endif
      </div>

      <div class="col-lg-3">
        <aside class="inf-side">
          <div class="inf-box">
            <h3 class="inf-box-title"><i class="bi bi-calendar-plus"></i> Jangan Terlewat</h3>
            <p class="small text-muted">Buka detail agenda lalu klik <strong>Tambah ke Kalender</strong> agar pengingat otomatis masuk ke Google Calendar atau kalender ponsel Anda.</p>
            <a href="{{ route('homepage.pengumuman') }}" class="inf-btn inf-btn-ghost inf-btn-block"><i class="bi bi-megaphone"></i> Lihat Pengumuman</a>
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
