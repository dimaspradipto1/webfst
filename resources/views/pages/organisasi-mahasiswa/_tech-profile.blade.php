{{-- Profil teknologi + galeri organisasi. Param: $org (nullable) --}}
@php
  $org = $org ?? null;
  $techVal = old('tech_stack', $org->tech_stack ?? '');
  $suggest = ['Laravel', 'React', 'Vue.js', 'Flutter', 'Python', 'Machine Learning', 'IoT', 'UI/UX', 'Cyber Security', 'Cloud', 'Robotika', 'Data Science', 'Game Dev', 'Arduino', 'CAD/CAE', 'Lean Six Sigma', 'Supply Chain', 'ERP'];
@endphp

<div class="row g-3 mt-2">
    <div class="col-12 mt-4">
        <h6 class="fw-bold text-dark border-bottom pb-2 mb-0">
            <i class="bi bi-terminal me-1 text-success"></i>5. Profil Teknologi <small class="text-muted fw-normal">(tampil di kartu terminal beranda)</small>
        </h6>
    </div>

    <div class="col-lg-8">
        <div class="row g-3">
            <div class="col-12">
                <label for="tagline" class="form-label fw-semibold text-dark">Tagline / Motto Singkat</label>
                <input type="text" name="tagline" id="tagline" maxlength="200" class="form-control @error('tagline') is-invalid @enderror"
                       value="{{ old('tagline', $org->tagline ?? '') }}" placeholder="Contoh: Code. Collaborate. Create impact.">
                <div class="form-text">Ditampilkan sebagai komentar kode <code>// tagline</code> di kartu.</div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold text-dark">Tech Stack / Bidang Fokus</label>
                <input type="hidden" name="tech_stack" id="tech_stack" value="{{ $techVal }}">
                <div class="tag-box form-control @error('tech_stack') is-invalid @enderror" id="tagBox">
                    <input type="text" id="tagInput" placeholder="Ketik lalu Enter / koma…" autocomplete="off">
                </div>
                <div class="d-flex flex-wrap gap-1 mt-2">
                    @foreach($suggest as $sg)
                        <button type="button" class="btn btn-sm btn-light border tag-suggest" data-tag="{{ $sg }}">+ {{ $sg }}</button>
                    @endforeach
                </div>
                <div class="form-text">Maksimal ~8 tag agar kartu tetap rapi.</div>
            </div>

            <div class="col-md-4">
                <label for="jumlah_anggota" class="form-label fw-semibold text-dark">Jumlah Anggota</label>
                <input type="number" min="0" name="jumlah_anggota" id="jumlah_anggota" class="form-control"
                       value="{{ old('jumlah_anggota', $org->jumlah_anggota ?? '') }}" placeholder="Contoh: 120">
            </div>
            <div class="col-md-4">
                <label for="github" class="form-label fw-semibold text-dark"><i class="bi bi-github me-1"></i>GitHub</label>
                <input type="text" name="github" id="github" class="form-control"
                       value="{{ old('github', $org->github ?? '') }}" placeholder="https://github.com/nama-org">
            </div>
            <div class="col-md-4">
                <label for="website" class="form-label fw-semibold text-dark"><i class="bi bi-globe2 me-1"></i>Website</label>
                <input type="text" name="website" id="website" class="form-control"
                       value="{{ old('website', $org->website ?? '') }}" placeholder="https://…">
            </div>
        </div>
    </div>

    {{-- Pratinjau kartu terminal --}}
    <div class="col-lg-4">
        <label class="form-label fw-semibold text-dark"><i class="bi bi-eye me-1"></i> Pratinjau Kartu</label>
        <div class="tp-card">
            <div class="tp-bar"><i></i><i></i><i></i><span id="tpFile">{{ ($org?->handle ?? 'ormawa') }}.config.ts</span></div>
            <div class="tp-img" id="tpImg" style="{{ $org?->cover_url ? "background-image:url('".$org->cover_url."')" : '' }}">
                <span class="tp-logo" id="tpLogo">
                    @if($org?->logo_url)<img src="{{ $org->logo_url }}" alt="">@else{{ strtoupper(substr($org->singkatan ?? $org->nama_organisasi ?? 'O', 0, 2)) }}@endif
                </span>
            </div>
            <div class="tp-code">
                <div><span class="k">export const</span> <span class="v" id="tpName">{{ $org->singkatan ?? $org->nama_organisasi ?? 'ormawa' }}</span> = {</div>
                <div class="c" id="tpTag">// {{ $org->tagline ?? 'tagline organisasi' }}</div>
                <div id="tpStack" class="tp-stack"></div>
                <div>};</div>
            </div>
        </div>
    </div>

    <div class="col-12 mt-4">
        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
            <i class="bi bi-images me-1 text-success"></i>6. Galeri Kegiatan <small class="text-muted fw-normal">(tampil di halaman detail organisasi)</small>
        </h6>
        @include('pages.partials.gallery-uploader', ['images' => $org?->images ?? collect()])
    </div>
</div>

