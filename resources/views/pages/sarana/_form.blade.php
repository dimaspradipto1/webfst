{{-- Form Sarana (dipakai create & edit). Param: $sarana (nullable) --}}
@php
  $sarana = $sarana ?? null;
  $iconVal = old('icon', $sarana->icon ?? 'bi-cpu');
  $images = $sarana?->images ?? collect();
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
                        <label for="nama" class="form-label fw-semibold">Nama Sarana / Fasilitas <span class="text-danger">*</span></label>
                        <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $sarana->nama ?? '') }}" placeholder="Contoh: Lab Komputer & Pemrograman">
                        @if($sarana?->slug)
                            <div class="form-text">Halaman detail: <a href="{{ $sarana->detail_url }}" target="_blank">{{ $sarana->detail_url }}</a></div>
                        @endif
                    </div>
                    <div class="col-12">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="1000"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Ringkasan 1–2 kalimat yang tampil di kartu beranda...">{{ old('deskripsi', strip_tags(html_entity_decode($sarana->deskripsi ?? ''))) }}</textarea>
                    </div>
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
            <div class="card-header py-3 d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="mb-0 fw-bold"><i class="bi bi-images me-1 text-primary"></i> 3. Galeri Foto</h6>
                    <small class="text-muted">Foto pertama menjadi sampul. JPG, PNG, WebP — maks 5 MB per foto, 20 foto per simpan.</small>
                </div>
                <span class="badge bg-light text-dark border" id="galleryCount">{{ $images->count() }} foto</span>
            </div>
            <div class="card-body pt-3">

                @if($images->count())
                    <p class="small fw-semibold mb-2"><i class="bi bi-arrows-move me-1"></i> Foto tersimpan — seret untuk mengubah urutan:</p>
                    <div class="sg-grid mb-4" id="existingGrid">
                        @foreach($images as $img)
                            <div class="sg-item" draggable="true" data-id="{{ $img->id }}">
                                <input type="hidden" name="image_order[]" value="{{ $img->id }}">
                                <div class="sg-thumb">
                                    <img src="{{ $img->url }}" alt="">
                                    <span class="sg-cover">Sampul</span>
                                    <label class="sg-del" title="Tandai untuk dihapus">
                                        <input type="checkbox" name="delete_images[]" value="{{ $img->id }}">
                                        <i class="bi bi-trash3-fill"></i>
                                    </label>
                                </div>
                                <input type="text" name="captions[{{ $img->id }}]" class="form-control form-control-sm mt-1" maxlength="200"
                                       value="{{ old('captions.'.$img->id, $img->caption) }}" placeholder="Keterangan foto (opsional)">
                            </div>
                        @endforeach
                    </div>
                @endif

                <label class="sg-drop" id="dropZone">
                    <input type="file" name="images[]" id="imagesInput" accept="image/jpeg,image/png,image/webp" multiple hidden>
                    <i class="bi bi-cloud-arrow-up"></i>
                    <strong>Seret & lepas foto di sini</strong>
                    <span>atau klik untuk memilih beberapa foto sekaligus</span>
                </label>
                <div class="sg-grid mt-3" id="newGrid"></div>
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
                    <div id="prev-deskripsi" class="sp-desc">{{ strip_tags($sarana->deskripsi ?? '') ?: 'Deskripsi singkat akan tampil di sini.' }}</div>
                    <div class="sp-foot"><span class="sp-status">Aktif digunakan</span><span class="sp-more">Lihat Detail <i class="bi bi-arrow-right"></i></span></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .sg-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; }
    .sg-item { cursor: grab; }
    .sg-item.dragging { opacity: .4; }
    .sg-thumb { position: relative; aspect-ratio: 4/3; border-radius: 10px; overflow: hidden; background: #f1f3f5; border: 1px solid #e9ecef; }
    .sg-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .sg-cover { display: none; position: absolute; left: 6px; top: 6px; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 20px; background: var(--admin-primary, #9f1521); color: #fff; }
    #existingGrid .sg-item:first-child .sg-cover { display: inline-block; }
    .sg-del, .sg-remove { position: absolute; right: 6px; top: 6px; width: 30px; height: 30px; border-radius: 8px; border: 0; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,.92); color: #dc3545; cursor: pointer; margin: 0; box-shadow: 0 2px 6px rgba(0,0,0,.15); }
    .sg-del input { display: none; }
    .sg-item:has(.sg-del input:checked) .sg-thumb { outline: 3px solid #dc3545; }
    .sg-item:has(.sg-del input:checked) .sg-thumb img { filter: grayscale(1) opacity(.45); }
    .sg-item:has(.sg-del input:checked) .sg-del { background: #dc3545; color: #fff; }
    .sg-new { position: absolute; left: 6px; bottom: 6px; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 20px; background: #198754; color: #fff; }
    .sg-drop { display: flex; flex-direction: column; align-items: center; gap: 2px; padding: 28px 16px; border: 2px dashed #ced4da; border-radius: 14px; background: #fafbfc; text-align: center; cursor: pointer; transition: all .2s; margin: 0; }
    .sg-drop i { font-size: 34px; color: var(--admin-primary, #9f1521); }
    .sg-drop span { font-size: 13px; color: #6c757d; }
    .sg-drop.is-over { border-color: var(--admin-primary, #9f1521); background: #fdf4f5; }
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
    document.getElementById('deskripsi').addEventListener('input', function () {
        document.getElementById('prev-deskripsi').textContent = this.value || 'Deskripsi singkat akan tampil di sini.';
    });

    // ── Urutkan foto lama (drag & drop) ──
    var grid = document.getElementById('existingGrid');
    if (grid) {
        var dragged = null;
        grid.addEventListener('dragstart', function (e) {
            dragged = e.target.closest('.sg-item');
            if (dragged) dragged.classList.add('dragging');
        });
        grid.addEventListener('dragend', function () {
            if (dragged) dragged.classList.remove('dragging');
            dragged = null;
            refreshCover();
        });
        grid.addEventListener('dragover', function (e) {
            e.preventDefault();
            var over = e.target.closest('.sg-item');
            if (!dragged || !over || over === dragged) return;
            var r = over.getBoundingClientRect();
            var after = (e.clientX - r.left) > r.width / 2;
            grid.insertBefore(dragged, after ? over.nextSibling : over);
        });
    }
    function refreshCover() {
        var first = grid && grid.querySelector('.sg-item img');
        var firstNew = document.querySelector('#newGrid img');
        var src = first ? first.src : (firstNew ? firstNew.src : '');
        document.getElementById('prev-cover').style.backgroundImage = src ? 'url(' + src + ')' : '';
    }

    // ── Multi upload dengan pratinjau ──
    var input = document.getElementById('imagesInput');
    var drop = document.getElementById('dropZone');
    var newGrid = document.getElementById('newGrid');
    var dt = new DataTransfer();
    var captions = [];

    function render() {
        newGrid.innerHTML = '';
        Array.prototype.forEach.call(dt.files, function (file, i) {
            var item = document.createElement('div');
            item.className = 'sg-item';
            item.innerHTML = '<div class="sg-thumb"><img alt=""><span class="sg-new">Baru</span>' +
                '<button type="button" class="sg-remove" title="Batal upload"><i class="bi bi-x-lg"></i></button></div>' +
                '<input type="text" name="new_captions[]" class="form-control form-control-sm mt-1" maxlength="200" placeholder="Keterangan foto (opsional)">';
            item.querySelector('img').src = URL.createObjectURL(file);
            var cap = item.querySelector('input');
            cap.value = captions[i] || '';
            cap.addEventListener('input', function () { captions[i] = this.value; });
            item.querySelector('.sg-remove').addEventListener('click', function () {
                var next = new DataTransfer();
                Array.prototype.forEach.call(dt.files, function (f, k) { if (k !== i) next.items.add(f); });
                captions.splice(i, 1);
                dt = next;
                sync();
            });
            newGrid.appendChild(item);
        });
        var total = (grid ? grid.querySelectorAll('.sg-item').length : 0) + dt.files.length;
        document.getElementById('galleryCount').textContent = total + ' foto' + (dt.files.length ? ' (' + dt.files.length + ' baru)' : '');
        refreshCover();
    }
    function sync() { input.files = dt.files; render(); }
    function addFiles(list) {
        Array.prototype.forEach.call(list, function (f) {
            if (!/^image\/(jpeg|png|webp)$/.test(f.type)) return;
            if (f.size > 5 * 1024 * 1024) { alert('"' + f.name + '" lebih dari 5 MB dan dilewati.'); return; }
            if (dt.files.length >= 20) return;
            dt.items.add(f);
        });
        sync();
    }
    input.addEventListener('change', function () {
        var picked = Array.prototype.slice.call(this.files);
        this.files = dt.files; // kembalikan daftar lama sebelum digabung
        addFiles(picked);
    });
    ['dragenter', 'dragover'].forEach(function (ev) {
        drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('is-over'); });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
        drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('is-over'); });
    });
    drop.addEventListener('drop', function (e) { addFiles(e.dataTransfer.files); });
});
</script>
@endpush
