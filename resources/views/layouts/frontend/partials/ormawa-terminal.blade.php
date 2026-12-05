{{-- Section Kemahasiswaan — terminal (kiri) mengetik perintah, viewer (kanan) menampilkan hasilnya --}}
@php
  $os = $organisasiSetting ?? null;
  $host = $os?->terminal_host ?: 'ormawa@fst-uis';
  $orgs = $organisasis ?? collect();
  $prestasiItems = $prestasiMahasiswas ?? collect();
  $plain = fn ($html) => trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $html))));

  $orgItems = $orgs->map(function ($org) use ($plain) {
      $name = $org->singkatan ?: $org->nama_organisasi;
      return [
          'type' => 'ormawa',
          'cmd' => 'cat ormawa/' . $org->handle . '.md',
          'out' => 'rendered ' . $name . ' — ' . ($org->kategori ?: 'Ormawa'),
          'path' => '~/ormawa/' . $org->handle . '.md',
          'title' => $name,
          'sub' => $org->singkatan ? $org->nama_organisasi : null,
          'badge' => $org->kategori ?: 'Organisasi Mahasiswa',
          'rank' => null,
          'img' => $org->cover_url,
          'logo' => $org->logo_url,
          'initial' => strtoupper(mb_substr($name, 0, 2)),
          'icon' => 'bi-people-fill',
          'desc' => \Illuminate\Support\Str::limit($plain($org->tagline ? rtrim($org->tagline, '.!? ') . '. ' . $org->deskripsi : ($org->deskripsi ?: $org->visi)) ?: 'Organisasi mahasiswa Fakultas Sains dan Teknologi.', 230),
          'tags' => array_slice($org->tech_list, 0, 5),
          'meta' => array_values(array_filter([
              $org->nama_ketua ? ['bi-person-badge', 'Ketua: ' . $org->nama_ketua] : null,
              $org->jumlah_anggota ? ['bi-people', $org->jumlah_anggota . ' anggota'] : null,
              $org->images->count() ? ['bi-images', $org->images->count() . ' foto kegiatan'] : null,
          ])),
          'url' => route('homepage.organisasi.detail', $org->slug ?: $org->id),
          'cta' => 'Lihat profil',
      ];
  });

  $presItems = $prestasiItems->map(function ($p) use ($plain) {
      $slug = \Illuminate\Support\Str::limit(\Illuminate\Support\Str::slug($p->judul_prestasi), 30, '');
      return [
          'type' => 'prestasi',
          'cmd' => './prestasi --show ' . $slug,
          'out' => 'achievement unlocked — ' . trim(($p->peringkat ? $p->peringkat . ' · ' : '') . $p->tingkat),
          'path' => '~/prestasi/' . $slug . '.json',
          'title' => $p->judul_prestasi,
          'sub' => $p->nama_mahasiswa . ($p->prodi ? ' · ' . $p->prodi : ''),
          'badge' => $p->tingkat,
          'rank' => $p->peringkat,
          'img' => $p->foto ? asset('storage/' . $p->foto) : null,
          'logo' => null,
          'initial' => null,
          'icon' => 'bi-trophy-fill',
          'desc' => \Illuminate\Support\Str::limit($plain($p->deskripsi), 230),
          'tags' => [],
          'meta' => array_values(array_filter([
              $p->penyelenggara ? ['bi-building', $p->penyelenggara] : null,
              $p->tahun ? ['bi-calendar3', $p->tahun] : null,
          ])),
          'url' => route('homepage.prestasi.detail', $p->slug),
          'cta' => 'Detail prestasi',
      ];
  });

  // Selang-seling ormawa & prestasi agar terminal terasa hidup
  $items = collect();
  for ($i = 0; $i < max($orgItems->count(), $presItems->count()); $i++) {
      if (isset($orgItems[$i])) $items->push($orgItems[$i]);
      if (isset($presItems[$i])) $items->push($presItems[$i]);
  }

  $rawJudul = $os?->judul ?: 'Komunitas, Himpunan & Inovator Muda FST';
  $highlight = $os?->judul_highlight ?: (!$os?->judul ? 'Inovator Muda' : null);
  $judulHtml = (!empty($highlight) && str_contains($rawJudul, $highlight))
      ? str_replace(e($highlight), '<span class="ot-hl">' . e($highlight) . '</span>', e($rawJudul))
      : e($rawJudul);
  $desc = strip_tags($os?->deskripsi ?: 'Himpunan program studi, badan eksekutif, dan komunitas teknologi tempat mahasiswa FST belajar, berkompetisi, dan membangun proyek nyata.');
  $ctaUrl = !empty($os?->tombol_url) ? $os->tombol_url : route('homepage.organisasi');
