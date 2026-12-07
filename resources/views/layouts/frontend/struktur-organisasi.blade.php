@extends('layouts.frontend.template')

@section('title', 'Struktur Organisasi — Fakultas Sains dan Teknologi')
@section('meta_description', 'Susunan pimpinan pimpinan, ketua program studi, dan tata kelola organisasi Fakultas Sains dan Teknologi.')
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
            <div class="so-zoom" id="soZoom" tabindex="0" role="button" aria-label="Perbesar bagan struktur organisasi">
              <img
                src="{{ asset($struktur->url_struktur) }}"
                alt="Bagan Struktur Organisasi Fakultas Sains dan Teknologi UIS"
                class="so-zoom-img"
                id="soZoomImg"
                decoding="async"
              >
              <div class="so-lens" id="soLens" aria-hidden="true"></div>
              <div class="so-hint"><i class="bi bi-zoom-in"></i> <span class="d-none d-md-inline">Arahkan kursor untuk memperbesar &middot; </span>Klik untuk layar penuh</div>
            </div>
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
  .so-zoom { position: relative; display: block; width: 100%; border-radius: 16px; overflow: hidden; cursor: zoom-in; background: #fff; outline: none; }
  .so-zoom:focus-visible { box-shadow: 0 0 0 3px rgba(159,21,33,.35); }
  .so-zoom-img { display: block; width: 100%; height: auto; user-select: none; -webkit-user-drag: none; }
  .so-lens {
    position: absolute; top: 0; left: 0; width: 320px; height: 320px; border-radius: 50%;
    border: 4px solid #fff; box-shadow: 0 0 0 3px #9f1521, 0 18px 45px rgba(0,0,0,.35);
    background-repeat: no-repeat; background-color: #fff; pointer-events: none;
    opacity: 0; transform: scale(.6); transition: opacity .18s ease, transform .18s ease; will-change: left, top, background-position;
  }
  .so-zoom.is-zooming .so-lens { opacity: 1; transform: scale(1); }
  .so-zoom.is-zooming { cursor: none; }
  .so-hint {
    position: absolute; right: 12px; bottom: 12px; padding: 6px 12px; border-radius: 999px;
    background: rgba(17,24,39,.78); color: #fff; font-size: 12.5px; font-weight: 600; pointer-events: none;
    transition: opacity .2s;
  }
  .so-zoom.is-zooming .so-hint { opacity: 0; }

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
  var wrap = document.getElementById('soZoom'), img = document.getElementById('soZoomImg'), lens = document.getElementById('soLens');
  if (!wrap || !img) return;
  var canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* ── Kaca pembesar: tampilkan piksel asli (resolusi penuh) ── */
  function zoomFactor() {
    var natural = img.naturalWidth || img.width, shown = img.getBoundingClientRect().width || 1;
    return Math.min(3, Math.max(2, natural / shown)); // 2x–3x: tetap tajam dari gambar resolusi asli
  }
  function moveLens(e) {
    var r = img.getBoundingClientRect(), x = e.clientX - r.left, y = e.clientY - r.top;
    if (x < 0 || y < 0 || x > r.width || y > r.height) { wrap.classList.remove('is-zooming'); return; }
    var z = zoomFactor(), lw = lens.offsetWidth, lh = lens.offsetHeight;
    lens.style.left = (x - lw / 2) + 'px';
    lens.style.top = (y - lh / 2) + 'px';
    lens.style.backgroundSize = (r.width * z) + 'px ' + (r.height * z) + 'px';
    lens.style.backgroundPosition = (-(x * z - lw / 2)) + 'px ' + (-(y * z - lh / 2)) + 'px';
    wrap.classList.add('is-zooming');
  }
  if (canHover) {
    lens.style.backgroundImage = 'url("' + img.currentSrc.replace(/"/g, '%22') + '")';
    wrap.addEventListener('mousemove', moveLens);
    wrap.addEventListener('mouseleave', function () { wrap.classList.remove('is-zooming'); });
  }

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

  wrap.addEventListener('click', open);
  wrap.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); } });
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
