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
<script>
document.getElementById('role_prodi').addEventListener('change', function () {
    document.getElementById('prodiPick').classList.toggle('d-none', !this.checked);
});
</script>
