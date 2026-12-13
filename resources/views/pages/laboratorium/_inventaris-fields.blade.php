{{-- Isian inventaris. $v = nilai awal (array), $px = prefix id unik --}}
<div class="row g-2">
    <div class="col-12">
        <label class="form-label" for="{{ $px }}_nama">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" id="{{ $px }}_nama" name="nama" maxlength="150" required class="form-control" value="{{ $v['nama'] ?? '' }}" placeholder="PC Desktop Lenovo ThinkCentre">
    </div>
    <div class="col-7">
        <label class="form-label" for="{{ $px }}_kat">Kategori</label>
        <select id="{{ $px }}_kat" name="kategori" class="form-select">
            @foreach (\App\Models\LabInventaris::KATEGORI as $k)
                <option value="{{ $k }}" @selected(($v['kategori'] ?? 'Perangkat Komputer') === $k)>{{ $k }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-5">
        <label class="form-label" for="{{ $px }}_kode">Kode Aset</label>
        <input type="text" id="{{ $px }}_kode" name="kode" maxlength="50" class="form-control" value="{{ $v['kode'] ?? '' }}" placeholder="Opsional">
    </div>
    <div class="col-12">
        <label class="form-label" for="{{ $px }}_spek">Spesifikasi</label>
        <textarea id="{{ $px }}_spek" name="spesifikasi" rows="2" maxlength="2000" class="form-control" placeholder="Intel Core i5 Gen 12, RAM 16 GB, SSD 512 GB">{{ $v['spesifikasi'] ?? '' }}</textarea>
    </div>
    <div class="col-4">
        <label class="form-label text-success" for="{{ $px }}_baik">Baik <span class="text-danger">*</span></label>
        <input type="number" id="{{ $px }}_baik" name="jumlah_baik" min="0" required class="form-control" value="{{ $v['jumlah_baik'] ?? 1 }}">
    </div>
    <div class="col-4">
        <label class="form-label text-warning" for="{{ $px }}_rr">Rusak ringan</label>
        <input type="number" id="{{ $px }}_rr" name="jumlah_rusak_ringan" min="0" class="form-control" value="{{ $v['jumlah_rusak_ringan'] ?? 0 }}">
    </div>
    <div class="col-4">
        <label class="form-label text-danger" for="{{ $px }}_rb">Rusak berat</label>
        <input type="number" id="{{ $px }}_rb" name="jumlah_rusak_berat" min="0" class="form-control" value="{{ $v['jumlah_rusak_berat'] ?? 0 }}">
    </div>
    <div class="col-4">
        <label class="form-label" for="{{ $px }}_sat">Satuan</label>
        <input type="text" id="{{ $px }}_sat" name="satuan" maxlength="20" class="form-control" value="{{ $v['satuan'] ?? 'unit' }}">
    </div>
    <div class="col-4">
        <label class="form-label" for="{{ $px }}_th">Tahun</label>
        <input type="number" id="{{ $px }}_th" name="tahun_pengadaan" min="1990" max="{{ now()->year + 1 }}" class="form-control" value="{{ $v['tahun_pengadaan'] ?? '' }}">
    </div>
    <div class="col-4">
        <label class="form-label" for="{{ $px }}_urut">Urutan</label>
        <input type="number" id="{{ $px }}_urut" name="urutan" min="0" class="form-control" value="{{ $v['urutan'] ?? 0 }}">
    </div>
    <div class="col-12">
        <label class="form-label" for="{{ $px }}_ket">Keterangan</label>
        <input type="text" id="{{ $px }}_ket" name="keterangan" maxlength="255" class="form-control" value="{{ $v['keterangan'] ?? '' }}" placeholder="Opsional">
    </div>
    <div class="col-12">
        <div class="form-check form-switch mt-1">
            <input class="form-check-input" type="checkbox" role="switch" name="tampil_publik" value="1" id="{{ $px }}_pub" @checked($v['tampil_publik'] ?? true)>
            <label class="form-check-label small" for="{{ $px }}_pub">Tampilkan di website (spesifikasi fasilitas)</label>
        </div>
    </div>
</div>
