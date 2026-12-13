{{-- Form Sarana (dipakai create & edit). Param: $sarana (nullable) --}}
@php
  $sarana = $sarana ?? null;
  $iconVal = old('icon', $sarana->icon ?? 'bi-cpu');
  $images = $sarana?->images ?? collect();
  $isAdmin = auth()->user()?->isAdmin();
@endphp

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Periksa kembali data Anda:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-xl-8">
        {{-- 1. Informasi Utama --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle me-1 text-primary"></i> 1. Informasi Utama (tampil di kartu beranda)</h6>
            </div>
            <div class="card-body pt-3">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label for="icon" class="form-label fw-semibold">Bootstrap Icon Class <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light" id="icon-preview-box" style="font-size:20px;min-width:48px;justify-content:center;color:var(--admin-primary,#9f1521);">
                                <i class="bi {{ $iconVal }}"></i>
                            </span>
                            <input type="text" id="icon" name="icon" class="form-control @error('icon') is-invalid @enderror"
                                   value="{{ $iconVal }}" placeholder="Contoh: bi-cpu, bi-router">
                        </div>
                        <div class="d-flex flex-wrap gap-1 mt-2" id="iconQuickPick">
                            @foreach(['bi-cpu','bi-router','bi-pc-display','bi-gear-wide-connected','bi-box-seam','bi-water','bi-display','bi-robot','bi-motherboard','bi-hdd-network','bi-tools','bi-lightning-charge'] as $qi)
                                <button type="button" class="btn btn-sm btn-light border icon-pick" data-icon="{{ $qi }}" title="{{ $qi }}"><i class="bi {{ $qi }}"></i></button>
                            @endforeach
                        </div>
                        <div class="form-text">Klik ikon cepat atau lihat daftar di <a href="https://icons.getbootstrap.com/" target="_blank">icons.getbootstrap.com</a>.</div>
                    </div>
                    <div class="col-md-7">
                        <label for="nama" class="form-label fw-semibold">Nama Laboratorium / Fasilitas <span class="text-danger">*</span></label>
                        <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $sarana->nama ?? '') }}" placeholder="Contoh: Lab Komputer & Pemrograman">
                        @if($sarana?->slug)
                            <div class="form-text">Halaman detail: <a href="{{ $sarana->detail_url }}" target="_blank">{{ $sarana->detail_url }}</a></div>
                        @endif
                    </div>
                    <div class="col-12">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                                  class="tinymce-editor form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Ringkasan 1–2 kalimat yang tampil di kartu beranda...">{{ old('deskripsi', $sarana->deskripsi ?? '') }}</textarea>
                        <div class="form-text">Ringkasan 1–2 kalimat untuk kartu beranda &amp; bagian atas halaman lab. Format (tebal, daftar, dll.) otomatis dihilangkan di kartu sehingga tampil sebagai teks rapi.</div>
                    </div>
                    @if ($isAdmin)
                    <div class="col-sm-4">
                        <label for="urutan" class="form-label fw-semibold">Urutan Tampil</label>
                        <input type="number" id="urutan" name="urutan" min="0" class="form-control"
                               value="{{ old('urutan', $sarana->urutan ?? 0) }}">
                        <div class="form-text">Angka kecil tampil lebih dulu.</div>
                    </div>
                    <div class="col-sm-8">
                        <label class="form-label fw-semibold">Status Tampil</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', $sarana->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Tampilkan di website</label>
                        </div>
                    </div>
                    @else
                        <input type="hidden" name="is_active" value="{{ ($sarana->is_active ?? true) ? 1 : 0 }}">
                    @endif
                </div>
            </div>
        </div>

        {{-- 2. Konten Detail --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-file-richtext me-1 text-primary"></i> 2. Konten Halaman Detail</h6>
                <small class="text-muted">Tampil saat pengunjung klik kartu fasilitas: spesifikasi alat, kegiatan praktikum, jam operasional, dll.</small>
            </div>
            <div class="card-body pt-3">
                <textarea id="konten" name="konten" class="tinymce-editor form-control" rows="12">{{ old('konten', $sarana->konten ?? '') }}</textarea>
            </div>
        </div>

        {{-- 3. Galeri Foto --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-images me-1 text-primary"></i> 3. Galeri Foto</h6>
            </div>
            <div class="card-body pt-3">
                @include('pages.partials.gallery-uploader', ['images' => $images])
            </div>
        </div>
    </div>

    {{-- Pratinjau --}}
    <div class="col-xl-4">
        <div class="card shadow-sm sg-sticky">
            <div class="card-header py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-eye me-1 text-primary"></i> Preview Kartu Frontend</h6>
            </div>
            <div class="card-body pt-3">
                <div class="sp-card">
                    <div class="sp-cover" id="prev-cover" style="{{ $images->first() ? "background-image:url('".$images->first()->url."')" : '' }}"></div>
                    <div class="sp-top">
                        <div class="sp-chip"><i id="prev-icon" class="bi {{ $iconVal }}"></i></div>
                        <span class="sp-code">LAB<b>.{{ str_pad($sarana->urutan ?? 1, 2, '0', STR_PAD_LEFT) }}</b></span>
                    </div>
                    <div id="prev-nama" class="sp-title">{{ $sarana->nama ?? 'Nama Fasilitas' }}</div>
                    <div id="prev-deskripsi" class="sp-desc">{{ trim(html_entity_decode(strip_tags($sarana->deskripsi ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: 'Deskripsi singkat akan tampil di sini.' }}</div>
                    <div class="sp-foot"><span class="sp-status">Aktif digunakan</span><span class="sp-more">Lihat Detail <i class="bi bi-arrow-right"></i></span></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @media (min-width: 1200px) { .sg-sticky { position: sticky; top: 90px; } }

    /* Preview kartu tech */
    .sp-card { position: relative; overflow: hidden; padding: 22px 20px 16px; border-radius: 16px; color: #fff; background: radial-gradient(ellipse at 0 0, rgba(159,21,33,.45), transparent 60%), #0f0f16; border: 1px solid rgba(255,255,255,.1); }
    .sp-cover { position: absolute; inset: 0; background-size: cover; background-position: center; opacity: .18; }
    .sp-card > *:not(.sp-cover) { position: relative; }
    .sp-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
    .sp-chip { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px; background: linear-gradient(145deg, #b31c29, #7a1019); box-shadow: 5px 5px 0 #4d0a10, 0 10px 24px rgba(159,21,33,.5); }
    .sp-code { font-family: Consolas, monospace; font-size: 11px; color: rgba(255,255,255,.45); }
    .sp-code b { color: #fed802; font-weight: 600; }
    .sp-title { font-weight: 700; font-size: 16px; margin-bottom: 6px; }
    .sp-desc { font-size: 12.5px; line-height: 1.6; color: rgba(255,255,255,.68); margin-bottom: 14px; }
    .sp-foot { display: flex; justify-content: space-between; padding-top: 10px; border-top: 1px dashed rgba(255,255,255,.14); font-family: Consolas, monospace; font-size: 11px; }
    .sp-status { color: #4ade80; }
    .sp-more { color: #fed802; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var iconInput = document.getElementById('icon');
    function setIcon(cls) {
        cls = (cls || '').trim() || 'bi-cpu';
        document.getElementById('icon-preview-box').innerHTML = '<i class="bi ' + cls + '"></i>';
        document.getElementById('prev-icon').className = 'bi ' + cls;
    }
    iconInput.addEventListener('input', function () { setIcon(this.value); });
    document.querySelectorAll('.icon-pick').forEach(function (b) {
        b.addEventListener('click', function () { iconInput.value = this.dataset.icon; setIcon(this.dataset.icon); });
    });
    document.getElementById('nama').addEventListener('input', function () {
        document.getElementById('prev-nama').textContent = this.value || 'Nama Fasilitas';
    });
    // Pratinjau deskripsi dari editor TinyMCE (teks polos, tanpa tag)
    setInterval(function () {
        var ed = window.tinymce && tinymce.get('deskripsi');
        if (!ed) return;
        var t = ed.getContent({ format: 'text' }).replace(/\s+/g, ' ').trim();
        document.getElementById('prev-deskripsi').textContent = t || 'Deskripsi singkat akan tampil di sini.';
    }, 800);

    document.addEventListener('gallery:cover', function (e) {
        document.getElementById('prev-cover').style.backgroundImage = e.detail.src ? 'url(' + e.detail.src + ')' : '';
    });
});
</script>
@endpush
