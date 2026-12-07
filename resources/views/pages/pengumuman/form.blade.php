@extends('layouts.dashboard.template')

@php
    $isEdit = $pengumuman->exists;
    $terbitWib = optional($pengumuman->terbit_at)->timezone('Asia/Jakarta');
@endphp

@section('content')
<div class="pagetitle">
    <h1>{{ $isEdit ? 'Edit' : 'Buat' }} Pengumuman</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pengumuman.index') }}">Pengumuman</a></li>
            <li class="breadcrumb-item active">{{ $isEdit ? 'Edit' : 'Buat' }}</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        @if ($isEdit && $pengumuman->status === 'terbit')
            <a href="{{ route('homepage.pengumuman.detail', $pengumuman->slug) }}" target="_blank" class="alert-link ms-1">Lihat di website <i class="bi bi-box-arrow-up-right"></i></a>
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 mt-1 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<form action="{{ $isEdit ? route('pengumuman.update', $pengumuman) : route('pengumuman.store') }}" method="POST" id="pgForm">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card ia-card mb-4">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-megaphone"></i> Isi Pengumuman</h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="judul">Judul <span class="text-danger">*</span> <span class="ia-count" data-count-for="judul" data-max="250"></span></label>
                        <input type="text" id="judul" name="judul" maxlength="250" class="form-control form-control-lg @error('judul') is-invalid @enderror" value="{{ old('judul', $pengumuman->judul) }}" required placeholder="Contoh: Pengumuman Jadwal Ujian Akhir Semester Gasal 2026/2027">
                        <div class="ia-help">Tulis singkat dan jelas — inti informasi di awal judul.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <div class="ia-seg ia-seg-wrap">
                            @foreach (\App\Models\Pengumuman::KATEGORI as $k => $ic)
                                <input type="radio" name="kategori" id="kat{{ $loop->index }}" value="{{ $k }}" @checked(old('kategori', $pengumuman->kategori) === $k)>
                                <label for="kat{{ $loop->index }}"><i class="bi {{ $ic }}"></i>{{ $k }}</label>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="ringkasan">Ringkasan <span class="badge bg-secondary fw-normal" style="font-size:10px">Disarankan</span> <span class="ia-count" data-count-for="ringkasan" data-max="300"></span></label>
                        <textarea id="ringkasan" name="ringkasan" rows="2" maxlength="300" class="form-control" placeholder="1–2 kalimat inti pengumuman. Tampil di daftar pengumuman & hasil pencarian Google.">{{ old('ringkasan', $pengumuman->ringkasan) }}</textarea>
                    </div>
                    <div>
                        <label class="form-label fw-semibold" for="isi">Isi Lengkap</label>
                        <textarea id="isi" name="isi" class="tinymce-editor">{{ old('isi', $pengumuman->isi) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card ia-card">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-paperclip"></i> Lampiran <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span></h6>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold" for="lampiran_url">Link Google Drive</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-google text-danger"></i></span>
                                <input type="url" id="lampiran_url" name="lampiran_url" class="form-control @error('lampiran_url') is-invalid @enderror" value="{{ old('lampiran_url', $pengumuman->lampiran_url) }}" placeholder="https://drive.google.com/file/d/.../view">
                            </div>
                            <div class="ia-help"><i class="bi bi-share me-1"></i>Atur akses berbagi: <strong>"Siapa saja yang memiliki link"</strong>.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" for="lampiran_label">Nama Tombol</label>
                            <input type="text" id="lampiran_label" name="lampiran_label" maxlength="120" class="form-control" value="{{ old('lampiran_label', $pengumuman->lampiran_label) }}" placeholder="Unduh Surat Edaran">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ia-sticky">
                <div class="card ia-card mb-4">
                    <div class="card-body">
                        <h6 class="ia-sec"><i class="bi bi-send"></i> Publikasi</h6>
                        <div class="ia-seg mb-3">
                            <input type="radio" name="status" id="stT" value="terbit" @checked(old('status', $pengumuman->status) === 'terbit')>
                            <label for="stT"><i class="bi bi-globe2"></i> Terbitkan</label>
                            <input type="radio" name="status" id="stD" value="draft" @checked(old('status', $pengumuman->status) === 'draft')>
                            <label for="stD"><i class="bi bi-file-earmark"></i> Draft</label>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="terbit_at">Tanggal &amp; Jam Terbit <small class="text-muted fw-normal">(WIB)</small></label>
                            <input type="datetime-local" id="terbit_at" name="terbit_at" class="form-control" value="{{ old('terbit_at', $terbitWib?->format('Y-m-d\TH:i')) }}">
                            <div class="ia-help">Isi waktu mendatang untuk menjadwalkan penayangan otomatis.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="berlaku_hingga">Berlaku Hingga</label>
                            <input type="date" id="berlaku_hingga" name="berlaku_hingga" class="form-control @error('berlaku_hingga') is-invalid @enderror" value="{{ old('berlaku_hingga', optional($pengumuman->berlaku_hingga)->format('Y-m-d')) }}">
                            <div class="ia-help">Setelah tanggal ini pengumuman pindah ke arsip. Kosongkan bila tidak terbatas.</div>
                        </div>
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_penting" name="is_penting" value="1" @checked(old('is_penting', $pengumuman->is_penting))>
                            <label class="form-check-label fw-semibold" for="is_penting"><i class="bi bi-pin-angle-fill text-warning"></i> Penting — sematkan di urutan teratas</label>
                        </div>

                        @if ($isEdit)
                            <hr>
                            <div class="ia-meta d-grid gap-1">
                                <div><i class="bi bi-eye me-1"></i> Dilihat {{ number_format($pengumuman->dilihat, 0, ',', '.') }} kali</div>
                                @if ($pengumuman->user)<div><i class="bi bi-person me-1"></i> {{ $pengumuman->user->name }}</div>@endif
                                <div><i class="bi bi-clock-history me-1"></i> Diperbarui {{ $pengumuman->updated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="ia-preview mb-3">
                    <div class="ia-preview-label">Pratinjau di Beranda</div>
                    <div class="pv-ann">
                        <span class="pv-pin" id="pvPin"><i class="bi bi-pin-angle-fill"></i> Penting</span>
                        <div class="pv-title" id="pvTitle">Judul pengumuman</div>
                        <div class="pv-date" id="pvDate"></div>
                    </div>
                </div>

                <div class="ia-actions-bar">
                    <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i></a>
                    @if ($isEdit)
                        <a href="{{ route('homepage.pengumuman.detail', $pengumuman->slug) }}" target="_blank" class="btn ia-btn-ghost" title="Lihat / pratinjau"><i class="bi bi-eye"></i></a>
                    @endif
                    <button type="submit" class="btn ia-btn flex-grow-1"><i class="bi bi-save me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@include('pages.informasi._style')

@push('styles')
<style>
    .pv-ann { background: #f6faf7; border: 1px solid #dcefe2; border-radius: 14px; padding: 14px 16px; }
    .pv-title { font-weight: 700; color: #1f2937; font-size: 14.5px; line-height: 1.4; }
    .pv-date { font-size: 12.5px; color: #9f1521; font-weight: 600; margin-top: 6px; }
    .pv-pin { display: none; font-size: 10.5px; font-weight: 800; background: #FED802; color: #3b0a0f; padding: 2px 8px; border-radius: 999px; margin-bottom: 6px; }
    .pv-pin.on { display: inline-block; }
</style>
@endpush

@push('scripts')
<script>
(function () {
    var bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    function counter(el) {
        var c = document.querySelector('[data-count-for="' + el.id + '"]'); if (!c) return;
        var max = +c.dataset.max, n = el.value.length;
        c.textContent = n + '/' + max; c.classList.toggle('over', n > max * 0.95);
    }
    ['judul', 'ringkasan'].forEach(function (id) {
        var el = document.getElementById(id);
        el.addEventListener('input', function () { counter(el); preview(); }); counter(el);
    });
    function preview() {
        document.getElementById('pvTitle').textContent = document.getElementById('judul').value || 'Judul pengumuman';
        var v = document.getElementById('terbit_at').value, d = v ? new Date(v) : new Date();
        document.getElementById('pvDate').textContent = d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
        document.getElementById('pvPin').classList.toggle('on', document.getElementById('is_penting').checked);
    }
    document.getElementById('terbit_at').addEventListener('change', preview);
    document.getElementById('is_penting').addEventListener('change', preview);
    preview();
})();
</script>
@endpush
