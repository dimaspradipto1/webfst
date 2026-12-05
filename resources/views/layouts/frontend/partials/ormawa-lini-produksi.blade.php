{{-- Section Organisasi Mahasiswa — konsep lini produksi (Teknik Industri) --}}
@php
  $os = $organisasiSetting ?? null;
  $orgs = $organisasis ?? collect();
  $plain = fn ($html) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(preg_replace('/<[^>]+>/', ' $0 ', (string) $html)))));

  $rawJudul = $os?->judul ?: 'Organisasi Mahasiswa FST';
  $highlight = $os?->judul_highlight ?: (!$os?->judul ? 'Mahasiswa FST' : null);
  $judulHtml = (!empty($highlight) && str_contains($rawJudul, $highlight))
      ? str_replace(e($highlight), '<em>' . e($highlight) . '</em>', e($rawJudul))
      : e($rawJudul);
  $desc = strip_tags($os?->deskripsi ?: 'Himpunan program studi, badan eksekutif, dan komunitas mahasiswa FST — setiap organisasi adalah satu stasiun kerja yang membentuk karakter, kepemimpinan, dan kolaborasi.');
  $ctaUrl = !empty($os?->tombol_url) ? $os->tombol_url : route('homepage.organisasi');
  $totalAnggota = (int) $orgs->sum('jumlah_anggota');
  $kategoriCount = $orgs->pluck('kategori')->filter()->unique()->count();
@endphp

<section class="pl-section" id="organisasi-mahasiswa">
  {{-- Pembatas dengan section Prestasi --}}
  <div class="pl-tape" aria-hidden="true">
    <span><i class="bi bi-exclamation-triangle-fill"></i> AREA BERIKUTNYA · ORGANISASI MAHASISWA <i class="bi bi-arrow-down"></i></span>
  </div>
  <div class="pl-bg" aria-hidden="true"></div>

  <div class="container position-relative">
    <div class="row align-items-end g-4 mb-4">
      <div class="col-lg-7" data-aos="fade-up">
        <span class="pl-label"><i class="bi bi-gear-wide-connected"></i> {{ $os?->badge_teks ?: 'Lini Produksi · Ormawa FST' }}</span>
        <h2 class="pl-title">{!! nl2br($judulHtml) !!}</h2>
        <p class="pl-desc">{{ $desc }}</p>
      </div>
      <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
        <div class="pl-kpi">
          <div><small>Stasiun Aktif</small><strong>{{ str_pad($orgs->count(), 2, '0', STR_PAD_LEFT) }}</strong></div>
          <div><small>Kategori</small><strong>{{ str_pad($kategoriCount, 2, '0', STR_PAD_LEFT) }}</strong></div>
          <div><small>Total Anggota</small><strong>{{ $totalAnggota ? number_format($totalAnggota, 0, ',', '.') : '—' }}</strong></div>
          <div><small>Status Lini</small><strong class="pl-run {{ $orgs->count() ? '' : 'is-idle' }}"><i></i>{{ $orgs->count() ? 'RUNNING' : 'IDLE' }}</strong></div>
        </div>
      </div>
    </div>

    <div class="pl-floor" data-aos="fade-up">
      <div class="pl-track" id="plTrack">
        <div class="pl-rail" id="plRail">
          <div class="pl-conveyor" aria-hidden="true"><span class="pl-belt"></span></div>
          @if($orgs->count())
            <span class="pl-product" id="plProduct" aria-hidden="true"><i class="bi bi-box-seam"></i></span>
          @endif

          @forelse($orgs as $i => $org)
            @php
              $code = 'ST-' . str_pad($i + 1, 2, '0', STR_PAD_LEFT);
              $name = $org->singkatan ?: $org->nama_organisasi;
              $initial = strtoupper(mb_substr($name, 0, 2));
              $text = \Illuminate\Support\Str::limit($plain($org->tagline ? rtrim($org->tagline, '.!? ') . '. ' . $org->deskripsi : ($org->deskripsi ?: $org->visi)) ?: 'Organisasi mahasiswa Fakultas Sains dan Teknologi.', 150);
              $detailUrl = route('homepage.organisasi.detail', $org->slug ?: $org->id);
            @endphp
            <article class="pl-st {{ $i === 0 ? 'is-active' : '' }}" data-i="{{ $i }}">
              {{-- Modal deskripsi di atas mesin --}}
              <div class="pl-pop" role="dialog" aria-label="{{ $org->nama_organisasi }}">
                <div class="pl-pop-head">
                  <span>{{ $code }} · WORK ORDER</span>
                  <span class="pl-pop-kat">{{ $org->kategori ?: 'Ormawa' }}</span>
                </div>
                <div class="pl-pop-id">
                  <span class="pl-pop-logo">
                    @if($org->logo_url)<img src="{{ $org->logo_url }}" alt="Logo {{ $name }}" loading="lazy">@else{{ $initial }}@endif
                  </span>
                  <div>
                    <h3>{{ $name }}</h3>
                    @if($org->singkatan)<small>{{ $org->nama_organisasi }}</small>@endif
                  </div>
                </div>
                <p>{{ $text }}</p>
                <dl class="pl-spec">
                  <div><dt>Ketua</dt><dd>{{ $org->nama_ketua ?: '—' }}</dd></div>
                  <div><dt>Anggota</dt><dd>{{ $org->jumlah_anggota ?: '—' }}</dd></div>
                  <div><dt>Periode</dt><dd>{{ $org->periode ?: '—' }}</dd></div>
                </dl>
                <a href="{{ $detailUrl }}" class="pl-pop-btn">Detail Organisasi <i class="bi bi-arrow-right"></i></a>
              </div>

              {{-- Mesin / stasiun kerja --}}
              <button type="button" class="pl-machine" aria-label="Stasiun {{ $code }}: {{ $org->nama_organisasi }}">
                <span class="pl-stack"><i></i><i></i><i></i></span>
                <span class="pl-frame">
                  <span class="pl-window">
                    @if($org->cover_url)
                      <img src="{{ $org->cover_url }}" alt="{{ $org->nama_organisasi }}" loading="lazy">
                    @else
                      <span class="pl-window-empty"><i class="bi bi-gear-wide-connected"></i>{{ $initial }}</span>
                    @endif
                    <span class="pl-scan"></span>
                  </span>
                  <span class="pl-hmi">
                    <b>{{ $code }}</b>
                    <span>{{ \Illuminate\Support\Str::limit($name, 16) }}</span>
                    <i class="pl-led"></i>
                  </span>
                </span>
                <span class="pl-legs"></span>
              </button>
            </article>
          @empty
            @foreach([1, 2, 3] as $n)
              <article class="pl-st pl-st-ghost {{ $n === 2 ? 'is-active' : '' }}">
                @if($n === 2)
                  <div class="pl-pop">
                    <div class="pl-pop-head"><span>LINE STATUS</span><span class="pl-pop-kat">IDLE</span></div>
                    <p class="mt-2">Lini siap beroperasi. Data organisasi mahasiswa belum ditambahkan.</p>
                  </div>
                @endif
                <span class="pl-machine">
                  <span class="pl-stack"><i></i><i></i><i></i></span>
                  <span class="pl-frame"><span class="pl-window"><span class="pl-window-empty"><i class="bi bi-plus-lg"></i>SLOT</span></span>
                  <span class="pl-hmi"><b>ST-0{{ $n }}</b><span>kosong</span><i class="pl-led"></i></span></span>
                  <span class="pl-legs"></span>
                </span>
              </article>
            @endforeach
          @endforelse
        </div>
      </div>
    </div>

    <div class="pl-hmibar" data-aos="fade-up">
      <div class="pl-hmibar-ctrl">
        <button type="button" id="plPrev" aria-label="Stasiun sebelumnya"><i class="bi bi-skip-backward-fill"></i></button>
        <button type="button" id="plPause" aria-label="Jeda / jalankan"><i class="bi bi-pause-fill"></i></button>
        <button type="button" id="plNext" aria-label="Stasiun berikutnya"><i class="bi bi-skip-forward-fill"></i></button>
        <span class="pl-hmibar-pos" id="plPos">{{ $orgs->count() ? 'ST-01' : 'ST-00' }} / {{ str_pad($orgs->count(), 2, '0', STR_PAD_LEFT) }}</span>
      </div>
      <span class="pl-hint"><i class="bi bi-hand-index"></i> {{ $os?->hint_teks && !str_contains(strtolower($os->hint_teks), 'kartu') ? $os->hint_teks : 'Klik stasiun untuk membuka profil organisasi' }}</span>
      <a href="{{ $ctaUrl }}" class="pl-cta">{{ $os?->tombol_teks ?: 'Lihat Semua Organisasi' }} <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</section>

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/ormawa-line.css') }}?v={{ filemtime(public_path('frontend/css/ormawa-line.css')) }}">
@endpush

