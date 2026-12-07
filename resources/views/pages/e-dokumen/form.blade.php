@extends('layouts.dashboard.template')

@php $isEdit = $dokumen->exists; @endphp

@section('content')
<div class="pagetitle">
    <h1>{{ $isEdit ? 'Edit' : 'Tambah' }} Dokumen</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('e-dokumen.index') }}">E-Dokumen</a></li>
            <li class="breadcrumb-item active">{{ $isEdit ? 'Edit' : 'Tambah' }}</li>
        </ol>
    </nav>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 mt-1 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<form action="{{ $isEdit ? route('e-dokumen.update', $dokumen) : route('e-dokumen.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card ia-card mb-4">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-file-earmark-text"></i> Informasi Dokumen</h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="nama">Nama Dokumen <span class="text-danger">*</span></label>
                        <input type="text" id="nama" name="nama" maxlength="255" required class="form-control form-control-lg @error('nama') is-invalid @enderror" value="{{ old('nama', $dokumen->nama) }}" placeholder="Contoh: Panduan Penulisan Skripsi">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <div class="ia-seg ia-seg-wrap">
                            @foreach (\App\Models\EDokumen::KATEGORI as $k => $ic)
                                <input type="radio" name="kategori" value="{{ $k }}" id="kat_{{ $loop->index }}" @checked(old('kategori', $dokumen->kategori) === $k)>
                                <label for="kat_{{ $loop->index }}"><i class="bi {{ $ic }}"></i> {{ $k }}</label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold" for="deskripsi">Keterangan Singkat <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea id="deskripsi" name="deskripsi" rows="2" maxlength="500" class="form-control" placeholder="Contoh: Berlaku mulai Tahun Akademik 2026/2027">{{ old('deskripsi', $dokumen->deskripsi) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card ia-card mb-4">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-link-45deg"></i> Sumber Dokumen</h6>
                    <label class="form-label fw-semibold" for="link_url">Link Google Drive</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-google text-danger"></i></span>
                        <input type="url" id="link_url" name="link_url" maxlength="500" class="form-control @error('link_url') is-invalid @enderror" value="{{ old('link_url', $dokumen->link_url) }}" placeholder="https://drive.google.com/file/d/.../view">
                    </div>
                    <div class="ia-help"><i class="bi bi-share"></i> Pastikan akses berbagi: <strong>“Siapa saja yang memiliki link”</strong>.</div>

                    <div class="ed-or"><span>atau unggah file</span></div>

                    @if ($isEdit && $dokumen->file_path)
                        <div class="ed-file mb-2">
                            <i class="bi bi-file-earmark-arrow-down-fill"></i>
                            <a href="{{ $dokumen->url }}" target="_blank" class="text-truncate">{{ $dokumen->file_nama ?: basename($dokumen->file_path) }}</a>
                            <span class="text-muted small">{{ $dokumen->ukuran }}</span>
                            <div class="form-check ms-auto m-0">
                                <input class="form-check-input" type="checkbox" name="hapus_file" value="1" id="hapus_file">
                                <label class="form-check-label small text-danger" for="hapus_file">Hapus</label>
                            </div>
                        </div>
                    @endif
                    <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" class="form-control @error('file') is-invalid @enderror">
                    <div class="ia-help">PDF, Word, Excel, atau PowerPoint — maks. 20 MB. Bila file diunggah, file ini yang dibuka pengunjung.</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ia-sticky">
                <div class="card ia-card mb-3">
                    <div class="card-body">
                        <h6 class="ia-sec"><i class="bi bi-gear"></i> Pengaturan</h6>
                        <div class="ed-active mb-3">
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active" @checked(old('is_active', $dokumen->is_active))>
                                <label class="form-check-label fw-bold" for="is_active">Tampilkan di website</label>
                            </div>
                            <div class="ia-help ms-4 ps-2">Dokumen tanpa link/file otomatis disembunyikan.</div>
                        </div>
                        <label class="form-label fw-semibold" for="urutan">Urutan</label>
                        <input type="number" id="urutan" name="urutan" min="0" class="form-control" value="{{ old('urutan', $dokumen->urutan) }}" style="max-width:140px">
                        <div class="ia-help">Angka kecil tampil lebih atas.</div>
                        @if ($isEdit)
                            <hr>
                            <div class="small text-muted"><i class="bi bi-cursor me-1"></i>Dibuka {{ number_format($dokumen->dilihat, 0, ',', '.') }} kali · diperbarui {{ $dokumen->updated_at?->diffForHumans() }}</div>
                        @endif
                    </div>
                </div>
                <div class="ia-actions-bar">
                    <a href="{{ route('e-dokumen.index') }}" class="btn btn-secondary" title="Kembali"><i class="bi bi-arrow-left"></i></a>
                    <button type="submit" class="btn ia-btn flex-fill"><i class="bi bi-save me-1"></i> Simpan Dokumen</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@include('pages.informasi._style')

@push('styles')
<style>
    .ed-or { display: flex; align-items: center; gap: 10px; margin: 18px 0 12px; color: #98a2b3; font-size: 12px; }
    .ed-or::before, .ed-or::after { content: ""; flex: 1; height: 1px; background: #eaecf0; }
    .ed-file { display: flex; align-items: center; gap: 8px; padding: 8px 12px; background: #fdf7f8; border: 1px solid #f1d6da; border-radius: 10px; font-size: 13.5px; }
    .ed-file > i { color: #9f1521; font-size: 18px; }
    .ed-active { background: #f6fef9; border: 1px solid #c8ebd4; border-radius: 12px; padding: 12px 14px; }
    .ed-active .form-check-input:checked { background-color: #046B26; border-color: #046B26; }
</style>
@endpush
