{{--
  Panel Modul Laboratorium di halaman detail fasilitas:
  jadwal praktikum (semester berjalan), pemakaian terdekat, spesifikasi fasilitas, tata tertib, form peminjaman.
  Variabel: $sarana, $kal, $sem, $jadwal, $pemakaian, $inventaris, $tataTertib
--}}
@php
    $hariTampil = collect(range(1, 6))->merge($jadwal->pluck('hari')->contains(7) ? [7] : [])->all();
    $todayIso = now(\App\Models\KalenderAkademik::TZ)->isoWeekday();
    $minTgl = now(\App\Models\KalenderAkademik::TZ)->addDays(\App\Http\Controllers\LabPublikController::MIN_HARI)->toDateString();
    $maksTgl = now(\App\Models\KalenderAkademik::TZ)->addDays(\App\Http\Controllers\LabPublikController::MAKS_HARI)->toDateString();
    $pinjamErr = $errors->any() && old('_lab');
@endphp

@if ($jadwal->count() || $sarana->bisa_dipinjam)
<div class="fd-panel mb-4" data-aos="fade-up" id="jadwal">
  <h2 class="fd-h"><i class="bi bi-calendar-week"></i> Jadwal Pemakaian
    <small>{{ $kal ? 'Semester ' . \App\Models\KalenderAkademik::namaSemester($sem) . ' ' . $kal->label : '' }}</small></h2>
  @if ($jadwal->isEmpty())
    <div class="fd-empty"><i class="bi bi-calendar-check"></i> Belum ada jadwal praktikum rutin pada semester ini.</div>
  @else
    <div class="lbw" style="--n: {{ count($hariTampil) }}">
      @foreach ($hariTampil as $h)
        <div class="lbw-day {{ $h === $todayIso ? 'is-today' : '' }}">
          <div class="lbw-dh">{{ \App\Models\LabJadwal::HARI[$h] }}@if ($h === $todayIso)<em>HARI INI</em>@endif</div>
          @forelse ($jadwal->where('hari', $h) as $j)
            <div class="lbw-item">
              <b>{{ $j->jam }}</b>
              <span>{{ $j->mata_kuliah }}</span>
              @if ($j->kelas || $j->prodi)<small>{{ collect([$j->kelas, $j->prodi])->filter()->join(' · ') }}</small>@endif
            </div>
          @empty
            <div class="lbw-free">Tersedia</div>
          @endforelse
        </div>
      @endforeach
    </div>
  @endif

  @if ($pemakaian->count())
    <div class="lbw-sub"><i class="bi bi-door-closed"></i> Peminjaman terjadwal (14 hari ke depan)</div>
    <div class="lbw-list">
      @foreach ($pemakaian as $pm)
        <div><b>{{ $pm->tanggal->translatedFormat('D, j M') }}</b><span>{{ substr($pm->jam_mulai, 0, 5) }}–{{ substr($pm->jam_selesai, 0, 5) }} WIB</span><em>Digunakan · {{ $pm->jumlah_peserta }} orang</em></div>
      @endforeach
    </div>
  @endif
</div>
@endif

@if ($inventaris->count())
<div class="fd-panel mb-4" data-aos="fade-up" id="spesifikasi">
  <h2 class="fd-h"><i class="bi bi-cpu"></i> Fasilitas &amp; Spesifikasi <small>{{ $inventaris->flatten()->sum('jumlah_baik') }} unit siap pakai</small></h2>
  <div class="lbs">
    @foreach ($inventaris as $kat => $list)
      <div class="lbs-grp">
        <div class="lbs-kat"><i class="bi {{ \App\Models\LabInventaris::IKON[$kat] ?? 'bi-box-seam' }}"></i>{{ $kat }}</div>
        @foreach ($list as $it)
          <div class="lbs-row">
            <div><b>{{ $it->nama }}</b>@if ($it->spesifikasi)<small>{{ $it->spesifikasi }}</small>@endif</div>
            <span class="lbs-qty">{{ $it->jumlah_baik }} <em>{{ $it->satuan }}</em></span>
          </div>
        @endforeach
      </div>
    @endforeach
  </div>
</div>
@endif

@if ($tataTertib->count())
<div class="fd-panel mb-4" data-aos="fade-up" id="tata-tertib">
  <h2 class="fd-h"><i class="bi bi-list-check"></i> Tata Tertib Laboratorium</h2>
  <ol class="lbt">
    @foreach ($tataTertib as $t)<li>{{ $t }}</li>@endforeach
  </ol>
</div>
@endif

