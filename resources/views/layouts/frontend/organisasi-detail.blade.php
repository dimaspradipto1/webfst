@extends('layouts.frontend.template')

@section('title', ($organisasi->singkatan ? $organisasi->singkatan . ' — ' : '') . $organisasi->nama_organisasi . ' | Fakultas Sains dan Teknologi')
@section('meta_description', 'Profil lengkap ' . $organisasi->nama_organisasi . ' UIS Fakultas Sains dan Teknologi: Visi, Misi, Susunan Pengurus, Program Kerja dan Kegiatan Kemahasiswaan.')

@section('content')
<!-- HERO SECTION -->
<section class="detail-hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8" data-aos="fade-up">
        <div class="breadcrumb-custom mb-3">
          <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
          <span>/</span>
          <a href="{{ route('homepage.organisasi') }}">Organisasi Mahasiswa</a>
          <span>/</span>
          <span class="active">{{ $organisasi->singkatan ?: $organisasi->nama_organisasi }}</span>
        </div>
        <span class="badge mb-2" style="background:#FED802; color:#1a1a1a; font-size:12px; font-weight:700; padding:6px 14px;">
          {{ $organisasi->kategori }}
        </span>
        <h1 class="fw-bold text-white mb-2" style="font-size: clamp(24px, 3vw, 36px); line-height: 1.25;">
          {{ $organisasi->nama_organisasi }}
        </h1>
        @if(!empty($organisasi->singkatan))
          <div class="text-white-50 fs-5 mb-0">({{ $organisasi->singkatan }})</div>
        @endif
      </div>
      <div class="col-lg-4 text-lg-end mt-4 mt-lg-0" data-aos="fade-left">
        @if(!empty($organisasi->link_pendaftaran))
          <a href="{{ $organisasi->link_pendaftaran }}" target="_blank" class="btn btn-warning fw-bold px-4 py-2 text-dark shadow-sm">
            <i class="bi bi-pencil-square me-1"></i> Daftar Anggota Baru
          </a>
        @endif
      </div>
    </div>
  </div>
</section>

