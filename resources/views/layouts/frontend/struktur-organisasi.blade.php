@extends('layouts.frontend.template')

@section('title', 'Struktur Organisasi — Fakultas Sains dan Teknologi')
@section('meta_description', 'Susunan pimpinan, ketua program studi, dan tata kelola organisasi Fakultas Sains dan Teknologi.')
@section('meta_keywords', 'struktur organisasi uis, pimpinan uis, ketua program studi, manajemen uis')

@section('content')

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="about-hero">
  <div class="container">
    <div class="about-hero-content" data-aos="fade-up" data-aos-duration="800">
      <h1 class="about-hero-title">
        Struktur <em>Organisasi</em>
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.tentang') }}">Profil</a>
        <span>/</span>
        <span class="active">Struktur Organisasi</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     STRUKTUR ORGANISASI SECTION
═══════════════════════════════════════════════ -->
<section class="section-bg-sand">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto">Tata Kelola Fakultas</div>
      <h2 class="section-title">Bagan <em>Kepemimpinan & Organisasi</em> Fakultas Sains dan Teknologi</h2>
      <div class="divider-line centered"></div>
      <p class="section-desc mx-auto">
        Tata kelola yang profesional, transparan, dan akuntabel di bawah pimpinan Pimpinan serta Ketua Program Studi Fakultas Sains dan Teknologi.
      </p>
    </div>

    <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
      <div class="col-lg-10">
        <div class="struktur-card text-center">
          @if(isset($struktur) && $struktur->url_struktur)
            <div class="so-board{{ count($hotspots) ? ' has-spots' : '' }}" id="soBoard">
              <img
                src="{{ asset($struktur->url_struktur) }}"
                alt="Bagan Struktur Organisasi Fakultas Sains dan Teknologi"
                class="so-board-img"
                id="soZoomImg"
                decoding="async"
              >
              <div class="so-dim" aria-hidden="true"></div>
              @foreach ($hotspots as $i => $h)
                <button type="button" class="so-spot" data-i="{{ $i }}"
                        style="left:{{ $h['x'] }}%;top:{{ $h['y'] }}%;width:{{ $h['w'] }}%;height:{{ $h['h'] }}%"
                        aria-label="{{ $h['nama'] }} — {{ trim(preg_replace('/\s+/', ' ', $h['jabatan'])) }}"></button>
              @endforeach
              <div class="so-lift" aria-hidden="true"></div>
              <div class="so-panel" id="soPanel" aria-hidden="true"></div>

              <div class="so-bar">
                @if (count($hotspots))
                  <span class="so-hint"><i class="bi bi-hand-index-thumb"></i>
                    <span class="d-none d-md-inline">Arahkan kursor / klik card untuk melihat detail</span>
                    <span class="d-md-none">Ketuk card untuk melihat detail</span>
                  </span>
                @endif
                <button type="button" class="so-fs" id="soFsBtn"><i class="bi bi-arrows-fullscreen"></i> <span>Layar Penuh</span></button>
              </div>
            </div>
            <script type="application/json" id="soSpots">{!! json_encode($hotspots, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
          @else
            <div class="py-5">
              <i class="bi bi-diagram-3 fs-1 text-muted d-block mb-3"></i>
              <h5 class="fw-bold">Bagan Struktur Organisasi</h5>
              <p class="text-muted small">Bagan susunan organisasi dapat diperbarui melalui panel administrator.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@push('styles')
<style>
  /* Bagan + kotak detail */
  .so-board { position: relative; width: 100%; background: #fff; border-radius: 16px; text-align: left; }
  .so-board-img { display: block; width: 100%; height: auto; border-radius: 16px; user-select: none; -webkit-user-drag: none; }
  .so-dim { position: absolute; inset: 0; border-radius: 16px; background: rgba(20,10,12,.48); opacity: 0; pointer-events: none; transition: opacity .28s ease; z-index: 1; }
  .so-board.is-active .so-dim { opacity: 1; }
  .so-spot { position: absolute; z-index: 2; padding: 0; border: 0; background: transparent; border-radius: 6px; cursor: pointer; transition: box-shadow .25s; }
  .so-board.has-spots:hover .so-spot { box-shadow: inset 0 0 0 1.5px rgba(159,21,33,.35); }
  .so-spot:focus-visible { outline: 3px solid #FED802; outline-offset: 2px; }
  .so-board.is-active .so-spot { box-shadow: none; }

  .so-lift {
    position: absolute; z-index: 3; pointer-events: none; border-radius: 8px; background-color: #fff; background-repeat: no-repeat;
    box-shadow: 0 0 0 3px #9f1521, 0 0 0 7px rgba(254,216,2,.85), 0 22px 50px rgba(0,0,0,.45);
    opacity: 0; transform: translateY(0) scale(1); transition: opacity .22s ease, transform .32s cubic-bezier(.2,.8,.2,1.15);
  }
  .so-board.is-active .so-lift { opacity: 1; transform: translateY(-6px) scale(var(--lift, 1.18)); }

  .so-panel {
    position: absolute; z-index: 4; width: 330px; max-width: calc(100vw - 32px); background: #fff; border-radius: 18px; overflow: hidden;
    box-shadow: 0 24px 60px rgba(30,6,9,.35), 0 0 0 1px rgba(159,21,33,.08);
    opacity: 0; visibility: hidden; transform: translateX(var(--from, 12px)) scale(.97);
    transition: opacity .25s ease, transform .3s cubic-bezier(.2,.8,.2,1), visibility 0s linear .3s;
  }
  .so-panel.show { opacity: 1; visibility: visible; transform: none; transition-delay: 0s; }
  .so-pn-top { display: flex; gap: 14px; padding: 16px; background: linear-gradient(135deg, #9f1521 0%, #6d0d16 100%); color: #fff; position: relative; }
  .so-pn-top::after { content: ""; position: absolute; left: 16px; right: 16px; bottom: 0; height: 3px; border-radius: 3px 3px 0 0; background: #FED802; }
  .so-pn-photo { flex: none; width: 82px; height: 102px; border-radius: 12px; overflow: hidden; border: 2px solid rgba(255,255,255,.85); background: rgba(255,255,255,.12); display: grid; place-items: center; }
  .so-pn-photo img { width: 100%; height: 100%; object-fit: cover; object-position: top; }
  .so-pn-photo span { font-size: 28px; font-weight: 800; letter-spacing: 1px; }
  .so-pn-badge { display: inline-block; background: #FED802; color: #3b0a0f; font-size: 10.5px; font-weight: 800; letter-spacing: .8px; text-transform: uppercase; padding: 3px 10px; border-radius: 999px; margin-bottom: 7px; }
  .so-pn-name { font-size: 16px; font-weight: 800; line-height: 1.3; margin: 0; color: #fff; letter-spacing: 0; word-break: break-word; }
  .so-pn-top > div:last-child { min-width: 0; align-self: center; }
  .so-pn-unit { font-size: 12.5px; opacity: .85; margin-top: 4px; }
  .so-pn-body { padding: 14px 16px 16px; }
  .so-pn-role { font-size: 13.5px; font-weight: 700; color: #9f1521; line-height: 1.45; padding-left: 10px; border-left: 3px solid #FED802; }
  .so-pn-text { font-size: 13px; color: #4b5563; line-height: 1.6; margin: 10px 0 0; }
  .so-pn-mail { display: inline-flex; align-items: center; gap: 6px; margin-top: 10px; font-size: 13px; color: #374151; text-decoration: none; word-break: break-all; }
  .so-pn-mail:hover { color: #9f1521; }
  .so-pn-link { display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: 14px; padding: 9px 14px; border-radius: 11px; background: #9f1521; color: #fff; font-weight: 700; font-size: 13.5px; text-decoration: none; transition: background .2s; }
  .so-pn-link:hover { background: #7a0f19; color: #fff; }
  .so-pn-photo.is-icon i { font-size: 38px; color: #FED802; }
  .so-panel .so-pn-body { padding: 14px 16px 14px; }
  .so-pn-more { margin-top: 12px; padding-top: 10px; border-top: 1px dashed #eadfe1; font-size: 12px; font-weight: 600; color: #9f1521; }

  /* Modal detail */
  .so-modal { position: fixed; inset: 0; z-index: 2100; display: none; align-items: center; justify-content: center; padding: 20px; }
  .so-modal.open { display: flex; }
  .so-md-back { position: absolute; inset: 0; background: rgba(25,8,11,.62); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); opacity: 0; transition: opacity .3s ease; }
  .so-md-box { position: relative; width: min(560px, 100%); max-height: calc(100vh - 40px); overflow-y: auto; background: #fff; border-radius: 22px;
               box-shadow: 0 30px 80px rgba(20,4,7,.45); opacity: 0; transform: translateY(14px); transition: opacity .3s ease, transform .4s cubic-bezier(.2,.8,.2,1); }
  .so-modal.open .so-md-back, .so-md-box.in { opacity: 1; }
  .so-md-box.in { transform: none; }
  .so-md-card { display: flex; justify-content: center; padding: 28px 58px 24px; background: radial-gradient(circle at 50% 0%, #fff7cc 0%, #fff 70%); border-bottom: 1px solid #f1e6e8;
                transform-origin: 0 0; transition: transform .5s cubic-bezier(.2,.8,.2,1); }
  .so-md-card canvas { display: block; max-width: 100%; border-radius: 10px; box-shadow: 0 0 0 3px #9f1521, 0 0 0 7px rgba(254,216,2,.9), 0 18px 40px rgba(0,0,0,.25); }
  .so-md-info .so-pn-top { border-radius: 0; }
  .so-md-info .so-pn-name { font-size: 19px; }
  .so-md-info .so-pn-body { padding: 16px 20px 22px; }
  .so-md-info .so-pn-text { font-size: 14px; }
  .so-md-close { position: absolute; top: 12px; right: 12px; z-index: 2; width: 38px; height: 38px; border: 0; border-radius: 999px; background: #9f1521; color: #fff; display: grid; place-items: center; font-size: 16px; box-shadow: 0 6px 16px rgba(0,0,0,.2); transition: background .2s, color .2s; }
  .so-md-close:hover { background: #FED802; color: #3b0a0f; }

  .so-bar { position: absolute; left: 12px; right: 12px; bottom: 12px; display: flex; align-items: center; gap: 8px; z-index: 2; pointer-events: none; }
  .so-hint, .so-fs { pointer-events: auto; padding: 7px 13px; border-radius: 999px; background: rgba(17,24,39,.8); color: #fff; font-size: 12.5px; font-weight: 600; }
  .so-hint { pointer-events: none; transition: opacity .2s; }
  .so-fs { margin-left: auto; border: 0; display: inline-flex; align-items: center; gap: 6px; transition: background .2s, color .2s; }
  .so-fs:hover { background: #FED802; color: #3b0a0f; }
  .so-board.is-active .so-bar { opacity: 0; }

  @media (max-width: 767.98px) {
    .so-panel { display: none; }
    .so-fs span { display: none; }
    .so-md-card { padding: 24px 52px 20px; }
  }


  /* Penampil layar penuh */
  .so-viewer { position: fixed; inset: 0; z-index: 2000; background: rgba(10,12,16,.94); display: none; overflow: hidden; touch-action: none; }
  .so-viewer.open { display: block; }
  .so-viewer img { position: absolute; top: 0; left: 0; z-index: 1; transform-origin: 0 0; max-width: none; user-select: none; -webkit-user-drag: none; cursor: grab; }
  .so-viewer img.dragging { cursor: grabbing; }
  .so-tools { position: absolute; top: 16px; right: 16px; display: flex; gap: 6px; z-index: 3; padding: 6px; border-radius: 16px; background: rgba(17,24,39,.88); box-shadow: 0 10px 30px rgba(0,0,0,.35); }
  .so-tools button {
    width: 42px; height: 42px; border: 0; border-radius: 11px; background: transparent; color: #fff; font-size: 19px;
    display: grid; place-items: center; transition: background .2s, color .2s;
  }
  .so-tools button:hover { background: #FED802; color: #3b0a0f; }
  .so-level { position: absolute; left: 16px; top: 16px; color: #fff; background: rgba(17,24,39,.88); padding: 10px 14px; border-radius: 12px; font-weight: 700; font-size: 14px; z-index: 3; box-shadow: 0 10px 30px rgba(0,0,0,.35); }
  .so-tip { position: absolute; left: 50%; bottom: 18px; transform: translateX(-50%); color: #fff; font-size: 13px; background: rgba(17,24,39,.88); padding: 7px 16px; border-radius: 999px; white-space: nowrap; z-index: 3; }
  @media (max-width: 575.98px) { .so-tip { display: none; } }
</style>
@endpush

@push('scripts')
<script>
(function () {
  var board = document.getElementById('soBoard'), img = document.getElementById('soZoomImg');
  if (!board || !img) return;

  /* ── Kotak bagan: kartu terangkat + panel detail di samping ── */
  var spots = JSON.parse((document.getElementById('soSpots') || {}).textContent || '[]');
  var lift = board.querySelector('.so-lift'), panel = document.getElementById('soPanel');
  var active = -1, hideT = null;
  var mobile = window.matchMedia('(max-width: 767.98px)');
  var canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  function esc(t) { var d = document.createElement('div'); d.textContent = t == null ? '' : t; return d.innerHTML; }
  var isInfo = function (p) { return p.tipe === 'Info'; };
  function badge(p) { return isInfo(p) ? 'Struktur Organisasi' : (p.tipe === 'Pimpinan' ? 'Pimpinan' : 'Staf Fakultas'); }
  function photoHTML(p) {
    if (isInfo(p)) return '<i class="bi bi-diagram-3"></i>';
    return p.foto ? '<img src="' + esc(p.foto) + '" alt="' + esc(p.nama) + '">' : '<span>' + esc(p.inisial) + '</span>';
  }
  function infoHTML(p, full) {
    var role = esc((p.jabatan || '').trim()).replace(/\r?\n/g, '<br>');
    return '<div class="so-pn-top"><div class="so-pn-photo' + (isInfo(p) ? ' is-icon' : '') + '">' + photoHTML(p) + '</div><div>' +
        '<span class="so-pn-badge">' + badge(p) + '</span>' +
        '<h3 class="so-pn-name">' + esc(p.nama) + '</h3>' +
        (p.unit ? '<div class="so-pn-unit"><i class="bi bi-building me-1"></i>' + esc(p.unit) + '</div>' : '') +
      '</div></div>' +
      '<div class="so-pn-body">' +
        (role ? '<div class="so-pn-role">' + role + '</div>' : '') +
        (full && isInfo(p) ? '<p class="so-pn-text">Bagian dari struktur organisasi Fakultas Sains dan Teknologi Universitas Ibnu Sina.</p>' : '') +
        (full && p.ringkas ? '<p class="so-pn-text">' + esc(p.ringkas) + '</p>' : '') +
        (full && p.email ? '<a class="so-pn-mail" href="mailto:' + esc(p.email) + '"><i class="bi bi-envelope-fill"></i>' + esc(p.email) + '</a>' : '') +
        (full && p.url ? '<a class="so-pn-link" href="' + esc(p.url) + '">Lihat Profil Lengkap <i class="bi bi-arrow-right"></i></a>' : '') +
        (!full ? '<div class="so-pn-more"><i class="bi bi-hand-index-thumb"></i> Klik card untuk detail lengkap</div>' : '') +
      '</div>';
  }
  function fill(p) { panel.innerHTML = infoHTML(p, false); }
  function place(h) {
    var W = board.clientWidth, H = board.clientHeight;
    // kartu terangkat: potongan gambar asli (resolusi penuh) tepat di posisi kotak
    lift.style.left = h.x + '%'; lift.style.top = h.y + '%';
    lift.style.width = h.w + '%'; lift.style.height = h.h + '%';
    lift.style.backgroundImage = 'url("' + (img.currentSrc || img.src).replace(/"/g, '%22') + '")';
    lift.style.backgroundSize = (10000 / h.w) + '% ' + (10000 / h.h) + '%';
    lift.style.backgroundPosition = (h.w >= 100 ? 0 : h.x / (100 - h.w) * 100) + '% ' + (h.h >= 100 ? 0 : h.y / (100 - h.h) * 100) + '%';
    var bw = h.w / 100 * W, bh = h.h / 100 * H;
    var k = Math.max(1.1, Math.min(1.3, 130 / Math.max(bh, 1), 230 / Math.max(bw, 1)));
    lift.style.setProperty('--lift', k.toFixed(3));

    if (mobile.matches) return;
    // jarak panel memperhitungkan ukuran kartu setelah terangkat (membesar dari tengah)
    var pw = panel.offsetWidth, ph = panel.offsetHeight, gap = 22 + bw * (k - 1) / 2 + 7;
    var sx = h.x / 100 * W, sy = h.y / 100 * H, right = sx + bw + gap, left = sx - gap - pw, px;
    if (right + pw <= W) { px = right; panel.style.setProperty('--from', '-12px'); }
    else if (left >= 0) { px = left; panel.style.setProperty('--from', '12px'); }
    else { px = Math.max(0, Math.min(W - pw, sx + bw / 2 - pw / 2)); panel.style.setProperty('--from', '0px'); }
    var py = Math.max(0, Math.min(Math.max(0, H - ph), sy + bh / 2 - ph / 2));
    panel.style.left = px + 'px'; panel.style.top = py + 'px';
  }
  function show(i) {
    if (!canHover) return;
    clearTimeout(hideT);
    if (i === active) return;
    active = i;
    var h = spots[i];
    fill(h); place(h);
    board.classList.add('is-active');
    panel.classList.add('show');
  }
  function hide(force) {
    clearTimeout(hideT);
    hideT = setTimeout(function () {
      active = -1;
      board.classList.remove('is-active');
      panel.classList.remove('show');
    }, force ? 0 : 140);
  }

  /* ── Modal detail: card diperbesar (zoom dari posisinya di bagan) + informasi ── */
  var modal = document.createElement('div');
  modal.className = 'so-modal';
  modal.setAttribute('role', 'dialog');
  modal.setAttribute('aria-modal', 'true');
  modal.innerHTML = '<div class="so-md-back"></div><div class="so-md-box">' +
      '<button type="button" class="so-md-close" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>' +
      '<div class="so-md-card"><canvas></canvas></div><div class="so-md-info"></div></div>';
  document.body.appendChild(modal);
  var mBox = modal.querySelector('.so-md-box'), mCard = modal.querySelector('.so-md-card'), mCanvas = mCard.querySelector('canvas'), mInfo = modal.querySelector('.so-md-info');
  var lastFocus = null;

  function drawCard(h) {
    var nw = img.naturalWidth, nh = img.naturalHeight;
    var sx = h.x / 100 * nw, sy = h.y / 100 * nh, sw = h.w / 100 * nw, sh = h.h / 100 * nh;
    var maxW = Math.min(440, window.innerWidth - 124), scale = Math.min(maxW / sw, 220 / sh, 4);
    var cw = Math.round(sw * scale), ch = Math.round(sh * scale), dpr = Math.min(2, window.devicePixelRatio || 1);
    mCanvas.width = Math.round(cw * dpr); mCanvas.height = Math.round(ch * dpr);
    mCanvas.style.width = cw + 'px'; mCanvas.style.height = ch + 'px';
    var ctx = mCanvas.getContext('2d');
    ctx.imageSmoothingEnabled = true; ctx.imageSmoothingQuality = 'high';
    ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, mCanvas.width, mCanvas.height);
    ctx.drawImage(img, sx, sy, sw, sh, 0, 0, mCanvas.width, mCanvas.height);
  }
  function openModal(i) {
    var h = spots[i], spotEl = board.querySelector('.so-spot[data-i="' + i + '"]');
    hide(true);
    lastFocus = document.activeElement;
    drawCard(h);
    mInfo.innerHTML = infoHTML(h, true);
    modal.setAttribute('aria-label', h.nama);
    modal.classList.add('open');
    document.documentElement.style.overflow = 'hidden';
    // efek zoom: card bergerak & membesar dari posisinya di bagan ke dalam modal
    var from = spotEl.getBoundingClientRect(), to = mCard.getBoundingClientRect();
    mCard.style.transition = 'none';
    mCard.style.transform = 'translate(' + (from.left - to.left) + 'px,' + (from.top - to.top) + 'px) scale(' + (from.width / to.width) + ',' + (from.height / to.height) + ')';
    mBox.classList.remove('in');
    void mCard.offsetWidth;
    mCard.style.transition = ''; mCard.style.transform = '';
    mBox.classList.add('in');
    modal.querySelector('.so-md-close').focus({ preventScroll: true });
  }
  function closeModal() {
    if (!modal.classList.contains('open')) return;
    modal.classList.remove('open'); mBox.classList.remove('in');
    document.documentElement.style.overflow = '';
    if (lastFocus) lastFocus.focus({ preventScroll: true });
  }
  modal.querySelector('.so-md-back').addEventListener('click', closeModal);
  modal.querySelector('.so-md-close').addEventListener('click', closeModal);

  board.querySelectorAll('.so-spot').forEach(function (b) {
    var i = +b.dataset.i;
    b.addEventListener('mouseenter', function () { show(i); });
    b.addEventListener('mouseleave', function () { hide(); });
    b.addEventListener('focus', function () { show(i); });
    b.addEventListener('blur', function () { hide(); });
    b.addEventListener('click', function (e) { e.stopPropagation(); openModal(i); });
  });
  panel.addEventListener('mouseenter', function () { clearTimeout(hideT); });
  panel.addEventListener('mouseleave', function () { hide(); });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    if (modal.classList.contains('open')) closeModal(); else if (active > -1) hide(true);
  });
  window.addEventListener('resize', function () { if (active > -1) place(spots[active]); });

  /* ── Penampil layar penuh: zoom (scroll/tombol/pinch) & geser ── */
  var viewer = document.createElement('div');
  viewer.className = 'so-viewer';
  viewer.setAttribute('role', 'dialog');
  viewer.setAttribute('aria-label', 'Bagan struktur organisasi layar penuh');
  viewer.innerHTML = '<div class="so-level" data-level>100%</div>' +
    '<div class="so-tools">' +
      '<button type="button" data-act="in" title="Perbesar"><i class="bi bi-zoom-in"></i></button>' +
      '<button type="button" data-act="out" title="Perkecil"><i class="bi bi-zoom-out"></i></button>' +
      '<button type="button" data-act="fit" title="Sesuaikan layar"><i class="bi bi-arrows-angle-contract"></i></button>' +
      '<button type="button" data-act="real" title="Ukuran asli (100%)"><i class="bi bi-aspect-ratio"></i></button>' +
      '<button type="button" data-act="close" title="Tutup (Esc)"><i class="bi bi-x-lg"></i></button>' +
    '</div>' +
    '<img alt="">' +
    '<div class="so-tip">Scroll / pinch untuk zoom &middot; seret untuk menggeser &middot; klik 2x untuk ukuran asli</div>';
  document.body.appendChild(viewer);
  var vImg = viewer.querySelector('img'), level = viewer.querySelector('[data-level]');
  var st = { s: 1, x: 0, y: 0, fit: 1 }, pointers = {}, last = null, pinch = null;

  function apply() {
    vImg.style.transform = 'translate(' + st.x + 'px,' + st.y + 'px) scale(' + st.s + ')';
    level.textContent = Math.round(st.s * 100) + '%';
  }
  function clamp(s) { return Math.min(Math.max(s, st.fit * 0.5), 4); }
  function zoomAt(ns, cx, cy) {
    ns = clamp(ns);
    st.x = cx - (cx - st.x) * (ns / st.s);
    st.y = cy - (cy - st.y) * (ns / st.s);
    st.s = ns; apply();
  }
  function fit() {
    var W = window.innerWidth, H = window.innerHeight, w = vImg.naturalWidth, h = vImg.naturalHeight;
    st.fit = Math.min((W - 40) / w, (H - 100) / h, 1);
    st.s = st.fit; st.x = (W - w * st.s) / 2; st.y = (H - h * st.s) / 2 + 10; apply();
  }
  function open() {
    vImg.src = img.currentSrc || img.src;
    viewer.classList.add('open');
    document.documentElement.style.overflow = 'hidden';
    if (vImg.complete && vImg.naturalWidth) fit(); else vImg.onload = fit;
  }
  function close() { viewer.classList.remove('open'); document.documentElement.style.overflow = ''; }

  document.getElementById('soFsBtn').addEventListener('click', function (e) { e.stopPropagation(); hide(true); open(); });
  if (!spots.length) { img.style.cursor = 'zoom-in'; img.addEventListener('click', open); }
  document.addEventListener('keydown', function (e) {
    if (!viewer.classList.contains('open')) return;
    if (e.key === 'Escape') close();
    if (e.key === '+' || e.key === '=') zoomAt(st.s * 1.25, innerWidth / 2, innerHeight / 2);
    if (e.key === '-') zoomAt(st.s / 1.25, innerWidth / 2, innerHeight / 2);
  });
  viewer.querySelector('.so-tools').addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    var a = b.dataset.act, cx = innerWidth / 2, cy = innerHeight / 2;
    if (a === 'in') zoomAt(st.s * 1.4, cx, cy);
    else if (a === 'out') zoomAt(st.s / 1.4, cx, cy);
    else if (a === 'fit') fit();
    else if (a === 'real') zoomAt(1, cx, cy);
    else if (a === 'close') close();
  });
  viewer.addEventListener('click', function (e) { if (e.target === viewer) close(); });
  viewer.addEventListener('wheel', function (e) {
    e.preventDefault();
    zoomAt(st.s * (e.deltaY < 0 ? 1.15 : 1 / 1.15), e.clientX, e.clientY);
  }, { passive: false });
  vImg.addEventListener('dblclick', function (e) { zoomAt(Math.abs(st.s - 1) < 0.01 ? st.fit : 1, e.clientX, e.clientY); });

  vImg.addEventListener('pointerdown', function (e) {
    vImg.setPointerCapture(e.pointerId);
    pointers[e.pointerId] = { x: e.clientX, y: e.clientY };
    last = { x: e.clientX, y: e.clientY };
    vImg.classList.add('dragging');
  });
  vImg.addEventListener('pointermove', function (e) {
    if (!pointers[e.pointerId]) return;
    pointers[e.pointerId] = { x: e.clientX, y: e.clientY };
    var ids = Object.keys(pointers);
    if (ids.length === 2) {                       // pinch zoom
      var a = pointers[ids[0]], b = pointers[ids[1]];
      var d = Math.hypot(a.x - b.x, a.y - b.y), cx = (a.x + b.x) / 2, cy = (a.y + b.y) / 2;
      if (pinch) zoomAt(st.s * d / pinch, cx, cy);
      pinch = d;
    } else if (last) {                            // geser
      st.x += e.clientX - last.x; st.y += e.clientY - last.y; apply();
      last = { x: e.clientX, y: e.clientY };
    }
  });
  function up(e) {
    delete pointers[e.pointerId];
    if (Object.keys(pointers).length < 2) pinch = null;
    if (!Object.keys(pointers).length) { last = null; vImg.classList.remove('dragging'); }
  }
  vImg.addEventListener('pointerup', up);
  vImg.addEventListener('pointercancel', up);
  window.addEventListener('resize', function () { if (viewer.classList.contains('open')) fit(); });
})();
</script>
@endpush
