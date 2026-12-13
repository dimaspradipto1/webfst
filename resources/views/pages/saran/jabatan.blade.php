@extends('layouts.dashboard.template')

@section('content')
@php
    $G = \App\Models\Jabatan::GRUP;
    $terisi = $jabatans->filter(fn ($j) => $j->users->isNotEmpty())->count();
    $kosong = $jabatans->where('is_active', true)->filter(fn ($j) => $j->users->isEmpty())->count();
    $akun = $jabatans->flatMap->users->unique('id')->count();
@endphp

<div class="sr-top">
    <div class="pagetitle mb-0">
        <h1>Jabatan &amp; Akun</h1>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('saran.index') }}">Saran &amp; Masukan</a></li>
                <li class="breadcrumb-item active">Jabatan &amp; Akun</li>
            </ol>
        </nav>
    </div>
    <button type="button" class="btn btn-sm ia-btn" data-bs-toggle="modal" data-bs-target="#jbModal" data-mode="tambah"><i class="bi bi-plus-lg me-1"></i> Tambah Jabatan</button>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

@if ($ak = session('akun_baru'))
    <div class="jb-cred" role="alert">
        <div class="jb-cred-h"><i class="bi bi-key-fill"></i> {{ ! empty($ak['reset']) ? 'Kata sandi baru' : 'Akun baru dibuat' }} — {{ $ak['jabatan'] }}</div>
        <div class="jb-cred-g">
            <div><small>Nama</small><b>{{ $ak['nama'] }}</b></div>
            <div><small>Email login</small><b class="font-monospace">{{ $ak['email'] }}</b></div>
            <div><small>Kata sandi</small><b class="font-monospace">{{ $ak['sandi'] }}</b></div>
            <div><small>Alamat login</small><b class="font-monospace">{{ route('login') }}</b></div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
            <button type="button" class="btn btn-sm btn-light fw-bold" id="jbCopy" data-teks="Akun Saran & Masukan FST UIS&#10;Jabatan: {{ $ak['jabatan'] }}&#10;Nama: {{ $ak['nama'] }}&#10;Email: {{ $ak['email'] }}&#10;Kata sandi: {{ $ak['sandi'] }}&#10;Login: {{ route('login') }}&#10;&#10;Mohon segera ganti kata sandi melalui menu Profil Akun."><i class="bi bi-clipboard me-1"></i> Salin informasi login</button>
            <span class="small"><i class="bi bi-shield-lock me-1"></i>Kata sandi hanya ditampilkan sekali ini. Sampaikan langsung kepada pemegang jabatan dan minta segera menggantinya.</span>
        </div>
    </div>
@endif

<div class="sr-kpis">
    <div class="sr-k"><i class="bi bi-diagram-3" style="--c:#9f1521;--b:#fbeef0"></i><div><b>{{ $jabatans->count() }}</b><span>Jabatan</span></div></div>
    <div class="sr-k"><i class="bi bi-person-check" style="--c:#046B26;--b:#D1FADF"></i><div><b>{{ $terisi }}</b><span>Sudah punya akun</span></div></div>
    <div class="sr-k {{ $kosong ? 'alert-k' : '' }}"><i class="bi bi-person-x" style="--c:{{ $kosong ? '#B54708' : '#667085' }};--b:{{ $kosong ? '#FEF0C7' : '#f2f4f7' }}"></i><div><b>{{ $kosong }}</b><span>Belum punya akun</span><small>Belum bisa menerima disposisi</small></div></div>
    <div class="sr-k"><i class="bi bi-people" style="--c:#1849A9;--b:#D1E9FF"></i><div><b>{{ $akun }}</b><span>Akun pemegang</span></div></div>
</div>

