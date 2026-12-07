@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Struktur Organisasi</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Struktur Organisasi</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold text-primary">
                    <i class="bi bi-diagram-3 me-2"></i>Unggah Struktur Organisasi (PNG)
                </h5>
            </div>
            <div class="card-body pt-4">
                <form action="{{ route('struktur-organisasi.store') }}" method="POST" enctype="multipart/form-data" id="strukturForm">
                    @csrf
                    <input type="hidden" name="struktur_b64" id="struktur_b64" disabled>
                    
                    <div class="mb-4">
                        <label for="url_struktur" class="form-label fw-bold">Pilih Gambar Struktur Organisasi</label>
                        <input class="form-control @error('url_struktur') is-invalid @enderror" type="file" id="url_struktur" name="url_struktur" accept="image/png,image/jpeg,image/webp">
                        <div class="form-text text-muted">Format: <strong>PNG</strong> (disarankan), JPG, atau WebP. Maks. <strong>20 MB</strong>. Gunakan resolusi tinggi (lebar ≥ 3840 px / 4K) agar tetap tajam saat diperbesar di website.</div>
                        @error('url_struktur')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="strukturPrev" class="mt-3 d-none">
                            <div class="small fw-semibold text-muted mb-1">Gambar yang akan diunggah:</div>
                            <img alt="" class="img-fluid rounded border" style="max-height:220px">
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-primary" id="strukturSubmit">
                            <i class="bi bi-cloud-upload me-1"></i> Simpan Gambar
                        </button>

                        @if(isset($struktur) && $struktur->url_struktur)
                            <button type="button" class="btn btn-danger" onclick="Swal.fire({title: 'Hapus Struktur Organisasi?', text: 'Gambar struktur organisasi akan dihapus permanen!', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d', confirmButtonText: '<i class=\'bi bi-trash me-1\'></i> Ya, Hapus', cancelButtonText: 'Batal', reverseButtons: true, customClass: { popup: 'rounded-4 shadow-lg border-0', confirmButton: 'px-4 py-2 rounded-3 fw-semibold', cancelButton: 'px-4 py-2 rounded-3 fw-semibold' }}).then((result) => { if(result.isConfirmed) { document.getElementById('delete-form').submit(); } })">
                                <i class="bi bi-trash me-1"></i> Hapus Gambar
                            </button>
                        @endif
                    </div>
                </form>

                @if(isset($struktur) && $struktur->url_struktur)
                    <form id="delete-form" action="{{ route('struktur-organisasi.destroy', $struktur->id) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-eye me-2"></i>Pratinjau Struktur Organisasi
                </h5>
            </div>
            <div class="card-body pt-4 text-center">
                @if(isset($struktur) && $struktur->url_struktur)
                    <div class="bg-light p-3 rounded border text-center d-inline-block w-100">
                        <img src="{{ asset($struktur->url_struktur) }}" alt="Struktur Organisasi" class="img-fluid rounded border shadow-sm" style="max-height: 450px;">
                    </div>
                    <div class="mt-2 text-muted small">Path: <code>{{ $struktur->url_struktur }}</code></div>
                @else
                    <div class="py-5 text-center text-muted">
                        <i class="bi bi-image fs-1 d-block mb-3 text-secondary"></i>
                        <span>Belum ada gambar struktur organisasi yang diunggah. Tampilan di halaman utama/Tentang Kami akan tetap kosong.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if(isset($struktur) && $struktur->url_struktur)
@php
    $hsPeople = collect($people ?? [])->map(fn ($p) => [
        'tipe' => $p['tipe'], 'nama' => $p['nama'],
        'jabatan' => trim(preg_replace('/\s+/', ' ', (string) $p['jabatan'])), 'aktif' => $p['aktif'],
    ]);
