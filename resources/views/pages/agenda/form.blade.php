@extends('layouts.dashboard.template')

@php
    $isEdit = $agenda->exists;
    $multi = old('tanggal_selesai', optional($agenda->tanggal_selesai)->format('Y-m-d'));
    $allDay = old('_sehari', $isEdit ? ($agenda->waktu_mulai ? '0' : '1') : '0') === '1';
    $mode = old('mode', $agenda->mode);
@endphp

@section('content')
<div class="pagetitle">
    <h1>{{ $isEdit ? 'Edit' : 'Tambah' }} Agenda</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('agenda.index') }}">Agenda</a></li>
            <li class="breadcrumb-item active">{{ $isEdit ? 'Edit' : 'Tambah' }}</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        @if ($isEdit && $agenda->status === 'terbit')
            <a href="{{ route('homepage.agenda.detail', $agenda->slug) }}" target="_blank" class="alert-link ms-1">Lihat di website <i class="bi bi-box-arrow-up-right"></i></a>
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 mt-1 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<form action="{{ $isEdit ? route('agenda.update', $agenda) : route('agenda.store') }}" method="POST" enctype="multipart/form-data" id="agForm">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <input type="hidden" name="_sehari" id="_sehari" value="{{ $allDay ? '1' : '0' }}">

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card ia-card mb-4">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-calendar-event"></i> Informasi Agenda</h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="judul">Nama Agenda <span class="text-danger">*</span></label>
                        <input type="text" id="judul" name="judul" maxlength="250" class="form-control form-control-lg @error('judul') is-invalid @enderror" value="{{ old('judul', $agenda->judul) }}" required placeholder="Contoh: Seminar Nasional Teknologi Informasi 2027">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <div class="ia-seg ia-seg-wrap">
                            @foreach (\App\Models\Agenda::KATEGORI as $k => $ic)
                                <input type="radio" name="kategori" id="kat{{ $loop->index }}" value="{{ $k }}" @checked(old('kategori', $agenda->kategori) === $k)>
                                <label for="kat{{ $loop->index }}"><i class="bi {{ $ic }}"></i>{{ $k }}</label>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="ringkasan">Ringkasan <span class="ia-count" data-count-for="ringkasan" data-max="300"></span></label>
                        <textarea id="ringkasan" name="ringkasan" rows="2" maxlength="300" class="form-control" placeholder="1–2 kalimat tentang agenda ini.">{{ old('ringkasan', $agenda->ringkasan) }}</textarea>
                    </div>
                    <div>
                        <label class="form-label fw-semibold" for="deskripsi">Deskripsi Lengkap</label>
                        <textarea id="deskripsi" name="deskripsi" class="tinymce-editor">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
                        <div class="ia-help">Rundown, pembicara, persyaratan peserta, dll.</div>
                    </div>
                </div>
            </div>

            <div class="card ia-card">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-clock"></i> Waktu &amp; Tempat</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="tanggal_mulai">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai', optional($agenda->tanggal_mulai)->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="tanggal_selesai">Tanggal Selesai <small class="text-muted fw-normal">(jika lebih dari 1 hari)</small></label>
                            <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" value="{{ $multi }}">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="allDay" @checked($allDay)>
                                <label class="form-check-label fw-semibold" for="allDay">Sepanjang hari (tanpa jam)</label>
                            </div>
                        </div>
                        <div class="col-md-6 ag-time">
                            <label class="form-label fw-semibold" for="waktu_mulai">Jam Mulai <small class="text-muted fw-normal">(WIB)</small></label>
                            <input type="time" id="waktu_mulai" name="waktu_mulai" class="form-control @error('waktu_mulai') is-invalid @enderror" value="{{ old('waktu_mulai', $agenda->waktu_mulai ? substr($agenda->waktu_mulai, 0, 5) : '') }}">
                        </div>
                        <div class="col-md-6 ag-time">
                            <label class="form-label fw-semibold" for="waktu_selesai">Jam Selesai <small class="text-muted fw-normal">(WIB)</small></label>
                            <input type="time" id="waktu_selesai" name="waktu_selesai" class="form-control @error('waktu_selesai') is-invalid @enderror" value="{{ old('waktu_selesai', $agenda->waktu_selesai ? substr($agenda->waktu_selesai, 0, 5) : '') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Pelaksanaan <span class="text-danger">*</span></label>
                            <div class="ia-seg">
                                @foreach (\App\Models\Agenda::MODE as $k => [$label, $ic])
                                    <input type="radio" name="mode" id="mode{{ $k }}" value="{{ $k }}" @checked($mode === $k)>
                                    <label for="mode{{ $k }}"><i class="bi {{ $ic }}"></i>{{ $label }}</label>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-6 ag-lokasi">
                            <label class="form-label fw-semibold" for="lokasi">Lokasi <span class="text-danger">*</span></label>
                            <input type="text" id="lokasi" name="lokasi" maxlength="255" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $agenda->lokasi) }}" placeholder="Contoh: Aula Lt. 3 Kampus UIS Batam">
                        </div>
                        <div class="col-md-6 ag-daring">
                            <label class="form-label fw-semibold" for="link_daring">Link Daring (Zoom / Meet)</label>
                            <input type="url" id="link_daring" name="link_daring" class="form-control @error('link_daring') is-invalid @enderror" value="{{ old('link_daring', $agenda->link_daring) }}" placeholder="https://zoom.us/j/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="link_pendaftaran">Link Pendaftaran <small class="text-muted fw-normal">(opsional)</small></label>
                            <input type="url" id="link_pendaftaran" name="link_pendaftaran" class="form-control @error('link_pendaftaran') is-invalid @enderror" value="{{ old('link_pendaftaran', $agenda->link_pendaftaran) }}" placeholder="https://forms.gle/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="penyelenggara">Penyelenggara</label>
                            <input type="text" id="penyelenggara" name="penyelenggara" maxlength="255" class="form-control" value="{{ old('penyelenggara', $agenda->penyelenggara) }}" placeholder="Contoh: Prodi Teknik Informatika">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="kontak">Narahubung <small class="text-muted fw-normal">(opsional)</small></label>
                            <input type="text" id="kontak" name="kontak" maxlength="255" class="form-control" value="{{ old('kontak', $agenda->kontak) }}" placeholder="Contoh: Andi — 0812xxxxxxx">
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
                            <input type="radio" name="status" id="stT" value="terbit" @checked(old('status', $agenda->status) === 'terbit')>
                            <label for="stT"><i class="bi bi-globe2"></i> Terbitkan</label>
                            <input type="radio" name="status" id="stD" value="draft" @checked(old('status', $agenda->status) === 'draft')>
                            <label for="stD"><i class="bi bi-file-earmark"></i> Draft</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_penting" name="is_penting" value="1" @checked(old('is_penting', $agenda->is_penting))>
                            <label class="form-check-label fw-semibold" for="is_penting"><i class="bi bi-star-fill text-warning"></i> Agenda unggulan</label>
                        </div>
                        @if ($isEdit)
                            <hr>
                            <div class="ia-meta d-grid gap-1">
                                <div><i class="bi bi-eye me-1"></i> Dilihat {{ number_format($agenda->dilihat, 0, ',', '.') }} kali</div>
                                <div><i class="bi bi-clock-history me-1"></i> Diperbarui {{ $agenda->updated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card ia-card mb-4">
                    <div class="card-body">
                        <h6 class="ia-sec"><i class="bi bi-image"></i> Poster <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span></h6>
                        <div class="ia-poster" id="posterPrev">
                            @if ($agenda->poster_url)
                                <img src="{{ $agenda->poster_url }}" alt="">
                            @else
                                <span><i class="bi bi-image fs-2 d-block"></i>Rasio 4:5 disarankan</span>
                            @endif
                        </div>
                        <input type="file" name="poster" id="poster" accept="image/jpeg,image/png,image/webp" class="form-control mt-2 @error('poster') is-invalid @enderror">
                        <div class="ia-help">JPG/PNG/WebP, maks. 5 MB.</div>
                        @if ($agenda->poster)
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" name="hapus_poster" value="1" id="hapus_poster">
                                <label class="form-check-label text-danger small" for="hapus_poster">Hapus poster</label>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="ia-actions-bar">
                    <a href="{{ route('agenda.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i></a>
                    @if ($isEdit)
                        <a href="{{ route('homepage.agenda.detail', $agenda->slug) }}" target="_blank" class="btn ia-btn-ghost" title="Lihat / pratinjau"><i class="bi bi-eye"></i></a>
                    @endif
                    <button type="submit" class="btn ia-btn flex-grow-1"><i class="bi bi-save me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@include('pages.informasi._style')

@push('scripts')
<script>
(function () {
    var allDay = document.getElementById('allDay'), hid = document.getElementById('_sehari');
    function syncTime() {
        document.querySelectorAll('.ag-time').forEach(function (el) {
            el.style.display = allDay.checked ? 'none' : '';
            el.querySelector('input').disabled = allDay.checked;
        });
        hid.value = allDay.checked ? '1' : '0';
    }
    allDay.addEventListener('change', syncTime); syncTime();

    function syncMode() {
        var m = (document.querySelector('input[name=mode]:checked') || {}).value;
        document.querySelector('.ag-daring').style.display = m === 'luring' ? 'none' : '';
        document.querySelector('.ag-lokasi').style.display = m === 'daring' ? 'none' : '';
    }
    document.querySelectorAll('input[name=mode]').forEach(function (r) { r.addEventListener('change', syncMode); }); syncMode();

    var mulai = document.getElementById('tanggal_mulai'), selesai = document.getElementById('tanggal_selesai');
    function syncMin() { selesai.min = mulai.value; }
    mulai.addEventListener('change', syncMin); syncMin();

    var rk = document.getElementById('ringkasan'), c = document.querySelector('[data-count-for=ringkasan]');
    function count() { c.textContent = rk.value.length + '/300'; } rk.addEventListener('input', count); count();

    document.getElementById('poster').addEventListener('change', function () {
        var f = this.files && this.files[0], box = document.getElementById('posterPrev'); if (!f) return;
        if (f.size > 5 * 1024 * 1024) { swalAlert('Ukuran poster maksimal 5 MB.', 'warning'); this.value = ''; return; }
        box.innerHTML = '<img src="' + URL.createObjectURL(f) + '" alt="">';
    });
})();
</script>
@endpush
