{{-- Section Organisasi Mahasiswa — gaya terminal / IDE (Teknik Informatika) --}}
@php
  $os = $organisasiSetting ?? null;
  $host = $os?->terminal_host ?: 'ormawa@fst-uis';
  $orgs = $organisasis ?? collect();
  $katShort = function ($k) {
      if (preg_match('/\(([^)]+)\)/', (string) $k, $m)) return \Illuminate\Support\Str::slug($m[1]);
      return \Illuminate\Support\Str::slug(implode(' ', array_slice(preg_split('/[\s\/&]+/', (string) $k, -1, PREG_SPLIT_NO_EMPTY), 0, 2)));
  };
  $kategoriList = $orgs->pluck('kategori')->filter()->unique()->values();
  $totalAnggota = (int) $orgs->sum('jumlah_anggota');

  $rawJudul = $os?->judul ?: 'Komunitas, Himpunan & Inovator Muda FST';
  $highlight = $os?->judul_highlight ?: (!$os?->judul ? 'Inovator Muda' : null);
  $judulHtml = (!empty($highlight) && str_contains($rawJudul, $highlight))
      ? str_replace(e($highlight), '<span class="ot-hl">' . e($highlight) . '</span>', e($rawJudul))
      : e($rawJudul);
  $desc = strip_tags($os?->deskripsi ?: 'Himpunan program studi, badan eksekutif, dan komunitas teknologi tempat mahasiswa FST belajar ngoding, riset, berkompetisi, dan membangun proyek nyata bersama.');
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
            <span class="ot-bar-title"><i class="bi bi-terminal"></i> {{ $host }}: ~/ormawa — bash</span>
          </div>
          <div class="ot-term-body">
            <div class="ot-line"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-cmd">whoami</span></div>
            <div class="ot-out"><span class="ot-badge"><span class="ot-pulse"></span>{{ $os?->badge_teks ?: 'ORGANISASI MAHASISWA · FST UIS' }}</span></div>

            <div class="ot-line"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-cmd">cat README.md</span></div>
            <div class="ot-out">
              <h2 class="ot-title">{!! nl2br($judulHtml) !!}</h2>
              <p class="ot-desc">{{ $desc }}</p>
            </div>

            <div class="ot-line"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-cmd">ls ./ormawa --summary</span></div>
            <div class="ot-out">
              <div class="ot-stats">
                <div><strong>{{ $orgs->count() }}</strong><span>organisasi</span></div>
                <div><strong>{{ $kategoriList->count() }}</strong><span>kategori</span></div>
                @if($totalAnggota > 0)
                  <div><strong>{{ number_format($totalAnggota, 0, ',', '.') }}+</strong><span>anggota</span></div>
                @endif
              </div>
            </div>

            <div class="ot-line ot-last"><span class="ot-pr">{{ $host }}<b>:~$</b></span> <span class="ot-caret"></span></div>
          </div>
        </div>

        <div class="ot-actions">
          <a href="{{ $ctaUrl }}" class="ot-btn">
            <span class="ot-btn-pr">$</span> {{ $os?->tombol_teks ?: 'Jelajahi Semua Organisasi' }} <i class="bi bi-arrow-right"></i>
          </a>
          <span class="ot-hint"><i class="bi bi-arrow-left-right"></i> {{ $os?->hint_teks ?: 'Geser kartu atau gunakan tombol panah' }}</span>
        </div>
      </div>

      {{-- ── KANAN: IDE Explorer ── --}}
      <div class="col-lg-7" data-aos="fade-left">
        <div class="ot-ide">
          <div class="ot-tabs" role="tablist">
            <button type="button" class="ot-tab is-active" data-filter="*"><i class="bi bi-folder2-open"></i> all</button>
            @foreach($kategoriList as $kat)
              <button type="button" class="ot-tab" data-filter="{{ $katShort($kat) }}" title="{{ $kat }}"><i class="bi bi-filetype-tsx"></i> {{ $katShort($kat) }}</button>
            @endforeach
          </div>

          @if($orgs->count())
            <div class="ot-track" id="otTrack">
              @foreach($orgs as $i => $org)
                @php
                  $tech = $org->tech_list;
                  $cover = $org->cover_url;
                  $initial = strtoupper(mb_substr($org->singkatan ?: $org->nama_organisasi, 0, 2));
                @endphp
                <article class="ot-card" data-kat="{{ $katShort($org->kategori) }}">
                  <a href="{{ route('homepage.organisasi.detail', $org->slug ?: $org->id) }}" class="ot-card-link" aria-label="Profil {{ $org->nama_organisasi }}">
                    <div class="ot-media">
                      @if($cover)
                        <img src="{{ $cover }}" alt="{{ $org->nama_organisasi }}" loading="lazy">
                      @else
                        <div class="ot-media-empty"><span>&lt;{{ $initial }} /&gt;</span></div>
                      @endif
                      <span class="ot-kat">{{ $org->kategori ?: 'Ormawa' }}</span>
                      @if($org->images->count())
                        <span class="ot-photos"><i class="bi bi-images"></i> {{ $org->images->count() }}</span>
                      @endif
                    </div>
                    <div class="ot-logo">
                      @if($org->logo_url)
                        <img src="{{ $org->logo_url }}" alt="Logo {{ $org->singkatan ?: $org->nama_organisasi }}" loading="lazy">
                      @else
                        {{ $initial }}
                      @endif
                    </div>
                    <div class="ot-card-body">
                      <div class="ot-file">{{ $org->handle }}.config.ts <span>{{ sprintf('%02d', $i + 1) }}</span></div>
                      <h3 class="ot-name">{{ $org->singkatan ?: $org->nama_organisasi }}</h3>
                      @if($org->singkatan)
                        <div class="ot-fullname">{{ $org->nama_organisasi }}</div>
                      @endif
                      <p class="ot-comment">// {{ \Illuminate\Support\Str::limit($org->tagline ?: strip_tags($org->deskripsi ?: ($org->visi ?: 'Organisasi mahasiswa Fakultas Sains dan Teknologi.')), 90) }}</p>
                      @if(count($tech))
                        <div class="ot-chips">
                          @foreach(array_slice($tech, 0, 4) as $t)<span>{{ $t }}</span>@endforeach
                          @if(count($tech) > 4)<span class="more">+{{ count($tech) - 4 }}</span>@endif
                        </div>
                      @endif
                      <div class="ot-foot">
                        <span><i class="bi bi-person-badge"></i> {{ $org->nama_ketua ?: 'Pengurus' }}</span>
                        @if($org->jumlah_anggota)<span><i class="bi bi-people"></i> {{ $org->jumlah_anggota }}</span>@endif
                        <span class="ot-open">open <i class="bi bi-arrow-up-right"></i></span>
                      </div>
                    </div>
                  </a>
                </article>
              @endforeach
            </div>
          @else
            <div class="ot-empty">
              <code><span class="ot-pr">{{ $host }}<b>:~$</b></span> ls ./ormawa</code>
              <code class="ot-dim">total 0 — data organisasi belum ditambahkan.</code>
            </div>
          @endif

          <div class="ot-status">
            <span class="ot-st-main"><i class="bi bi-git"></i> main</span>
            <span><i class="bi bi-check2-circle"></i> <span id="otCount">{{ $orgs->count() }}</span> files</span>
            <span class="ot-st-pos d-none d-sm-inline">UTF-8 · TS</span>
            <span class="ms-auto ot-nav">
              <button type="button" id="otPrev" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
              <span id="otPos">{{ $orgs->count() ? 1 : 0 }}/{{ $orgs->count() }}</span>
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
  var term = document.getElementById('otTerm');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Efek mengetik ala terminal, dijalankan saat section terlihat
  if (term && !reduce && 'IntersectionObserver' in window) {
    var steps = Array.prototype.slice.call(term.querySelectorAll('.ot-line, .ot-out'));
    term.classList.add('ot-anim');
    var run = function () {
      var i = 0;
      (function next() {
        if (i >= steps.length) return;
        var el = steps[i++];
        el.classList.add('is-shown');
        var cmd = el.classList.contains('ot-line') && el.querySelector('.ot-cmd');
        if (!cmd) return setTimeout(next, 260);
        var text = cmd.textContent, k = 0;
        cmd.textContent = '';
        el.classList.add('is-typing');
        (function type() {
          cmd.textContent = text.slice(0, ++k);
          if (k < text.length) return setTimeout(type, 38 + Math.random() * 45);
          el.classList.remove('is-typing');
          setTimeout(next, 220);
        })();
      })();
    };
    var io = new IntersectionObserver(function (entries) {
      if (entries[0].isIntersecting) { io.disconnect(); run(); }
    }, { threshold: 0.35 });
    io.observe(term);
  }

  // Track kartu: filter kategori + navigasi
  var track = document.getElementById('otTrack');
  if (!track) return;
  var cards = Array.prototype.slice.call(track.querySelectorAll('.ot-card'));
  var pos = document.getElementById('otPos'), count = document.getElementById('otCount');
  var visible = function () { return cards.filter(function (c) { return !c.hidden; }); };
  var step = function () { var c = visible()[0]; return c ? c.getBoundingClientRect().width + 18 : 300; };
  var update = function () {
    var v = visible(), idx = Math.round(track.scrollLeft / step());
    pos.textContent = (v.length ? Math.min(idx + 1, v.length) : 0) + '/' + v.length;
  };
  document.getElementById('otPrev').addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
  document.getElementById('otNext').addEventListener('click', function () {
    var atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
    track.scrollTo({ left: atEnd ? 0 : track.scrollLeft + step(), behavior: 'smooth' });
  });
  track.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });

  document.querySelectorAll('.ot-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      document.querySelectorAll('.ot-tab').forEach(function (t) { t.classList.remove('is-active'); });
      this.classList.add('is-active');
      var f = this.dataset.filter;
      cards.forEach(function (c) { c.hidden = !(f === '*' || c.dataset.kat === f); });
      count.textContent = visible().length;
      track.scrollTo({ left: 0 });
      update();
    });
  });

  // Seret dengan mouse (desktop)
  var down = false, sx = 0, sl = 0, moved = false;
  track.addEventListener('mousedown', function (e) { down = true; moved = false; sx = e.pageX; sl = track.scrollLeft; track.classList.add('is-drag'); });
  window.addEventListener('mouseup', function () { down = false; track.classList.remove('is-drag'); });
  track.addEventListener('mousemove', function (e) {
    if (!down) return;
    var dx = e.pageX - sx;
    if (Math.abs(dx) > 5) moved = true;
    track.scrollLeft = sl - dx;
  });
  track.addEventListener('click', function (e) { if (moved) { e.preventDefault(); moved = false; } }, true);
  track.addEventListener('dragstart', function (e) { e.preventDefault(); });
  update();
})();
</script>
@endpush
