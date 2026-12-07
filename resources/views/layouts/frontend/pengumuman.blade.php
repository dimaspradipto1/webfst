@extends('layouts.frontend.template')

@section('title', ($arsip ? 'Arsip Pengumuman' : 'Pengumuman') . ' — Fakultas Sains dan Teknologi UIS')
@section('meta_description', 'Pengumuman resmi Fakultas Sains dan Teknologi Universitas Ibnu Sina Batam: informasi akademik, kemahasiswaan, beasiswa, keuangan, dan karier untuk mahasiswa.')
@section('meta_keywords', 'pengumuman fst uis, pengumuman akademik, info krs, pengumuman mahasiswa universitas ibnu sina batam')

@section('content')
<div class="about-hero">
  <div class="container">
    <div class="about-hero-content" data-aos="fade-up">
      <h1 class="about-hero-title">{{ $arsip ? 'Arsip' : '' }} <em>Pengumuman</em></h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <span>Informasi</span>
        <span>/</span>
        <span class="active">Pengumuman</span>
      </div>
    </div>
  </div>
</div>

<section class="inf-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <form class="inf-toolbar" method="GET" action="{{ route('homepage.pengumuman') }}">
          <div class="inf-search">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari pengumuman..." aria-label="Cari pengumuman">
            <button type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
          </div>
          @if ($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
          @if ($arsip)<input type="hidden" name="arsip" value="1">@endif
          <a href="{{ $arsip ? route('homepage.pengumuman') : route('homepage.pengumuman', ['arsip' => 1]) }}" class="inf-btn inf-btn-ghost ms-auto">
            <i class="bi {{ $arsip ? 'bi-megaphone' : 'bi-archive' }}"></i> {{ $arsip ? 'Pengumuman Aktif' : 'Arsip' }}
          </a>
        </form>

        <div class="inf-chips">
          <a href="{{ request()->fullUrlWithQuery(['kategori' => null, 'page' => null]) }}" class="inf-chip {{ ! $kategori ? 'active' : '' }}">Semua</a>
          @foreach (\App\Models\Pengumuman::KATEGORI as $k => $ic)
            @if (($counts[$k] ?? 0) > 0 || $kategori === $k)
              <a href="{{ request()->fullUrlWithQuery(['kategori' => $k, 'page' => null]) }}" class="inf-chip {{ $kategori === $k ? 'active' : '' }}"><i class="bi {{ $ic }}"></i>{{ $k }} @unless($arsip)<small>{{ $counts[$k] ?? 0 }}</small>@endunless</a>
            @endif
          @endforeach
        </div>

        @if ($q)
          <div class="inf-result">Menampilkan {{ $items->total() }} hasil untuk “<strong>{{ $q }}</strong>”. <a href="{{ request()->fullUrlWithQuery(['q' => null, 'page' => null]) }}">Hapus pencarian</a></div>
        @endif

        @forelse ($items as $p)
          @php $tgl = $p->tanggal->timezone('Asia/Jakarta'); @endphp
          <a href="{{ route('homepage.pengumuman.detail', $p->slug) }}" class="inf-ann {{ $p->is_penting && ! $arsip ? 'pinned' : '' }}" data-aos="fade-up">
            <div class="inf-ann-date"><b>{{ $tgl->format('d') }}</b><span>{{ $tgl->translatedFormat('M Y') }}</span></div>
            <div class="inf-ann-body">
              <div class="inf-badges">
                <span class="inf-badge"><i class="bi {{ $p->ikon }}"></i>{{ $p->kategori }}</span>
                @if ($p->is_penting && ! $arsip)<span class="inf-badge pin"><i class="bi bi-pin-angle-fill"></i>Penting</span>@endif
                @if ($tgl->gt(now()->subDays(7)))<span class="inf-badge new">Baru</span>@endif
                @if ($arsip)<span class="inf-badge old">Berakhir</span>@endif
              </div>
              <h2 class="inf-ann-title">{{ $p->judul }}</h2>
              @if ($p->cuplikan)<p class="inf-ann-text">{{ $p->cuplikan }}</p>@endif
              <div class="inf-ann-meta">
                <span><i class="bi bi-calendar3 me-1"></i>{{ $tgl->translatedFormat('l, d F Y') }}</span>
                @if ($p->berlaku_hingga && ! $arsip)<span><i class="bi bi-hourglass-split me-1"></i>Berlaku s.d. {{ $p->berlaku_hingga->translatedFormat('d M Y') }}</span>@endif
                @if ($p->lampiran_url)<span><i class="bi bi-paperclip me-1"></i>Lampiran</span>@endif
              </div>
            </div>
          </a>
        @empty
          <div class="inf-empty">
            <i class="bi bi-megaphone"></i>
            <h5>{{ $q || $kategori ? 'Pengumuman tidak ditemukan' : ($arsip ? 'Belum ada arsip pengumuman' : 'Belum ada pengumuman') }}</h5>
            <p class="mb-0">{{ $q || $kategori ? 'Coba kata kunci atau kategori lain.' : 'Pengumuman terbaru dari fakultas akan tampil di sini.' }}</p>
          </div>
        @endforelse

        @if ($items->hasPages())
          <div class="mt-4 d-flex justify-content-center">{{ $items->links('pagination::bootstrap-5') }}</div>
        @endif
      </div>

      <div class="col-lg-4">
        <aside class="inf-side">
          <div class="inf-box">
            <h3 class="inf-box-title"><i class="bi bi-calendar4-week"></i> Agenda Terdekat</h3>
            @forelse ($agendaTerdekat as $a)
              <a href="{{ route('homepage.agenda.detail', $a->slug) }}" class="inf-mini">
                <div class="inf-mini-date"><b>{{ $a->tanggal_mulai->format('d') }}</b><span>{{ $a->tanggal_mulai->translatedFormat('M') }}</span></div>
                <div>
                  <div class="inf-mini-title">{{ $a->judul }}</div>
                  <div class="inf-mini-meta">{{ $a->rentang_tanggal }}{{ $a->rentang_waktu ? ' · ' . $a->rentang_waktu : '' }}</div>
                </div>
              </a>
            @empty
              <p class="text-muted small mb-0">Belum ada agenda mendatang.</p>
            @endforelse
            <a href="{{ route('homepage.agenda') }}" class="inf-btn inf-btn-ghost inf-btn-block mt-3">Lihat Seluruh Agenda <i class="bi bi-arrow-right"></i></a>
          </div>
          <div class="inf-box inf-help">
            <h3 class="inf-box-title"><i class="bi bi-headset"></i> Butuh Informasi Lain?</h3>
            <p>Hubungi bagian Tata Usaha Fakultas Sains dan Teknologi untuk pertanyaan seputar pengumuman.</p>
            <a href="{{ route('homepage.kontak') }}" class="inf-btn inf-btn-yellow inf-btn-block">Hubungi Kami</a>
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
