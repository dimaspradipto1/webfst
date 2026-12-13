{{-- Pengelola Saran (fakultas, lintas unit) & Pengelola Prodi (kotak saran prodi tertentu) --}}
@php
    $prodiList = \App\Models\Layanan::orderBy('id')->get(['id', 'judul', 'icon']);
    $selectedProdi = array_map('intval', (array) old('prodi_kelolaan', isset($user) ? $user->prodiKelolaan()->pluck('layanans.id')->all() : []));
@endphp
<div class="p-2 px-3 border rounded-3 bg-light">
    <div class="d-flex align-items-center justify-content-between">
        <div class="form-check m-0">
            <input class="form-check-input" type="checkbox" name="roles[]" value="saran" id="role_saran" {{ in_array('saran', $selectedRoles) ? 'checked' : '' }}>
            <label class="form-check-label fw-bold text-dark" for="role_saran">Pengelola Saran (Fakultas)</label>
        </div>
        <span class="badge text-dark" style="background:#FED802;">Semua Saran &amp; Masukan, Rekap AMI</span>
    </div>
</div>
<div class="p-2 px-3 border rounded-3 bg-light">
    <div class="d-flex align-items-center justify-content-between">
        <div class="form-check m-0">
            <input class="form-check-input" type="checkbox" name="roles[]" value="prodi" id="role_prodi" {{ in_array('prodi', $selectedRoles) ? 'checked' : '' }}>
            <label class="form-check-label fw-bold text-dark" for="role_prodi">Pengelola Program Studi</label>
        </div>
        <span class="badge text-white" style="background:#9f1521;">Saran &amp; Masukan untuk Prodi</span>
    </div>
    <div id="prodiPick" class="mt-2 ps-4 {{ in_array('prodi', $selectedRoles) ? '' : 'd-none' }}">
        <div class="small text-muted mb-1">Program studi yang dikelola:</div>
        <div class="row g-1">
            @foreach ($prodiList as $pr)
                <div class="col-sm-6">
                    <div class="form-check m-0">
                        <input class="form-check-input" type="checkbox" name="prodi_kelolaan[]" value="{{ $pr->id }}" id="prodi_{{ $pr->id }}" @checked(in_array($pr->id, $selectedProdi, true))>
                        <label class="form-check-label small" for="prodi_{{ $pr->id }}">{{ $pr->judul }}</label>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@php
    $jabatanList = \App\Models\Jabatan::urut()->get(['id', 'nama', 'grup', 'is_active']);
    $selectedJabatan = array_map('intval', (array) old('jabatan_ids', isset($user) ? $user->jabatans()->pluck('jabatans.id')->all() : []));
@endphp
@if ($jabatanList->isNotEmpty())
<div class="p-2 px-3 border rounded-3 bg-light">
    <input type="hidden" name="jabatan_form" value="1">
    <div class="d-flex align-items-center justify-content-between">
        <span class="fw-bold text-dark"><i class="bi bi-person-badge me-1"></i> Jabatan (tujuan disposisi saran)</span>
        <a href="{{ route('saran.jabatan.index') }}" class="small" target="_blank">Kelola jabatan</a>
    </div>
    <div class="small text-muted mb-1">Pemegang jabatan dapat membuka menu Saran &amp; Masukan sesuai jabatannya.</div>
    <div class="row g-1" style="max-height:220px;overflow:auto">
        @foreach ($jabatanList->groupBy('grup') as $g => $list)
            <div class="col-12 small fw-bold mt-1" style="color:#9f1521">{{ \App\Models\Jabatan::GRUP[$g][0] ?? $g }}</div>
            @foreach ($list as $jb)
                <div class="col-sm-6">
                    <div class="form-check m-0">
                        <input class="form-check-input" type="checkbox" name="jabatan_ids[]" value="{{ $jb->id }}" id="jab_{{ $jb->id }}" @checked(in_array($jb->id, $selectedJabatan, true))>
                        <label class="form-check-label small" for="jab_{{ $jb->id }}">{{ $jb->nama }}{{ $jb->is_active ? '' : ' (nonaktif)' }}</label>
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>
</div>
@endif
<script>
document.getElementById('role_prodi').addEventListener('change', function () {
    document.getElementById('prodiPick').classList.toggle('d-none', !this.checked);
});
</script>