<div class="jb-help">
    <i class="bi bi-lightbulb"></i>
    <div><b>Cara kerja:</b> setiap jabatan diberi akun login. Pemegang jabatan hanya melihat menu <b>Saran &amp; Masukan</b>, berisi saran yang <b>didisposisikan</b> kepadanya serta saran untuk <b>prodi/laboratorium</b> dalam cakupan jabatannya.
        Jabatan bertanda <span class="jb-tag full">Pengelola</span> (mis. Tata Usaha) melihat semua saran, mendisposisikan, dan mengatur halaman ini.</div>
</div>

@foreach ($G as $gk => [$gl, $gi])
    @continue(! isset($grup[$gk]))
    <div class="card ia-card mb-3">
        <div class="jb-gh"><i class="bi {{ $gi }}"></i> {{ $gl }} <em>{{ $grup[$gk]->count() }}</em></div>
        @foreach ($grup[$gk] as $j)
            <div class="jb-row {{ $j->is_active ? '' : 'off' }}">
                <div class="jb-info">
                    <div class="jb-nama">{{ $j->nama }}
                        @if ($j->singkatan && $j->singkatan !== $j->nama)<span class="jb-tag">{{ $j->singkatan }}</span>@endif
                        @if ($j->akses_penuh)<span class="jb-tag full" title="Melihat & mengelola semua saran"><i class="bi bi-shield-check"></i> Pengelola</span>@endif
                        @if (! $j->is_active)<span class="jb-tag">Nonaktif</span>@endif
                    </div>
                    <div class="jb-cak">
                        @if ($j->cakupan)<i class="bi bi-diagram-2"></i> {{ $j->cakupan }}@elseif ($j->akses_penuh)<i class="bi bi-globe2"></i> Semua unit @else<i class="bi bi-signpost-split"></i> Hanya saran yang didisposisikan @endif
                        @if ($j->aktif_count)<span class="ms-2 jb-aktif">{{ $j->aktif_count }} saran sedang ditangani</span>@endif
                    </div>
                </div>

                <div class="jb-users">
                    @forelse ($j->users as $u)
                        <div class="jb-u">
                            <span class="jb-av">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($u->name, 0, 1)) }}</span>
                            <div class="jb-ud"><b>{{ $u->name }}</b><small>{{ $u->email }}</small></div>
                            <div class="jb-ua">
                                @if (auth()->user()->isAdmin() || ! array_diff($u->roles_array, ['user']))
                                    <form action="{{ route('saran.jabatan.reset', $u) }}" method="POST" data-confirm="Atur ulang kata sandi {{ $u->name }}? Kata sandi lama tidak berlaku lagi.">@csrf
                                        <button class="btn btn-sm btn-light" title="Atur ulang kata sandi"><i class="bi bi-key"></i></button>
                                    </form>
                                @endif
                                <form action="{{ route('saran.jabatan.lepas', [$j, $u]) }}" method="POST" data-confirm="Lepas {{ $u->name }} dari jabatan {{ $j->nama }}? Akunnya tetap ada.">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" title="Lepas dari jabatan"><i class="bi bi-person-dash"></i></button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="jb-none"><i class="bi bi-exclamation-circle"></i> Belum ada akun</div>
                    @endforelse
                </div>

                <div class="jb-act">
                    <button type="button" class="btn btn-sm {{ $j->users->isEmpty() ? 'ia-btn' : 'ia-btn-ghost' }}" data-bs-toggle="modal" data-bs-target="#akModal" data-id="{{ $j->id }}" data-nama="{{ $j->nama }}"><i class="bi bi-person-plus me-1"></i> Akun</button>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light" data-bs-toggle="dropdown" aria-label="Opsi"><i class="bi bi-three-dots-vertical"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#jbModal" data-mode="ubah"
                                data-j="{{ json_encode(['id' => $j->id, 'nama' => $j->nama, 'singkatan' => $j->singkatan, 'grup' => $j->grup, 'akses_penuh' => $j->akses_penuh, 'is_active' => $j->is_active, 'prodi' => $j->prodi->pluck('id'), 'labs' => $j->labs->pluck('id')]) }}"><i class="bi bi-pencil me-2"></i>Ubah jabatan</button></li>
                            <li><a class="dropdown-item" href="{{ route('saran.index', ['jabatan' => $j->id]) }}"><i class="bi bi-inbox me-2"></i>Lihat saran disposisi</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><form action="{{ route('saran.jabatan.destroy', $j) }}" method="POST" data-confirm="Hapus jabatan {{ $j->nama }}? Saran yang didisposisikan ke jabatan ini kembali ke pengelola. Akun pemegang tidak dihapus.">@csrf @method('DELETE')
                                <button class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Hapus jabatan</button></form></li>
                        </ul>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endforeach

