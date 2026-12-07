@extends('layouts.frontend.template')

@php
    $label = $kalender?->label;
    $tz = \App\Models\KalenderAkademik::TZ;
    $berlangsung = $kegiatan->filter(fn ($k) => $k->status_waktu === 'berlangsung' && $k->jenis !== 'perkuliahan')->values();
    $kuliah = $kegiatan->first(fn ($k) => $k->status_waktu === 'berlangsung' && $k->jenis === 'perkuliahan');
    $berikut = $kegiatan->first(fn ($k) => $k->status_waktu === 'mendatang');
    $todayC = \Illuminate\Support\Carbon::parse(now($tz)->toDateString());
    $arsip = $daftar->where('id', '!=', $kalender?->id);
@endphp

@section('title', ($kalender ? 'Kalender Akademik ' . $label : 'Kalender Akademik') . ' — Fakultas Sains dan Teknologi UIS')
@section('meta_description', $kalender
    ? 'Kalender Akademik Tahun Akademik ' . $label . ' Fakultas Sains dan Teknologi Universitas Ibnu Sina Batam: jadwal perkuliahan, registrasi & KRS, UTS, UAS, libur, yudisium dan wisuda.'
    : 'Kalender Akademik Fakultas Sains dan Teknologi Universitas Ibnu Sina Batam.')
@section('meta_keywords', 'kalender akademik fst uis, kalender akademik ' . $label . ', jadwal uts uas universitas ibnu sina, jadwal krs batam')