@endphp

<section class="ot-section" id="organisasi-mahasiswa">
  <div class="ot-bg" aria-hidden="true"></div>
  <div class="container position-relative">
    <div class="row g-4 g-xl-5 align-items-stretch">

      {{-- ── KIRI: Terminal ── --}}
      <div class="col-lg-5 d-flex flex-column" data-aos="fade-right">
        <div class="ot-term" id="otTerm">
          <div class="ot-bar">
            <span class="ot-dots"><i></i><i></i><i></i></span>
            <span class="ot-bar-title"><i class="bi bi-terminal"></i> {{ $host }}: ~/kemahasiswaan — bash</span>
          </div>
          <div class="ot-term-body">
            <div class="ot-intro">
              <div class="ot-line"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-cmd">whoami</span></div>
              <div class="ot-out"><span class="ot-badge"><span class="ot-pulse"></span>{{ $os?->badge_teks ?: 'ORGANISASI MAHASISWA · FST UIS' }}</span></div>

              <div class="ot-line"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-cmd">cat README.md</span></div>
              <div class="ot-out">
                <h2 class="ot-title">{!! nl2br($judulHtml) !!}</h2>
                <p class="ot-desc">{{ $desc }}</p>
              </div>
            </div>

            <div class="ot-log" id="otLog" aria-live="polite">
              @if($items->isEmpty())
                <div class="ot-entry">
                  <div class="ot-line"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-cmd">ls ./ormawa ./prestasi</span></div>
                  <div class="ot-res ot-dim">total 0</div>
                </div>
              @endif
            </div>

            <div class="ot-line ot-live"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-cmd" id="otLive"></span><span class="ot-caret"></span></div>
          </div>
        </div>

        <div class="ot-actions">
          <a href="{{ $ctaUrl }}" class="ot-btn">
            <span class="ot-btn-pr">$</span> {{ $os?->tombol_teks ?: 'Jelajahi Semua Organisasi' }} <i class="bi bi-arrow-right"></i>
          </a>
          <a href="{{ route('homepage.prestasi') }}" class="ot-btn ot-btn-ghost"><i class="bi bi-trophy"></i> Prestasi</a>
        </div>
        <span class="ot-hint"><i class="bi bi-cursor"></i> {{ $os?->hint_teks ?: 'Klik nama file di panel kanan untuk menjalankan perintahnya' }}</span>
      </div>

      {{-- ── KANAN: Viewer output ── --}}
      <div class="col-lg-7" data-aos="fade-left">
        <div class="ot-ide" id="otIde">
          <div class="ot-tabs" role="tablist">
            <button type="button" class="ot-tab is-active" data-filter="*"><i class="bi bi-folder2-open"></i> all</button>
            @if($orgItems->count())
              <button type="button" class="ot-tab" data-filter="ormawa"><i class="bi bi-people"></i> ormawa <small>{{ $orgItems->count() }}</small></button>
            @endif
            @if($presItems->count())
              <button type="button" class="ot-tab" data-filter="prestasi"><i class="bi bi-trophy"></i> prestasi <small>{{ $presItems->count() }}</small></button>
            @endif
          </div>

          @if($items->count())
            <div class="ot-view" id="otView">
              @foreach($items as $i => $it)
                <article class="ot-slide {{ $i === 0 ? 'is-active' : '' }}" data-type="{{ $it['type'] }}" data-cmd="{{ $it['cmd'] }}" data-out="{{ $it['out'] }}">
                  <div class="ot-media">
                    @if($it['img'])
                      <img class="ot-media-img" src="{{ $it['img'] }}" alt="{{ $it['title'] }}" loading="lazy">
                    @else
                      <div class="ot-media-img ot-media-empty"><i class="bi {{ $it['icon'] }}"></i></div>
                    @endif
                    <span class="ot-type ot-type-{{ $it['type'] }}"><i class="bi {{ $it['icon'] }}"></i> {{ $it['type'] }}</span>
                    @if($it['rank'])<span class="ot-rank"><i class="bi bi-award-fill"></i> {{ $it['rank'] }}</span>@endif
                    @if($it['type'] === 'ormawa')
                      <span class="ot-logo">
                        @if($it['logo'])<img src="{{ $it['logo'] }}" alt="Logo {{ $it['title'] }}" loading="lazy">@else{{ $it['initial'] }}@endif
                      </span>
                    @endif
                  </div>
                  <div class="ot-sb">
                    <div class="ot-path" style="--d:0"><i class="bi bi-file-earmark-code"></i> {{ $it['path'] }}</div>
                    <span class="ot-kat" style="--d:1">{{ $it['badge'] }}</span>
                    <h3 class="ot-name" style="--d:2">{{ $it['title'] }}</h3>
                    @if($it['sub'])<div class="ot-fullname" style="--d:3">{{ $it['sub'] }}</div>@endif
                    @if($it['desc'])<p class="ot-text" style="--d:4">{{ $it['desc'] }}</p>@endif
                    @if(count($it['tags']))
                      <div class="ot-chips" style="--d:5">@foreach($it['tags'] as $t)<span>{{ $t }}</span>@endforeach</div>
                    @endif
                    <div class="ot-foot" style="--d:6">
                      @foreach($it['meta'] as $m)<span><i class="bi {{ $m[0] }}"></i> {{ $m[1] }}</span>@endforeach
                      <a href="{{ $it['url'] }}" class="ot-open">{{ $it['cta'] }} <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                  </div>
                </article>
              @endforeach
            </div>

            <div class="ot-files" id="otFiles">
              @foreach($items as $i => $it)
                <button type="button" class="ot-file {{ $i === 0 ? 'is-active' : '' }}" data-i="{{ $i }}" data-type="{{ $it['type'] }}" title="{{ $it['cmd'] }}">
                  <span class="ot-file-th">
                    @if($it['img'])<img src="{{ $it['img'] }}" alt="" loading="lazy">@else<i class="bi {{ $it['icon'] }}"></i>@endif
                  </span>
                  <span class="ot-file-nm">{{ \Illuminate\Support\Str::limit($it['title'], 22) }}</span>
                </button>
              @endforeach
            </div>
          @else
            <div class="ot-empty">
              <code><span class="ot-pr">{{ $host }}<b>:~$</b></span> ls ./ormawa ./prestasi</code>
              <code class="ot-dim">total 0 — data organisasi & prestasi belum ditambahkan.</code>
            </div>
          @endif

          <div class="ot-status">
            <span class="ot-st-main"><i class="bi bi-git"></i> main</span>
            <span><i class="bi bi-people"></i> {{ $orgItems->count() }} ormawa</span>
            <span><i class="bi bi-trophy"></i> {{ $presItems->count() }} prestasi</span>
            <span class="ms-auto ot-nav">
              <button type="button" id="otPrev" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
              <button type="button" id="otPause" aria-label="Jeda / lanjut"><i class="bi bi-pause-fill"></i></button>
              <span id="otPos">{{ $items->count() ? 1 : 0 }}/{{ $items->count() }}</span>
              <button type="button" id="otNext" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
            </span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

