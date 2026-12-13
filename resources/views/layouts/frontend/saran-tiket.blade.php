@extends('layouts.frontend.template')

{{-- Lacak saran. Variabel: $s (Saran|null), $tiket (tiket di sesi), $kodeAwal --}}
@section('title', ($s ? 'Tiket ' . $s->kode : 'Lacak Saran & Masukan') . ' — Fakultas Sains dan Teknologi')
@section('meta_description', 'Lacak status saran dan masukan Anda untuk Fakultas Sains dan Teknologi Universitas Ibnu Sina menggunakan kode tiket dan PIN.')

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/saran.css') }}?v={{ filemtime(public_path('frontend/css/saran.css')) }}">
<link rel="stylesheet" href="{{ asset('frontend/css/lab.css') }}?v={{ filemtime(public_path('frontend/css/lab.css')) }}">
<meta name="robots" content="noindex">
@endpush

@php $SR = \App\Models\Saran::class; $TZ = \App\Models\KalenderAkademik::TZ; $pin = $pin ?? null; @endphp

@section('content')
<section class="sr-hero" style="padding-bottom: 80px">
  <div class="container">
    <nav class="sr-crumb" aria-label="breadcrumb">
      <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill"></i> Beranda</a><span>/</span>
      <a href="{{ route('homepage.saran') }}">Saran &amp; Masukan</a><span>/</span>
      <span class="active">{{ $s ? $s->kode : 'Lacak' }}</span>
    </nav>
    <h1><i class="bi bi-ticket-perforated"></i> {{ $s ? 'Status Masukan Anda' : 'Lacak Saran & Masukan' }}</h1>
    <p>{{ $s ? 'Pantau tindak lanjut dan tanggapan resmi dari unit terkait.' : 'Masukkan kode tiket dan PIN 6 angka yang Anda terima saat mengirim masukan.' }}</p>
  </div>
</section>

