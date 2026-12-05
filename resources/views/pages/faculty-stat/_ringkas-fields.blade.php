{{-- Model tampilan + 4 angka ringkas (Program Studi, Mahasiswa, Dosen, Alumni). Param: $stat (nullable) --}}
@php
  $mode = old('display_mode', $stat->display_mode ?? 'ringkas');
  $ringkas = [
      ['key' => 'jumlah_prodi',    'label' => 'prodi_label',     'def' => 'Program Studi',   'icon' => 'bi-mortarboard-fill', 'val' => $stat->jumlah_prodi ?? \App\Models\Layanan::where('aktif', true)->count()],
      ['key' => 'total_mahasiswa', 'label' => 'mahasiswa_label', 'def' => 'Total Mahasiswa', 'icon' => 'bi-people-fill',      'val' => $stat->total_mahasiswa ?? 0],
      ['key' => 'total_dosen',     'label' => 'dosen_label',     'def' => 'Dosen',           'icon' => 'bi-person-workspace', 'val' => $stat->total_dosen ?? 0],
      ['key' => 'total_alumni',    'label' => 'alumni_label',    'def' => 'Alumni',          'icon' => 'bi-award-fill',       'val' => $stat->total_alumni ?? 0],
  ];
@endphp

<div class="card border shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-layout-text-window me-1 text-primary"></i> Model Tampilan di Beranda</h6>
    </div>
    <div class="card-body pt-3">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="stat-mode-card">
                    <input type="radio" name="display_mode" value="ringkas" {{ $mode === 'ringkas' ? 'checked' : '' }}>
                    <span class="stat-mode-body">
                        <strong><i class="bi bi-grid-1x2-fill me-1"></i> Ringkas — 4 Angka</strong>
                        <small>Judul di kiri + 4 kartu angka modern (Program Studi, Mahasiswa, Dosen & Alumni) di atas foto kampus.</small>
                    </span>
                </label>
            </div>
            <div class="col-md-6">
                <label class="stat-mode-card">
                    <input type="radio" name="display_mode" value="tab" {{ $mode === 'tab' ? 'checked' : '' }}>
                    <span class="stat-mode-body">
                        <strong><i class="bi bi-ui-radios me-1"></i> Tab dengan Foto Kampus</strong>
                        <small>Tab Mahasiswa / Prestasi / Kerjasama di atas foto background (pengaturan di bawah).</small>
                    </span>
                </label>
            </div>
        </div>

        <div id="ringkasFields" class="{{ $mode === 'ringkas' ? '' : 'd-none' }}">
            <div class="mb-3">
                <label class="form-label small fw-bold mb-1"><i class="bi bi-text-paragraph me-1 text-primary"></i> Deskripsi Singkat (di bawah judul)</label>
                <textarea name="subtitle" rows="2" maxlength="300" class="form-control @error('subtitle') is-invalid @enderror" placeholder="Pertumbuhan civitas akademika yang terus meningkat menjadi bukti komitmen FST mencetak teknokrat unggul, profesional, dan berdaya saing.">{{ old('subtitle', $stat->subtitle ?? '') }}</textarea>
                <small class="text-muted">Kosongkan untuk memakai teks bawaan. Kata <strong>"Dalam Angka"</strong> pada judul otomatis disorot warna kuning.</small>
            </div>
            <p class="small text-muted mb-2">Angka & label untuk model <strong>Ringkas</strong>:</p>
            <div class="row g-3">
                @foreach($ringkas as $f)
                    <div class="col-sm-6 col-lg-3">
                        <div class="border rounded-3 p-3 h-100 bg-light">
                            <label class="form-label small fw-bold mb-1"><i class="bi {{ $f['icon'] }} me-1 text-primary"></i> Angka</label>
                            <input type="number" min="0" name="{{ $f['key'] }}" class="form-control mb-2 @error($f['key']) is-invalid @enderror" value="{{ old($f['key'], $f['val']) }}">
                            <label class="form-label small fw-bold mb-1">Label</label>
                            <input type="text" maxlength="100" name="{{ $f['label'] }}" class="form-control @error($f['label']) is-invalid @enderror" value="{{ old($f['label'], $stat->{$f['label']} ?? $f['def']) }}">
                        </div>
                    </div>
                @endforeach
            </div>

            @php $ov = (int) old('overlay_opacity', $stat->overlay_opacity ?? 75); @endphp
            <div class="mt-3 p-3 border rounded-3">
                <label class="form-label small fw-bold mb-1 d-flex justify-content-between">
                    <span><i class="bi bi-layers-half me-1 text-primary"></i> Ketebalan Warna Tema di Atas Foto</span>
                    <span><span id="ovValue">{{ $ov }}</span>%</span>
                </label>
                <input type="range" class="form-range" name="overlay_opacity" id="ovRange" min="0" max="100" step="5" value="{{ $ov }}">
                <div class="d-flex justify-content-between small text-muted"><span>Foto jelas</span><span>Warna penuh</span></div>
                <div class="mt-2 rounded-3 d-flex align-items-center justify-content-center text-white fw-bold"
                     style="height:90px; background-image: url('{{ $stat?->bg_image_url ?? asset('frontend/img/gedung-uis.jpg') }}'); background-size:cover; background-position:center; position:relative; overflow:hidden;">
                    <span id="ovLayer" style="position:absolute; inset:0; background: {{ $themeSetting->primary_color ?? '#9f1521' }}; opacity: {{ $ov / 100 }};"></span>
                    <span style="position:relative; font-size:22px; text-shadow:0 2px 8px rgba(0,0,0,.4);">1.849 <small class="fw-normal" style="font-size:13px;">Total Mahasiswa</small></span>
                </div>
                <small class="text-muted">Foto diambil dari <strong>Background Banner Gedung / Kampus</strong> di bawah.</small>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .stat-mode-card { display: block; cursor: pointer; margin: 0; height: 100%; }
    .stat-mode-card input { position: absolute; opacity: 0; pointer-events: none; }
    .stat-mode-body { display: flex; flex-direction: column; gap: 4px; height: 100%; padding: 14px; border: 2px solid #e9ecef; border-radius: 12px; transition: border-color .2s, background .2s; }
    .stat-mode-body small { color: #6c757d; }
    .stat-mode-card input:checked + .stat-mode-body { border-color: var(--admin-primary, #9f1521); background: #fdf4f5; }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        function applyMode(mode) {
            document.getElementById('ringkasFields').classList.toggle('d-none', mode !== 'ringkas');
            var tab = document.getElementById('tabModeFields');
            if (tab) tab.classList.toggle('d-none', mode !== 'tab');
        }
        document.querySelectorAll('input[name="display_mode"]').forEach(function (r) {
            r.addEventListener('change', function () { applyMode(this.value); });
        });
        var checked = document.querySelector('input[name="display_mode"]:checked');
        applyMode(checked ? checked.value : 'ringkas');

        document.getElementById('ovRange').addEventListener('input', function () {
            document.getElementById('ovValue').textContent = this.value;
            document.getElementById('ovLayer').style.opacity = this.value / 100;
        });
    })();
</script>
@endpush
