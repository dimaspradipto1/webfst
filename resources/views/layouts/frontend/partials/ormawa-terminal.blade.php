{{-- Section Prestasi Mahasiswa — terminal (kiri) mengetik perintah, viewer (kanan) menampilkan hasilnya --}}
@php
  $os = $organisasiSetting ?? null;
  $host = $os?->terminal_host ?: 'prestasi@fst-uis';
  $orgs = $organisasis ?? collect();
  $prestasiItems = $prestasiMahasiswas ?? collect();
  // Tag HTML diganti spasi agar kata dari paragraf/baris berbeda tidak menempel
  $plain = fn ($html) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(preg_replace('/<[^>]+>/', ' $0 ', (string) $html)))));
  $q = fn ($t) => '"' . \Illuminate\Support\Str::limit(str_replace('"', "'", $t), 44) . '"';

  // Ormawa kini punya section sendiri (lini produksi); terminal khusus prestasi
  $orgItems = collect();

  $presItems = $prestasiItems->map(function ($p) use ($plain, $q) {
      $slug = \Illuminate\Support\Str::limit(\Illuminate\Support\Str::slug($p->judul_prestasi), 30, '');
      return [
          'type' => 'prestasi',
          'cmd' => './prestasi --show ' . $q($p->judul_prestasi),
          'lines' => array_values(array_filter([
              ['prestasi', $p->judul_prestasi],
              ['mahasiswa', $p->nama_mahasiswa],
              $p->prodi ? ['prodi', $p->prodi] : null,
              ['tingkat', trim($p->tingkat . ($p->peringkat ? ' · ' . $p->peringkat : ''))],
              $p->penyelenggara ? ['event', trim($p->penyelenggara, ' .')] : null,
              $p->tahun ? ['tahun', $p->tahun] : null,
          ])),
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
          'url' => $p->sosmed['url'] ?? route('homepage.prestasi.detail', $p->slug),
          'cta' => $p->sosmed['label'] ?? 'Detail prestasi',
          'cta_icon' => $p->sosmed['icon'] ?? null,
      ];
  });

  // Selang-seling ormawa & prestasi agar terminal terasa hidup
  $items = collect();
  for ($i = 0; $i < max($orgItems->count(), $presItems->count()); $i++) {
      if (isset($orgItems[$i])) $items->push($orgItems[$i]);
      if (isset($presItems[$i])) $items->push($presItems[$i]);
  }

  $judulHtml = 'Jejak Juara <span class="ot-hl">Mahasiswa FST</span>';
  $desc = 'Capaian mahasiswa FST di kompetisi regional, nasional, dan internasional — diketik, dijalankan, lalu ditampilkan di panel kanan.';
@endphp