@if ($sarana->bisa_dipinjam)
<div class="fd-panel mb-4" data-aos="fade-up" id="pinjam">
  <h2 class="fd-h"><i class="bi bi-calendar-plus"></i> Ajukan Peminjaman Ruang <small><a href="{{ route('homepage.lab.cek') }}"><i class="bi bi-search"></i> Lacak pengajuan</a></small></h2>
  <ul class="lbp-rule">
    <li><i class="bi bi-clock"></i> Diajukan paling lambat <b>H-{{ \App\Http\Controllers\LabPublikController::MIN_HARI }}</b>, maksimal {{ \App\Http\Controllers\LabPublikController::MAKS_HARI }} hari ke depan</li>
    <li><i class="bi bi-sun"></i> Pukul <b>{{ \App\Http\Controllers\LabPublikController::JAM_BUKA }}–{{ \App\Http\Controllers\LabPublikController::JAM_TUTUP }} WIB</b>, Senin–Sabtu, di luar hari libur</li>
    <li><i class="bi bi-shield-check"></i> Disetujui pengelola lab; status dapat dilacak dengan <b>kode tiket</b></li>
  </ul>

  @if ($pinjamErr)
    <div class="alert alert-danger small"><i class="bi bi-exclamation-triangle-fill me-1"></i><b>Periksa kembali:</b>
      <ul class="mb-0 mt-1 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <form action="{{ route('homepage.lab.pinjam', $sarana->slug) }}" method="POST" class="lbp-form" id="lbpForm" data-avail="{{ route('homepage.lab.ketersediaan', $sarana->slug) }}" novalidate>
    @csrf
    <input type="hidden" name="_lab" value="1">
    <div class="lbp-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

    <div class="lbp-step"><span>1</span> Waktu Peminjaman</div>
    <div class="row g-3">
      <div class="col-md-4">
        <label for="lbpTgl">Tanggal <b>*</b></label>
        <input type="date" id="lbpTgl" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" min="{{ $minTgl }}" max="{{ $maksTgl }}" value="{{ old('tanggal') }}" required>
      </div>
      <div class="col-6 col-md-4">
        <label for="lbpMulai">Jam mulai <b>*</b></label>
        <input type="time" id="lbpMulai" name="jam_mulai" class="form-control @error('jam_mulai') is-invalid @enderror" min="{{ \App\Http\Controllers\LabPublikController::JAM_BUKA }}" max="{{ \App\Http\Controllers\LabPublikController::JAM_TUTUP }}" step="900" value="{{ old('jam_mulai', '08:00') }}" required>
      </div>
      <div class="col-6 col-md-4">
        <label for="lbpSelesai">Jam selesai <b>*</b></label>
        <input type="time" id="lbpSelesai" name="jam_selesai" class="form-control @error('jam_selesai') is-invalid @enderror" min="{{ \App\Http\Controllers\LabPublikController::JAM_BUKA }}" max="{{ \App\Http\Controllers\LabPublikController::JAM_TUTUP }}" step="900" value="{{ old('jam_selesai', '10:00') }}" required>
      </div>
    </div>
    <div class="lbp-avail" id="lbpAvail" hidden></div>

    <div class="lbp-step"><span>2</span> Data Pemohon</div>
    <div class="row g-3">
      <div class="col-md-6">
        <label for="lbpNama">Nama lengkap <b>*</b></label>
        <input type="text" id="lbpNama" name="nama" maxlength="150" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required autocomplete="name">
      </div>
      <div class="col-md-6">
        <label for="lbpJenis">Status <b>*</b></label>
        <select id="lbpJenis" name="jenis_pemohon" class="form-select" required>
          @foreach (\App\Models\LabPeminjaman::JENIS as $k => $v)<option value="{{ $k }}" @selected(old('jenis_pemohon', 'mahasiswa') === $k)>{{ $v }}</option>@endforeach
        </select>
      </div>
      <div class="col-md-6">
        <label for="lbpId">NIM / NIDN / NIP <b>*</b></label>
        <input type="text" id="lbpId" name="identitas" maxlength="40" class="form-control @error('identitas') is-invalid @enderror" value="{{ old('identitas') }}" required>
      </div>
      <div class="col-md-6">
        <label for="lbpProdi">Program studi / Unit</label>
        <input type="text" id="lbpProdi" name="prodi" maxlength="100" class="form-control" value="{{ old('prodi') }}" list="lbpProdiList" placeholder="Pilih / ketik">
        <datalist id="lbpProdiList">@foreach (\App\Models\Layanan::orderBy('id')->pluck('judul') as $pr)<option value="{{ $pr }}">@endforeach</datalist>
      </div>
      <div class="col-md-6">
        <label for="lbpHp">No. HP / WhatsApp <b>*</b></label>
        <input type="tel" id="lbpHp" name="no_hp" maxlength="16" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}" placeholder="081234567890" required autocomplete="tel">
      </div>
      <div class="col-md-6">
        <label for="lbpEmail">Email</label>
        <input type="email" id="lbpEmail" name="email" maxlength="150" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="email">
      </div>
    </div>

    <div class="lbp-step"><span>3</span> Kegiatan</div>
    <div class="row g-3">
      <div class="col-md-9">
        <label for="lbpKeperluan">Keperluan / nama kegiatan <b>*</b></label>
        <textarea id="lbpKeperluan" name="keperluan" rows="3" maxlength="1000" class="form-control @error('keperluan') is-invalid @enderror" placeholder="Contoh: Pelatihan Git untuk anggota HMTI (praktik langsung di PC lab)" required>{{ old('keperluan') }}</textarea>
      </div>
      <div class="col-md-3">
        <label for="lbpPeserta">Jumlah peserta <b>*</b></label>
        <input type="number" id="lbpPeserta" name="jumlah_peserta" min="1" max="{{ $sarana->kapasitas ?: 500 }}" class="form-control @error('jumlah_peserta') is-invalid @enderror" value="{{ old('jumlah_peserta', 1) }}" required>
        @if ($sarana->kapasitas)<small class="text-muted">Maks. {{ $sarana->kapasitas }} orang</small>@endif
      </div>
    </div>

    <div class="form-check mt-3">
      <input class="form-check-input @error('setuju') is-invalid @enderror" type="checkbox" name="setuju" value="1" id="lbpSetuju" @checked(old('setuju')) required>
      <label class="form-check-label small" for="lbpSetuju">Saya bertanggung jawab atas penggunaan ruang &amp; peralatan dan menyetujui {{ $tataTertib->count() ? '' : 'tata tertib laboratorium' }}@if ($tataTertib->count())<a href="#tata-tertib">tata tertib laboratorium</a>@endif.</label>
    </div>
    <button type="submit" class="lbp-btn"><i class="bi bi-send"></i> Kirim Pengajuan</button>
  </form>
