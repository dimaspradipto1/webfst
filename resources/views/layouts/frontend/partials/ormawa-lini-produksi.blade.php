{{-- Section Organisasi Mahasiswa — lini produksi industri: kotak masuk mesin, keluar menjadi ormawa --}}
@php
  $os = $organisasiSetting ?? null;
  $orgs = $organisasis ?? collect();
  $plain = fn ($html) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(preg_replace('/<[^>]+>/', ' $0 ', (string) $html)))));

  $rawJudul = $os?->judul ?: 'Organisasi Mahasiswa FST';
  $highlight = $os?->judul_highlight ?: (!$os?->judul ? 'Mahasiswa FST' : null);
  $judulHtml = (!empty($highlight) && str_contains($rawJudul, $highlight))
      ? str_replace(e($highlight), '<em>' . e($highlight) . '</em>', e($rawJudul))
      : e($rawJudul);
  $desc = strip_tags($os?->deskripsi ?: 'Himpunan program studi, badan eksekutif, dan komunitas mahasiswa FST — tempat mahasiswa diproses menjadi pemimpin, kolaborator, dan inovator.');
  $ctaUrl = !empty($os?->tombol_url) ? $os->tombol_url : route('homepage.organisasi');
  $totalAnggota = (int) $orgs->sum('jumlah_anggota');
  $kategoriCount = $orgs->pluck('kategori')->filter()->unique()->count();

  // Geometri scene (proyeksi oblique)
  $B = 300;            // ketinggian conveyor
  $dx = 34; $dy = -22; // kedalaman mesin
  $pts = fn (...$p) => implode(' ', array_map(fn ($q) => round($q[0], 1) . ',' . round($q[1], 1), $p));
  $machines = [
      ['code' => 'M1', 'name' => 'REKRUTMEN',  'x' => 110, 'w' => 190, 'h' => 150, 'type' => 'bowl'],
      ['code' => 'M2', 'name' => 'PEMBINAAN',  'x' => 390, 'w' => 230, 'h' => 185, 'type' => 'robot'],
      ['code' => 'M3', 'name' => 'KADERISASI', 'x' => 712, 'w' => 180, 'h' => 150, 'type' => 'filler'],
  ];
  $stops = array_map(fn ($m) => $m['x'] + $m['w'] / 2 - 22 + 6, $machines);
@endphp