<!-- CONTENT SECTION -->
<section class="py-5" style="background-color: #f8f9fa;">
  <div class="container">
    <div class="row g-4">
      <!-- Main Column -->
      <div class="col-lg-8" data-aos="fade-up">
        <div class="detail-card">
          <!-- Logo & Header info -->
          <div class="d-flex flex-wrap align-items-center gap-4 pb-4 border-bottom mb-4">
            <div class="flex-shrink-0" style="display: flex; align-items: center; justify-content: center;">
              @if(!empty($organisasi->logo))
                <img src="{{ asset('storage/' . $organisasi->logo) }}" alt="{{ $organisasi->nama_organisasi }}" style="width: 85px; height: 85px; object-fit: contain; display: block;">
              @else
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 80px; height: 80px; background: var(--uis-purple); font-size: 24px;">
                  {{ strtoupper(substr($organisasi->singkatan ?: $organisasi->nama_organisasi, 0, 2)) }}
                </div>
              @endif
            </div>

            <div>
              <h2 class="h4 fw-bold text-dark mb-1">{{ $organisasi->nama_organisasi }}</h2>
              <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge" style="background: var(--uis-purple);">{{ $organisasi->kategori }}</span>
                @if(!empty($organisasi->periode))
                  <span class="badge bg-light text-dark border"><i class="bi bi-calendar3 me-1 text-warning"></i>Periode {{ $organisasi->periode }}</span>
                @endif
              </div>
            </div>
          </div>

          @if($organisasi->tagline || count($organisasi->tech_list))
            <div class="og-code mb-4">
              <div class="og-code-bar"><i></i><i></i><i></i><span>{{ $organisasi->handle }}.config.ts</span></div>
              <div class="og-code-body">
                <div><span class="k">export const</span> <span class="v">{{ \Illuminate\Support\Str::camel($organisasi->handle) }}</span> = {</div>
                @if($organisasi->tagline)
                  <div class="in c">// {{ $organisasi->tagline }}</div>
                @endif
                @if(count($organisasi->tech_list))
                  <div class="in"><span class="p">stack</span>: [
                    @foreach($organisasi->tech_list as $t)<span class="og-chip">{{ $t }}</span>@endforeach
                  ],</div>
                @endif
                <div>};</div>
              </div>
            </div>
          @endif

          <!-- Banner / Foto Kegiatan (Jika Ada) -->
          @if(!empty($organisasi->foto_kegiatan))
            <div class="mb-4 rounded-4 overflow-hidden shadow-sm">
              <img src="{{ asset('storage/' . $organisasi->foto_kegiatan) }}" alt="Kegiatan {{ $organisasi->nama_organisasi }}" class="w-100" style="max-height: 380px; object-fit: cover;">
            </div>
          @endif

          <!-- Summary Key Info Cards -->
          <div class="row g-3 mb-4">
            <div class="col-sm-6">
              <div class="info-badge-box">
                <div class="info-badge-icon"><i class="bi bi-person-fill"></i></div>
                <div>
                  <small class="text-muted d-block">Ketua Organisasi</small>
                  <strong class="text-dark">{{ $organisasi->nama_ketua ?: 'Belum diisi' }}</strong>
                </div>
              </div>
            </div>

            @if(!empty($organisasi->nama_wakil))
              <div class="col-sm-6">
                <div class="info-badge-box">
                  <div class="info-badge-icon" style="background: #FED802;"><i class="bi bi-person-check"></i></div>
                  <div>
                    <small class="text-muted d-block">Wakil Ketua</small>
                    <strong class="text-dark">{{ $organisasi->nama_wakil }}</strong>
                  </div>
                </div>
              </div>
            @endif

            @if(!empty($organisasi->pembina))
              <div class="col-sm-6">
                <div class="info-badge-box">
                  <div class="info-badge-icon" style="background: #046B26; color: #ffffff;"><i class="bi bi-mortarboard-fill"></i></div>
                  <div>
                    <small class="text-muted d-block">Dosen Pembina</small>
                    <strong class="text-dark">{{ $organisasi->pembina }}</strong>
                  </div>
                </div>
              </div>
            @endif

            @if(!empty($organisasi->periode))
              <div class="col-sm-6">
                <div class="info-badge-box">
                  <div class="info-badge-icon" style="background: #FED802; color: #046B26;"><i class="bi bi-calendar-check"></i></div>
                  <div>
                    <small class="text-muted d-block">Masa Bakti</small>
                    <strong class="text-dark">Tahun {{ $organisasi->periode }}</strong>
                  </div>
                </div>
              </div>
            @endif

            @if(!empty($organisasi->jumlah_anggota))
              <div class="col-sm-6">
                <div class="info-badge-box">
                  <div class="info-badge-icon" style="background: #16161f; color: #FED802;"><i class="bi bi-people-fill"></i></div>
                  <div>
                    <small class="text-muted d-block">Jumlah Anggota</small>
                    <strong class="text-dark">{{ number_format($organisasi->jumlah_anggota, 0, ',', '.') }} mahasiswa</strong>
                  </div>
                </div>
              </div>
            @endif
          </div>

          <!-- Deskripsi & Profil -->
          <div class="mb-4">
            <h3 class="section-subtitle">
              <i class="bi bi-card-text text-primary"></i> Profil Lembaga
            </h3>
            <div class="rich-content">
              {!! $organisasi->deskripsi ?: '<p>Belum ada deskripsi profil untuk organisasi ini.</p>' !!}
            </div>
          </div>

          <!-- Visi & Misi (Jika Ada) -->
          @if(!empty($organisasi->visi) || !empty($organisasi->misi))
            <div class="visi-misi-card">
              @if(!empty($organisasi->visi))
                <div class="mb-3">
                  <h4 class="h6 fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-bullseye text-danger"></i> Visi
                  </h4>
                  <p class="mb-0 text-secondary" style="font-size: 14.5px;">{{ strip_tags(html_entity_decode($organisasi->visi)) }}</p>
                </div>
              @endif

              @if(!empty($organisasi->misi))
                <div>
                  <h4 class="h6 fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-list-check text-success"></i> Misi
                  </h4>
                  <div class="text-secondary" style="font-size: 14.5px; white-space: pre-line;">{{ strip_tags(html_entity_decode($organisasi->misi)) }}</div>
                </div>
              @endif
            </div>
          @endif

          @if($organisasi->images->count())
            <div class="mb-4 mt-4" id="galeri">
              <h3 class="section-subtitle">
                <i class="bi bi-images text-primary"></i> Galeri Kegiatan <small class="text-muted fw-normal ms-1" style="font-size: 13px;">{{ $organisasi->images->count() }} foto</small>
              </h3>
              <div class="og-gallery {{ $organisasi->images->count() >= 3 ? 'is-featured' : ($organisasi->images->count() == 2 ? 'is-pair' : '') }}">
                @foreach($organisasi->images as $img)
                  <a href="{{ $img->url }}" data-lb-index="{{ $loop->index }}" aria-label="Perbesar foto {{ $loop->iteration }}">
                    <img src="{{ $img->url }}" alt="{{ $img->caption ?: $organisasi->nama_organisasi . ' ' . $loop->iteration }}" loading="lazy">
                    @if($img->caption)<figcaption>{{ $img->caption }}</figcaption>@endif
                  </a>
                @endforeach
              </div>
            </div>
          @endif

          <!-- Back Button -->
          <div class="pt-3 border-top d-flex justify-content-between align-items-center">
            <a href="{{ route('homepage.organisasi') }}" class="btn btn-outline-secondary btn-sm px-3">
              <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Organisasi
            </a>

            @if(!empty($organisasi->link_pendaftaran))
              <a href="{{ $organisasi->link_pendaftaran }}" target="_blank" class="btn btn-success btn-sm px-4 fw-semibold">
                <i class="bi bi-pencil-square me-1"></i> Gabung Sekarang
              </a>
            @endif
          </div>
        </div>
      </div>

      <!-- Sidebar Column -->
      <div class="col-lg-4" data-aos="fade-left">
        <!-- Contact Card -->
        <div class="bg-white p-4 rounded-4 shadow-sm border mb-4">
          <h4 class="h6 fw-bold text-dark border-bottom pb-2 mb-3">
            <i class="bi bi-share-fill me-2 text-primary"></i>Kontak & Media Sosial
          </h4>

          <div class="d-flex flex-column gap-2 mb-3">
            @if(!empty($organisasi->instagram))
              <a href="{{ $organisasi->instagram }}" target="_blank" class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none text-dark bg-light border">
                <i class="bi bi-instagram text-danger fs-5"></i>
                <span class="small fw-semibold">Instagram Resmi</span>
                <i class="bi bi-box-arrow-up-right ms-auto text-muted small"></i>
              </a>
            @endif

            @if(!empty($organisasi->github))
              <a href="{{ $organisasi->github }}" target="_blank" rel="noopener" class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none text-white" style="background:#16161f;">
                <i class="bi bi-github fs-5"></i>
                <span class="small fw-semibold">GitHub / Repository</span>
                <i class="bi bi-box-arrow-up-right ms-auto small opacity-75"></i>
              </a>
            @endif

            @if(!empty($organisasi->website))
              <a href="{{ $organisasi->website }}" target="_blank" rel="noopener" class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none text-dark bg-light border">
                <i class="bi bi-globe2 text-primary fs-5"></i>
                <span class="small fw-semibold text-truncate">{{ preg_replace('#^https?://#', '', rtrim($organisasi->website, '/')) }}</span>
                <i class="bi bi-box-arrow-up-right ms-auto text-muted small"></i>
              </a>
            @endif

            @if(!empty($organisasi->email))
              <a href="mailto:{{ $organisasi->email }}" class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none text-dark bg-light border">
                <i class="bi bi-envelope-fill text-primary fs-5"></i>
                <span class="small fw-semibold">{{ $organisasi->email }}</span>
                <i class="bi bi-send ms-auto text-muted small"></i>
              </a>
            @endif

            @if(!empty($organisasi->link_pendaftaran))
              <a href="{{ $organisasi->link_pendaftaran }}" target="_blank" class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none text-white bg-success">
                <i class="bi bi-pencil-square fs-5"></i>
                <span class="small fw-semibold">Link Formulir Oprec</span>
                <i class="bi bi-box-arrow-up-right ms-auto small"></i>
              </a>
            @endif
          </div>

          <div class="small text-muted p-2 rounded-3 bg-light border">
            <i class="bi bi-geo-alt-fill text-warning me-1"></i>
            Sekretariat Bersama Gedung Fakultas Sains dan Teknologi Batam
          </div>
        </div>

        <!-- Other Organizations -->
        @if($otherOrganisasis->count() > 0)
          <div class="bg-white p-4 rounded-4 shadow-sm border">
            <h4 class="h6 fw-bold text-dark border-bottom pb-2 mb-3">
              <i class="bi bi-people-fill me-2 text-warning"></i>Organisasi Lainnya
            </h4>

            @foreach($otherOrganisasis as $other)
              <a href="{{ route('homepage.organisasi.detail', $other->slug) }}" class="sidebar-ormawa-item">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: #faf7fc; border: 1px solid #d4edd9; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                  @if(!empty($other->logo))
                    <img src="{{ asset('storage/' . $other->logo) }}" alt="{{ $other->nama_organisasi }}" style="max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 50%;">
                  @else
                    <span class="small fw-bold text-primary">{{ strtoupper(substr($other->singkatan ?: $other->nama_organisasi, 0, 2)) }}</span>
                  @endif
                </div>
                <div class="overflow-hidden">
                  <div class="fw-bold text-dark text-truncate" style="font-size: 13.5px;">{{ $other->nama_organisasi }}</div>
                  <small class="text-muted d-block">{{ $other->kategori }}</small>
                </div>
              </a>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
