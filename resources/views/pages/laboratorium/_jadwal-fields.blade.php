{{-- Isian jadwal praktikum. $v = nilai awal (array), $px = prefix id unik --}}
<div class="row g-2">
    <div class="col-12">
        <label class="form-label" for="{{ $px }}_mk">Mata Kuliah / Kegiatan <span class="text-danger">*</span></label>
        <input type="text" id="{{ $px }}_mk" name="mata_kuliah" maxlength="150" required class="form-control" value="{{ $v['mata_kuliah'] ?? '' }}" placeholder="Praktikum Pemrograman Web">
    </div>
    <div class="col-12">
        <label class="form-label" for="{{ $px }}_hari">Hari <span class="text-danger">*</span></label>
        <select id="{{ $px }}_hari" name="hari" class="form-select" required>
            @foreach (\App\Models\LabJadwal::HARI as $k => $h)
                <option value="{{ $k }}" @selected((int) ($v['hari'] ?? 1) === $k)>{{ $h }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6">
        <label class="form-label" for="{{ $px }}_mulai">Mulai <span class="text-danger">*</span></label>
        <input type="time" id="{{ $px }}_mulai" name="jam_mulai" required class="form-control" value="{{ $v['jam_mulai'] ?? '08:00' }}" step="300">
    </div>
    <div class="col-6">
        <label class="form-label" for="{{ $px }}_selesai">Selesai <span class="text-danger">*</span></label>
        <input type="time" id="{{ $px }}_selesai" name="jam_selesai" required class="form-control" value="{{ $v['jam_selesai'] ?? '10:30' }}" step="300">
    </div>
    <div class="col-6">
        <label class="form-label" for="{{ $px }}_kelas">Kelas</label>
        <input type="text" id="{{ $px }}_kelas" name="kelas" maxlength="50" class="form-control" value="{{ $v['kelas'] ?? '' }}" placeholder="TI-3A">
    </div>
    <div class="col-6">
        <label class="form-label" for="{{ $px }}_prodi">Prodi</label>
        <input type="text" id="{{ $px }}_prodi" name="prodi" maxlength="100" class="form-control" value="{{ $v['prodi'] ?? '' }}" list="ljProdi" placeholder="Pilih / ketik">
    </div>
    <div class="col-12">
        <label class="form-label" for="{{ $px }}_dosen">Dosen Pengampu</label>
        <input type="text" id="{{ $px }}_dosen" name="dosen" maxlength="150" class="form-control" value="{{ $v['dosen'] ?? '' }}">
    </div>
    <div class="col-12">
        <label class="form-label" for="{{ $px }}_ket">Keterangan</label>
        <input type="text" id="{{ $px }}_ket" name="keterangan" maxlength="255" class="form-control" value="{{ $v['keterangan'] ?? '' }}" placeholder="Opsional">
    </div>
</div>
@once
<datalist id="ljProdi">@foreach ($prodi as $pr)<option value="{{ $pr }}">@endforeach</datalist>
@endonce