@push('styles')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&display=swap">
<link rel="stylesheet" href="{{ asset('frontend/css/ormawa-terminal.css') }}?v={{ filemtime(public_path('frontend/css/ormawa-terminal.css')) }}">
@endpush

@push('scripts')
<script>
(function () {
  var root = document.getElementById('organisasi-mahasiswa');
  if (!root) return;
  var term = document.getElementById('otTerm');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var slides = [].slice.call(root.querySelectorAll('.ot-slide'));
  var files = [].slice.call(root.querySelectorAll('.ot-file'));
  var log = document.getElementById('otLog');
  var live = document.getElementById('otLive');
  var stripEl = document.getElementById('otFiles');
  var posEl = document.getElementById('otPos');
  var pauseBtn = document.getElementById('otPause');
  var promptHtml = term.querySelector('.ot-pr').outerHTML;

  var order = slides.map(function (_, i) { return i; });
  var pos = 0, gen = 0, paused = false, hover = false, started = false;

  function sleep(ms, g) { return new Promise(function (r) { setTimeout(function () { r(g === gen); }, ms); }); }
  async function dwell(ms, g) {
    var t = 0;
    while (t < ms) {
      if (!(await sleep(100, g))) return false;
      if (!paused && !hover) t += 100;
    }
    return true;
  }

  function activate(i) {
    slides.forEach(function (s, k) { if (k !== i) s.classList.remove('is-active'); });
    var s = slides[i];
    s.classList.remove('is-active'); void s.offsetWidth; s.classList.add('is-active');
    files.forEach(function (f, k) { f.classList.toggle('is-active', k === i); });
    posEl.textContent = (order.indexOf(i) + 1) + '/' + order.length;
    var f = files[i];
    if (f && stripEl) stripEl.scrollTo({ left: f.offsetLeft - stripEl.clientWidth / 2 + f.clientWidth / 2, behavior: reduce ? 'auto' : 'smooth' });
  }

  function pushLog(cmd, out) {
    var e = document.createElement('div');
    e.className = 'ot-entry';
    e.innerHTML = '<div class="ot-line">' + promptHtml + ' <span class="ot-cmd"></span></div><div class="ot-res"><span class="ot-ok">✔</span> <span></span></div>';
    e.querySelector('.ot-cmd').textContent = cmd;
    e.querySelector('.ot-res span:last-child').textContent = out;
    log.appendChild(e);
    while (log.children.length > 3) log.removeChild(log.firstChild);
  }

  async function run(i, g) {
    var s = slides[i], cmd = s.dataset.cmd;
    live.textContent = '';
    if (!reduce) {
      for (var k = 1; k <= cmd.length; k++) {
        live.textContent = cmd.slice(0, k);
        if (!(await sleep(28 + Math.random() * 42, g))) return false;
      }
      if (!(await sleep(260, g))) return false;
    }
    live.textContent = '';
    pushLog(cmd, s.dataset.out);
    activate(i);
    return true;
  }

  async function loop(g) {
    while (g === gen && order.length) {
      if (!(await run(order[pos], g))) return;
      if (!(await dwell(reduce ? 7000 : 5200, g))) return;
      pos = (pos + 1) % order.length;
    }
  }

  function restart(p) {
    gen++;
    pos = ((p % order.length) + order.length) % order.length;
    loop(gen);
  }

  // Intro: whoami + README diketik sekali
  async function intro() {
    var steps = [].slice.call(term.querySelectorAll('.ot-intro > *'));
    if (reduce) return;
    term.classList.add('ot-anim');
    for (var i = 0; i < steps.length; i++) {
      var el = steps[i];
      el.classList.add('is-shown');
      var cmd = el.classList.contains('ot-line') && el.querySelector('.ot-cmd');
      if (!cmd) { await sleep(240, gen); continue; }
      var text = cmd.textContent;
      cmd.textContent = '';
      for (var k = 1; k <= text.length; k++) { cmd.textContent = text.slice(0, k); await sleep(40 + Math.random() * 40, gen); }
      await sleep(200, gen);
    }
  }

  async function start() {
    if (started) return;
    started = true;
    if (!reduce) term.querySelectorAll('.ot-intro > *').forEach(function (el) { el.classList.remove('is-shown'); });
    await intro();
    if (slides.length && gen === 0) restart(0);
  }

  if (!reduce) term.classList.add('ot-anim');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (en) {
      if (en[0].isIntersecting) { io.disconnect(); start(); }
    }, { threshold: 0.3 });
    io.observe(term);
  } else {
    start();
  }

  if (!slides.length) return;

  files.forEach(function (f) {
    f.addEventListener('click', function () {
      var i = parseInt(this.dataset.i, 10);
      var p = order.indexOf(i);
      if (p < 0) return;
      paused = false; pauseBtn.innerHTML = '<i class="bi bi-pause-fill"></i>';
      started = true;
      restart(p);
    });
  });
  document.getElementById('otPrev').addEventListener('click', function () { started = true; restart(pos - 1); });
  document.getElementById('otNext').addEventListener('click', function () { started = true; restart(pos + 1); });
  pauseBtn.addEventListener('click', function () {
    paused = !paused;
    this.innerHTML = paused ? '<i class="bi bi-play-fill"></i>' : '<i class="bi bi-pause-fill"></i>';
  });
  var view = document.getElementById('otView');
  view.addEventListener('mouseenter', function () { hover = true; });
  view.addEventListener('mouseleave', function () { hover = false; });

  root.querySelectorAll('.ot-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      root.querySelectorAll('.ot-tab').forEach(function (t) { t.classList.remove('is-active'); });
      this.classList.add('is-active');
      var f = this.dataset.filter;
      order = slides.map(function (_, i) { return i; }).filter(function (i) { return f === '*' || slides[i].dataset.type === f; });
      files.forEach(function (b) { b.hidden = !(f === '*' || b.dataset.type === f); });
      started = true;
      restart(0);
    });
  });
})();
</script>
@endpush
