{{-- Pilihan unit (filter) — hanya unit yang terlihat oleh pengguna --}}
@if ($penuh || $prodi->count() + $labs->count() > 1)
<select name="unit" class="form-select form-select-sm" style="max-width:240px" onchange="this.form.submit()">
    <option value="">Semua unit</option>
    @if ($penuh)
        <option value="fakultas" @selected(request('unit') === 'fakultas')>Fakultas (FST)</option>
        <option value="umum" @selected(request('unit') === 'umum')>Umum / Lainnya</option>
    @endif
    @if ($prodi->count())
        <optgroup label="Program Studi">
            @foreach ($prodi as $p)<option value="prodi:{{ $p->id }}" @selected(request('unit') === 'prodi:' . $p->id)>{{ $p->judul }}</option>@endforeach
        </optgroup>
    @endif
    @if ($labs->count())
        <optgroup label="Laboratorium">
            @foreach ($labs as $l)<option value="lab:{{ $l->id }}" @selected(request('unit') === 'lab:' . $l->id)>{{ $l->nama }}</option>@endforeach
        </optgroup>
    @endif
</select>
@endif
