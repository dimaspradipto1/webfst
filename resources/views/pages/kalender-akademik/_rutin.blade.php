<div class="rt-grp" data-g="{{ $gi }}">
    <div class="row g-2 mb-2">
        <div class="col-md-5">
            <input type="text" form="kalForm" name="jadwal_rutin[{{ $gi }}][judul]" value="{{ $g['judul'] ?? '' }}" maxlength="80" class="form-control form-control-sm fw-bold" placeholder="Judul, mis. Seminar Proposal">
        </div>
        <div class="col-md-6">
            <input type="text" form="kalForm" name="jadwal_rutin[{{ $gi }}][catatan]" value="{{ $g['catatan'] ?? '' }}" maxlength="150" class="form-control form-control-sm fst-italic" placeholder="Catatan, mis. Setiap bulan, pada hari kerja">
        </div>
        <div class="col-md-1 text-end">
            <button type="button" class="btn btn-sm btn-outline-danger" data-rt-del=".rt-grp" title="Hapus jadwal ini"><i class="bi bi-trash"></i></button>
        </div>
    </div>
    <div class="rt-rows">
        @foreach ($g['baris'] ?? [] as $bi => $b)
            @include('pages.kalender-akademik._rutin-baris', ['gi' => $gi, 'bi' => $bi, 'b' => $b])
        @endforeach
    </div>
    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" data-rt-row style="color:#9f1521"><i class="bi bi-plus-circle"></i> Tambah baris</button>
</div>