@if ($kalender && $kegiatan->count())
@push('schema')
<script type="application/ld+json">{!! json_encode([
  '@'.'context' => 'https://schema.org',
  '@type' => 'ItemList',
  'name' => 'Kalender Akademik ' . $label . ' — Fakultas Sains dan Teknologi UIS',
  'itemListElement' => $kegiatan->take(60)->values()->map(fn ($k, $i) => [
      '@type' => 'ListItem',
      'position' => $i + 1,
      'item' => [
          '@type' => 'Event',
          'name' => $k->nama,
          'startDate' => $k->tanggal_mulai->format('Y-m-d'),
          'endDate' => $k->akhir()->format('Y-m-d'),
          'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
          'eventStatus' => 'https://schema.org/EventScheduled',
          'location' => ['@type' => 'Place', 'name' => 'Fakultas Sains dan Teknologi Universitas Ibnu Sina', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Batam', 'addressRegion' => 'Kepulauan Riau', 'addressCountry' => 'ID']],
          'organizer' => ['@type' => 'CollegeOrUniversity', 'name' => 'Fakultas Sains dan Teknologi Universitas Ibnu Sina', 'url' => route('homepage')],
      ],
  ])->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@endif

@section('content')
<section class="akademik-hero">
  <div class="container position-relative" data-aos="fade-up">
    <div class="badge px-3 py-2 rounded-pill mb-3" style="background: var(--uis-orange); color: #032e12; font-weight: 800; font-size: 11.5px; letter-spacing: 0.8px;">
      LAYANAN AKADEMIK Fakultas Sains dan Teknologi
    </div>
    <h1 class="display-6 fw-bold text-white mb-2">Kalender Akademik{{ $kalender ? ' ' . $label : '' }}</h1>
    <p class="lead text-white-50 mb-0" style="max-width: 760px; font-size: 16px;">
      Jadwal perkuliahan, registrasi &amp; KRS, UTS, UAS, libur, yudisium dan wisuda{{ $kalender ? ' · ' . $kalender->periode : '' }}.
    </p>
    <div class="breadcrumb-custom mt-3">
      <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
      <span>/</span>
      <span>Akademik</span>
      <span>/</span>
      <span class="active">Kalender Akademik</span>
    </div>
  </div>
</section>

<section class="kal-section">
  <div class="container">
    @if ($kalender)
      @php $semNow = $kalender->semesterSekarang(); @endphp
      <div class="kal-topnav">
        <nav class="kal-pills" aria-label="Jenjang pendidikan">
          @foreach ($jenjangTab as $jt)
            <a href="{{ route('homepage.kalender-akademik', array_filter(['ta' => request('ta'), 'jenjang' => $jt === 's1' ? null : $jt])) }}" class="{{ $jenjang === $jt ? 'active' : '' }}">
              <i class="bi {{ $jt === 's2' ? 'bi-book' : 'bi-mortarboard' }}"></i> {{ \App\Models\KalenderKegiatan::JENJANG[$jt] }}
            </a>
          @endforeach
        </nav>
        <div class="kal-sem" role="group" aria-label="Pilih semester">
          <span>Semester:</span>
          <button type="button" data-sem="1" class="{{ $semNow === 1 ? 'active' : '' }}">{{ $kalender->labelSemester(1) }}</button>
          <button type="button" data-sem="2" class="{{ $semNow === 2 ? 'active' : '' }}">{{ $kalender->labelSemester(2) }}</button>
          <button type="button" data-sem="all">Setahun</button>
        </div>
      </div>
    @endif

    @if (! $kalender)
      <div class="kal-empty" data-aos="fade-up">
        <i class="bi bi-calendar2-x"></i>
        <h5 class="fw-bold text-dark">Kalender Akademik belum tersedia</h5>
        <p class="mb-0">Kalender akademik tahun berjalan sedang disiapkan oleh fakultas. Silakan kembali lagi nanti.</p>
      </div>
    @else
      <div data-aos="fade-up">
        <div class="kal-banner">
          <div class="kal-brand">
            <img src="{{ asset('assets/img/logouis.png') }}" alt="Logo Universitas Ibnu Sina">
            <div>
              <b>UNIVERSITAS IBNU SINA</b>
              <span>Fakultas Sains dan Teknologi · Batam</span>
            </div>
          </div>
          <div class="kal-btitle">
            <h2>KALENDER AKADEMIK</h2>
            <span class="ta">TAHUN AKADEMIK {{ $kalender->tahun_mulai }} – {{ $kalender->tahun_mulai + 1 }}</span>
            <small>{{ $kalender->periode }}</small>
          </div>
        </div>

        <div class="kal-body">
          @if ($kalender->status_waktu === 'berjalan' && ($berlangsung->count() || $kuliah || $berikut))
            <div class="kal-now">
              @foreach ($berlangsung->take(2) as $b)
                <div class="kal-now-item live">
                  <div class="ic" style="background:{{ $b->warna }}22;color:{{ $b->warna }}"><i class="bi {{ $b->ikon }}"></i></div>
                  <div><small>Sedang berlangsung</small><b>{{ $b->nama }}</b><span>{{ $b->rentang }}</span></div>
                </div>
              @endforeach
              @if ($berlangsung->isEmpty() && $kuliah)
                <div class="kal-now-item live">
                  <div class="ic" style="background:#fff8d6;color:#9a7b00"><i class="bi {{ $kuliah->ikon }}"></i></div>
                  <div><small>Sedang berlangsung</small><b>{{ $kuliah->nama }}</b><span>{{ $kuliah->rentang }}</span></div>
                </div>
              @endif
              @if ($berikut)
                @php $hariLagi = (int) $todayC->diffInDays($berikut->tanggal_mulai); @endphp
                <div class="kal-now-item">
                  <div class="ic" style="background:#fbeef0;color:#9f1521"><i class="bi bi-hourglass-split"></i></div>
                  <div><small>Kegiatan berikutnya · {{ $hariLagi <= 1 ? ($hariLagi === 0 ? 'hari ini' : 'besok') : $hariLagi . ' hari lagi' }}</small><b>{{ $berikut->nama }}</b><span>{{ $berikut->rentang }}</span></div>
                </div>
              @endif
            </div>
          @endif

          <div class="kal-toolbar">
            <div class="d-flex flex-wrap gap-2 align-items-center">
            @if ($daftar->count() > 1)
              <form class="kal-ta" method="GET" action="{{ route('homepage.kalender-akademik') }}">
                <label for="kalTa" class="visually-hidden">Tahun Akademik</label>
                <select id="kalTa" name="ta" class="form-select" onchange="this.form.submit()">
                  @foreach ($daftar as $d)
                    <option value="{{ $d->tahun_mulai }}" @selected($d->id === $kalender->id)>TA {{ $d->label }}</option>
                  @endforeach
                </select>
                @if ($jenjang !== 's1')<input type="hidden" name="jenjang" value="{{ $jenjang }}">@endif
                <noscript><button class="kal-btn kal-btn-main">Tampilkan</button></noscript>
              </form>
            @endif
            <div class="kal-view" role="tablist">
              <button type="button" class="active" data-view="calendar"><i class="bi bi-calendar3"></i> Kalender</button>
              <button type="button" data-view="list"><i class="bi bi-list-ul"></i> Daftar Kegiatan <small class="opacity-75">({{ $kegiatan->count() }})</small></button>
            </div>
            </div>
            <div class="kal-actions">
              @if ($kalender->pdf_url)
                <a href="{{ $kalender->pdf_url }}" target="_blank" rel="noopener" class="kal-btn kal-btn-main"><i class="bi bi-file-earmark-pdf"></i> Unduh PDF</a>
              @endif
              @if ($kalender->link_pdf_en)
                <a href="{{ $kalender->link_pdf_en }}" target="_blank" rel="noopener" class="kal-btn kal-btn-ghost"><i class="bi bi-translate"></i> English Version</a>
              @endif
              <button type="button" class="kal-btn kal-btn-ghost" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
            </div>
          </div>

          <div class="kal-legend" id="kalLegend">
            @foreach (\App\Models\KalenderJenis::semua() as $jn)
              @if ($kegiatan->contains('jenis', $jn->kode))
                <button type="button" data-jenis="{{ $jn->kode }}"><i style="background:{{ $jn->warna }}"></i>{{ $jn->nama }}</button>
              @endif
            @endforeach
            <button type="button" data-jenis="_sun" style="cursor:default"><i style="background:#fff;border:2px solid #fde2e4"></i><span style="color:#D92D20">Minggu</span></button>
            @if ($kegiatan->count())<span class="kal-legend-hint d-none d-md-inline"><i class="bi bi-hand-index"></i> Klik keterangan untuk menyorot, arahkan kursor ke tanggal untuk detail.</span>@endif
          </div>

          <div class="kal-calendar" id="kalCalendar">
            @include('layouts.frontend.partials.kalender-grid', ['kalender' => $kalender, 'kegiatan' => $kegiatan, 'peta' => $peta])
          </div>

          <div class="kal-list" id="kalList" hidden>
            @forelse ($kegiatan->groupBy(fn ($k) => $k->tanggal_mulai->translatedFormat('F Y')) as $bulan => $list)
              <div class="kal-lm">{{ $bulan }}</div>
              @foreach ($list as $k)
                <div class="kal-row {{ $k->status_waktu === 'selesai' ? 'done' : '' }}" style="--c: {{ $k->warna }}">
                  <div class="tg">{{ $k->rentang }}<small>{{ $k->tanggal_mulai->translatedFormat('l') }}{{ $k->jumlah_hari > 1 ? ' · ' . $k->jumlah_hari . ' hari' : '' }}</small></div>
                  <div class="nm">{{ $k->nama }}
                    @if ($k->keterangan)<small>{{ $k->keterangan }}</small>@endif
                    <span class="jn" style="background:{{ $k->warna }}1f;color:{{ $k->warna_teks === '#ffffff' ? $k->warna : '#5c4a00' }}"><i class="bi {{ $k->ikon }}"></i>{{ $k->label_jenis }}</span>
                  </div>
                  <span class="kal-st {{ $k->status_waktu }}">{{ ['mendatang' => 'Akan datang', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai'][$k->status_waktu] }}</span>
                </div>
              @endforeach
            @empty
              <div class="text-center text-muted py-5"><i class="bi bi-calendar-x fs-2 d-block mb-2"></i>Belum ada kegiatan yang dimasukkan.</div>
            @endforelse
          </div>
        </div>
      </div>

      @php
          $rutin = collect($kalender->jadwal_rutin ?? [])->filter(fn ($g) => ! empty($g['judul']));
          $perJenis = \App\Models\KalenderJenis::semua()->map(fn ($jn) => [$jn, $kegiatan->where('jenis', $jn->kode)->values()])->filter(fn ($x) => $x[1]->count());
      @endphp
      <div class="kal-ket" data-aos="fade-up">
        <h2 class="kal-ket-title">Keterangan:</h2>
        @if ($kalender->keterangan)
          <div class="kal-ket-intro">{!! $kalender->keterangan !!}</div>
        @endif
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="kal-ket-cards">
              @forelse ($perJenis as [$jn, $list])
                <div class="kal-ket-card" style="--c: {{ $jn->warna }}">
                  <div class="kal-ket-head"><i></i><b>{{ $jn->nama }}</b></div>
                  <ul>
                    @foreach ($list as $k)
                      <li>
                        @if (strcasecmp(trim($k->nama), trim($jn->nama)) !== 0)<span class="nm">{{ $k->nama }}</span> <span class="ar">➜</span> @endif
                        <span class="tg">{{ $k->rentang }}</span>
                        @if ($k->label_jenjang)<em>{{ $k->label_jenjang }}</em>@endif
                      </li>
                    @endforeach
                  </ul>
                </div>
              @empty
                <div class="kal-ket-card" style="--c:#d0d5dd"><div class="kal-ket-head"><i></i><b>Belum ada kegiatan</b></div><ul><li>Kegiatan akademik akan ditampilkan di sini.</li></ul></div>
              @endforelse
            </div>
          </div>
          <div class="col-lg-4">
            @if ($rutin->count())
              <div class="kal-rutin">
                @foreach ($rutin as $g)
                  <div class="kal-rutin-grp">
                    <h3>{{ $g['judul'] }}</h3>
                    @foreach ($g['baris'] ?? [] as $br)
                      <div class="kal-rutin-row"><b>{{ $br['tanggal'] }}</b><span>{{ $br['label'] }}</span></div>
                    @endforeach
                    @if (! empty($g['catatan']))<p>{{ $g['catatan'] }}</p>@endif
                  </div>
                @endforeach
              </div>
            @endif

            <div class="kal-box">
              <h3><i class="bi bi-file-earmark-pdf"></i> Dokumen Kalender Akademik</h3>
              <div class="kal-doc current">
                <div class="ic"><i class="bi bi-file-earmark-pdf-fill"></i></div>
                <div class="tt"><b>Kalender Akademik {{ $label }}</b><span>{{ $kalender->pdf_url ? 'File PDF terbaru' : 'File PDF belum tersedia' }}</span></div>
                <div class="lk">
                  @if ($kalender->pdf_url)<a href="{{ $kalender->pdf_url }}" target="_blank" rel="noopener">PDF</a>@endif
                  @if ($kalender->link_pdf_en)<a href="{{ $kalender->link_pdf_en }}" target="_blank" rel="noopener">English</a>@endif
                </div>
              </div>
              @if ($arsip->count())
                <div class="kal-arsip-title">Arsip</div>
                @foreach ($arsip as $a)
                  <div class="kal-doc">
                    <div class="ic" style="background:#f2f4f7;color:#667085"><i class="bi bi-archive"></i></div>
                    <div class="tt"><b>Kalender Akademik {{ $a->label }}</b><span>{{ $a->periode }}</span></div>
                    <div class="lk">
                      <a href="{{ route('homepage.kalender-akademik', ['ta' => $a->tahun_mulai]) }}">Lihat</a>
                      @if ($a->pdf_url)<a href="{{ $a->pdf_url }}" target="_blank" rel="noopener">PDF</a>@endif
                      @if ($a->link_pdf_en)<a href="{{ $a->link_pdf_en }}" target="_blank" rel="noopener">English</a>@endif
                    </div>
                  </div>
                @endforeach
              @endif
            </div>
          </div>
        </div>
        <p class="kal-ket-note"><i class="bi bi-exclamation-circle me-1"></i>Jadwal dapat berubah sesuai kebijakan universitas dan ketetapan libur nasional pemerintah. Acuan resmi adalah dokumen PDF yang diterbitkan fakultas.</p>
      </div>
    @endif
  </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/kalender.css') }}?v={{ @filemtime(public_path('frontend/css/kalender.css')) }}">
@endpush

@push('scripts')
<script>
(function () {
    var cal = document.getElementById('kalCalendar'), list = document.getElementById('kalList');
    if (!cal) return;

    // Tampilan Kalender / Daftar
    document.querySelectorAll('.kal-view button').forEach(function (b) {
        b.addEventListener('click', function () {
            document.querySelectorAll('.kal-view button').forEach(function (x) { x.classList.toggle('active', x === b); });
            var isList = b.dataset.view === 'list';
            cal.hidden = isList; list.hidden = !isList;
            document.getElementById('kalLegend').style.display = isList ? 'none' : '';
            history.replaceState(null, '', isList ? '#daftar' : location.pathname + location.search);
        });
    });
    if (location.hash === '#daftar') document.querySelector('.kal-view [data-view="list"]').click();

    // Filter semester (Ganjil / Genap / Setahun)
    function semester(v) {
        document.querySelectorAll('.kal-sem button').forEach(function (x) { x.classList.toggle('active', x.dataset.sem === v); });
        cal.querySelectorAll('.kal-month').forEach(function (m) { m.hidden = v !== 'all' && m.dataset.sem !== v; });
    }
    document.querySelectorAll('.kal-sem button').forEach(function (b) {
        b.addEventListener('click', function () { semester(b.dataset.sem); });
    });
    var semAktif = document.querySelector('.kal-sem button.active');
    if (semAktif) semester(semAktif.dataset.sem);

    // Sorot jenis kegiatan dari legenda
    var aktif = null;
    document.querySelectorAll('#kalLegend button[data-jenis]').forEach(function (b) {
        if (b.dataset.jenis === '_sun') return;
        b.addEventListener('click', function () {
            aktif = aktif === b.dataset.jenis ? null : b.dataset.jenis;
            document.querySelectorAll('#kalLegend button').forEach(function (x) { x.classList.toggle('active', x.dataset.jenis === aktif); });
            cal.querySelectorAll('.kal-d:not(.out)').forEach(function (d) {
                d.classList.toggle('dim', !!aktif && (' ' + (d.dataset.jenis || '') + ' ').indexOf(' ' + aktif + ' ') === -1);
            });
            cal.querySelectorAll('.kal-notes li[data-jenis]').forEach(function (li) {
                li.classList.toggle('hl', !!aktif && li.dataset.jenis === aktif);
            });
        });
    });
})();
</script>
@endpush