</div>
@endif

@push('scripts')
<script>
(function () {
  var f = document.getElementById('lbpForm');
  if (!f) return;
  @if ($pinjamErr) document.getElementById('pinjam').scrollIntoView({ block: 'start' }); @endif
  var tgl = document.getElementById('lbpTgl'), m = document.getElementById('lbpMulai'), s = document.getElementById('lbpSelesai'), box = document.getElementById('lbpAvail');
  var data = null, ctrl = null;
  function esc(t) { var d = document.createElement('div'); d.textContent = t; return d.innerHTML; }
  function render() {
    if (!data) { box.hidden = true; return; }
    var a = m.value, b = s.value, html = '<div class="lbp-av-h"><i class="bi bi-calendar3"></i> ' + esc(data.tanggal) + '</div>', bentrok = null;
    if (data.minggu) html += '<div class="lbp-av-w"><i class="bi bi-x-circle"></i> Hari Minggu — laboratorium tidak melayani peminjaman.</div>';
    else if (data.libur) html += '<div class="lbp-av-w"><i class="bi bi-x-circle"></i> Hari libur: ' + esc(data.libur) + '.</div>';
    else if (!data.slot.length) html += '<div class="lbp-av-ok"><i class="bi bi-check-circle"></i> Seharian tersedia (' + data.buka + '–' + data.tutup + ' WIB).</div>';
    else {
      html += '<div class="lbp-av-t">Sudah terpakai:</div><ul>';
      data.slot.forEach(function (x) {
        var hit = a && b && a < x.selesai && b > x.mulai;
        if (hit && !bentrok) bentrok = x;
        html += '<li class="' + (hit ? 'hit' : '') + '"><b>' + x.mulai + '–' + x.selesai + '</b> ' + esc(x.label) + '</li>';
      });
      html += '</ul>';
      html += bentrok ? '<div class="lbp-av-w"><i class="bi bi-exclamation-triangle"></i> Jam pilihan Anda bentrok. Pilih jam lain.</div>'
                      : '<div class="lbp-av-ok"><i class="bi bi-check-circle"></i> Jam ' + a + '–' + b + ' tersedia.</div>';
    }
    box.innerHTML = html; box.hidden = false;
  }
  function load() {
    if (!tgl.value) { data = null; render(); return; }
    if (ctrl) ctrl.abort();
    ctrl = 'AbortController' in window ? new AbortController() : null;
    box.hidden = false; box.innerHTML = '<div class="text-muted small"><span class="spinner-border spinner-border-sm me-1"></span> Mengecek ketersediaan…</div>';
    fetch(f.dataset.avail + '?tanggal=' + encodeURIComponent(tgl.value), { headers: { Accept: 'application/json' }, signal: ctrl ? ctrl.signal : undefined })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) { data = d; render(); })
      .catch(function () {});
  }
  tgl.addEventListener('change', load);
  m.addEventListener('change', render); s.addEventListener('change', render);
  if (tgl.value) load();
  f.addEventListener('submit', function () { var b = f.querySelector('.lbp-btn'); b.disabled = true; b.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengirim…'; });
})();
</script>
@endpush
