@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Kelola Kurikulum Program Studi</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Akademik</li>
            <li class="breadcrumb-item active">Kurikulum</li>
        </ol>
    </nav>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($rep = session('import_report'))
    @php $ok = $rep['created'] + $rep['updated']; @endphp
    <div class="kr-report mb-3 {{ $rep['skipped'] ? 'has-err' : '' }}">
        <div class="kr-report-head">
            <i class="bi {{ $ok ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' }}"></i>
            <strong>Import selesai.</strong>
            <span class="kr-chip ok">{{ $rep['created'] }} ditambahkan</span>
            <span class="kr-chip up">{{ $rep['updated'] }} diperbarui</span>
            <span class="kr-chip err">{{ $rep['skipped'] }} dilewati</span>
            <button type="button" class="btn-close ms-auto" onclick="this.closest('.kr-report').remove()"></button>
        </div>
        @if($rep['errors'] || $rep['warnings'])
            <ul class="kr-report-list">
                @foreach(array_slice($rep['errors'], 0, 50) as $e)<li class="e">{{ $e }}</li>@endforeach
                @foreach(array_slice($rep['warnings'], 0, 50) as $w)<li class="w">{{ $w }}</li>@endforeach
                @if(count($rep['errors']) + count($rep['warnings']) > 100)<li>… dan lainnya.</li>@endif
            </ul>
            <div class="small text-muted px-3 pb-2">Perbaiki baris yang dilewati pada file Excel, lalu import ulang — data yang sudah masuk akan diperbarui, tidak dobel.</div>
        @endif
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-header d-flex align-items-center justify-content-between py-3">
        <h5 class="mb-0 fw-semibold text-dark">
            <i class="bi bi-journal-text me-2 text-primary"></i>Daftar Kurikulum &amp; Matakuliah FST
        </h5>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('kurikulum.template') }}" class="btn btn-sm kr-btn-outline">
                <i class="bi bi-file-earmark-arrow-down me-1"></i> Template Excel
            </a>
            <button type="button" class="btn btn-sm kr-btn-yellow" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Import Excel
            </button>
            <a href="{{ route('kurikulum.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Matakuliah
            </a>
        </div>
    </div>
    <div class="card-body pt-3">
        <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>
            Kelola matakuliah kurikulum per program studi dan semester. Tambahkan satu per satu, atau sekaligus lewat <strong>Import Excel</strong> (unduh <strong>Template Excel</strong> terlebih dahulu). Dokumen RPS cukup berupa <strong>link Google Drive</strong>.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        <div class="table-responsive">
            {{ $dataTable->table([
                'class' => 'table table-striped table-bordered align-middle',
                'style' => 'width:100%',
            ]) }}
        </div>
    </div>
</div>