@push('scripts')
<script>
(function () {
  var root = document.getElementById('organisasi-mahasiswa');
  var rail = document.getElementById('plRail');
  var track = document.getElementById('plTrack');
  var product = document.getElementById('plProduct');
  if (!root || !rail || !product) return;
  var st = [].slice.call(rail.querySelectorAll('.pl-st'));
  var posEl = document.getElementById('plPos');
  var pauseBtn = document.getElementById('plPause');
  var total = st.length, idx = 0, timer = null, paused = false, hover = false;
  var pad = function (n) { return (n < 10 ? '0' : '') + n; };

  function go(i, smooth) {
    idx = (i + total) % total;
    var s = st[idx];
    var m = s.querySelector('.pl-machine');
    product.style.left = (s.offsetLeft + m.offsetLeft + m.offsetWidth / 2) + 'px';
    st.forEach(function (x) { if (x !== s) x.classList.remove('is-active'); });
    if (smooth === false) {
      s.classList.add('is-active');
    } else {
      s.classList.remove('is-active');
      clearTimeout(go.t);
      go.t = setTimeout(function () { s.classList.add('is-active'); }, 650);
    }
    posEl.textContent = 'ST-' + pad(idx + 1) + ' / ' + pad(total);
    var target = s.offsetLeft - (track.clientWidth - s.offsetWidth) / 2;
    track.scrollTo({ left: Math.max(0, target), behavior: smooth === false ? 'auto' : 'smooth' });
  }
  function tick() { if (!paused && !hover) go(idx + 1); }
  function play() { clearInterval(timer); timer = setInterval(tick, 4200); }

  st.forEach(function (s, i) {
    s.querySelector('.pl-machine').addEventListener('click', function () { go(i); play(); });
  });
  document.getElementById('plPrev').addEventListener('click', function () { go(idx - 1); play(); });
  document.getElementById('plNext').addEventListener('click', function () { go(idx + 1); play(); });
  pauseBtn.addEventListener('click', function () {
    paused = !paused;
    this.innerHTML = paused ? '<i class="bi bi-play-fill"></i>' : '<i class="bi bi-pause-fill"></i>';
    root.classList.toggle('is-paused', paused);
  });
  track.addEventListener('mouseenter', function () { hover = true; });
  track.addEventListener('mouseleave', function () { hover = false; });
  window.addEventListener('resize', function () { go(idx, false); });

  go(0, false);
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (en) {
      if (en[0].isIntersecting) { io.disconnect(); play(); }
    }, { threshold: 0.2 });
    io.observe(track);
  } else { play(); }
})();
</script>
@endpush