@push('styles')
<style>
    .tag-box { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; min-height: 44px; cursor: text; }
    .tag-box input { border: 0; outline: 0; flex: 1; min-width: 160px; padding: 2px; }
    .tag-chip { display: inline-flex; align-items: center; gap: 6px; padding: 3px 6px 3px 10px; border-radius: 6px; font: 600 12.5px Consolas, monospace; color: #fed802; background: #16161f; }
    .tag-chip button { border: 0; background: transparent; color: #aaa; line-height: 1; padding: 0 2px; }
    .tag-chip button:hover { color: #fff; }

    .tp-card { border-radius: 14px; overflow: hidden; background: #0d1117; color: #c9d1d9; font: 12.5px/1.6 Consolas, "JetBrains Mono", monospace; border: 1px solid #30363d; }
    .tp-bar { display: flex; align-items: center; gap: 6px; padding: 9px 12px; background: #161b22; border-bottom: 1px solid #30363d; }
    .tp-bar i { width: 10px; height: 10px; border-radius: 50%; background: #ff5f57; }
    .tp-bar i:nth-child(2) { background: #febc2e; }
    .tp-bar i:nth-child(3) { background: #28c840; }
    .tp-bar span { margin-left: 8px; color: #8b949e; font-size: 11.5px; }
    .tp-img { position: relative; height: 120px; background: linear-gradient(135deg, #9f1521, #16161f) center/cover; }
    .tp-logo { position: absolute; left: 14px; bottom: -20px; width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; overflow: hidden; font-weight: 800; color: #fed802; background: #0d1117; border: 2px solid #30363d; }
    .tp-logo img { width: 100%; height: 100%; object-fit: contain; background: #fff; }
    .tp-code { padding: 30px 14px 14px; }
    .tp-code .k { color: #ff7b72; }
    .tp-code .v { color: #d2a8ff; }
    .tp-code .c { color: #8b949e; font-style: italic; padding-left: 14px; }
    .tp-stack { padding-left: 14px; }
    .tp-stack b { color: #79c0ff; font-weight: 400; }
    .tp-stack em { color: #a5d6ff; font-style: normal; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var hidden = document.getElementById('tech_stack');
    var box = document.getElementById('tagBox');
    var input = document.getElementById('tagInput');
    var tags = hidden.value.split(',').map(function (t) { return t.trim(); }).filter(Boolean);

    function esc(s) { return s.replace(/[&<>"']/g, function (c) { return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[c]; }); }
    function render() {
        box.querySelectorAll('.tag-chip').forEach(function (c) { c.remove(); });
        tags.forEach(function (t, i) {
            var chip = document.createElement('span');
            chip.className = 'tag-chip';
            chip.innerHTML = '#' + esc(t) + ' <button type="button" aria-label="Hapus">&times;</button>';
            chip.querySelector('button').addEventListener('click', function () { tags.splice(i, 1); render(); });
            box.insertBefore(chip, input);
        });
        hidden.value = tags.join(', ');
        document.getElementById('tpStack').innerHTML = tags.length
            ? '<b>stack</b>: [' + tags.map(function (t) { return '<em>"' + esc(t) + '"</em>'; }).join(', ') + '],'
            : '<b>stack</b>: [],';
    }
    function add(raw) {
        raw.split(',').map(function (t) { return t.trim(); }).filter(Boolean).forEach(function (t) {
            if (!tags.some(function (x) { return x.toLowerCase() === t.toLowerCase(); })) tags.push(t.slice(0, 30));
        });
        render();
    }
    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); add(this.value); this.value = ''; }
        if (e.key === 'Backspace' && !this.value && tags.length) { tags.pop(); render(); }
    });
    input.addEventListener('blur', function () { if (this.value.trim()) { add(this.value); this.value = ''; } });
    box.addEventListener('click', function () { input.focus(); });
    document.querySelectorAll('.tag-suggest').forEach(function (b) {
        b.addEventListener('click', function () { add(this.dataset.tag); });
    });
    render();

    // Pratinjau langsung
    var nameEl = document.getElementById('nama_organisasi'), abbrEl = document.getElementById('singkatan');
    function syncName() {
        var v = (abbrEl && abbrEl.value) || (nameEl && nameEl.value) || 'ormawa';
        document.getElementById('tpName').textContent = v;
        document.getElementById('tpFile').textContent = v.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') + '.config.ts';
    }
    [nameEl, abbrEl].forEach(function (el) { if (el) el.addEventListener('input', syncName); });
    document.getElementById('tagline').addEventListener('input', function () {
        document.getElementById('tpTag').textContent = '// ' + (this.value || 'tagline organisasi');
    });
    var foto = document.getElementById('foto_kegiatan');
    if (foto) foto.addEventListener('change', function () {
        if (this.files[0]) document.getElementById('tpImg').style.backgroundImage = 'url(' + URL.createObjectURL(this.files[0]) + ')';
    });
    var logo = document.getElementById('logo');
    if (logo) logo.addEventListener('change', function () {
        if (this.files[0]) document.getElementById('tpLogo').innerHTML = '<img src="' + URL.createObjectURL(this.files[0]) + '" alt="">';
    });
    document.addEventListener('gallery:cover', function (e) {
        if (!foto || !foto.files.length) {
            var img = document.getElementById('tpImg');
            if (e.detail.src && !img.dataset.hasFoto) img.style.backgroundImage = 'url(' + e.detail.src + ')';
        }
    });
    @if($org?->foto_kegiatan) document.getElementById('tpImg').dataset.hasFoto = '1'; @endif
});
</script>
@endpush