{{-- Modal: tambah akun untuk jabatan --}}
<div class="modal fade" id="akModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content jb-modal">
            <div class="modal-header">
                <div><h5 class="modal-title">Akun Pemegang Jabatan</h5><div class="small text-muted" id="akNama"></div></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="ia-seg mb-3">
                    <input type="radio" name="akMode" id="akBaru" value="baru" checked><label for="akBaru"><i class="bi bi-person-plus"></i> Buat akun baru</label>
                    <input type="radio" name="akMode" id="akAda" value="ada"><label for="akAda"><i class="bi bi-link-45deg"></i> Akun yang sudah ada</label>
                </div>
                <form method="POST" id="akFormBaru" class="lb-form">
                    @csrf <input type="hidden" name="mode" value="baru">
                    <div class="mb-2"><label class="form-label">Nama lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required maxlength="100" placeholder="Mis. Dr. Nama Lengkap, S.T., M.T." value="{{ old('mode') === 'baru' ? old('name') : '' }}"></div>
                    <div class="mb-2"><label class="form-label">Email login <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required maxlength="255" placeholder="nama@uis.ac.id" value="{{ old('mode') === 'baru' ? old('email') : '' }}"></div>
                    <div class="mb-3"><label class="form-label">Kata sandi awal</label>
                        <input type="text" name="password" class="form-control" minlength="8" maxlength="64" placeholder="Kosongkan agar dibuat otomatis" autocomplete="new-password">
                        <div class="ia-help">Kosongkan untuk kata sandi acak yang aman. Kata sandi ditampilkan sekali setelah disimpan.</div></div>
                    <button class="btn ia-btn w-100"><i class="bi bi-check2-circle me-1"></i> Buat Akun</button>
                </form>
                <form method="POST" id="akFormAda" class="lb-form d-none">
                    @csrf <input type="hidden" name="mode" value="ada">
                    <label class="form-label">Pilih akun</label>
                    <select name="user_id" class="form-select mb-2" required>
                        <option value="">— Pilih akun —</option>
                        @foreach ($userList as $u)<option value="{{ $u->id }}">{{ $u->name }} — {{ $u->email }}</option>@endforeach
                    </select>
                    <div class="ia-help mb-3">Satu akun boleh memegang lebih dari satu jabatan (mis. Kaprodi sekaligus Kepala Lab).</div>
                    <button class="btn ia-btn w-100"><i class="bi bi-link-45deg me-1"></i> Tautkan Akun</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal: tambah/ubah jabatan --}}