</section>

@if($organisasi->images->count())
<div class="og-lb" id="ogLightbox" aria-modal="true" role="dialog" aria-label="Galeri foto">
  <button type="button" class="lb-close" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
  <button type="button" class="lb-prev" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
  <img src="" alt="">
  <button type="button" class="lb-next" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
  <div class="og-lb-cap"><span></span><em></em></div>
</div>
@endif
@endsection

@push('styles')
<style>
  .og-code { border-radius: 14px; overflow: hidden; background: #0d1117; border: 1px solid #30363d; font: 13px/1.75 "JetBrains Mono", Consolas, monospace; color: #c9d1d9; }
  .og-code-bar { display: flex; align-items: center; gap: 6px; padding: 9px 14px; background: #161b22; border-bottom: 1px solid #30363d; }
  .og-code-bar i { width: 11px; height: 11px; border-radius: 50%; background: #ff5f57; }
  .og-code-bar i:nth-child(2) { background: #febc2e; }
  .og-code-bar i:nth-child(3) { background: #28c840; }
  .og-code-bar span { margin-left: 8px; font-size: 12px; color: #8b949e; }
  .og-code-body { padding: 14px 18px; }
  .og-code .in { padding-left: 20px; }
  .og-code .k { color: #ff7b72; }
  .og-code .v { color: #fed802; }
  .og-code .p { color: #79c0ff; }
  .og-code .c { color: #8b949e; font-style: italic; }
  .og-chip { display: inline-block; margin: 3px 4px; padding: 1px 10px; border-radius: 5px; font-size: 12px; color: #a5d6ff; background: rgba(56,139,253,.12); border: 1px solid rgba(56,139,253,.3); }

  .og-gallery { display: grid; grid-template-columns: repeat(3, 1fr); grid-auto-rows: 160px; gap: 12px; }
  .og-gallery a { position: relative; display: block; border-radius: 14px; overflow: hidden; background: #e2e8f0; }
  .og-gallery.is-featured a:first-child { grid-column: span 2; grid-row: span 2; }
  .og-gallery.is-pair { grid-template-columns: repeat(2, 1fr); grid-auto-rows: 230px; }
  .og-gallery img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s cubic-bezier(.2,.8,.2,1); }
  .og-gallery a::after { content: "\F52A"; font-family: "bootstrap-icons"; position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 26px; color: #fff; background: rgba(15,15,22,.45); opacity: 0; transition: opacity .3s; }
  .og-gallery a:hover img { transform: scale(1.08); }
  .og-gallery a:hover::after { opacity: 1; }
  .og-gallery figcaption { position: absolute; left: 0; right: 0; bottom: 0; z-index: 1; padding: 22px 12px 10px; font-size: 12.5px; color: #fff; background: linear-gradient(transparent, rgba(0,0,0,.7)); }

  .og-lb { position: fixed; inset: 0; z-index: 2000; display: none; align-items: center; justify-content: center; background: rgba(5,5,10,.94); backdrop-filter: blur(6px); }
  .og-lb.open { display: flex; }
  .og-lb img { max-width: 90vw; max-height: 80vh; border-radius: 12px; box-shadow: 0 30px 80px rgba(0,0,0,.6); }
  .og-lb-cap { position: absolute; left: 0; right: 0; bottom: 26px; text-align: center; color: #fff; font-size: 14px; }
  .og-lb-cap span { font-family: "JetBrains Mono", Consolas, monospace; color: var(--uis-yellow, #fed802); margin-right: 10px; }
  .og-lb button { position: absolute; width: 50px; height: 50px; border: 0; border-radius: 50%; font-size: 22px; color: #fff; background: rgba(255,255,255,.1); transition: background .2s; }
  .og-lb button:hover { background: var(--uis-purple, #9f1521); }
  .og-lb .lb-close { top: 20px; right: 20px; }
  .og-lb .lb-prev { left: 20px; top: 50%; margin-top: -25px; }
  .og-lb .lb-next { right: 20px; top: 50%; margin-top: -25px; }
  @media (max-width: 575.98px) {
    .og-gallery { grid-template-columns: repeat(2, 1fr); grid-auto-rows: 120px; }
  }
</style>
@endpush

@push('scripts')
<script>
(function () {
  var lb = document.getElementById('ogLightbox');
  if (!lb) return;
  var items = @json($organisasi->images->map(fn ($i) => ['src' => $i->url, 'cap' => $i->caption])->values());
  var img = lb.querySelector('img'), num = lb.querySelector('.og-lb-cap span'), cap = lb.querySelector('.og-lb-cap em');
  var idx = 0, startX = null;
  function show(i) {
    idx = (i + items.length) % items.length;
    img.src = items[idx].src;
    img.alt = items[idx].cap || '';
    num.textContent = String(idx + 1).padStart(2, '0') + ' / ' + String(items.length).padStart(2, '0');
    cap.textContent = items[idx].cap || '';
  }
  function open(i) { show(i); lb.classList.add('open'); document.body.style.overflow = 'hidden'; }
  function close() { lb.classList.remove('open'); document.body.style.overflow = ''; }
  document.querySelectorAll('.og-gallery [data-lb-index]').forEach(function (el) {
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
