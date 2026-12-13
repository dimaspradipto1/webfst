@extends('layouts.frontend.template')

{{-- Lacak pengajuan peminjaman laboratorium. Variabel: $mode (cek|tiket), $tiket, $p, $kodeAwal --}}
@section('title', ($p ? 'Tiket ' . $p->kode : 'Lacak Peminjaman Laboratorium') . ' — Fakultas Sains dan Teknologi')
@section('meta_description', 'Lacak status pengajuan peminjaman ruang laboratorium Fakultas Sains dan Teknologi Universitas Ibnu Sina dengan kode tiket.')

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/tech-lab.css') }}?v={{ filemtime(public_path('frontend/css/tech-lab.css')) }}">
<link rel="stylesheet" href="{{ asset('frontend/css/lab.css') }}?v={{ filemtime(public_path('frontend/css/lab.css')) }}">
<meta name="robots" content="noindex">
<style>
  .lt-hero { padding: 54px 0 60px; }
  .lt-hero h1 { color: #fff; font-weight: 800; font-size: clamp(1.8rem, 3.4vw, 2.5rem); margin: 14px 0 8px; }
  .lt-hero p { color: rgba(255,255,255,.72); max-width: 620px; margin: 0; }
  .lt-crumb { display: flex; flex-wrap: wrap; gap: 8px; font-size: 13px; color: rgba(255,255,255,.55); }
  .lt-crumb a { color: rgba(255,255,255,.75); text-decoration: none; }
  .lt-crumb .active { color: #fed802; }
</style>
@endpush

@section('content')
<section class="tech-lab lt-hero">
  <div class="tech-lab-floor" aria-hidden="true"></div>
  <div class="container">
    <nav class="lt-crumb" aria-label="breadcrumb">
      <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill"></i> Beranda</a><span>/</span>
      <a href="{{ route('homepage') }}#fasilitas">Fasilitas &amp; Laboratorium</a><span>/</span>
      <span class="active">Lacak Peminjaman</span>
    </nav>
    <h1><i class="bi bi-ticket-perforated"></i> {{ $p ? 'Tiket Peminjaman' : 'Lacak Peminjaman Laboratorium' }}</h1>
    <p>{{ $p ? 'Status pengajuan peminjaman ruang Anda. Halaman ini diperbarui otomatis saat pengelola lab memproses pengajuan.' : 'Masukkan kode tiket dan 4 digit terakhir nomor HP yang Anda daftarkan saat mengajukan peminjaman.' }}</p>
  </div>
</section>

<section class="lt-section">
  <div class="container">
    @if (session('lab_ok'))
      <div class="alert alert-success d-flex gap-2 align-items-start"><i class="bi bi-check-circle-fill mt-1"></i><div>{{ session('lab_ok') }}</div></div>
    @endif
    @if (session('lab_err'))
      <div class="alert alert-danger d-flex gap-2 align-items-start"><i class="bi bi-exclamation-triangle-fill mt-1"></i><div>{{ session('lab_err') }}</div></div>
    @endif

    <div class="row g-4">
      <div class="col-lg-8">
        @if ($p)
          @php
            [$lbl, $fg, $bg, $ic] = \App\Models\LabPeminjaman::STATUS[$p->status] ?? [$p->status, '#475467', '#EAECF0', 'bi-circle'];
            $gagal = in_array($p->status, ['ditolak', 'dibatalkan'], true);
            $langkah = [
              ['Diajukan', true],
              [$gagal ? $lbl : 'Disetujui', in_array($p->status, ['disetujui', 'selesai'], true) || $gagal],
              ['Selesai', $p->status === 'selesai'],
            ];
          @endphp
          <div class="lt-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
              <div>
                <small class="text-muted">Kode tiket</small>
                <div class="lt-kode" id="ltKode">{{ $p->kode }}
                  <button type="button" class="btn btn-sm btn-light ms-1" onclick="navigator.clipboard && navigator.clipboard.writeText('{{ $p->kode }}'); this.innerHTML='<i class=\'bi bi-check2\'></i>';" title="Salin kode"><i class="bi bi-clipboard"></i></button>
                </div>
              </div>
              <span class="lt-st" style="color: {{ $fg }}; background: {{ $bg }};"><i class="bi {{ $ic }}"></i> {{ $lbl }}</span>
            </div>

            <div class="lt-steps">
              @foreach ($langkah as $i => [$nama, $ok])
                @php $bad = $gagal && $i === 1; $now = $ok && (! isset($langkah[$i + 1]) || ! $langkah[$i + 1][1]); @endphp
                <div class="{{ $bad ? 'bad' : ($ok ? 'done' : '') }} {{ $now ? 'now' : '' }}"><i class="bi {{ $bad ? 'bi-x-lg' : ($ok ? 'bi-check-lg' : 'bi-circle') }}"></i>{{ $nama }}</div>
              @endforeach
            </div>

            <dl class="lt-dl">
              <dt>Laboratorium</dt><dd>@if ($p->sarana)<a href="{{ route('homepage.fasilitas.detail', $p->sarana->slug) }}" class="text-decoration-none" style="color:#9f1521">{{ $p->sarana->nama }}</a>@else - @endif</dd>
              <dt>Waktu</dt><dd>{{ $p->waktu }}</dd>
              <dt>Pemohon</dt><dd>{{ $p->nama }} <span class="text-muted fw-normal">({{ \App\Models\LabPeminjaman::JENIS[$p->jenis_pemohon] ?? $p->jenis_pemohon }}{{ $p->prodi ? ' · ' . $p->prodi : '' }})</span></dd>
              <dt>Keperluan</dt><dd class="fw-normal">{{ $p->keperluan }}</dd>
              <dt>Jumlah peserta</dt><dd>{{ $p->jumlah_peserta }} orang</dd>
              <dt>Diajukan</dt><dd class="fw-normal">{{ $p->created_at->timezone(\App\Models\KalenderAkademik::TZ)->translatedFormat('j F Y, H:i') }} WIB</dd>
              @if ($p->diproses_at)
                <dt>Diproses</dt><dd class="fw-normal">{{ $p->diproses_at->timezone(\App\Models\KalenderAkademik::TZ)->translatedFormat('j F Y, H:i') }} WIB</dd>
              @endif
            </dl>

            @if ($p->catatan_admin)
              <div class="mt-3"><small class="text-muted d-block mb-1"><i class="bi bi-chat-left-text"></i> Catatan pengelola lab</small><div class="lt-note">{{ $p->catatan_admin }}</div></div>
            @endif

            @if ($p->status === 'disetujui')
              <div class="alert alert-success small mt-3 mb-0"><i class="bi bi-info-circle-fill me-1"></i> Tunjukkan kode tiket ini kepada laboran saat menggunakan ruang. Datang tepat waktu dan patuhi tata tertib laboratorium.</div>
            @elseif ($p->status === 'menunggu')
              <div class="alert alert-warning small mt-3 mb-0"><i class="bi bi-hourglass-split me-1"></i> Pengajuan sedang ditinjau pengelola lab. Simpan kode tiket untuk memantau status.</div>
            @endif

            <div class="d-flex flex-wrap gap-2 mt-4">
              @if ($p->sarana && $p->sarana->wa_nomor)
                <a href="https://wa.me/{{ $p->sarana->wa_nomor }}?text={{ rawurlencode('Halo ' . $p->sarana->nama . ', saya ingin menanyakan pengajuan peminjaman dengan kode ' . $p->kode . '.') }}" target="_blank" rel="noopener" class="btn btn-success rounded-pill"><i class="bi bi-whatsapp"></i> Hubungi Lab</a>
              @endif
              @if (in_array($p->status, \App\Models\LabPeminjaman::AKTIF, true) && ! $p->sudah_lewat)
                <form action="{{ route('homepage.lab.batal', $p->kode) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan {{ $p->kode }}? Slot waktu akan dilepas untuk pemohon lain.')">
                  @csrf
                  <button type="submit" class="btn btn-outline-danger rounded-pill"><i class="bi bi-x-circle"></i> Batalkan Pengajuan</button>
                </form>
              @endif
              <a href="{{ route('homepage.lab.cek') }}" class="btn btn-light rounded-pill ms-auto"><i class="bi bi-search"></i> Lacak tiket lain</a>
            </div>
          </div>
        @else
          <div class="lt-card">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-search" style="color:#9f1521"></i> Cek Status Pengajuan</h2>
            <form action="{{ route('homepage.lab.verifikasi') }}" method="POST" class="lbp-form">
              @csrf
              <div class="row g-3">
                <div class="col-md-7">
                  <label for="ltKodeIn">Kode tiket <b>*</b></label>
                  <input type="text" id="ltKodeIn" name="kode" class="form-control text-uppercase @error('kode') is-invalid @enderror" placeholder="LAB-2612-XXXXX" value="{{ old('kode', $kodeAwal) }}" maxlength="20" required autocomplete="off">
                  @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-5">
                  <label for="ltHp">4 digit terakhir No. HP <b>*</b></label>
                  <input type="text" id="ltHp" name="hp4" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" class="form-control @error('hp4') is-invalid @enderror" placeholder="7890" required autocomplete="off">
                  @error('hp4')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>
              <button type="submit" class="lbp-btn"><i class="bi bi-arrow-right-circle"></i> Lihat Status</button>
            </form>
            <p class="small text-muted mt-3 mb-0"><i class="bi bi-shield-lock"></i> Nomor HP dipakai untuk memastikan hanya pemohon yang dapat melihat detail pengajuan.</p>
          </div>
        @endif
      </div>

      <div class="col-lg-4">
        <div class="lt-card">
          <h2 class="h6 fw-bold mb-3"><i class="bi bi-clock-history" style="color:#9f1521"></i> Tiket di perangkat ini</h2>
          @forelse ($tiket as $t)
            @php [$tl, $tf, $tb] = \App\Models\LabPeminjaman::STATUS[$t->status] ?? [$t->status, '#475467', '#EAECF0']; @endphp
            <a href="{{ route('homepage.lab.tiket', $t->kode) }}" class="lt-item {{ $p && $p->id === $t->id ? 'active' : '' }}">
              <i class="bi {{ $t->sarana->icon ?? 'bi-pc-display' }} fs-4" style="color:#9f1521"></i>
              <div class="flex-grow-1 min-w-0">
                <b class="d-block" style="font-family:'JetBrains Mono',Consolas,monospace;font-size:13.5px">{{ $t->kode }}</b>
                <small>{{ $t->sarana->nama ?? '-' }} · {{ $t->tanggal->translatedFormat('j M Y') }}</small>
              </div>
              <span class="badge rounded-pill" style="color: {{ $tf }}; background: {{ $tb }};">{{ $tl }}</span>
            </a>
          @empty
            <p class="small text-muted mb-0">Belum ada. Tiket yang Anda ajukan atau lacak akan muncul di sini selama sesi browser aktif.</p>
          @endforelse
          <hr>
          <a href="{{ route('homepage') }}#fasilitas" class="small text-decoration-none" style="color:#9f1521"><i class="bi bi-plus-circle"></i> Ajukan peminjaman baru (pilih laboratorium)</a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