<section class="sr-body">
  <div class="container">
    @if (session('saran_ok'))
      <div class="alert alert-success d-flex gap-2"><i class="bi bi-check-circle-fill mt-1"></i><div>{{ session('saran_ok') }}</div></div>
    @endif
    @if (session('saran_err'))
      <div class="alert alert-danger d-flex gap-2"><i class="bi bi-exclamation-triangle-fill mt-1"></i><div>{{ session('saran_err') }}</div></div>
    @endif

    <div class="row g-4">
      <div class="col-lg-8">
        @if ($s)
          @if ($pin)
            <div class="sr-pin mb-4">
              <div class="d-flex flex-wrap align-items-center gap-3">
                <i class="bi bi-check-circle-fill fs-2" style="color:#046B26"></i>
                <div class="flex-grow-1">
                  <b class="d-block text-dark">Terima kasih! Masukan Anda telah kami terima.</b>
                  <span class="small text-muted">Simpan <b>kode tiket</b> dan <b>PIN</b> berikut untuk melacak tanggapan dari perangkat lain. PIN tidak dapat ditampilkan lagi setelah 30 menit.</span>
                </div>
              </div>
              <div class="d-flex flex-wrap gap-4 mt-3">
                <div><small class="text-muted d-block">Kode tiket</small><span class="k">{{ $s->kode }}</span></div>
                <div><small class="text-muted d-block">PIN</small><span class="k">{{ $pin }}</span></div>
                <button type="button" class="btn btn-sm btn-outline-dark align-self-end rounded-pill" id="srSalin" data-t="Kode tiket: {{ $s->kode }} | PIN: {{ $pin }} | {{ route('homepage.saran.lacak', ['kode' => $s->kode]) }}"><i class="bi bi-clipboard me-1"></i> Salin</button>
              </div>
            </div>
          @endif

          @php
            [$lbl, $fg, $bg, $ic] = $SR::STATUS[$s->status] ?? [$s->status, '#475467', '#EAECF0', 'bi-circle'];
            [$jl, $ji, $jc] = $SR::JENIS[$s->jenis] ?? [$s->jenis, 'bi-chat', '#475467'];
            $tolak = $s->status === 'ditolak';
            $langkah = [['Diterima', true], ['Ditindaklanjuti', in_array($s->status, ['diproses', 'selesai'], true)], [$tolak ? 'Tidak Diproses' : 'Selesai', $s->status === 'selesai' || $tolak]];
          @endphp
          <div class="lt-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
              <div><small class="text-muted">Kode tiket</small><div class="lt-kode">{{ $s->kode }}</div></div>
              <span class="lt-st" style="color: {{ $fg }}; background: {{ $bg }};"><i class="bi {{ $ic }}"></i> {{ $lbl }}</span>
            </div>
            <div class="lt-steps">
              @foreach ($langkah as $i => [$nama, $ok])
                @php $bad = $tolak && $i === 2; $now = $ok && (! isset($langkah[$i + 1]) || ! $langkah[$i + 1][1]); @endphp
                <div class="{{ $bad ? 'bad' : ($ok ? 'done' : '') }} {{ $now ? 'now' : '' }}"><i class="bi {{ $bad ? 'bi-x-lg' : ($ok ? 'bi-check-lg' : 'bi-circle') }}"></i>{{ $nama }}</div>
              @endforeach
            </div>

            <div class="d-flex flex-wrap gap-2 mb-2 small">
              <span class="sr-tag" style="color:{{ $jc }};background:{{ $jc }}14"><i class="bi {{ $ji }}"></i>{{ $jl }}</span>
              <span class="sr-tag">{{ $s->kategori_label }}</span>
              <span class="sr-tag"><i class="bi {{ $SR::TUJUAN[$s->tujuan][1] ?? 'bi-building' }}"></i>{{ $s->unit }}</span>
            </div>
            <h2 class="h5 fw-bold text-dark mt-3">{{ $s->judul }}</h2>
            <div class="sr-isi">{{ $s->isi }}</div>
            <div class="small text-muted mt-2">Dikirim {{ $s->created_at->timezone($TZ)->translatedFormat('j F Y, H:i') }} WIB oleh {{ $s->anonim ? 'Anonim' : $s->nama }} ({{ $SR::PELAPOR[$s->status_pelapor] ?? $s->status_pelapor }}){{ $s->lampiran ? ' · dengan lampiran' : '' }}</div>

            @if ($s->balasan)
              <div class="sr-reply mt-4"><b><i class="bi bi-reply-fill"></i> Tanggapan resmi · {{ $s->dibalas_at?->timezone($TZ)->translatedFormat('j F Y') }}</b>{{ $s->balasan }}</div>

              @if ($s->rating)
                <div class="mt-4 small"><b class="text-dark">Penilaian Anda:</b> <span class="sr-stars" style="color:#f5b301">@for ($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $s->rating ? '-fill' : '' }}"></i>@endfor</span>
                  @if ($s->rating_komentar)<div class="text-muted">"{{ $s->rating_komentar }}"</div>@endif</div>
              @else
                <form action="{{ route('homepage.saran.nilai', $s->kode) }}" method="POST" class="mt-4 p-3 rounded-3" style="background:#f8fafc;border:1px solid #eef0f4">
                  @csrf
                  <b class="d-block text-dark mb-1">Seberapa puas Anda dengan tanggapan ini?</b>
                  <div class="sr-rate" role="radiogroup" aria-label="Penilaian">
                    @for ($i = 5; $i >= 1; $i--)
                      <input type="radio" name="rating" value="{{ $i }}" id="rt{{ $i }}" required><label for="rt{{ $i }}" title="{{ $i }} bintang"><i class="bi bi-star-fill"></i></label>
                    @endfor
                  </div>
                  @error('rating')<div class="text-danger small">{{ $message }}</div>@enderror
                  <input type="text" name="rating_komentar" maxlength="500" class="form-control form-control-sm mt-2" placeholder="Komentar singkat (opsional)">
                  <button class="btn btn-sm mt-2 fw-bold" style="background:#9f1521;color:#fff;border-radius:999px;padding:7px 18px"><i class="bi bi-send me-1"></i> Kirim Penilaian</button>
                </form>
              @endif
            @elseif (! $tolak)
              <div class="alert alert-warning small mt-4 mb-0"><i class="bi bi-hourglass-split me-1"></i> Masukan Anda sedang ditinjau oleh {{ $s->unit }}. Target tanggapan paling lambat {{ $SR::SLA_HARI }} hari sejak diterima.</div>
            @endif
          </div>
        @else
          <div class="lt-card">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-search" style="color:#9f1521"></i> Cek Status Masukan</h2>
            <form action="{{ route('homepage.saran.verifikasi') }}" method="POST" class="sr-form">
              @csrf
              <div class="row g-3">
                <div class="col-md-7">
                  <label class="fl" for="kd">Kode tiket <b>*</b></label>
                  <input type="text" id="kd" name="kode" class="form-control text-uppercase @error('kode') is-invalid @enderror" placeholder="SRN-2612-XXXXX" value="{{ old('kode', $kodeAwal) }}" maxlength="20" required autocomplete="off">
                  @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-5">
                  <label class="fl" for="pn">PIN <b>*</b></label>
                  <input type="text" id="pn" name="pin" inputmode="numeric" maxlength="6" class="form-control @error('pin') is-invalid @enderror" placeholder="6 angka" required autocomplete="off">
                  @error('pin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>
              <button type="submit" class="sr-btn"><i class="bi bi-arrow-right-circle"></i> Lihat Status</button>
            </form>
            <p class="small text-muted mt-3 mb-0"><i class="bi bi-shield-lock"></i> PIN memastikan hanya pengirim yang dapat melihat detail masukan, termasuk masukan anonim.</p>
          </div>
        @endif
      </div>

      <div class="col-lg-4">
        <div class="lt-card">
          <h2 class="h6 fw-bold mb-3"><i class="bi bi-clock-history" style="color:#9f1521"></i> Tiket di perangkat ini</h2>
          @forelse ($tiket as $t)
            @php [$tl, $tf, $tb] = $SR::STATUS[$t->status] ?? [$t->status, '#475467', '#EAECF0']; @endphp
            <a href="{{ route('homepage.saran.tiket', $t->kode) }}" class="lt-item {{ $s && $s->id === $t->id ? 'active' : '' }}">
              <i class="bi {{ $SR::JENIS[$t->jenis][1] ?? 'bi-chat' }} fs-4" style="color:#9f1521"></i>
              <div class="flex-grow-1" style="min-width:0">
                <b class="d-block" style="font-family:'JetBrains Mono',Consolas,monospace;font-size:13.5px">{{ $t->kode }}</b>
                <small class="text-truncate">{{ \Illuminate\Support\Str::limit($t->judul, 34) }}</small>
              </div>
              <span class="badge rounded-pill" style="color: {{ $tf }}; background: {{ $tb }};">{{ $tl }}</span>
            </a>
          @empty
            <p class="small text-muted mb-0">Belum ada. Tiket yang Anda kirim atau lacak akan muncul di sini selama sesi browser aktif.</p>
          @endforelse
          <hr>
          <a href="{{ route('homepage.saran') }}#kirim" class="small text-decoration-none" style="color:#9f1521"><i class="bi bi-plus-circle"></i> Kirim masukan baru</a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
  var b = document.getElementById('srSalin');
  if (b) b.addEventListener('click', function () {
    if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.t);
    b.innerHTML = '<i class="bi bi-check2 me-1"></i> Tersalin';
  });
})();
</script>
@endpush