<div class="modal fade" id="jbModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form method="POST" id="jbForm" class="modal-content jb-modal lb-form">
            @csrf <input type="hidden" name="_method" value="POST" id="jbMethod">
            <div class="modal-header"><h5 class="modal-title" id="jbTitle">Tambah Jabatan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label">Nama jabatan <span class="text-danger">*</span></label><input type="text" name="nama" class="form-control" required maxlength="150"></div>
                    <div class="col-md-4"><label class="form-label">Singkatan</label><input type="text" name="singkatan" class="form-control" maxlength="40" placeholder="Mis. WD I"></div>
                    <div class="col-12"><label class="form-label">Kelompok</label>
                        <div class="ia-seg">
                            @foreach ($G as $gk => [$gl, $gi])<input type="radio" name="grup" id="jbg_{{ $gk }}" value="{{ $gk }}"><label for="jbg_{{ $gk }}"><i class="bi {{ $gi }}"></i> {{ $gl }}</label>@endforeach
                        </div></div>
                    <div class="col-md-6"><label class="form-label">Cakupan program studi</label>
                        <div class="jb-checks">@foreach ($prodiList as $p)<label class="form-check"><input class="form-check-input" type="checkbox" name="prodi_ids[]" value="{{ $p->id }}"> <span class="form-check-label">{{ $p->judul }}</span></label>@endforeach</div>
                        <div class="ia-help">Saran untuk prodi ini otomatis terlihat oleh pemegang jabatan.</div></div>
                    <div class="col-md-6"><label class="form-label">Cakupan laboratorium</label>
                        <div class="jb-checks">@foreach ($labList as $l)<label class="form-check"><input class="form-check-input" type="checkbox" name="lab_ids[]" value="{{ $l->id }}"> <span class="form-check-label">{{ $l->nama }}</span></label>@endforeach</div>
                        <div class="ia-help">Saran untuk laboratorium ini otomatis terlihat.</div></div>
                    <div class="col-md-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="akses_penuh" value="1" id="jbPenuh"><label class="form-check-label fw-semibold" for="jbPenuh">Pengelola Saran (akses penuh)</label>
                        <div class="ia-help">Melihat semua saran, mendisposisikan, dan mengatur jabatan &amp; akun. Berikan hanya untuk Tata Usaha / pimpinan.</div></div></div>
                    <div class="col-md-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="jbAktif" checked><label class="form-check-label fw-semibold" for="jbAktif">Aktif</label>
                        <div class="ia-help">Jabatan nonaktif tidak muncul sebagai tujuan disposisi dan pemegangnya kehilangan akses.</div></div></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn ia-btn"><i class="bi bi-check2-circle me-1"></i> Simpan</button></div>
        </form>
    </div>
</div>
@endsection

