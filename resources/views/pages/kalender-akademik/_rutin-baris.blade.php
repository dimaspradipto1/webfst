<div class="rt-row">
    <input type="text" form="kalForm" name="jadwal_rutin[{{ $gi }}][baris][{{ $bi }}][tanggal]" value="{{ $b['tanggal'] ?? '' }}" maxlength="40" class="form-control form-control-sm" placeholder="Tanggal, mis. 15 - 21">
    <input type="text" form="kalForm" name="jadwal_rutin[{{ $gi }}][baris][{{ $bi }}][label]" value="{{ $b['label'] ?? '' }}" maxlength="80" class="form-control form-control-sm" placeholder="Kegiatan, mis. Pendaftaran">
    <button type="button" class="btn btn-sm btn-light text-danger" data-rt-del=".rt-row" title="Hapus baris"><i class="bi bi-x-lg"></i></button>
</div>
