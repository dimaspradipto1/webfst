{{-- Galeri — konsep Sistem Informasi: "SIGAL" dashboard arsip dokumentasi (KPI, konsol query, filter topik, grid/tabel, panel detail) --}}
@php

  $gsTopics = [
      'Praktikum'          => ['praktikum', 'laboratorium'],
      'Kompetisi'          => ['hackathon', 'lomba', 'kompetisi', 'juara'],
      'Workshop'           => ['workshop', 'pelatihan', 'bootcamp'],
      'Seminar'            => ['seminar', 'webinar', 'kuliah umum', 'konferensi', 'kuliah tamu'],
      'Kunjungan Industri' => ['kunjungan', 'studi lapangan', 'field trip', 'galangan'],
      'Pengabdian'         => ['pengabdian', 'bakti', 'sosial', 'masyarakat'],
  ];
  $gsTopicOf = function ($judul) use ($gsTopics) {
      $t = \Illuminate\Support\Str::lower($judul);
      foreach ($gsTopics as $name => $keys) foreach ($keys as $k) if (\Illuminate\Support\Str::contains($t, $k)) return $name;
      return 'Kegiatan';
  };
  $gsIcons = ['Praktikum' => 'bi-cpu', 'Kompetisi' => 'bi-trophy', 'Workshop' => 'bi-tools', 'Seminar' => 'bi-mic',
              'Kunjungan Industri' => 'bi-buildings', 'Pengabdian' => 'bi-people', 'Kegiatan' => 'bi-camera'];

  $gsRecs = $galleries->values()->map(function ($g) use ($gsTopicOf) {
      $date = \Illuminate\Support\Carbon::parse($g->created_at);
      return [
          'id'    => 'GAL-' . str_pad($g->id, 4, '0', STR_PAD_LEFT),
          'judul' => $g->judul,
          'topik' => $gsTopicOf($g->judul),
          'desc'  => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($g->deskripsi ?? '')))), 220),
          'img'   => !empty($g->url) ? asset('storage/' . $g->url) : null,
          'tgl'   => $date->translatedFormat('d M Y'),
          'iso'   => $date->toDateString(),
          'href'  => route('homepage.galeri.detail', $g->slug ?? $g->id),
          'slug'  => $g->slug,
      ];
  });
  $gsCount = $gsRecs->countBy('topik')->sortDesc();
  $gsStats = $galeriStats ?? ['total' => $gsRecs->count(), 'bulanIni' => 0, 'terakhir' => null, 'bulan' => collect()];
  $gsBulan = collect($gsStats['bulan']);
  $gsMaxBar = max(1, $gsBulan->max('total') ?? 1);
  $gsLast = $gsStats['terakhir'] ? \Illuminate\Support\Carbon::parse($gsStats['terakhir'])->translatedFormat('d M Y') : '-';
@endphp