@include('pages.saran._style')
@push('styles')
<style>
    .jb-help { display: flex; gap: 12px; font-size: 13px; color: #475467; background: #fffbea; border: 1px solid #fde68a; border-radius: 12px; padding: 12px 16px; margin-bottom: 18px; line-height: 1.6; }
    .jb-help > i { color: #9a7b00; font-size: 18px; }
    .jb-cred { background: linear-gradient(135deg, #046B26, #035a20); color: #fff; border-radius: 14px; padding: 16px 18px; margin-bottom: 18px; box-shadow: 0 8px 20px rgba(4,107,38,.2); }
    .jb-cred-h { font-weight: 800; margin-bottom: 10px; }
    .jb-cred-g { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 8px; }
    .jb-cred-g > div { background: rgba(255,255,255,.12); border-radius: 10px; padding: 8px 12px; min-width: 0; }
    .jb-cred-g small { display: block; font-size: 11px; opacity: .8; }
    .jb-cred-g b { display: block; word-break: break-all; }
    .jb-gh { display: flex; align-items: center; gap: 8px; padding: 14px 18px; font-weight: 800; color: #9f1521; border-bottom: 1px solid #f0f1f3; background: #fcfcfd; }
    .jb-gh em { font-style: normal; font-size: 11.5px; padding: 1px 8px; border-radius: 999px; background: #fbeef0; }
    .jb-row { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr) auto; gap: 16px; align-items: center; padding: 14px 18px; border-bottom: 1px solid #f0f1f3; }
    .jb-row:last-child { border-bottom: 0; }
    .jb-row.off { opacity: .55; }
    .jb-nama { font-weight: 700; color: #1f2937; display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
    .jb-cak { font-size: 12.5px; color: #667085; margin-top: 3px; }
    .jb-aktif { color: #1849A9; font-weight: 700; }
    .jb-tag { display: inline-flex; align-items: center; gap: 3px; font-size: 11px; font-weight: 700; padding: 1px 8px; border-radius: 999px; background: #f2f4f7; color: #475467; }
    .jb-tag.full { background: #FED802; color: #3b2a00; }
    .jb-users { display: grid; gap: 6px; }
    .jb-u { display: flex; align-items: center; gap: 10px; }
    .jb-av { flex: none; width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; font-weight: 800; font-size: 13px; color: #fff; background: #046B26; }
    .jb-ud { min-width: 0; flex: 1; line-height: 1.25; }
    .jb-ud b { display: block; font-size: 13.5px; color: #1f2937; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .jb-ud small { display: block; font-size: 12px; color: #98a2b3; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .jb-ua { display: flex; gap: 4px; }
    .jb-ua .btn { width: 30px; height: 30px; padding: 0; display: grid; place-items: center; }
    .jb-none { font-size: 13px; color: #B54708; font-weight: 600; }
    .jb-act { display: flex; gap: 6px; align-items: center; }
    .jb-checks { display: grid; gap: 4px; max-height: 170px; overflow: auto; border: 1px solid #eaecf0; border-radius: 10px; padding: 8px 12px; }
    .jb-checks .form-check { margin: 0; font-size: 13.5px; }
    .jb-modal { border: 0; border-radius: 16px; }
    .jb-modal .form-control:focus, .jb-modal .form-select:focus { border-color: #9f1521; box-shadow: 0 0 0 3px rgba(159,21,33,.12); }
    .jb-modal .form-check-input:checked { background-color: #9f1521; border-color: #9f1521; }
    @media (max-width: 991.98px) {
        .jb-row { grid-template-columns: 1fr; gap: 10px; }
        .jb-act { justify-content: flex-start; }
    }
</style>
@endpush

@push('scripts')
<script>
(function () {
    var ak = document.getElementById('akModal'), base = @json(url('admin-saran/jabatan'));
    ak.addEventListener('show.bs.modal', function (e) {
        var b = e.relatedTarget; if (!b || !b.dataset.id) return;
        document.getElementById('akNama').textContent = b.dataset.nama;
        ['akFormBaru', 'akFormAda'].forEach(function (id) { document.getElementById(id).action = base + '/' + b.dataset.id + '/akun'; });
    });
    document.querySelectorAll('input[name=akMode]').forEach(function (r) {
        r.addEventListener('change', function () {
            document.getElementById('akFormBaru').classList.toggle('d-none', this.value !== 'baru');
            document.getElementById('akFormAda').classList.toggle('d-none', this.value !== 'ada');
        });
    });

    var jm = document.getElementById('jbModal'), f = document.getElementById('jbForm');
    jm.addEventListener('show.bs.modal', function (e) {
        var b = e.relatedTarget, j = b && b.dataset.j ? JSON.parse(b.dataset.j) : null;
        f.reset();
        document.getElementById('jbTitle').textContent = j ? 'Ubah Jabatan' : 'Tambah Jabatan';
        document.getElementById('jbMethod').value = j ? 'PUT' : 'POST';
        f.action = j ? base + '/' + j.id : base;
        f.nama.value = j ? j.nama : ''; f.singkatan.value = j ? (j.singkatan || '') : '';
        var g = f.querySelector('input[name=grup][value="' + (j ? j.grup : 'unit') + '"]'); if (g) g.checked = true;
        f.querySelectorAll('input[name="prodi_ids[]"]').forEach(function (c) { c.checked = !!j && j.prodi.indexOf(+c.value) > -1; });
        f.querySelectorAll('input[name="lab_ids[]"]').forEach(function (c) { c.checked = !!j && j.labs.indexOf(+c.value) > -1; });
        document.getElementById('jbPenuh').checked = !!j && j.akses_penuh;
        document.getElementById('jbAktif').checked = j ? j.is_active : true;
    });

    var cp = document.getElementById('jbCopy');
    if (cp) cp.addEventListener('click', function () {
        navigator.clipboard.writeText(cp.dataset.teks).then(function () { cp.innerHTML = '<i class="bi bi-check2 me-1"></i> Tersalin'; });
    });
})();
</script>
@endpush
