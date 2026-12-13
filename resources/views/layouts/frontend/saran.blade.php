@extends('layouts.frontend.template')

@section('title', 'Saran & Masukan — Fakultas Sains dan Teknologi')
@section('meta_description', 'Sampaikan saran, kritik, keluhan, atau apresiasi untuk Fakultas Sains dan Teknologi Universitas Ibnu Sina, program studi, dan laboratorium. Dapat dikirim secara anonim dan dilacak dengan kode tiket.')

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/saran.css') }}?v={{ filemtime(public_path('frontend/css/saran.css')) }}">
{{-- Editor TinyMCE (lokal) dimuat di <head> agar tidak ikut dijalankan ulang oleh sinkron live --}}
<script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
@endpush

@php
    $SR = \App\Models\Saran::class;
    $oldTujuan = old('tujuan', $preTujuan ?? 'fakultas');
    $adaErr = $errors->any();
@endphp

@section('content')
<section class="sr-hero">
  <div class="container">
    <nav class="sr-crumb" aria-label="breadcrumb">
      <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill"></i> Beranda</a><span>/</span>
      <span class="active">Saran &amp; Masukan</span>
    </nav>
    <div class="row align-items-center g-4">
      <div class="col-lg-7" data-aos="fade-right">
        <h1>Suara Anda, <span>Perbaikan Kami</span></h1>
        <p>Sampaikan saran, kritik, keluhan, pertanyaan, atau apresiasi untuk Fakultas, Program Studi, maupun Laboratorium FST. Setiap masukan dibaca, ditindaklanjuti oleh unit terkait, dan dapat Anda pantau statusnya.</p>
        <div class="sr-chips">
          <span><i class="bi bi-incognito"></i> Boleh anonim</span>
          <span><i class="bi bi-ticket-perforated"></i> Kode tiket &amp; PIN</span>
          <span><i class="bi bi-alarm"></i> Ditanggapi ≤ {{ $SR::SLA_HARI }} hari</span>
        </div>
      </div>
      <div class="col-lg-5" data-aos="fade-left">
        <div class="sr-stat">
          <div><b>{{ $statistik['total'] }}</b><span>Masukan diterima (12 bulan)</span></div>
          <div><b>{{ $statistik['persen'] !== null ? $statistik['persen'] . '%' : '—' }}</b><span>Telah ditanggapi</span></div>
          <div><b>{{ $statistik['hari'] === null ? '—' : ($statistik['hari'] < 1 ? '< 1' : str_replace('.', ',', $statistik['hari'])) }}</b><span>Rata-rata hari menanggapi</span></div>
          <div><b>{{ $statistik['puas'] ? number_format($statistik['puas'], 1, ',', '.') : '—' }}<small style="font-size:14px;color:rgba(255,255,255,.7)">{{ $statistik['puas'] ? ' / 5' : '' }}</small></b><span>Kepuasan pelapor</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="sr-body">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="sr-card" id="kirim">
          <h2 class="sr-h"><i class="bi bi-pencil-square"></i> Kirim Saran &amp; Masukan</h2>

          @if (session('saran_ok'))
            <div class="alert alert-success"><i class="bi bi-check-circle-fill me-1"></i> {{ session('saran_ok') }}</div>
          @endif
          @if ($adaErr)
            <div class="alert alert-danger small"><i class="bi bi-exclamation-triangle-fill me-1"></i><b>Periksa kembali isian Anda:</b>
              <ul class="mb-0 mt-1 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
          @endif

          <form action="{{ route('homepage.saran.store') }}" method="POST" enctype="multipart/form-data" class="sr-form" id="srForm" novalidate>
            @csrf
            <div class="sr-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

            <div class="sr-step"><span>1</span> Ditujukan untuk</div>
            <div class="sr-opt" role="radiogroup" aria-label="Unit tujuan">
              @foreach ($SR::TUJUAN as $k => [$lbl, $ic])
                <div>
                  <input type="radio" name="tujuan" value="{{ $k }}" id="tj_{{ $k }}" @checked($oldTujuan === $k)>
                  <label for="tj_{{ $k }}"><i class="bi {{ $ic }}"></i>{{ $lbl }}
                    <small>{{ ['fakultas' => 'Dekanat & layanan fakultas', 'prodi' => 'Kaprodi & dosen prodi', 'lab' => 'Pengelola laboratorium', 'umum' => 'Hal lain di lingkungan FST'][$k] }}</small></label>
                </div>
              @endforeach
            </div>
            <div class="row g-3 mt-1">
              <div class="col-md-6" data-show="prodi">
                <label class="fl" for="srProdi">Program studi <b>*</b></label>
                <select name="layanan_id" id="srProdi" class="form-select @error('layanan_id') is-invalid @enderror">
                  <option value="">— Pilih program studi —</option>
                  @foreach ($prodi as $p)<option value="{{ $p->id }}" @selected((int) old('layanan_id', $preTujuan === 'prodi' ? $preUnit : null) === $p->id)>{{ $p->judul }}</option>@endforeach
                </select>
              </div>
              <div class="col-md-6" data-show="lab">
                <label class="fl" for="srLab">Laboratorium <b>*</b></label>
                <select name="sarana_id" id="srLab" class="form-select @error('sarana_id') is-invalid @enderror">
                  <option value="">— Pilih laboratorium —</option>
                  @foreach ($labs as $l)<option value="{{ $l->id }}" @selected((int) old('sarana_id', $preTujuan === 'lab' ? $preUnit : null) === $l->id)>{{ $l->nama }}</option>@endforeach
                </select>
              </div>
            </div>

            <div class="sr-step"><span>2</span> Jenis &amp; kategori</div>
            <div class="sr-pills mb-3" role="radiogroup" aria-label="Jenis masukan">
              @foreach ($SR::JENIS as $k => [$lbl, $ic, $c])
                <div class="sr-pill" style="--c: {{ $c }}">
                  <input type="radio" name="jenis" value="{{ $k }}" id="jn_{{ $k }}" @checked(old('jenis', 'saran') === $k)>
                  <label for="jn_{{ $k }}"><i class="bi {{ $ic }}"></i> {{ $lbl }}</label>
                </div>
              @endforeach
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="fl" for="srKat">Kategori <b>*</b></label>
                <select name="kategori" id="srKat" class="form-select @error('kategori') is-invalid @enderror" required>
                  <option value="">— Pilih kategori —</option>
                  @foreach ($SR::KATEGORI as $k)<option value="{{ $k }}" @selected(old('kategori', $preTujuan === 'lab' ? 'Laboratorium' : null) === $k)>{{ $k }}</option>@endforeach
                </select>
              </div>
              <div class="col-md-6" id="srKatLainBox" {{ old('kategori') === 'Lainnya' ? '' : 'hidden' }}>
                <label class="fl" for="srKatLain">Tuliskan kategori <b>*</b></label>
                <input type="text" name="kategori_lain" id="srKatLain" maxlength="60" class="form-control @error('kategori_lain') is-invalid @enderror" value="{{ old('kategori_lain') }}" placeholder="Contoh: Parkir, Kantin, Beasiswa">
                @error('kategori_lain')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="sr-step"><span>3</span> Isi masukan</div>
            <div class="mb-3">
              <label class="fl" for="srJudul">Judul singkat <b>*</b></label>
              <input type="text" name="judul" id="srJudul" maxlength="150" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" placeholder="Contoh: AC ruang kuliah lantai 2 tidak dingin" required>
            </div>
            <div class="mb-1">
              <label class="fl" for="srIsi">Uraian <b>*</b></label>
              <div class="sr-editor @error('isi') is-invalid @enderror">
                <textarea name="isi" id="srIsi" rows="8" class="form-control" placeholder="Jelaskan apa yang terjadi, di mana/kapan, dan saran perbaikan yang Anda harapkan.">{{ \App\Models\Saran::keEditor(old('isi')) }}</textarea>
              </div>
              <div class="sr-count"><span id="srIsiN">0</span> / 3000</div>
            </div>
            <div class="mb-1">
              <label class="fl" for="srFile">Lampiran <span class="text-muted fw-normal">(opsional — foto/PDF, maks. 2 MB)</span></label>
              <input type="file" name="lampiran" id="srFile" accept=".jpg,.jpeg,.png,.webp,.pdf" class="form-control @error('lampiran') is-invalid @enderror">
            </div>

            <div class="sr-step"><span>4</span> Identitas pengirim</div>
            <div class="sr-anon mb-3">
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" role="switch" name="anonim" value="1" id="srAnon" @checked(old('anonim'))>
              </div>
              <label for="srAnon" class="small" style="cursor:pointer"><b class="text-dark d-block">Kirim sebagai anonim</b>Nama, NIM, email, dan nomor HP tidak akan disimpan. Anda tetap dapat melacak tanggapan dengan kode tiket &amp; PIN.</label>
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="fl" for="srSebagai">Saya adalah <b>*</b></label>
                <select name="status_pelapor" id="srSebagai" class="form-select" required>
                  @foreach ($SR::PELAPOR as $k => $v)<option value="{{ $k }}" @selected(old('status_pelapor', 'mahasiswa') === $k)>{{ $v }}</option>@endforeach
                </select>
              </div>
              <div class="col-md-6" data-ident>
                <label class="fl" for="srNama">Nama lengkap <b>*</b></label>
                <input type="text" name="nama" id="srNama" maxlength="150" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" autocomplete="name">
              </div>
              <div class="col-md-4" data-ident>
                <label class="fl" for="srNim">NIM / NIP</label>
                <input type="text" name="identitas" id="srNim" maxlength="40" class="form-control @error('identitas') is-invalid @enderror" value="{{ old('identitas') }}">
              </div>
              <div class="col-md-4" data-ident>
                <label class="fl" for="srEmail">Email</label>
                <input type="email" name="email" id="srEmail" maxlength="150" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="email">
              </div>
              <div class="col-md-4" data-ident>
                <label class="fl" for="srHp">No. WhatsApp</label>
                <input type="tel" name="no_hp" id="srHp" maxlength="16" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" autocomplete="tel">
              </div>
              <div class="col-12" data-ident><small class="text-muted"><i class="bi bi-shield-lock me-1"></i>Kontak hanya dipakai unit terkait untuk menanggapi dan tidak pernah ditampilkan di website.</small></div>
            </div>

            <div class="form-check mt-3">
              <input class="form-check-input" type="checkbox" name="izin_publik" value="1" id="srPublik" @checked(old('izin_publik', true))>
              <label class="form-check-label small" for="srPublik">Saya mengizinkan masukan ini beserta tanggapannya ditampilkan di website <b>tanpa identitas</b> sebagai bentuk transparansi.</label>
            </div>

            <div class="mt-3">
              <label class="fl" for="srCap">Verifikasi: berapa hasil <b>*</b></label>
              <div class="sr-cap">
                <code id="srCapQ">{{ $captchaQuestion }}</code>
                <input type="text" name="captcha" id="srCap" inputmode="numeric" maxlength="3" class="form-control @error('captcha') is-invalid @enderror" style="max-width:110px" required autocomplete="off">
                <button type="button" class="btn btn-light btn-sm" id="srCapR" title="Ganti soal"><i class="bi bi-arrow-clockwise"></i></button>
              </div>
            </div>

            <button type="submit" class="sr-btn"><i class="bi bi-send"></i> Kirim Masukan</button>
          </form>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="sr-card sr-side mb-4">
          <h3><i class="bi bi-search me-1"></i> Lacak Masukan</h3>
          <form action="{{ route('homepage.saran.verifikasi') }}" method="POST" class="sr-form">
            @csrf
            <input type="text" name="kode" class="form-control mb-2 text-uppercase" placeholder="Kode tiket (SRN-...)" maxlength="20" required autocomplete="off">
            <input type="text" name="pin" class="form-control mb-2" placeholder="PIN 6 angka" inputmode="numeric" maxlength="6" required autocomplete="off">
            <button class="btn w-100 fw-bold" style="background:#fed802;color:#2b2100;border-radius:10px"><i class="bi bi-arrow-right-circle me-1"></i> Cek Status</button>
          </form>
          @if (count(session('saran_tiket', [])))
            <a href="{{ route('homepage.saran.lacak') }}" class="d-block text-center small mt-2" style="color:#9f1521">Lihat tiket di perangkat ini ({{ count(session('saran_tiket', [])) }})</a>
          @endif
        </div>
        <div class="sr-card sr-side">
          <h3><i class="bi bi-patch-check me-1"></i> Komitmen Kami</h3>
          <ul class="sr-commit">
            <li><i class="bi bi-signpost-split"></i><div><b>Diteruskan ke unit tepat</b>Masukan langsung masuk ke kotak masuk prodi, laboratorium, atau pimpinan fakultas.</div></li>
            <li><i class="bi bi-alarm"></i><div><b>Ditanggapi ≤ {{ $SR::SLA_HARI }} hari</b>Setiap masukan mendapat tanggapan resmi dan status yang jelas.</div></li>
            <li><i class="bi bi-shield-lock"></i><div><b>Identitas terlindungi</b>Identitas tidak pernah dipublikasikan; pilih anonim bila perlu.</div></li>
            <li><i class="bi bi-graph-up-arrow"></i><div><b>Bahan evaluasi mutu</b>Rekap masukan menjadi bahan Audit Mutu Internal &amp; perbaikan berkelanjutan.</div></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="mt-5" id="ditanggapi">
      <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
        <h2 class="sr-h mb-0"><i class="bi bi-chat-square-heart"></i> Masukan yang Telah Ditanggapi</h2>
      </div>
      <div class="sr-filter">
        <a href="{{ route('homepage.saran') }}#ditanggapi" class="{{ ! $fTujuan ? 'active' : '' }}">Semua</a>
        @foreach ($SR::TUJUAN as $k => [$lbl, $ic])
          <a href="{{ route('homepage.saran', ['lihat' => $k]) }}#ditanggapi" class="{{ $fTujuan === $k ? 'active' : '' }}"><i class="bi {{ $ic }} me-1"></i>{{ $lbl }}</a>
        @endforeach
      </div>
      @if ($publik->isEmpty())
        <div class="sr-card text-center text-muted py-5"><i class="bi bi-chat-square-dots fs-1 d-block mb-2" style="color:#cbd5e1"></i>Belum ada masukan yang dipublikasikan{{ $fTujuan ? ' untuk unit ini' : '' }}.</div>
      @else
        <div class="row g-4">
          @foreach ($publik as $s)
            @php [$jl, $ji, $jc] = $SR::JENIS[$s->jenis] ?? [$s->jenis, 'bi-chat', '#475467']; @endphp
            <div class="col-md-6" data-aos="fade-up">
              <article class="sr-item">
                <div class="sr-item-top">
                  <span class="sr-tag" style="color:{{ $jc }};background:{{ $jc }}14"><i class="bi {{ $ji }}"></i>{{ $jl }}</span>
                  <span class="sr-tag"><i class="bi {{ $SR::TUJUAN[$s->tujuan][1] ?? 'bi-building' }}"></i>{{ $s->unit }}</span>
                  <span class="text-muted ms-auto">{{ $s->created_at->timezone(\App\Models\KalenderAkademik::TZ)->translatedFormat('j M Y') }}</span>
                </div>
                <h4>{{ $SR::samarkan($s->judul) }}</h4>
                <p>{{ \Illuminate\Support\Str::limit($SR::samarkan($s->isi), 220) }}</p>
                <div class="sr-reply"><b><i class="bi bi-reply-fill"></i> Tanggapan {{ $s->tujuan === 'prodi' ? 'Program Studi' : ($s->tujuan === 'lab' ? 'Laboratorium' : 'Fakultas') }}</b>{{ \Illuminate\Support\Str::limit($s->balasan, 400) }}</div>
              </article>
            </div>
          @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $publik->links() }}</div>
      @endif
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
  var f = document.getElementById('srForm');
  if (!f) return;
  @if ($adaErr) document.getElementById('kirim').scrollIntoView({ block: 'start' }); @endif
  function tujuan() {
    var v = (f.querySelector('input[name=tujuan]:checked') || {}).value;
    f.querySelectorAll('[data-show]').forEach(function (el) { el.hidden = el.dataset.show !== v; });
  }
  function anon() {
    var on = document.getElementById('srAnon').checked;
    f.querySelectorAll('[data-ident]').forEach(function (el) { el.hidden = on; });
  }
  f.querySelectorAll('input[name=tujuan]').forEach(function (r) { r.addEventListener('change', tujuan); });
  document.getElementById('srAnon').addEventListener('change', anon);
  tujuan(); anon();

  // Kategori "Lainnya" → kolom isian kategori
  var kat = document.getElementById('srKat'), katBox = document.getElementById('srKatLainBox'), katIn = document.getElementById('srKatLain');
  function katLain() { var on = kat.value === 'Lainnya'; katBox.hidden = !on; katIn.required = on; if (on && document.activeElement === kat) katIn.focus(); }
  kat.addEventListener('change', katLain); katLain();

  // Uraian: editor TinyMCE sederhana; disimpan server sebagai teks polos (tanpa tag HTML)
  var isi = document.getElementById('srIsi'), n = document.getElementById('srIsiN');
  function hitung(t) { n.textContent = t.length; n.parentNode.style.color = t.length > 3000 ? '#d92d20' : ''; }
  if (window.tinymce) {
    var lama = tinymce.get('srIsi'); if (lama) lama.remove();
    tinymce.init({
      target: isi,
      base_url: '{{ asset('assets/vendor/tinymce') }}', suffix: '.min',
      height: 240, menubar: false, branding: false, promotion: false, statusbar: false,
      plugins: 'lists autolink link',
      toolbar: 'undo redo | bold italic underline | bullist numlist | link | removeformat',
      paste_as_text: true, link_default_target: '_blank',
      placeholder: isi.getAttribute('placeholder'),
      content_style: 'body { font-family: "Plus Jakarta Sans", Arial, sans-serif; font-size: 15px; line-height: 1.65; color: #1f2937; }',
      setup: function (ed) {
        function sync() { ed.save(); hitung(ed.getContent({ format: 'text' }).trim()); f.setAttribute('data-dirty', '1'); }
        ed.on('input change undo redo keyup', sync);
        ed.on('init', function () { hitung(ed.getContent({ format: 'text' }).trim()); });
      }
    });
  } else {
    isi.addEventListener('input', function () { hitung(isi.value); }); hitung(isi.value);
  }

  var file = document.getElementById('srFile');
  file.addEventListener('change', function () {
    if (file.files[0] && file.files[0].size > 2 * 1024 * 1024) { alert('Ukuran lampiran maksimal 2 MB.'); file.value = ''; }
  });

  document.getElementById('srCapR').addEventListener('click', function () {
    fetch('{{ route('homepage.saran.captcha') }}', { headers: { Accept: 'application/json' }, cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (d) { document.getElementById('srCapQ').textContent = d.question; document.getElementById('srCap').value = ''; })
      .catch(function () {});
  });

  f.addEventListener('submit', function () { if (window.tinymce && tinymce.get('srIsi')) tinymce.get('srIsi').save(); var b = f.querySelector('.sr-btn'); b.disabled = true; b.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengirim…'; });
})();
</script>
@endpush