<section class="pl-section" id="organisasi-mahasiswa" data-sig="{{ \App\Models\OrganisasiMahasiswa::liniSignature($orgs, $os) }}" data-sync="{{ route('homepage.organisasi.lini') }}">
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
          <div><small>Output</small><strong>{{ str_pad($orgs->count(), 2, '0', STR_PAD_LEFT) }}</strong></div>
          <div><small>Kategori</small><strong>{{ str_pad($kategoriCount, 2, '0', STR_PAD_LEFT) }}</strong></div>
          <div><small>Total Anggota</small><strong>{{ $totalAnggota ? number_format($totalAnggota, 0, ',', '.') : '—' }}</strong></div>
          <div><small>Status Lini</small><strong class="pl-run {{ $orgs->count() ? '' : 'is-idle' }}"><i></i>{{ $orgs->count() ? 'RUNNING' : 'IDLE' }}</strong></div>
        </div>
      </div>
    </div>

    <div class="lp-plant" id="lpPlant" data-stops='@json($stops)'>
      <div class="row g-0">
        {{-- ── Scene lini produksi ── --}}
        <div class="col-lg-8">
          <div class="lp-scene">
            <svg viewBox="0 0 1000 400" role="img" aria-label="Animasi lini produksi organisasi mahasiswa">
              <defs>
                <linearGradient id="lpSteel" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fbfcfd"/><stop offset="1" stop-color="#d3dae1"/></linearGradient>
                <linearGradient id="lpSteelSide" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#d9dfe5"/><stop offset="1" stop-color="#b9c3cc"/></linearGradient>
                <linearGradient id="lpGlass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#dff0fb" stop-opacity=".55"/><stop offset=".45" stop-color="#cfe6f5" stop-opacity=".16"/><stop offset="1" stop-color="#bcd9ee" stop-opacity=".32"/></linearGradient>
                <linearGradient id="lpRail" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#5b9bd8"/><stop offset="1" stop-color="#1f4f82"/></linearGradient>
                <linearGradient id="lpOrange" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffab4c"/><stop offset="1" stop-color="#d9640f"/></linearGradient>
                <radialGradient id="lpShadow"><stop offset="0" stop-color="#0f172a" stop-opacity=".16"/><stop offset="1" stop-color="#0f172a" stop-opacity="0"/></radialGradient>
              </defs>

              {{-- Bayangan lantai --}}
              @foreach($machines as $m)
                <ellipse cx="{{ $m['x'] + $m['w'] / 2 + 14 }}" cy="378" rx="{{ $m['w'] / 2 + 40 }}" ry="14" fill="url(#lpShadow)"/>
              @endforeach

              {{-- Lapisan belakang mesin: rangka & kaca belakang, mekanisme belakang --}}
              @foreach($machines as $m)
                @php $x = $m['x']; $w = $m['w']; $h = $m['h']; $t = $B - $h; @endphp
                <g class="lp-back">
                  <polygon points="{{ $pts([$x + $dx, $t + $dy], [$x + $w + $dx, $t + $dy], [$x + $w + $dx, $B + $dy], [$x + $dx, $B + $dy]) }}" fill="#eef4f9" fill-opacity=".7" stroke="#c3ccd5" stroke-width="2"/>
                  <line x1="{{ $x + $dx }}" y1="{{ $t + $dy }}" x2="{{ $x + $dx }}" y2="{{ $B + $dy }}" stroke="#b5bfc9" stroke-width="5"/>
                  <line x1="{{ $x + $w + $dx }}" y1="{{ $t + $dy }}" x2="{{ $x + $w + $dx }}" y2="{{ $B + $dy }}" stroke="#b5bfc9" stroke-width="5"/>
                  @if($m['type'] === 'bowl')
                    <g class="lp-bowl">
                      <rect x="{{ $x + 40 }}" y="{{ $B - 70 }}" width="10" height="56" fill="#b8c2cc"/>
                      <path d="M{{ $x + 12 }},{{ $B - 98 }} L{{ $x + 78 }},{{ $B - 98 }} L{{ $x + 70 }},{{ $B - 72 }} L{{ $x + 20 }},{{ $B - 72 }} Z" fill="url(#lpSteel)" stroke="#9aa6b2" stroke-width="1.5"/>
                      <ellipse cx="{{ $x + 45 }}" cy="{{ $B - 98 }}" rx="33" ry="8" fill="#e3e8ed" stroke="#9aa6b2" stroke-width="1.5"/>
                      <ellipse cx="{{ $x + 45 }}" cy="{{ $B - 98 }}" rx="20" ry="4.5" fill="#c3ccd5"/>
                    </g>
                  @elseif($m['type'] === 'robot')
                    <line x1="{{ $x }}" y1="{{ $t }}" x2="{{ $x + $w + $dx }}" y2="{{ $t + $dy }}" stroke="#c3ccd5" stroke-width="3"/>
                    <line x1="{{ $x + $w }}" y1="{{ $t }}" x2="{{ $x + $dx }}" y2="{{ $t + $dy }}" stroke="#c3ccd5" stroke-width="3"/>
                    <rect x="{{ $x + 22 }}" y="{{ $B - 52 }}" width="34" height="40" rx="3" fill="#8b98a6"/>
                  @endif
                </g>
              @endforeach

              {{-- Conveyor --}}
              <g class="lp-conv">
                <polygon points="{{ $pts([0, $B], [1000, $B], [1028, $B - 18], [28, $B - 18]) }}" fill="#3b4756"/>
                <line class="lp-belt" x1="14" y1="{{ $B - 9 }}" x2="1014" y2="{{ $B - 9 }}" stroke="#56657a" stroke-width="12"/>
                <rect x="0" y="{{ $B }}" width="1000" height="11" fill="url(#lpRail)"/>
                <rect x="28" y="{{ $B - 22 }}" width="1000" height="4" fill="#6aa5dc"/>
                @for($lx = 30; $lx < 1000; $lx += 120)
                  <rect x="{{ $lx }}" y="{{ $B + 11 }}" width="6" height="60" fill="#a9b4bf"/>
                  <rect x="{{ $lx - 6 }}" y="{{ $B + 69 }}" width="18" height="4" fill="#8b98a6"/>
                @endfor
              </g>

              {{-- Kotak (produk) --}}
              <g id="lpBox" class="lp-box" style="transform: translateX(-80px)">
                <g class="lp-box-inner">
                  <polygon points="{{ $pts([0, 293], [44, 293], [44, 259], [0, 259]) }}" fill="#d9a35f" stroke="#a8722f" stroke-width="1"/>
                  <polygon points="{{ $pts([0, 259], [44, 259], [58, 250], [14, 250]) }}" fill="#ebbd7f" stroke="#a8722f" stroke-width="1"/>
                  <polygon points="{{ $pts([44, 293], [58, 284], [58, 250], [44, 259]) }}" fill="#c08a46" stroke="#a8722f" stroke-width="1"/>
                  <rect x="17" y="259" width="10" height="34" fill="#f3d9a8" opacity=".75"/>
                  <text id="lpBoxLabel" x="22" y="282" text-anchor="middle" class="lp-box-text">#01</text>
                </g>
              </g>

              {{-- Mekanisme depan (di atas kotak) --}}
              @foreach($machines as $mi => $m)
                @php $x = $m['x']; $w = $m['w']; $h = $m['h']; $t = $B - $h; $cx = $stops[$mi] + 22; @endphp
                <g class="lp-mech" data-m="{{ $mi }}">
                  @if($m['type'] === 'robot')
                    <rect x="{{ $cx - 30 }}" y="{{ $t + 4 }}" width="60" height="10" rx="2" fill="#9aa6b2"/>
                    <g class="lp-arm">
                      <rect x="{{ $cx - 7 }}" y="{{ $t + 12 }}" width="14" height="70" rx="5" fill="url(#lpOrange)"/>
                      <circle cx="{{ $cx }}" cy="{{ $t + 84 }}" r="9" fill="#e5761a" stroke="#b55a10" stroke-width="2"/>
                      <rect x="{{ $cx - 5 }}" y="{{ $t + 88 }}" width="10" height="34" rx="4" fill="url(#lpOrange)"/>
                      <rect x="{{ $cx - 14 }}" y="{{ $t + 120 }}" width="28" height="6" rx="2" fill="#4b5563"/>
                      <rect x="{{ $cx - 14 }}" y="{{ $t + 124 }}" width="5" height="10" fill="#4b5563"/>
                      <rect x="{{ $cx + 9 }}" y="{{ $t + 124 }}" width="5" height="10" fill="#4b5563"/>
                    </g>
                  @elseif($m['type'] === 'filler')
                    <rect x="{{ $x + 18 }}" y="{{ $t + 26 }}" width="{{ $w - 36 }}" height="16" rx="3" fill="url(#lpSteel)" stroke="#9aa6b2"/>
                    <g class="lp-nozzles">
                      @for($n = 0; $n < 4; $n++)
                        @php $nx = $x + 34 + $n * (($w - 68) / 3); @endphp
                        <rect x="{{ $nx - 3 }}" y="{{ $t + 42 }}" width="6" height="48" fill="#a3aeb9"/>
                        <rect x="{{ $nx - 5 }}" y="{{ $t + 88 }}" width="10" height="8" rx="2" fill="#6b7785"/>
                      @endfor
                    </g>
                  @elseif($m['type'] === 'bowl')
                    <path d="M{{ $x + 70 }},{{ $B - 86 }} Q{{ $cx }},{{ $B - 90 }} {{ $cx + 10 }},{{ $B - 44 }}" fill="none" stroke="#a3aeb9" stroke-width="5"/>
                  @endif
                </g>
              @endforeach

              {{-- Lapisan depan mesin: kabinet, kaca depan, rangka, HMI, stack light, plat nama --}}
              @foreach($machines as $mi => $m)
                @php $x = $m['x']; $w = $m['w']; $h = $m['h']; $t = $B - $h; @endphp
                <g class="lp-m" data-m="{{ $mi }}">
                  <rect x="{{ $x - 4 }}" y="{{ $B + 11 }}" width="{{ $w + 8 }}" height="56" fill="url(#lpSteel)" stroke="#aab4be" stroke-width="1.5"/>
                  <polygon points="{{ $pts([$x + $w + 4, $B + 11], [$x + $w + 4 + $dx, $B + 11 + $dy], [$x + $w + 4 + $dx, $B + 67 + $dy], [$x + $w + 4, $B + 67]) }}" fill="url(#lpSteelSide)" stroke="#aab4be" stroke-width="1"/>
                  <rect x="{{ $x + 14 }}" y="{{ $B + 20 }}" width="{{ $w - 28 }}" height="20" rx="3" fill="#1f2937"/>
                  <text x="{{ $x + $w / 2 }}" y="{{ $B + 34 }}" text-anchor="middle" class="lp-plate">{{ $m['code'] }} · {{ $m['name'] }}</text>
                  <rect x="{{ $x + 14 }}" y="{{ $B + 46 }}" width="{{ $w - 28 }}" height="4" rx="2" fill="#9f1521" opacity=".85"/>
                  <rect x="{{ $x }}" y="{{ $B + 67 }}" width="12" height="6" fill="#6b7785"/>
                  <rect x="{{ $x + $w - 12 }}" y="{{ $B + 67 }}" width="12" height="6" fill="#6b7785"/>

                  <polygon points="{{ $pts([$x, $t], [$x + $dx, $t + $dy], [$x + $w + $dx, $t + $dy], [$x + $w, $t]) }}" fill="url(#lpGlass)" stroke="#b5bfc9" stroke-width="2"/>
                  <polygon points="{{ $pts([$x + $w, $t], [$x + $w + $dx, $t + $dy], [$x + $w + $dx, $B + $dy], [$x + $w, $B]) }}" fill="url(#lpGlass)" stroke="#b5bfc9" stroke-width="2"/>
                  <rect x="{{ $x }}" y="{{ $t }}" width="{{ $w }}" height="{{ $h }}" fill="url(#lpGlass)"/>
                  <line x1="{{ $x + 18 }}" y1="{{ $t + 14 }}" x2="{{ $x + 60 }}" y2="{{ $t + 56 }}" stroke="#fff" stroke-opacity=".7" stroke-width="3"/>

                  <rect x="{{ $x - 3 }}" y="{{ $t - 3 }}" width="{{ $w + 6 }}" height="7" fill="url(#lpSteel)" stroke="#a9b3bd"/>
                  <rect x="{{ $x - 3 }}" y="{{ $t }}" width="7" height="{{ $h + 12 }}" fill="url(#lpSteel)" stroke="#a9b3bd"/>
                  <rect x="{{ $x + $w - 4 }}" y="{{ $t }}" width="7" height="{{ $h + 12 }}" fill="url(#lpSteel)" stroke="#a9b3bd"/>
                  <line x1="{{ $x + $w }}" y1="{{ $t }}" x2="{{ $x + $w + $dx }}" y2="{{ $t + $dy }}" stroke="#b5bfc9" stroke-width="5"/>
                  <line x1="{{ $x }}" y1="{{ $t }}" x2="{{ $x + $dx }}" y2="{{ $t + $dy }}" stroke="#b5bfc9" stroke-width="5"/>
                  <line x1="{{ $x + $dx }}" y1="{{ $t + $dy }}" x2="{{ $x + $w + $dx }}" y2="{{ $t + $dy }}" stroke="#b5bfc9" stroke-width="5"/>

                  <rect x="{{ $x + $w - 52 }}" y="{{ $t + 26 }}" width="40" height="30" rx="3" fill="#e5e9ee" stroke="#9aa6b2"/>
                  <rect class="lp-screen" x="{{ $x + $w - 48 }}" y="{{ $t + 30 }}" width="32" height="22" rx="2"/>
                  <rect class="lp-screen-bar" x="{{ $x + $w - 44 }}" y="{{ $t + 44 }}" width="24" height="3"/>

                  <rect x="{{ $x + $w - 6 }}" y="{{ $t - 44 }}" width="3" height="42" fill="#94a3b8"/>
                  <rect class="lp-light lp-light-r" x="{{ $x + $w - 11 }}" y="{{ $t - 50 }}" width="13" height="9" rx="2"/>
                  <rect class="lp-light lp-light-y" x="{{ $x + $w - 11 }}" y="{{ $t - 40 }}" width="13" height="9" rx="2"/>
                  <rect class="lp-light lp-light-g" x="{{ $x + $w - 11 }}" y="{{ $t - 30 }}" width="13" height="9" rx="2"/>
                </g>
              @endforeach

              {{-- Ujung output --}}
              <g class="lp-exit">
                <rect x="928" y="{{ $B - 74 }}" width="62" height="22" rx="4" fill="#16a34a"/>
                <text x="959" y="{{ $B - 59 }}" text-anchor="middle" class="lp-exit-text">OUTPUT ›</text>
              </g>
            </svg>
          </div>
        </div>

        {{-- ── Output bay: ormawa muncul setelah keluar dari lini ── --}}
        <div class="col-lg-4">
          <div class="lp-out" id="lpOut">
            <div class="lp-out-head">
              <span><i class="bi bi-box-seam"></i> OUTPUT BAY</span>
              <span id="lpUnit">UNIT #{{ $orgs->count() ? '01' : '00' }}</span>
            </div>

            <div class="lp-proc {{ $orgs->count() ? '' : 'd-none' }}" id="lpProc">
              <div class="lp-proc-title">Sedang diproses di lini…</div>
              <ol class="lp-steps" id="lpSteps">
                <li><span>M1</span> Rekrutmen anggota</li>
                <li><span>M2</span> Pembinaan &amp; pelatihan</li>
                <li><span>M3</span> Kaderisasi</li>
                <li><span>QC</span> Quality check · siap tampil</li>
              </ol>
              <div class="lp-bar"><i id="lpBar"></i></div>
            </div>

            @forelse($orgs as $i => $org)
              @php
                $name = $org->singkatan ?: $org->nama_organisasi;
                $initial = strtoupper(mb_substr($name, 0, 2));
                $text = \Illuminate\Support\Str::limit($plain($org->tagline ? rtrim($org->tagline, '.!? ') . '. ' . $org->deskripsi : ($org->deskripsi ?: $org->visi)) ?: 'Organisasi mahasiswa Fakultas Sains dan Teknologi.', 140);
              @endphp
              <article class="lp-item" data-i="{{ $i }}" hidden>
                <div class="lp-item-media">
                  @if($org->cover_url)
                    <span class="lp-item-bg" style="background-image:url('{{ $org->cover_url }}')"></span>
                    <img src="{{ $org->cover_url }}" alt="{{ $org->nama_organisasi }}" loading="lazy">
                  @elseif($org->logo_url)
                    <img class="lp-item-logo-big" src="{{ $org->logo_url }}" alt="Logo {{ $name }}" loading="lazy">
                  @else
                    <span class="lp-item-empty">{{ $initial }}</span>
                  @endif
                  <span class="lp-qc"><i class="bi bi-patch-check-fill"></i> QC PASSED</span>
                </div>
                <div class="lp-item-body">
                  <div class="lp-item-id">
                    <span class="lp-item-logo">@if($org->logo_url)<img src="{{ $org->logo_url }}" alt="">@else{{ $initial }}@endif</span>
                    <div>
                      <h3>{{ $name }}</h3>
                      @if($org->singkatan)<small>{{ $org->nama_organisasi }}</small>@endif
                    </div>
                  </div>
                  <span class="lp-kat">{{ $org->kategori ?: 'Organisasi Mahasiswa' }}</span>
                  <p>{{ $text }}</p>
                  <dl class="lp-spec">
                    <div><dt>Ketua</dt><dd>{{ $org->nama_ketua ?: '—' }}</dd></div>
                    <div><dt>Anggota</dt><dd>{{ $org->jumlah_anggota ?: '—' }}</dd></div>
                    <div><dt>Periode</dt><dd>{{ $org->periode ?: '—' }}</dd></div>
                  </dl>
                  <a href="{{ route('homepage.organisasi.detail', $org->slug ?: $org->id) }}" class="lp-btn">Detail Organisasi <i class="bi bi-arrow-right"></i></a>
                </div>
              </article>
            @empty
              <div class="lp-idle">
                <i class="bi bi-pause-circle"></i>
                <strong>Lini dalam status IDLE</strong>
                <span>Data organisasi mahasiswa belum ditambahkan.</span>
              </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>

    <div class="pl-hmibar" data-aos="fade-up">
      <div class="pl-hmibar-ctrl">
        <button type="button" id="plPause" aria-label="Jeda / jalankan"><i class="bi bi-pause-fill"></i></button>
        <button type="button" id="plNext" aria-label="Unit berikutnya"><i class="bi bi-skip-forward-fill"></i></button>
        <span class="pl-hmibar-pos" id="plPos">{{ $orgs->count() ? '01' : '00' }} / {{ str_pad($orgs->count(), 2, '0', STR_PAD_LEFT) }}</span>
      </div>
      <span class="pl-hint"><i class="bi bi-arrow-repeat"></i> Lini berjalan otomatis — setiap kotak yang keluar menampilkan satu organisasi</span>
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
  var current = null;

  // ── Satu instance lini (bisa dihentikan & dibuat ulang saat data berubah) ──
  function initLine() {
    var root = document.getElementById('organisasi-mahasiswa');
    var plant = document.getElementById('lpPlant');
    var box = document.getElementById('lpBox');
    if (!root || !plant || !box) return null;
    var items = [].slice.call(root.querySelectorAll('.lp-item'));
    if (!items.length) { root.classList.add('is-idle'); return null; }

    var stops = JSON.parse(plant.dataset.stops);
    var machines = [].slice.call(root.querySelectorAll('.lp-m'));
    var mechs = [].slice.call(root.querySelectorAll('.lp-mech'));
    var label = document.getElementById('lpBoxLabel');
    var proc = document.getElementById('lpProc');
    var steps = [].slice.call(root.querySelectorAll('#lpSteps li'));
    var bar = document.getElementById('lpBar');
    var unit = document.getElementById('lpUnit');
    var posEl = document.getElementById('plPos');
    var pauseBtn = document.getElementById('plPause');
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var speed = reduce ? 0.35 : 1;
    var idx = 0, gen = 0, paused = false, started = false, dead = false, beat = Date.now();
    var timers = [];
    var pad = function (n) { return (n < 10 ? '0' : '') + n; };

    function wait(ms, g) {
      return new Promise(function (resolve) {
        var left = ms * speed;
        (function tick() {
          if (g !== gen || dead) return resolve(false);
          beat = Date.now();
          if (left <= 0) return resolve(true);
          setTimeout(function () { if (!paused) left -= 100; tick(); }, 100);
        })();
      });
    }
    function moveTo(x, ms) {
      box.style.transition = 'transform ' + (ms * speed) + 'ms cubic-bezier(.45,0,.55,1)';
      box.style.transform = 'translateX(' + x + 'px)';
    }
    function machineOn(i, on) {
      if (machines[i]) machines[i].classList.toggle('is-on', on);
      if (mechs[i]) mechs[i].classList.toggle('is-on', on);
    }
    function setStep(n) {
      steps.forEach(function (s, k) { s.className = k < n ? 'done' : (k === n ? 'now' : ''); });
      bar.style.width = (Math.max(0, Math.min(n, steps.length)) / steps.length * 100) + '%';
    }
    function showProcessing(i) {
      items.forEach(function (it) { it.hidden = true; it.classList.remove('is-in'); });
      proc.classList.remove('d-none');
      unit.textContent = 'UNIT #' + pad(i + 1);
      posEl.textContent = pad(i + 1) + ' / ' + pad(items.length);
      setStep(-1);
    }
    function showOutput(i) {
      proc.classList.add('d-none');
      var it = items[i];
      it.hidden = false;
      void it.offsetWidth;
      it.classList.add('is-in');
    }

    async function cycle(i, g) {
      showProcessing(i);
      label.textContent = '#' + pad(i + 1);
      box.classList.remove('is-pop');
      box.style.transition = 'none';
      box.style.transform = 'translateX(-80px)';
      void box.getBoundingClientRect();
      machines.forEach(function (_, k) { machineOn(k, false); });

      for (var k = 0; k < stops.length; k++) {
        setStep(k); // langkah aktif sejak kotak menuju mesin
        moveTo(stops[k], k === 0 ? 1500 : 1300);
        if (!(await wait(k === 0 ? 1500 : 1300, g))) return false;
        machineOn(k, true);
        if (!(await wait(k === 1 ? 1300 : 1000, g))) return false;
        machineOn(k, false);
      }
      setStep(3); moveTo(950, 1100);
      if (!(await wait(1100, g))) return false;
      setStep(4);
      box.classList.add('is-pop');
      showOutput(i);
      return wait(5200, g);
    }

    async function loop(g) {
      while (g === gen && !dead) {
        var ok;
        try { ok = await cycle(idx, g); }
        catch (e) { if (window.console) console.warn('[lini-produksi]', e); ok = await wait(1500, g); }
        if (!ok || g !== gen || dead) return;
        idx = (idx + 1) % items.length;
      }
    }
    function start(i) {
      if (dead) return;
      started = true; gen++; beat = Date.now();
      idx = ((i % items.length) + items.length) % items.length;
      loop(gen);
    }

    function onPause() {
      paused = !paused;
      this.innerHTML = paused ? '<i class="bi bi-play-fill"></i>' : '<i class="bi bi-pause-fill"></i>';
      root.classList.toggle('is-paused', paused);
    }
    function onNext() {
      paused = false; pauseBtn.innerHTML = '<i class="bi bi-pause-fill"></i>'; root.classList.remove('is-paused');
      start(idx + 1);
    }
    pauseBtn.addEventListener('click', onPause);
    document.getElementById('plNext').addEventListener('click', onNext);

    // Mulai otomatis: saat terlihat, atau paling lambat 2 detik
    function boot() { if (!started) start(0); }
    var io = null;
    if ('IntersectionObserver' in window) {
      io = new IntersectionObserver(function (en) { if (en[0].isIntersecting) { io.disconnect(); boot(); } }, { threshold: 0.2 });
      io.observe(plant);
    }
    timers.push(setTimeout(boot, 2000));
    // Watchdog: bila macet (timer tertahan / error) jalankan ulang otomatis
    timers.push(setInterval(function () {
      if (started && !paused && Date.now() - beat > 9000) start(idx);
    }, 3000));

    return {
      kick: function () { if (!paused) start(started ? idx : 0); },
      destroy: function () {
        dead = true; gen++;
        timers.forEach(function (t) { clearTimeout(t); clearInterval(t); });
        if (io) io.disconnect();
      }
    };
  }

  current = initLine();

  // ── Sinkron otomatis: data baru/ubah di admin langsung masuk ke lini tanpa reload ──
  var syncing = false;
  function sync() {
    var root = document.getElementById('organisasi-mahasiswa');
    if (!root || !root.dataset.sync || syncing || document.hidden) return;
    syncing = true;
    var url = root.dataset.sync;
    fetch(url + (url.indexOf('?') < 0 ? '?' : '&') + 'sig=1&t=' + Date.now(), { headers: { 'Accept': 'application/json' }, cache: 'no-store' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) {
        if (!d || !d.sig || d.sig === root.dataset.sig) return null;
        return fetch(url + '?t=' + Date.now(), { cache: 'no-store' }).then(function (r) { return r.ok ? r.text() : null; });
      })
      .then(function (html) {
        if (!html) return;
        var doc = new DOMParser().parseFromString(html, 'text/html');
        var fresh = doc.getElementById('organisasi-mahasiswa');
        if (!fresh) return;
        if (current) current.destroy();
        var old = document.getElementById('organisasi-mahasiswa');
        fresh.querySelectorAll('[data-aos]').forEach(function (el) { el.classList.add('aos-init', 'aos-animate'); });
        old.replaceWith(document.importNode(fresh, true));
        current = initLine();
        if (current) current.kick();
        if (window.uisFitSections) window.uisFitSections();
      })
      .catch(function () {})
      .then(function () { syncing = false; });
  }
  setInterval(sync, 20000);
  document.addEventListener('visibilitychange', function () {
    if (document.hidden) return;
    if (current) current.kick(); // tab kembali aktif: lanjutkan lini segera
    sync();
  });
  window.addEventListener('focus', sync);
})();
</script>
@endpush
