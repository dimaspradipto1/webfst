@extends('layouts.frontend.template')

@section('title', $sarana->nama . ' — Fasilitas Fakultas Sains dan Teknologi')
@section('meta_description', Str::limit(strip_tags($sarana->deskripsi ?: $sarana->konten ?: $sarana->nama), 160))

@php
  $labCode = 'LAB.' . str_pad($position, 2, '0', STR_PAD_LEFT);
  $cover = $sarana->images->first();
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/tech-lab.css') }}?v={{ filemtime(public_path('frontend/css/tech-lab.css')) }}">
<link rel="stylesheet" href="{{ asset('frontend/css/lab.css') }}?v={{ filemtime(public_path('frontend/css/lab.css')) }}">
<style>
  .fd-hero { padding: 64px 0 76px; }
  .fd-crumb { display: flex; flex-wrap: wrap; gap: 8px; font-size: 13px; margin-bottom: 26px; color: rgba(255,255,255,.55); }
  .fd-crumb a { color: rgba(255,255,255,.75); text-decoration: none; }
  .fd-crumb a:hover { color: var(--uis-yellow, #fed802); }
  .fd-crumb .active { color: var(--uis-yellow, #fed802); }
  .fd-hero .tech-chip { transform: none; width: 76px; height: 76px; }
  .fd-hero .tech-chip-face { font-size: 34px; }
  .fd-title { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; letter-spacing: -1px; line-height: 1.1; margin: 22px 0 14px; color: #fff; }
  .fd-lead { color: rgba(255,255,255,.72); font-size: 16.5px; line-height: 1.75; max-width: 560px; }
  .fd-meta { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px; }
  .fd-meta span { display: inline-flex; align-items: center; gap: 7px; padding: 7px 14px; border-radius: 50px; font-size: 12.5px; font-family: "JetBrains Mono", Consolas, monospace; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); color: rgba(255,255,255,.8); }
  .fd-meta .tech-status { color: #4ade80; }

  /* bingkai foto 3D di hero */
  .fd-frame-wrap { perspective: 1400px; }
  .fd-frame { position: relative; border-radius: 22px; overflow: hidden; aspect-ratio: 4/3; transform: rotateY(-12deg) rotateX(5deg); transform-style: preserve-3d; box-shadow: -30px 40px 80px rgba(0,0,0,.6), 0 0 0 1px rgba(255,255,255,.12); transition: transform .6s cubic-bezier(.2,.8,.2,1); cursor: zoom-in; }
  .fd-frame:hover { transform: rotateY(-4deg) rotateX(2deg) scale(1.02); }
  .fd-frame img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .fd-frame::after { content: ""; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(255,255,255,.18), transparent 40%); pointer-events: none; }
  .fd-frame-empty { display: flex; align-items: center; justify-content: center; background: linear-gradient(145deg, rgba(255,255,255,.06), rgba(255,255,255,.02)); cursor: default; }
  .fd-frame-empty i { font-size: 110px; color: color-mix(in srgb, var(--uis-yellow, #fed802) 70%, transparent); filter: drop-shadow(0 0 30px rgba(254,216,2,.35)); }
  .fd-frame-tag { position: absolute; left: 16px; bottom: 16px; z-index: 2; padding: 6px 12px; border-radius: 8px; font: 600 12px "JetBrains Mono", Consolas, monospace; color: #fff; background: rgba(0,0,0,.55); backdrop-filter: blur(6px); }

  /* body */
  .fd-body { padding: 70px 0 90px; background: #f6f7fb; }
  .fd-panel { background: #fff; border-radius: 20px; padding: 34px; box-shadow: 0 10px 30px rgba(15,23,42,.06); border: 1px solid #eef0f4; }
  .fd-h { display: flex; align-items: center; gap: 10px; font-size: 21px; font-weight: 800; color: #0f172a; margin-bottom: 20px; }
  .fd-h i { width: 38px; height: 38px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; color: #fff; background: var(--uis-purple, #9f1521); }
  .fd-h small { margin-left: auto; font-size: 13px; font-weight: 600; color: #64748b; }
  .fd-content { font-size: 16px; line-height: 1.85; color: #334155; }
  .fd-content img { max-width: 100%; height: auto; border-radius: 12px; }
  .fd-content h2, .fd-content h3, .fd-content h4 { color: #0f172a; font-weight: 700; margin-top: 1.4em; }
  .fd-content ul li::marker { color: var(--uis-purple, #9f1521); }
  .fd-content table { width: 100%; border-collapse: collapse; margin: 1em 0; }
  .fd-content td, .fd-content th { border: 1px solid #e2e8f0; padding: 8px 12px; }

  .fd-gallery { display: grid; grid-template-columns: repeat(3, 1fr); grid-auto-rows: 170px; gap: 12px; }
  .fd-gallery a { position: relative; display: block; border-radius: 14px; overflow: hidden; background: #e2e8f0; }
  .fd-gallery.is-featured a:first-child { grid-column: span 2; grid-row: span 2; }
  .fd-gallery.is-pair { grid-template-columns: repeat(2, 1fr); grid-auto-rows: 240px; }
  .fd-gallery img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s cubic-bezier(.2,.8,.2,1); }
  .fd-gallery a::after { content: "\F52A"; font-family: "bootstrap-icons"; position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 26px; color: #fff; background: rgba(15,15,22,.45); opacity: 0; transition: opacity .3s; }
  .fd-gallery a:hover img { transform: scale(1.08); }
  .fd-gallery a:hover::after { opacity: 1; }
  .fd-gallery figcaption { position: absolute; left: 0; right: 0; bottom: 0; z-index: 1; padding: 22px 12px 10px; font-size: 12.5px; color: #fff; background: linear-gradient(transparent, rgba(0,0,0,.7)); }
  .fd-empty { text-align: center; padding: 40px 16px; border: 2px dashed #e2e8f0; border-radius: 14px; color: #94a3b8; }
  .fd-empty i { font-size: 40px; display: block; margin-bottom: 8px; }

  .fd-side { position: sticky; top: 110px; }
  .fd-other { display: flex; align-items: center; gap: 14px; padding: 12px; border-radius: 14px; text-decoration: none; color: #0f172a; transition: background .2s, transform .2s; }
  .fd-other:hover { background: #f8f1f2; transform: translateX(4px); color: var(--uis-purple, #9f1521); }
  .fd-other-ic { flex: 0 0 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; color: #fff; background: linear-gradient(145deg, var(--uis-purple, #9f1521), var(--uis-purple-dark, #7a1019)); box-shadow: 3px 3px 0 color-mix(in srgb, var(--uis-purple, #9f1521) 50%, #000); }
  .fd-other strong { display: block; font-size: 14.5px; }
  .fd-other small { color: #64748b; font-size: 12px; }

  /* lightbox */
  .fd-lb { position: fixed; inset: 0; z-index: 2000; display: none; align-items: center; justify-content: center; background: rgba(5,5,10,.94); backdrop-filter: blur(6px); }
  .fd-lb.open { display: flex; }
  .fd-lb img { max-width: 90vw; max-height: 80vh; border-radius: 12px; box-shadow: 0 30px 80px rgba(0,0,0,.6); animation: fdZoom .35s ease; }
  @keyframes fdZoom { from { opacity: 0; transform: scale(.94); } }
  .fd-lb-cap { position: absolute; left: 0; right: 0; bottom: 26px; text-align: center; color: #fff; font-size: 14px; }
  .fd-lb-cap span { font-family: "JetBrains Mono", Consolas, monospace; color: var(--uis-yellow, #fed802); margin-right: 10px; }
  .fd-lb button { position: absolute; width: 50px; height: 50px; border: 0; border-radius: 50%; font-size: 22px; color: #fff; background: rgba(255,255,255,.1); transition: background .2s; }
  .fd-lb button:hover { background: var(--uis-purple, #9f1521); }
  .fd-lb .lb-close { top: 20px; right: 20px; }
  .fd-lb .lb-prev { left: 20px; top: 50%; margin-top: -25px; }
  .fd-lb .lb-next { right: 20px; top: 50%; margin-top: -25px; }

  .fd-cta { display: inline-flex; align-items: center; gap: 8px; padding: 11px 20px; border-radius: 999px; font-weight: 700; font-size: 14.5px; text-decoration: none; background: var(--uis-yellow, #fed802); color: #2b2100; box-shadow: 0 8px 20px rgba(254,216,2,.25); transition: transform .2s; }
  .fd-cta:hover { transform: translateY(-2px); color: #2b2100; }
  .fd-cta.ghost { background: rgba(255,255,255,.08); color: #fff; border: 1px solid rgba(255,255,255,.25); box-shadow: none; }
  .fd-cta.ghost:hover { color: var(--uis-yellow, #fed802); }
  @media (max-width: 991.98px) {
    .fd-frame { transform: none; margin-top: 10px; }
    .fd-side { position: static; }
  }
  @media (max-width: 575.98px) {
    .fd-panel { padding: 22px; }
    .fd-gallery { grid-template-columns: repeat(2, 1fr); grid-auto-rows: 130px; }
  }
</style>
@endpush

@section('content')
{{-- HERO --}}
<section class="tech-lab fd-hero">
  <div class="tech-lab-floor" aria-hidden="true"></div>
  <div class="container">
    <nav class="fd-crumb" aria-label="breadcrumb">
      <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill"></i> Beranda</a><span>/</span>
      <a href="{{ route('homepage') }}#fasilitas">Fasilitas &amp; Laboratorium</a><span>/</span>
      <span class="active">{{ Str::limit($sarana->nama, 40) }}</span>
    </nav>

    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <div class="d-flex align-items-center gap-3">
          <div class="tech-chip"><div class="tech-chip-face"><i class="bi {{ $sarana->icon ?: 'bi-cpu' }}"></i></div></div>
          <span class="tech-lab-badge"><i class="bi bi-cpu-fill"></i> {{ $labCode }}</span>
        </div>
        <h1 class="fd-title">{{ $sarana->nama }}</h1>
        @if($sarana->deskripsi)
          <p class="fd-lead">{{ strip_tags(html_entity_decode($sarana->deskripsi)) }}</p>
        @endif
        <div class="fd-meta">
          <span class="tech-status">Aktif digunakan</span>
          <span><i class="bi bi-images"></i> {{ $sarana->images->count() }} foto</span>
          @if($sarana->kapasitas)<span><i class="bi bi-people"></i> {{ $sarana->kapasitas }} orang</span>@endif
          @if($sarana->lokasi)<span><i class="bi bi-geo-alt"></i> {{ $sarana->lokasi }}</span>@else<span><i class="bi bi-building"></i> Fakultas Sains dan Teknologi</span>@endif
        </div>
        @if($sarana->bisa_dipinjam)
          <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="#pinjam" class="fd-cta"><i class="bi bi-calendar-plus"></i> Ajukan Peminjaman</a>
            <a href="#jadwal" class="fd-cta ghost"><i class="bi bi-calendar-week"></i> Lihat Jadwal</a>
          </div>
        @endif
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <div class="fd-frame-wrap">
          @if($cover)
            <div class="fd-frame" data-lb-index="0" role="button" aria-label="Perbesar foto">
              <img src="{{ $cover->url }}" alt="{{ $cover->caption ?: $sarana->nama }}">
              <span class="fd-frame-tag">{{ $labCode }} · {{ $cover->caption ?: 'Foto Fasilitas' }}</span>
            </div>
          @else
            <div class="fd-frame fd-frame-empty"><i class="bi {{ $sarana->icon ?: 'bi-cpu' }}"></i></div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>

{{-- BODY --}}
<section class="fd-body">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="fd-panel mb-4" data-aos="fade-up">
          <h2 class="fd-h"><i class="bi bi-info-lg"></i> Tentang Fasilitas</h2>
          <div class="fd-content">
            @if(trim(strip_tags($sarana->konten ?? '')) !== '' || str_contains($sarana->konten ?? '', '<img'))
              {!! $sarana->konten !!}
            @else
              <p>{{ strip_tags(html_entity_decode($sarana->deskripsi ?: 'Informasi detail fasilitas ini akan segera diperbarui.')) }}</p>
            @endif
          </div>
        </div>

        @include('layouts.frontend.partials.lab-detail-panels')

        <div class="fd-panel" data-aos="fade-up" id="galeri">
          <h2 class="fd-h"><i class="bi bi-images"></i> Galeri Foto <small>{{ $sarana->images->count() }} foto</small></h2>
          @if($sarana->images->count())
            <div class="fd-gallery {{ $sarana->images->count() >= 3 ? 'is-featured' : ($sarana->images->count() == 2 ? 'is-pair' : '') }}">
              @foreach($sarana->images as $img)
                <a href="{{ $img->url }}" data-lb-index="{{ $loop->index }}" aria-label="Perbesar foto {{ $loop->iteration }}">
                  <img src="{{ $img->url }}" alt="{{ $img->caption ?: $sarana->nama . ' ' . $loop->iteration }}" loading="lazy">
                  @if($img->caption)<figcaption>{{ $img->caption }}</figcaption>@endif
                </a>
              @endforeach
            </div>
          @else
            <div class="fd-empty"><i class="bi bi-camera"></i> Dokumentasi foto fasilitas ini segera hadir.</div>
          @endif
        </div>
      </div>

      <div class="col-lg-4">
        <aside class="fd-side">
          @include('layouts.frontend.partials.lab-info-card')
          <div class="fd-panel" style="padding: 24px;">
            <h2 class="fd-h" style="font-size: 17px; margin-bottom: 12px;"><i class="bi bi-grid-3x3-gap-fill"></i> Fasilitas Lainnya</h2>
            @forelse($others as $o)
              <a href="{{ $o->detail_url }}" class="fd-other">
                <span class="fd-other-ic"><i class="bi {{ $o->icon ?: 'bi-cpu' }}"></i></span>
                <span><strong>{{ $o->nama }}</strong><small>{{ $o->images_count ? $o->images_count.' foto' : 'Lihat detail' }} <i class="bi bi-arrow-right"></i></small></span>
              </a>
            @empty
              <p class="text-muted small mb-0">Belum ada fasilitas lain.</p>
            @endforelse
          </div>
        </aside>
      </div>
    </div>
  </div>
</section>

{{-- LIGHTBOX --}}
@if($sarana->images->count())
<div class="fd-lb" id="fdLightbox" aria-modal="true" role="dialog" aria-label="Galeri foto">
  <button type="button" class="lb-close" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
  <button type="button" class="lb-prev" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
  <img src="" alt="">
  <button type="button" class="lb-next" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
  <div class="fd-lb-cap"><span></span><em></em></div>
</div>
@endif
@endsection

@push('scripts')
<script>
(function () {
  var lb = document.getElementById('fdLightbox');
  if (!lb) return;
  var items = @json($sarana->images->map(fn ($i) => ['src' => $i->url, 'cap' => $i->caption])->values());
  var img = lb.querySelector('img'), num = lb.querySelector('.fd-lb-cap span'), cap = lb.querySelector('.fd-lb-cap em');
  var idx = 0, startX = null;

  function show(i) {
    idx = (i + items.length) % items.length;
    img.style.animation = 'none'; void img.offsetWidth; img.style.animation = '';
    img.src = items[idx].src;
    img.alt = items[idx].cap || '';
    num.textContent = String(idx + 1).padStart(2, '0') + ' / ' + String(items.length).padStart(2, '0');
    cap.textContent = items[idx].cap || '';
  }
  function open(i) { show(i); lb.classList.add('open'); document.body.style.overflow = 'hidden'; }
  function close() { lb.classList.remove('open'); document.body.style.overflow = ''; }

  document.querySelectorAll('[data-lb-index]').forEach(function (el) {
    el.addEventListener('click', function (e) { e.preventDefault(); open(parseInt(this.dataset.lbIndex, 10)); });
  });
  lb.querySelector('.lb-close').addEventListener('click', close);
  lb.querySelector('.lb-prev').addEventListener('click', function () { show(idx - 1); });
  lb.querySelector('.lb-next').addEventListener('click', function () { show(idx + 1); });
  lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
  document.addEventListener('keydown', function (e) {
    if (!lb.classList.contains('open')) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft') show(idx - 1);
    if (e.key === 'ArrowRight') show(idx + 1);
  });
  lb.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
  lb.addEventListener('touchend', function (e) {
    if (startX === null) return;
    var dx = e.changedTouches[0].clientX - startX; startX = null;
    if (Math.abs(dx) > 45) show(idx + (dx < 0 ? 1 : -1));
  }, { passive: true });
})();
</script>
@endpush