<section class="gsi-section py-5" id="galeri">
  <div class="container py-3">
    <div class="d-flex align-items-end justify-content-between mb-4 flex-wrap gap-3" data-aos="fade-up">
      <div>
        <div class="section-label mb-2">Dokumentasi Visual</div>
        <h2 class="section-title mb-0">Galeri & <em>Kegiatan Fakultas Sains dan Teknologi</em></h2>
      </div>
      <a href="{{ route('homepage.galeri.universitas') }}" class="gsi-all">
        <i class="bi bi-images"></i> Lihat Semua Galeri <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    @if($gsRecs->count() > 0)
    <div class="gsi-app" id="gsiApp" data-aos="fade-up">
      {{-- Title bar aplikasi --}}
      <div class="gsi-bar">
        <span class="gsi-dots"><i></i><i></i><i></i></span>
        <span class="gsi-app-name"><i class="bi bi-database-fill"></i> SIGAL <small>Sistem Informasi Galeri FST</small></span>
        <span class="gsi-status"><i class="gsi-live"></i> Online · sinkron <b id="gsiClock">--:--</b></span>
      </div>

      <div class="gsi-body">
        {{-- Sidebar: pencarian, filter topik, grafik aktivitas --}}
        <aside class="gsi-side">
          <label class="gsi-search">
            <i class="bi bi-search"></i>
            <input type="search" id="gsiSearch" placeholder="Cari dokumentasi…" autocomplete="off" aria-label="Cari dokumentasi">
          </label>

          <div class="gsi-side-h">Topik</div>
          <div class="gsi-topics" id="gsiTopics" role="tablist">
            <button type="button" class="gsi-topic is-on" data-topic="*"><i class="bi bi-grid-3x3-gap"></i><span>Semua</span><b>{{ $gsRecs->count() }}</b></button>
            @foreach($gsCount as $tp => $n)
              <button type="button" class="gsi-topic" data-topic="{{ $tp }}"><i class="bi {{ $gsIcons[$tp] ?? 'bi-camera' }}"></i><span>{{ $tp }}</span><b>{{ $n }}</b></button>
            @endforeach
          </div>

          @if($gsBulan->count())
          <div class="gsi-side-h">Aktivitas 6 Bulan</div>
          <div class="gsi-chart" aria-label="Jumlah dokumentasi per bulan">
            @foreach($gsBulan as $b)
              <div class="gsi-col" title="{{ $b['label'] }}: {{ $b['total'] }} dokumentasi">
                <span class="gsi-col-v">{{ $b['total'] }}</span>
                <span class="gsi-col-bar"><i style="--h: {{ round($b['total'] / $gsMaxBar * 100) }}%"></i></span>
                <span class="gsi-col-l">{{ $b['label'] }}</span>
              </div>
            @endforeach
          </div>
          @endif
        </aside>

        <main class="gsi-main">
          {{-- KPI --}}
          <div class="gsi-kpis">
            <div class="gsi-kpi"><i class="bi bi-collection-fill"></i><div><b data-count="{{ $gsStats['total'] }}">0</b><span>Total Dokumentasi</span></div></div>
            <div class="gsi-kpi"><i class="bi bi-calendar2-check-fill"></i><div><b data-count="{{ $gsStats['bulanIni'] }}">0</b><span>Kegiatan Bulan Ini</span></div></div>
            <div class="gsi-kpi"><i class="bi bi-tags-fill"></i><div><b data-count="{{ $gsCount->count() }}">0</b><span>Topik Kegiatan</span></div></div>
            <div class="gsi-kpi"><i class="bi bi-clock-history"></i><div><b class="gsi-kpi-s">{{ $gsLast }}</b><span>Pembaruan Terakhir</span></div></div>
          </div>

          {{-- Konsol query --}}
          <div class="gsi-console" aria-live="polite">
            <span class="gsi-prompt">fst@sigal:~$</span>
            <code id="gsiQuery"></code><i class="gsi-caret"></i>
            <span class="gsi-res" id="gsiRes"></span>
          </div>

          {{-- Toolbar --}}
          <div class="gsi-tools">
            <span class="gsi-shown">Menampilkan <b id="gsiShown">{{ $gsRecs->count() }}</b> rekaman</span>
            <div class="gsi-view" role="group" aria-label="Tampilan">
              <button type="button" class="is-on" data-view="grid" aria-label="Tampilan grid"><i class="bi bi-grid-fill"></i> Grid</button>
              <button type="button" data-view="table" aria-label="Tampilan tabel"><i class="bi bi-table"></i> Tabel</button>
            </div>
          </div>

          <div class="gsi-thead"><span>Foto</span><span>ID</span><span>Judul Kegiatan</span><span>Topik</span><span>Tanggal</span></div>
          <div class="gsi-grid is-loading" id="gsiGrid">
            @foreach($gsRecs as $i => $r)
              <button type="button" class="gsi-rec" style="--d: {{ $i }}" data-i="{{ $i }}" data-topic="{{ $r['topik'] }}" data-title="{{ \Illuminate\Support\Str::lower($r['judul']) }}">
                <span class="gsi-thumb">
                  @if($r['img'])
                    <img src="{{ $r['img'] }}" alt="{{ $r['judul'] }}" loading="lazy">
                  @else
                    <span class="gsi-noimg"><i class="bi bi-camera-fill"></i></span>
                  @endif
                  <span class="gsi-id">{{ $r['id'] }}</span>
                </span>
                <span class="gsi-id-c">{{ $r['id'] }}</span>
                <span class="gsi-info">
                  <span class="gsi-tag"><i class="bi {{ $gsIcons[$r['topik']] ?? 'bi-camera' }}"></i> {{ $r['topik'] }}</span>
                  <span class="gsi-title">{{ $r['judul'] }}</span>
                  <span class="gsi-desc">{{ \Illuminate\Support\Str::limit($r['desc'], 95) }}</span>
                  <span class="gsi-meta"><span><i class="bi bi-calendar3"></i> {{ $r['tgl'] }}</span><span class="gsi-ok"><i class="bi bi-patch-check-fill"></i> Terverifikasi</span></span>
                </span>
                <span class="gsi-tag-c">{{ $r['topik'] }}</span>
                <span class="gsi-date-c">{{ $r['tgl'] }}</span>
              </button>
            @endforeach
          </div>
          <div class="gsi-empty" id="gsiEmpty" hidden><i class="bi bi-database-x"></i> 0 rekaman — tidak ada dokumentasi yang cocok.</div>
        </main>
      </div>

      {{-- Panel detail rekaman --}}
      <div class="gsi-drawer" id="gsiDrawer" aria-hidden="true">
        <div class="gsi-dr-head">
          <span><i class="bi bi-file-earmark-image"></i> Detail Rekaman <b id="gsiDrId"></b></span>
          <button type="button" class="gsi-dr-x" id="gsiDrClose" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="gsi-dr-img" id="gsiDrImg"></div>
        <div class="gsi-dr-body">
          <span class="gsi-tag" id="gsiDrTag"></span>
          <h4 id="gsiDrTitle"></h4>
          <p id="gsiDrDesc"></p>
          <table class="gsi-dr-meta">
            <tr><th>ID</th><td id="gsiDrMId"></td></tr>
            <tr><th>Topik</th><td id="gsiDrMTopic"></td></tr>
            <tr><th>Tanggal</th><td id="gsiDrMDate"></td></tr>
            <tr><th>Status</th><td><span class="gsi-ok"><i class="bi bi-patch-check-fill"></i> Terverifikasi</span></td></tr>
          </table>
          <a href="#" class="gsi-dr-link" id="gsiDrLink">Buka Halaman Dokumentasi <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
      <div class="gsi-scrim" id="gsiScrim"></div>
    </div>
    <script type="application/json" id="gsiData">{!! json_encode($gsRecs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @else
      <div class="text-center py-5 bg-white rounded-4 border">
        <i class="bi bi-images fs-1 text-muted d-block mb-2"></i>
        <p class="text-muted mb-0">Belum ada dokumentasi foto yang diunggah.</p>
      </div>
    @endif
  </div>
</section>

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/galeri-si.css') }}?v={{ filemtime(public_path('frontend/css/galeri-si.css')) }}">
@endpush

@push('scripts')
<script>
(function () {
  var app = document.getElementById('gsiApp');
  if (!app) return;
  var $ = function (id) { return document.getElementById(id); };
  var data = JSON.parse($('gsiData').textContent);
  var grid = $('gsiGrid'), recs = [].slice.call(grid.querySelectorAll('.gsi-rec'));
  var qEl = $('gsiQuery'), resEl = $('gsiRes'), shownEl = $('gsiShown'), emptyEl = $('gsiEmpty');
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var topic = '*', term = '', typeTimer = null, booted = false;

  // jam sinkron
  function clock() { var d = new Date(); $('gsiClock').textContent = ('0' + d.getHours()).slice(-2) + ':' + ('0' + d.getMinutes()).slice(-2); }
  clock(); setInterval(clock, 30000);

  function esc(s) { return String(s).replace(/'/g, "''"); }
  function buildQuery() {
    var w = [];
    if (topic !== '*') w.push("topik = '" + esc(topic) + "'");
    if (term) w.push("judul LIKE '%" + esc(term) + "%'");
    return 'SELECT * FROM galeri' + (w.length ? ' WHERE ' + w.join(' AND ') : '') + ' ORDER BY tanggal DESC;';
  }
  function typeQuery(text, done) {
    clearTimeout(typeTimer);
    resEl.textContent = '';
    if (reduce) { qEl.textContent = text; done(); return; }
    var i = 0; qEl.textContent = '';
    (function step() {
      i = Math.min(text.length, i + 2);
      qEl.textContent = text.slice(0, i);
      if (i < text.length) typeTimer = setTimeout(step, 14); else typeTimer = setTimeout(done, 120);
    })();
  }

  function apply() {
    var n = 0;
    recs.forEach(function (el) {
      var ok = (topic === '*' || el.dataset.topic === topic) && (!term || el.dataset.title.indexOf(term.toLowerCase()) !== -1);
      el.hidden = !ok;
      if (ok) { el.style.setProperty('--d', n); n++; }
    });
    return n;
  }
  function run() {
    var t0 = performance.now();
    grid.classList.add('is-loading');
    typeQuery(buildQuery(), function () {
      var n = apply();
      grid.classList.remove('is-loading');
      grid.classList.remove('is-in'); void grid.offsetWidth; grid.classList.add('is-in');
      shownEl.textContent = n;
      emptyEl.hidden = n > 0;
      resEl.textContent = n + ' baris · ' + ((performance.now() - t0) / 1000 * 0.02 + 0.003).toFixed(3) + ' dtk';
    });
  }

  // filter topik
  $('gsiTopics').addEventListener('click', function (e) {
    var b = e.target.closest('.gsi-topic'); if (!b) return;
    [].forEach.call(this.querySelectorAll('.gsi-topic'), function (x) { x.classList.toggle('is-on', x === b); });
    topic = b.dataset.topic; run();
  });
  // pencarian
  var st = null;
  $('gsiSearch').addEventListener('input', function () {
    var v = this.value.trim(); clearTimeout(st);
    st = setTimeout(function () { term = v; run(); }, 250);
  });
  // grid / tabel
  [].forEach.call(app.querySelectorAll('.gsi-view button'), function (b) {
    b.addEventListener('click', function () {
      [].forEach.call(app.querySelectorAll('.gsi-view button'), function (x) { x.classList.toggle('is-on', x === b); });
      app.classList.toggle('is-table', b.dataset.view === 'table');
    });
  });

  // panel detail
  var drawer = $('gsiDrawer'), lastFocus = null;
  function openRec(i) {
    var r = data[i]; if (!r) return;
    lastFocus = document.activeElement;
    $('gsiDrId').textContent = r.id; $('gsiDrMId').textContent = r.id;
    $('gsiDrTitle').textContent = r.judul; $('gsiDrDesc').textContent = r.desc || '-';
    $('gsiDrTag').textContent = r.topik; $('gsiDrMTopic').textContent = r.topik; $('gsiDrMDate').textContent = r.tgl;
    $('gsiDrLink').href = r.href;
    var box = $('gsiDrImg'); box.innerHTML = '';
    if (r.img) { var im = new Image(); im.src = r.img; im.alt = r.judul; box.appendChild(im); }
    else box.innerHTML = '<span class="gsi-noimg"><i class="bi bi-camera-fill"></i></span>';
    app.classList.add('has-drawer'); drawer.setAttribute('aria-hidden', 'false');
    resEl.textContent = ''; qEl.textContent = "SELECT * FROM galeri WHERE id = '" + r.id + "';";
    setTimeout(function () { $('gsiDrClose').focus(); }, 50);
  }
  function closeRec() {
    if (!app.classList.contains('has-drawer')) return;
    app.classList.remove('has-drawer'); drawer.setAttribute('aria-hidden', 'true');
    qEl.textContent = buildQuery();
    if (lastFocus) lastFocus.focus();
  }
  grid.addEventListener('click', function (e) { var b = e.target.closest('.gsi-rec'); if (b) openRec(+b.dataset.i); });
  $('gsiDrClose').addEventListener('click', closeRec);
  $('gsiScrim').addEventListener('click', closeRec);
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeRec(); });

  // animasi masuk: hitung KPI, grafik tumbuh, query dijalankan
  function countUp() {
    [].forEach.call(app.querySelectorAll('[data-count]'), function (el) {
      var to = +el.dataset.count, t0 = performance.now(), dur = reduce ? 1 : 1100;
      (function f() {
        var p = Math.max(0, Math.min(1, (performance.now() - t0) / dur));
        el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
        if (p < 1) requestAnimationFrame(f);
      })();
    });
  }
  function boot() {
    if (booted) return; booted = true;
    app.classList.add('is-booted');
    countUp(); run();
  }
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (en) { if (en[0].isIntersecting) { boot(); io.disconnect(); } }, { threshold: 0.2 });
    io.observe(app);
  } else boot();
})();
</script>
@endpush
