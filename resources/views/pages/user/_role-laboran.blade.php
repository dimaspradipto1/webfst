{{-- Pengelola Laboratorium (laboran) + pilihan lab yang dikelola --}}
@php
    $labList = \App\Models\Sarana::orderBy('urutan')->orderBy('nama')->get(['id', 'nama', 'icon']);
    $selectedLabs = array_map('intval', (array) old('laboratorium', isset($user) ? $user->laboratorium()->pluck('saranas.id')->all() : []));
@endphp
<div class="p-2 px-3 border rounded-3 bg-light">
    <div class="d-flex align-items-center justify-content-between">
        <div class="form-check m-0">
            <input class="form-check-input" type="checkbox" name="roles[]" value="laboran" id="role_laboran" {{ in_array('laboran', $selectedRoles) ? 'checked' : '' }}>
            <label class="form-check-label fw-bold text-dark" for="role_laboran">Pengelola Laboratorium</label>
        </div>
        <span class="badge text-white" style="background:#9f1521;">Jadwal, Inventaris & Peminjaman Lab</span>
    </div>
    <div id="labPick" class="mt-2 ps-4 {{ in_array('laboran', $selectedRoles) ? '' : 'd-none' }}">
        <div class="small text-muted mb-1">Laboratorium yang dikelola:</div>
        <div class="row g-1">
            @foreach ($labList as $lab)
                <div class="col-sm-6">
                    <div class="form-check m-0">
                        <input class="form-check-input" type="checkbox" name="laboratorium[]" value="{{ $lab->id }}" id="lab_{{ $lab->id }}" @checked(in_array($lab->id, $selectedLabs, true))>
                        <label class="form-check-label small" for="lab_{{ $lab->id }}"><i class="bi {{ $lab->icon ?: 'bi-cpu' }} me-1"></i>{{ $lab->nama }}</label>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<script>
document.getElementById('role_laboran').addEventListener('change', function () {
    document.getElementById('labPick').classList.toggle('d-none', !this.checked);
});
</script>