{{-- Modal Import Excel --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content kr-modal" action="{{ route('kurikulum.import') }}" method="POST" enctype="multipart/form-data" id="importForm">
            @csrf
            <div class="kr-modal-head">
                <h5 class="mb-0"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Import Kurikulum dari Excel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <ol class="kr-steps">
                    <li><span>1</span><div><strong>Unduh template</strong> — berisi dropdown Program Studi, Semester, Kategori &amp; Status agar tidak salah isi.
                        <a href="{{ route('kurikulum.template') }}" class="kr-link"><i class="bi bi-download me-1"></i>Template_Import_Kurikulum_FST.xlsx</a></div></li>
                    <li><span>2</span><div><strong>Isi sheet "Data Kurikulum"</strong> mulai baris ke-2. Kolom bertanda <b>*</b> wajib. Link RPS: tempel link Google Drive (akses "Siapa saja yang memiliki link").</div></li>
                    <li><span>3</span><div><strong>Unggah file</strong> di bawah ini. Kode MK yang sudah ada pada prodi yang sama akan <u>diperbarui</u>, bukan dobel.</div></li>
                </ol>
                <label class="kr-drop" id="krDrop">
                    <input type="file" name="file_excel" id="file_excel" accept=".xlsx,.xls,.csv" required>
                    <i class="bi bi-cloud-arrow-up"></i>
                    <span class="kr-drop-title">Klik atau seret file Excel ke sini</span>
                    <span class="kr-drop-sub" id="krFileName">Format .xlsx / .xls / .csv — maks. 10 MB</span>
                </label>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="importBtn"><i class="bi bi-upload me-1"></i> Import Sekarang</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    .kr-btn-outline { border: 1px solid #9f1521; color: #9f1521; font-weight: 600; background: #fff; }
    .kr-btn-outline:hover { background: #9f1521; color: #fff; }
    .kr-btn-yellow { background: #FED802; color: #3b0a0f; font-weight: 700; border: 0; }
    .kr-btn-yellow:hover { background: #e9c600; color: #3b0a0f; }
    .kr-modal { border: 0; border-radius: 16px; overflow: hidden; }
    .kr-modal-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 22px; background: linear-gradient(90deg, #9f1521, #7a0f19); color: #fff; }
    .kr-modal-head h5 { color: #fff; font-weight: 700; }
    .kr-steps { list-style: none; padding: 0; margin: 0 0 18px; display: grid; gap: 10px; }
    .kr-steps li { display: flex; gap: 12px; align-items: flex-start; font-size: 14px; color: #374151; }
    .kr-steps li > span { flex: none; width: 26px; height: 26px; border-radius: 999px; background: #9f1521; color: #fff; font-weight: 700; font-size: 13px; display: grid; place-items: center; }
    .kr-link { display: inline-flex; align-items: center; margin-top: 4px; padding: 4px 10px; border-radius: 8px; background: #fff8d6; border: 1px solid #f5dd6b; color: #7a0f19; font-weight: 600; font-size: 13px; text-decoration: none; }
    .kr-link:hover { background: #FED802; color: #3b0a0f; }
    .kr-drop { position: relative; display: flex; flex-direction: column; align-items: center; gap: 4px; padding: 28px 16px; border: 2px dashed #e3c6ca; border-radius: 14px; background: #fdf7f8; cursor: pointer; text-align: center; transition: border-color .2s, background .2s; margin: 0; }
    .kr-drop:hover, .kr-drop.drag { border-color: #9f1521; background: #fbeef0; }
    .kr-drop.has-file { border-style: solid; border-color: #9f1521; background: #fff; }
    .kr-drop input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
    .kr-drop i { font-size: 36px; color: #9f1521; }
    .kr-drop-title { font-weight: 700; color: #1f2937; }
    .kr-drop-sub { font-size: 13px; color: #6b7280; }
    .kr-report { border-radius: 14px; background: #fff; box-shadow: 0 2px 10px rgba(16,24,40,.06); border-left: 5px solid #16a34a; }
    .kr-report.has-err { border-left-color: #f59e0b; }
    .kr-report-head { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; padding: 12px 16px; }
    .kr-report-head > i { font-size: 18px; color: #16a34a; }
    .kr-report.has-err .kr-report-head > i { color: #f59e0b; }
    .kr-chip { font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 999px; }
    .kr-chip.ok { background: #dcfce7; color: #166534; } .kr-chip.up { background: #fff8d6; color: #7a5b00; } .kr-chip.err { background: #fde2e4; color: #9f1521; }
    .kr-report-list { margin: 0 16px 8px; padding: 10px 14px 10px 30px; max-height: 220px; overflow: auto; background: #fafafa; border-radius: 10px; font-size: 13px; }
    .kr-report-list li.e { color: #9f1521; } .kr-report-list li.w { color: #8a6100; }
</style>
@endpush

@push('scripts')
<script>
(function () {
    var input = document.getElementById('file_excel'), drop = document.getElementById('krDrop'), name = document.getElementById('krFileName');
    input.addEventListener('change', function () {
        var f = input.files[0];
        drop.classList.toggle('has-file', !!f);
        name.textContent = f ? f.name + ' (' + (f.size / 1024).toFixed(0) + ' KB)' : 'Format .xlsx / .xls / .csv — maks. 10 MB';
    });
    ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.add('drag'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('drag'); }); });
    document.getElementById('importForm').addEventListener('submit', function () {
        var b = document.getElementById('importBtn');
        b.disabled = true; b.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengimpor...';
    });
})();
</script>
    @if(app()->environment('production'))
        {!! str_replace('http:', 'https:', $dataTable->scripts()) !!}
    @else
        {!! $dataTable->scripts() !!}
    @endif
@endpush