<section class="ot-section" id="prestasi-mahasiswa" data-layout="prestasi">
  <span id="prestasi" class="ot-anchor" aria-hidden="true"></span>
  <div class="ot-bg" aria-hidden="true"></div>
  <div class="container position-relative">
    <div class="ot-head text-center" data-aos="fade-up">
      <span class="ot-head-label"><i class="bi bi-trophy-fill"></i> Kebanggaan Kampus</span>
      <h2 class="ot-head-title">Prestasi Gemilang <em>Mahasiswa FST</em></h2>
      <span class="ot-head-line"></span>
      <p class="ot-head-desc">Bukti dedikasi, keunggulan riset, dan daya saing mahasiswa Fakultas Sains dan Teknologi (FST) di berbagai kompetisi ilmiah, dan kejuaraan.</p>
    </div>
    <div class="row g-4 g-xl-5 align-items-stretch">

      {{-- ── KIRI: Terminal ── --}}
      <div class="col-lg-5" data-aos="fade-right">
       <div class="ot-left">
        <div class="ot-term" id="otTerm">
          <div class="ot-bar">
            <span class="ot-dots"><i></i><i></i><i></i></span>
            <span class="ot-bar-title"><i class="bi bi-terminal"></i> {{ $host }}: ~/prestasi-mahasiswa — bash</span>
          </div>
          <div class="ot-term-body">
            <div class="ot-intro">
              <div class="ot-line"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-cmd">whoami</span></div>
              <div class="ot-out"><span class="ot-badge"><span class="ot-pulse"></span>HALL OF FAME · FST UIS</span></div>

              <div class="ot-line"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-cmd">cat README.md</span></div>
              <div class="ot-out">
                <h2 class="ot-title">{!! nl2br($judulHtml) !!}</h2>
                <p class="ot-desc">{{ $desc }}</p>
              </div>
            </div>

            <div class="ot-log" id="otLog" aria-live="polite">
              @if($items->isEmpty())
                <div class="ot-entry">
                  <div class="ot-line"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-cmd">ls ./prestasi</span></div>
                  <div class="ot-res ot-dim">total 0</div>
                </div>
              @endif
            </div>

            <div class="ot-line ot-live"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-cmd" id="otLive"></span><span class="ot-caret"></span></div>
          </div>
        </div>

       </div>
      </div>

      {{-- ── KANAN: Viewer output ── --}}
      <div class="col-lg-7" data-aos="fade-left">
        <div class="ot-ide" id="otIde">
          <div class="ot-tabs" role="tablist">
            <button type="button" class="ot-tab is-active" data-filter="*"><i class="bi bi-folder2-open"></i> all</button>
            @if($presItems->count())
              <button type="button" class="ot-tab" data-filter="prestasi"><i class="bi bi-trophy"></i> prestasi <small>{{ $presItems->count() }}</small></button>
            @endif
          </div>

          @if($items->count())
            <div class="ot-view" id="otView">
              @foreach($items as $i => $it)
                <article class="ot-slide {{ $i === 0 ? 'is-active' : '' }}" data-type="{{ $it['type'] }}" data-cmd="{{ $it['cmd'] }}" data-out="{{ $it['out'] }}" data-lines='@json($it['lines'])'>
                  <div class="ot-media">
                    @if($it['img'])
                      <span class="ot-media-bg" style="background-image:url('{{ $it['img'] }}')"></span>
                      <img class="ot-media-img ot-zoomable" src="{{ $it['img'] }}" alt="{{ $it['title'] }}" loading="lazy">
                      <button type="button" class="ot-zoom-btn" aria-label="Perbesar gambar"><i class="bi bi-zoom-in"></i></button>
                    @else
                      <div class="ot-media-img ot-media-empty"><i class="bi {{ $it['icon'] }}"></i></div>
                    @endif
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
                      <a href="{{ $it['url'] }}" class="ot-open" @if(!empty($it['cta_icon'])) target="_blank" rel="noopener" @endif>@if(!empty($it['cta_icon']))<i class="bi {{ $it['cta_icon'] }}"></i> @endif{{ $it['cta'] }} <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                  </div>
                </article>
              @endforeach
            </div>

          @else
            <div class="ot-empty">
              <code><span class="ot-pr">{{ $host }}<b>:~$</b></span> ls ./prestasi</code>
              <code class="ot-dim">total 0 — data prestasi belum ditambahkan.</code>
            </div>
          @endif

          <div class="ot-status">
            <span class="ot-st-main"><i class="bi bi-git"></i> main</span>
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


      <div class="col-12 text-center" data-aos="fade-up">
        <div class="ot-actions justify-content-center">
          <a href="{{ route('homepage.prestasi') }}" class="ot-btn">
            <span class="ot-btn-pr">$</span> Lihat Semua Prestasi <i class="bi bi-arrow-right"></i>
          </a>
        </div>
        <span class="ot-hint"><i class="bi bi-cursor"></i> Klik tombol di panel kanan untuk melihat detail prestasi</span>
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
  var root = document.getElementById('prestasi-mahasiswa');
  if (!root) return;
  var term = document.getElementById('otTerm');
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var slides = [].slice.call(root.querySelectorAll('.ot-slide'));
  var files = [].slice.call(root.querySelectorAll('.ot-file'));
  var log = document.getElementById('otLog');
  var live = document.getElementById('otLive');
  var liveLine = live.parentNode;
  var stripEl = document.getElementById('otFiles');
  var posEl = document.getElementById('otPos');
  var pauseBtn = document.getElementById('otPause');
  var promptHtml = term.querySelector('.ot-pr').outerHTML;

  var order = slides.map(function (_, i) { return i; });
  var pos = 0, gen = 0, paused = false, hover = false, started = false, zoomOpen = false;
  var TYPE_MIN = reduce ? 4 : 8, TYPE_RND = reduce ? 0 : 8;

  function sleep(ms, g) { return new Promise(function (r) { setTimeout(function () { r(g === gen); }, ms); }); }
  async function dwell(ms, g) {
    var t = 0;
    while (t < ms) {
      if (!(await sleep(100, g))) return false;
      if (!paused && !hover && !zoomOpen) t += 100;
    }
    return true;
  }
  function el(tag, cls, text) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (text != null) e.textContent = text;
    return e;
  }
  function scrollLog() { log.scrollTop = log.scrollHeight; }

  function activate(i) {
    slides.forEach(function (s, k) { if (k !== i) s.classList.remove('is-active'); });
    var s = slides[i];
    s.classList.remove('is-active'); void s.offsetWidth; s.classList.add('is-active');
    files.forEach(function (f, k) { f.classList.toggle('is-active', k === i); });
    posEl.textContent = (order.indexOf(i) + 1) + '/' + order.length;
    var f = files[i];
    if (f && stripEl) stripEl.scrollTo({ left: f.offsetLeft - stripEl.clientWidth / 2 + f.clientWidth / 2, behavior: reduce ? 'auto' : 'smooth' });
  }

  // 1 siklus: clear → ketik perintah → Enter → output data baris per baris → panel kanan render
  async function run(i, g) {
    var s = slides[i];
    var cmd = s.dataset.cmd;
    var lines = [];
    try { lines = JSON.parse(s.dataset.lines || '[]'); } catch (e) {}

    if (log.children.length) {
      log.classList.add('is-clearing');
      if (!(await sleep(120, g))) return false;
      log.innerHTML = '';
      log.classList.remove('is-clearing');
    }

    liveLine.hidden = false;
    live.textContent = '';
    for (var k = 1; k <= cmd.length; k++) {
      live.textContent = cmd.slice(0, k);
      if (!(await sleep(TYPE_MIN + Math.random() * TYPE_RND, g))) return false;
    }
    if (!(await sleep(reduce ? 60 : 120, g))) return false;

    // Enter
    liveLine.classList.add('is-enter');
    if (!(await sleep(90, g))) return false;
    liveLine.classList.remove('is-enter');
    liveLine.hidden = true;
    live.textContent = '';

    var entry = el('div', 'ot-entry');
    var cl = el('div', 'ot-line');
    cl.innerHTML = promptHtml + ' ';
    cl.appendChild(el('span', 'ot-cmd', cmd));
    cl.appendChild(el('span', 'ot-enter', '↵'));
    entry.appendChild(cl);
    log.appendChild(entry);

    // progress bar
    var prog = el('div', 'ot-res');
    entry.appendChild(prog);
    for (var p = 0; p <= 10; p++) {
      prog.textContent = 'fetching [' + '#'.repeat(p) + '.'.repeat(10 - p) + '] ' + (p * 10) + '%';
      scrollLog();
      if (!(await sleep(reduce ? 0 : 15, g))) return false;
    }

    // data baris per baris
    for (var n = 0; n < lines.length; n++) {
      var row = el('div', 'ot-kv');
      row.appendChild(el('span', 'ot-k', lines[n][0]));
      row.appendChild(el('span', 'ot-v', lines[n][1]));
      entry.appendChild(row);
      scrollLog();
      if (!(await sleep(reduce ? 0 : 45, g))) return false;
    }

    var ok = el('div', 'ot-res');
    ok.appendChild(el('span', 'ot-ok', '✔ '));
    ok.appendChild(document.createTextNode(s.dataset.out + '  →  panel kanan'));
    entry.appendChild(ok);
    scrollLog();
    activate(i);

    liveLine.hidden = false;
    return true;
  }

  async function loop(g) {
    while (g === gen && order.length) {
      var ok = false;
      try { ok = await run(order[pos], g); } catch (e) { ok = (g === gen); }
      if (!ok) return;
      if (!(await dwell(2600, g))) return;
      pos = (pos + 1) % order.length;
    }
  }

  function restart(p) {
    gen++;
    pos = ((p % order.length) + order.length) % order.length;
    liveLine.hidden = false;
    loop(gen);
  }

  // Intro: whoami + README diketik sekali
  async function intro() {
    if (reduce) return;
    var steps = [].slice.call(term.querySelectorAll('.ot-intro > *'));
    for (var i = 0; i < steps.length; i++) {
      var node = steps[i];
      node.classList.add('is-shown');
      var c = node.classList.contains('ot-line') && node.querySelector('.ot-cmd');
      if (!c) { await new Promise(function (r) { setTimeout(r, 120); }); continue; }
      var text = c.dataset.text || c.textContent;
      c.dataset.text = text;
      c.textContent = '';
      for (var k = 1; k <= text.length; k++) { c.textContent = text.slice(0, k); await new Promise(function (r) { setTimeout(r, 20); }); }
      await new Promise(function (r) { setTimeout(r, 200); });
    }
  }

  async function start() {
    if (started) return;
    started = true;
    try { await intro(); } catch (e) {}
    term.querySelectorAll('.ot-intro > *').forEach(function (n) { n.classList.add('is-shown'); });
    if (slides.length && gen === 0) restart(0);
  }

  if (!reduce) term.classList.add('ot-anim');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (en) {
      if (en[0].isIntersecting) { io.disconnect(); start(); }
    }, { threshold: 0.15 });
    io.observe(term);
  }
  // Cadangan: tetap jalan walau observer tidak terpicu
  setTimeout(start, 4000);

  if (!slides.length) return;

  function jump(p) {
    paused = false;
    pauseBtn.innerHTML = '<i class="bi bi-pause-fill"></i>';
    started = true;
    term.querySelectorAll('.ot-intro > *').forEach(function (n) { n.classList.add('is-shown'); });
    restart(p);
  }
  files.forEach(function (f) {
    f.addEventListener('click', function () {
      var p = order.indexOf(parseInt(this.dataset.i, 10));
      if (p >= 0) jump(p);
    });
  });
  document.getElementById('otPrev').addEventListener('click', function () { jump(pos - 1); });
  document.getElementById('otNext').addEventListener('click', function () { jump(pos + 1); });
  pauseBtn.addEventListener('click', function () {
    paused = !paused;
    this.innerHTML = paused ? '<i class="bi bi-play-fill"></i>' : '<i class="bi bi-pause-fill"></i>';
  });
  var view = document.getElementById('otView');
  view.addEventListener('mouseenter', function () { hover = true; });
  view.addEventListener('mouseleave', function () { hover = false; });

  // ── Lightbox zoom gambar prestasi ──
  var lb = document.createElement('div');
  lb.className = 'ot-lb';
  lb.innerHTML = '<div class="ot-lb-stage"><img alt=""></div>'
    + '<div class="ot-lb-bar"><button type="button" data-z="out" aria-label="Perkecil"><i class="bi bi-zoom-out"></i></button>'
    + '<span class="ot-lb-pct">100%</span>'
    + '<button type="button" data-z="in" aria-label="Perbesar"><i class="bi bi-zoom-in"></i></button>'
    + '<button type="button" data-z="reset" aria-label="Ukuran awal"><i class="bi bi-arrows-angle-contract"></i></button>'
    + '<button type="button" data-z="close" aria-label="Tutup"><i class="bi bi-x-lg"></i></button></div>'
    + '<div class="ot-lb-cap"></div>';
  document.body.appendChild(lb);
  var lbStage = lb.querySelector('.ot-lb-stage'), lbImg = lb.querySelector('img'), lbPct = lb.querySelector('.ot-lb-pct'), lbCap = lb.querySelector('.ot-lb-cap');
  var z = 1, tx = 0, ty = 0, drag = null, moved = false;
  function zApply() {
    if (z <= 1) { z = 1; tx = 0; ty = 0; }
    lbImg.style.transform = 'translate(' + tx + 'px,' + ty + 'px) scale(' + z + ')';
    lbPct.textContent = Math.round(z * 100) + '%';
    lb.classList.toggle('is-zoomed', z > 1);
  }
  function zSet(nz, cx, cy) {
    nz = Math.max(1, Math.min(5, nz));
    var r = lbStage.getBoundingClientRect();
    cx = (cx == null ? r.left + r.width / 2 : cx) - r.left - r.width / 2;
    cy = (cy == null ? r.top + r.height / 2 : cy) - r.top - r.height / 2;
    tx = cx - (cx - tx) * nz / z; ty = cy - (cy - ty) * nz / z; z = nz;
    zApply();
  }
  function lbOpen(src, cap) {
    lbImg.src = src; lbCap.textContent = cap || '';
    z = 1; zApply(); zoomOpen = true;
    lb.classList.add('is-open'); document.documentElement.style.overflow = 'hidden';
  }
  function lbClose() {
    lb.classList.remove('is-open'); zoomOpen = false; document.documentElement.style.overflow = '';
  }
  root.querySelectorAll('.ot-media').forEach(function (m) {
    var img = m.querySelector('.ot-zoomable');
    if (!img) return;
    m.classList.add('has-zoom');
    m.addEventListener('click', function (e) { if (e.target.closest('a')) return; lbOpen(img.currentSrc || img.src, img.alt); });
  });
  lb.querySelector('.ot-lb-bar').addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    var a = b.dataset.z;
    if (a === 'in') zSet(z * 1.5); else if (a === 'out') zSet(z / 1.5); else if (a === 'reset') { z = 1; zApply(); } else lbClose();
  });
  lbStage.addEventListener('wheel', function (e) { e.preventDefault(); zSet(z * (e.deltaY < 0 ? 1.2 : 1 / 1.2), e.clientX, e.clientY); }, { passive: false });
  lbStage.addEventListener('pointerdown', function (e) { drag = { x: e.clientX, y: e.clientY, tx: tx, ty: ty }; moved = false; lbStage.setPointerCapture(e.pointerId); });
  lbStage.addEventListener('pointermove', function (e) {
    if (!drag) return;
    var dx = e.clientX - drag.x, dy = e.clientY - drag.y;
    if (Math.abs(dx) + Math.abs(dy) > 4) moved = true;
    if (z > 1) { tx = drag.tx + dx; ty = drag.ty + dy; zApply(); }
  });
  lbStage.addEventListener('pointerup', function (e) {
    var wasDrag = moved; drag = null;
    if (wasDrag) return;
    if (e.target === lbImg) { if (z > 1) { z = 1; zApply(); } else zSet(2.5, e.clientX, e.clientY); }
    else lbClose();
  });
  document.addEventListener('keydown', function (e) {
    if (!zoomOpen) return;
    if (e.key === 'Escape') lbClose();
    else if (e.key === '+' || e.key === '=') zSet(z * 1.5);
    else if (e.key === '-') zSet(z / 1.5);
  });

  root.querySelectorAll('.ot-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      root.querySelectorAll('.ot-tab').forEach(function (t) { t.classList.remove('is-active'); });
      this.classList.add('is-active');
      var f = this.dataset.filter;
      order = slides.map(function (_, i) { return i; }).filter(function (i) { return f === '*' || slides[i].dataset.type === f; });
      files.forEach(function (b) { b.hidden = !(f === '*' || b.dataset.type === f); });
      jump(0);
    });
  });
})();
</script>
@endpush