@endphp
<div class="card shadow-sm hs-card" id="titik">
    <div class="hs-head">
        <div>
            <h5 class="mb-1"><i class="bi bi-bounding-box-circles me-2"></i>Kotak Detail Bagan</h5>
            <div class="hs-sub">Klik <strong>Deteksi Otomatis</strong> atau tarik (klik &amp; geser) di atas gambar untuk menandai card, lalu pilih orangnya — atau isi label untuk card tanpa orang (SENAT, HIMA, Mahasiswa). Di website, card akan membesar saat diarahkan kursor dan menampilkan detail; diklik untuk membuka modal informasi.</div>
        </div>
        <span class="hs-count" id="hsCount">0 kotak</span>
    </div>
    <div class="card-body pt-3">
        <div class="hs-tip">
            <i class="bi bi-info-circle-fill"></i>
            Data <strong>Pimpinan</strong> diambil dari menu <a href="{{ route('pimpinan.index') }}">Profil Pimpinan</a>,
            data lainnya dari menu <a href="{{ route('staff.index') }}">Data Staff</a>.
        </div>
        <div class="row g-3">
            <div class="col-xl-8">
                <div class="hs-stage-wrap">
                    <div class="hs-stage" id="hsStage">
                        <img src="{{ asset($struktur->url_struktur) }}" alt="Struktur Organisasi" id="hsImg" draggable="false">
                        <div class="hs-draw d-none" id="hsDraw"></div>
                    </div>
                </div>
                <div class="small text-muted mt-2"><i class="bi bi-mouse me-1"></i> Klik kotak untuk memilihnya · tekan <kbd>Delete</kbd> untuk menghapus kotak terpilih.</div>
            </div>
            <div class="col-xl-4">
                <div class="d-flex gap-2 mb-2">
                    <button type="button" class="btn hs-detect flex-grow-1" id="hsDetect"><i class="bi bi-magic me-1"></i> Deteksi Otomatis</button>
                    <button type="button" class="btn btn-outline-secondary" id="hsClear" title="Hapus semua kotak"><i class="bi bi-eraser"></i></button>
                </div>
                <div class="small text-muted mb-2" id="hsMsg">Deteksi Otomatis menandai semua card bergaris tepi pada gambar, lalu Anda tinggal memilih orangnya.</div>
                <div class="hs-list" id="hsList"></div>
                <form action="{{ route('struktur-organisasi.hotspots') }}" method="POST" id="hsForm" class="mt-3">
                    @csrf
                    <input type="hidden" name="hotspots" id="hsInput">
                    <button type="submit" class="btn hs-save w-100"><i class="bi bi-save me-1"></i> Simpan Kotak Bagan</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script type="application/json" id="hsData">{!! json_encode(['spots' => array_values($struktur->hotspots ?? []), 'people' => $hsPeople], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
@endsection

@push('styles')
<style>
    .hs-card { border: 0; border-radius: 14px; overflow: hidden; margin-top: 8px; }
    .hs-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 16px 20px; background: linear-gradient(90deg, #9f1521, #7a0f19); color: #fff; }
    .hs-head h5 { color: #fff; font-weight: 800; }
    .hs-sub { font-size: 13px; opacity: .9; max-width: 760px; }
    .hs-count { flex: none; background: #FED802; color: #3b0a0f; font-weight: 800; font-size: 12px; padding: 5px 12px; border-radius: 999px; }
    .hs-tip { padding: 9px 13px; border-radius: 10px; background: #fff8d6; border: 1px solid #f5dd6b; color: #5c4a00; font-size: 13.5px; margin-bottom: 14px; }
    .hs-tip i { color: #c9a400; margin-right: 4px; } .hs-tip a { color: #9f1521; font-weight: 700; }
    .hs-stage-wrap { background: #f6f7f9; border: 1px solid #e5e7eb; border-radius: 12px; padding: 10px; max-height: 78vh; overflow: auto; }
    .hs-stage { position: relative; user-select: none; cursor: crosshair; touch-action: none; line-height: 0; }
    .hs-stage img { width: 100%; height: auto; display: block; pointer-events: none; }
    .hs-box { position: absolute; border: 2px solid #9f1521; background: rgba(159,21,33,.14); border-radius: 4px; cursor: pointer; }
    .hs-box.empty { border-style: dashed; border-color: #c2410c; background: rgba(194,65,12,.12); }
    .hs-box.lbl { border-color: #0f766e; background: rgba(15,118,110,.12); }
    .hs-box.sel { border-color: #FED802; background: rgba(254,216,2,.22); box-shadow: 0 0 0 2px #9f1521; z-index: 2; }
    .hs-box .n { position: absolute; top: -10px; left: -10px; min-width: 20px; height: 20px; padding: 0 5px; border-radius: 999px; background: #9f1521; color: #fff; font: 700 11px/20px system-ui, sans-serif; text-align: center; }
    .hs-box.sel .n { background: #FED802; color: #3b0a0f; }
    .hs-draw { position: absolute; border: 2px dashed #9f1521; background: rgba(254,216,2,.2); border-radius: 4px; pointer-events: none; }
    .hs-list { display: flex; flex-direction: column; gap: 8px; max-height: 66vh; overflow: auto; padding-right: 2px; }
    .hs-empty { text-align: center; color: #6b7280; font-size: 13.5px; padding: 26px 12px; border: 2px dashed #e5e7eb; border-radius: 12px; }
    .hs-item { display: flex; gap: 8px; align-items: center; padding: 8px 10px; border: 1px solid #ececf0; border-radius: 10px; background: #fff; }
    .hs-item.sel { border-color: #9f1521; box-shadow: 0 0 0 2px rgba(159,21,33,.15); background: #fffdf2; }
    .hs-item .n { flex: none; width: 24px; height: 24px; border-radius: 999px; background: #9f1521; color: #fff; font-weight: 700; font-size: 12px; display: grid; place-items: center; }
    .hs-item select { flex: 1; min-width: 0; font-size: 13px; }
    .hs-detect { background: #FED802; color: #3b0a0f; font-weight: 700; }
    .hs-detect:hover { background: #e9c600; color: #3b0a0f; }
    .hs-item { flex-wrap: wrap; }
    .hs-item .hs-label { flex: 1 0 100%; margin-left: 32px; width: calc(100% - 32px); font-size: 12.5px; }
    .hs-save { background: #9f1521; color: #fff; font-weight: 700; padding: 10px; }
    .hs-save:hover { background: #7a0f19; color: #fff; }
</style>
@endpush

@push('scripts')
<script>
// Gambar dibersihkan (metadata dibuang) lewat canvas lalu dikirim sebagai base64
// agar tidak diblokir firewall hosting (403 Forbidden / ModSecurity).
(function () {
    var form = document.getElementById('strukturForm');
    if (!form) return;
    var input = document.getElementById('url_struktur');
    var hidden = document.getElementById('struktur_b64');
    var btn = document.getElementById('strukturSubmit');
    var prev = document.getElementById('strukturPrev');
    var MAX_SIDE = 8000, sending = false; // jaga resolusi tinggi (4K+) agar zoom tetap tajam

    input.addEventListener('change', function () {
        var f = input.files && input.files[0];
        if (!f) { prev.classList.add('d-none'); return; }
        prev.querySelector('img').src = URL.createObjectURL(f);
        prev.classList.remove('d-none');
    });

    function toBase64(file) {
        return new Promise(function (resolve, reject) {
            var img = new Image();
            img.onload = function () {
                var w = img.naturalWidth, h = img.naturalHeight, k = Math.min(1, MAX_SIDE / Math.max(w, h));
                var c = document.createElement('canvas');
                c.width = Math.round(w * k); c.height = Math.round(h * k);
                var ctx = c.getContext('2d');
                var isPng = file.type === 'image/png';
                if (!isPng) { ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, c.width, c.height); }
                ctx.drawImage(img, 0, 0, c.width, c.height);
                var url = c.toDataURL(isPng ? 'image/png' : 'image/jpeg', 0.92);
                URL.revokeObjectURL(img.src);
                resolve(url.split(',')[1]);
            };
            img.onerror = reject;
            img.src = URL.createObjectURL(file);
        });
    }

    form.addEventListener('submit', function (e) {
        if (sending) return;
        var f = input.files && input.files[0];
        if (!f) return; // biarkan validasi server menampilkan pesan
        e.preventDefault();
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengunggah...';
        toBase64(f).then(function (b64) {
            hidden.value = b64;
            hidden.disabled = false;
            input.disabled = true;
        }).catch(function () {
            // gagal diproses di browser: kirim file apa adanya
        }).finally(function () {
            sending = true;
            form.submit();
        });
    });
})();

// ===== Editor kotak detail bagan =====
(function () {
    var dataEl = document.getElementById('hsData');
    if (!dataEl) return;
    var data = JSON.parse(dataEl.textContent);
    var spots = (data.spots || []).map(function (s) { return { x: +s.x, y: +s.y, w: +s.w, h: +s.h, ref: s.ref || '', label: s.label || '' }; });
    var people = data.people || {};
    var stage = document.getElementById('hsStage'), draw = document.getElementById('hsDraw');
    var list = document.getElementById('hsList'), count = document.getElementById('hsCount');
    var sel = -1, start = null;

    function esc(t) { var d = document.createElement('div'); d.textContent = t == null ? '' : t; return d.innerHTML; }
    function options(ref) {
        var groups = { Pimpinan: '', Staff: '' };
        Object.keys(people).forEach(function (k) {
            var p = people[k], lbl = p.nama + ' — ' + p.jabatan + (p.aktif ? '' : ' (disembunyikan)');
            groups[p.tipe] += '<option value="' + k + '"' + (k === ref ? ' selected' : '') + '>' + esc(lbl.length > 90 ? lbl.slice(0, 88) + '…' : lbl) + '</option>';
        });
        return '<option value="">— Pilih orang —</option>' +
            '<optgroup label="Pimpinan (Profil Pimpinan)">' + groups.Pimpinan + '</optgroup>' +
            '<optgroup label="Staff (Data Staff)">' + groups.Staff + '</optgroup>';
    }
    function render() {
        stage.querySelectorAll('.hs-box').forEach(function (b) { b.remove(); });
        spots.forEach(function (s, i) {
            var b = document.createElement('div');
            b.className = 'hs-box' + (s.ref ? '' : (s.label ? ' lbl' : ' empty')) + (i === sel ? ' sel' : '');
            b.style.cssText = 'left:' + s.x + '%;top:' + s.y + '%;width:' + s.w + '%;height:' + s.h + '%';
            b.title = s.ref && people[s.ref] ? people[s.ref].nama : (s.label || 'Belum dipilih');
            b.innerHTML = '<span class="n">' + (i + 1) + '</span>';
            b.addEventListener('pointerdown', function (e) { e.stopPropagation(); select(i); });
            stage.appendChild(b);
        });
        list.innerHTML = spots.length ? '' : '<div class="hs-empty"><i class="bi bi-bounding-box fs-3 d-block mb-1"></i>Belum ada kotak. Tarik di atas gambar bagan untuk membuat kotak pertama.</div>';
        spots.forEach(function (s, i) {
            var row = document.createElement('div');
            row.className = 'hs-item' + (i === sel ? ' sel' : '');
            row.innerHTML = '<span class="n">' + (i + 1) + '</span><select class="form-select form-select-sm">' + options(s.ref) + '</select>' +
                '<button type="button" class="btn btn-sm btn-outline-danger" title="Hapus kotak"><i class="bi bi-trash"></i></button>' +
                '<input type="text" class="form-control form-control-sm hs-label" maxlength="150" placeholder="Label (untuk kotak tanpa orang, mis. SENAT)">';
            row.querySelector('.hs-label').value = s.label;
            row.querySelector('.hs-label').addEventListener('input', function () { s.label = this.value; var b = stage.querySelectorAll('.hs-box')[i]; if (b) { b.classList.toggle('lbl', !s.ref && !!s.label.trim()); b.classList.toggle('empty', !s.ref && !s.label.trim()); } });
            row.querySelector('.hs-label').addEventListener('focus', function () { if (sel !== i) { sel = i; paintSel(); } });
            row.querySelector('select').addEventListener('change', function () { s.ref = this.value; sel = i; render(); });
            row.querySelector('select').addEventListener('focus', function () { if (sel !== i) { sel = i; paintSel(); } });
            row.querySelector('button').addEventListener('click', function () { spots.splice(i, 1); sel = -1; render(); });
            list.appendChild(row);
        });
        count.textContent = spots.length + ' kotak';
    }
    function paintSel() {
        stage.querySelectorAll('.hs-box').forEach(function (b, i) { b.classList.toggle('sel', i === sel); });
        list.querySelectorAll('.hs-item').forEach(function (r, i) { r.classList.toggle('sel', i === sel); });
    }
    function select(i) {
        sel = i; paintSel();
        var row = list.children[i];
        if (row) { row.scrollIntoView({ block: 'nearest', behavior: 'smooth' }); }
    }
    function pt(e) {
        var r = stage.getBoundingClientRect();
        return { x: Math.min(100, Math.max(0, (e.clientX - r.left) / r.width * 100)), y: Math.min(100, Math.max(0, (e.clientY - r.top) / r.height * 100)) };
    }
    stage.addEventListener('pointerdown', function (e) {
        if (e.button !== 0) return;
        start = pt(e); stage.setPointerCapture(e.pointerId);
        draw.classList.remove('d-none');
        draw.style.cssText = 'left:' + start.x + '%;top:' + start.y + '%;width:0;height:0';
    });
    stage.addEventListener('pointermove', function (e) {
        if (!start) return;
        var p = pt(e);
        draw.style.left = Math.min(p.x, start.x) + '%'; draw.style.top = Math.min(p.y, start.y) + '%';
        draw.style.width = Math.abs(p.x - start.x) + '%'; draw.style.height = Math.abs(p.y - start.y) + '%';
    });
    stage.addEventListener('pointerup', function (e) {
        if (!start) return;
        var p = pt(e), s = start; start = null; draw.classList.add('d-none');
        var w = Math.abs(p.x - s.x), h = Math.abs(p.y - s.y);
        if (w < 0.8 || h < 0.8) { sel = -1; paintSel(); return; } // klik biasa = batal pilih
        spots.push({ x: +Math.min(p.x, s.x).toFixed(3), y: +Math.min(p.y, s.y).toFixed(3), w: +w.toFixed(3), h: +h.toFixed(3), ref: '' });
        sel = spots.length - 1; render();
        var row = list.children[sel];
        if (row) { row.scrollIntoView({ block: 'nearest' }); row.querySelector('select').focus(); }
    });
    document.addEventListener('keydown', function (e) {
        if (sel < 0 || (e.key !== 'Delete' && e.key !== 'Backspace')) return;
        if (/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName)) return;
        e.preventDefault(); spots.splice(sel, 1); sel = -1; render();
    });
    document.getElementById('hsForm').addEventListener('submit', function (e) {
        var ok = function (s) { return s.ref || (s.label || '').trim(); };
        var empty = spots.filter(function (s) { return !ok(s); }).length;
        var form = this;
        document.getElementById('hsInput').value = JSON.stringify(spots.filter(ok));
        if (!empty || form.dataset.swalConfirmed) return;
        e.preventDefault();
        swalConfirm(empty + ' kotak belum dipilih orangnya / belum diberi label dan tidak akan disimpan. Lanjutkan?', { danger: false }).then(function (go) {
            if (go) { form.dataset.swalConfirmed = 'true'; form.submit(); }
        });
    });
    // deteksi otomatis card pada gambar (di server)
    var msg = document.getElementById('hsMsg'), detBtn = document.getElementById('hsDetect');
    function overlap(a, b) {
        var ix = Math.max(0, Math.min(a.x + a.w, b.x + b.w) - Math.max(a.x, b.x)), iy = Math.max(0, Math.min(a.y + a.h, b.y + b.h) - Math.max(a.y, b.y));
        return ix * iy / Math.min(a.w * a.h, b.w * b.h);
    }
    detBtn.addEventListener('click', function () {
        detBtn.disabled = true;
        detBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mendeteksi...';
        fetch('{{ route('struktur-organisasi.detect') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        }).then(function (r) { return r.json(); }).then(function (res) {
            var added = 0;
            (res.boxes || []).forEach(function (b) {
                if (spots.some(function (s) { return overlap(s, b) > 0.5; })) return; // sudah ada
                spots.push({ x: b.x, y: b.y, w: b.w, h: b.h, ref: '', label: '' }); added++;
            });
            sel = -1; render();
            msg.innerHTML = (res.message || '') + (res.boxes && res.boxes.length ? ' <strong>' + added + ' kotak baru</strong> ditambahkan — pilih orang / isi label tiap kotak, lalu simpan.' : '');
        }).catch(function () {
            msg.textContent = 'Deteksi gagal. Silakan buat kotak secara manual.';
        }).finally(function () {
            detBtn.disabled = false;
            detBtn.innerHTML = '<i class="bi bi-magic me-1"></i> Deteksi Otomatis';
        });
    });
    document.getElementById('hsClear').addEventListener('click', function () {
        if (!spots.length) return;
        swalConfirm('Hapus semua kotak?', { text: 'Belum tersimpan sampai Anda menekan Simpan Kotak Bagan.' }).then(function (ok) { if (ok) { spots = []; sel = -1; render(); } });
    });

    render();
    if (new URLSearchParams(location.search).get('tab') === 'titik') {
        document.getElementById('titik').scrollIntoView();
    }
})();
</script>
@endpush
