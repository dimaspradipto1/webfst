@extends('layouts.dashboard.template')

@php $isEdit = $pimpinan->exists; @endphp

@section('content')
<div class="pagetitle">
    <h1>{{ $isEdit ? 'Edit' : 'Tambah' }} Profil Pimpinan</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pimpinan.index') }}">Profil Pimpinan</a></li>
            <li class="breadcrumb-item active">{{ $isEdit ? 'Edit' : 'Tambah' }}</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        @if ($isEdit && $pimpinan->is_active)
            — <a href="{{ route('homepage.pimpinan.detail', $pimpinan->slug) }}" target="_blank" class="alert-link">lihat di website</a>
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Periksa kembali data Anda:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form action="{{ $isEdit ? route('pimpinan.update', $pimpinan) : route('pimpinan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="row g-4">
        {{-- Foto --}}
        <div class="col-lg-4">
            <div class="card pm-form-card h-100">
                <div class="card-body">
                    <h6 class="pm-sec"><i class="bi bi-image me-1"></i> Foto Pimpinan</h6>
                    <div class="pm-photo-prev" id="fotoPrev">
                        @if ($pimpinan->foto_url)
                            <img src="{{ $pimpinan->foto_url }}" alt="">
                        @else
                            <span>{{ $pimpinan->exists ? $pimpinan->inisial : 'FOTO' }}</span>
                        @endif
                    </div>
                    <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp" class="form-control mt-3 @error('foto') is-invalid @enderror">
                    <div class="form-text">Disarankan foto potret (rasio ± 9:15), maks. 20 MB. Foto ditampilkan penuh dari bagian atas.</div>
                    @if ($pimpinan->foto)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapus_foto">
                            <label class="form-check-label text-danger" for="hapus_foto">Hapus foto saat ini</label>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Data utama --}}
        <div class="col-lg-8">
            <div class="card pm-form-card h-100">
                <div class="card-body">
                    <h6 class="pm-sec"><i class="bi bi-person-badge me-1"></i> Data Pimpinan</h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="nama">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                            <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $pimpinan->nama) }}" placeholder="Contoh: Assoc. Prof Ir. Sanusi, ST., M.Eng., Ph.D., IPM" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-semibold" for="jabatan">Jabatan <span class="text-danger">*</span></label>
                            <textarea id="jabatan" name="jabatan" rows="2" class="form-control @error('jabatan') is-invalid @enderror" placeholder="Contoh: Dekan Fakultas Sains & Teknologi" required>{{ old('jabatan', $pimpinan->jabatan) }}</textarea>
                            <div class="form-text">Gunakan baris baru untuk jabatan rangkap.</div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold" for="unit">Keterangan Unit <span class="badge bg-secondary fw-normal" style="font-size:10px">Opsional</span></label>
                            <input type="text" id="unit" name="unit" class="form-control" value="{{ old('unit', $pimpinan->unit) }}" placeholder="Contoh: Universitas Ibnu Sina">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="kelompok">Kelompok / Baris Tampil <span class="text-danger">*</span></label>
                            <select id="kelompok" name="kelompok" class="form-select">
                                @foreach ($kelompok as $key => $label)
                                    <option value="{{ $key }}" @selected(old('kelompok', $pimpinan->kelompok) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold" for="urutan">Urutan</label>
                            <input type="number" id="urutan" name="urutan" min="0" class="form-control" value="{{ old('urutan', $pimpinan->urutan) }}">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $pimpinan->is_active))>
                                <label class="form-check-label fw-semibold" for="is_active">Tampilkan di website</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Profil lengkap --}}
        <div class="col-12">
            <div class="card pm-form-card">
                <div class="card-body">
                    <h6 class="pm-sec"><i class="bi bi-file-earmark-person me-1"></i> Profil Lengkap</h6>
                    <div class="pm-help">
                        <i class="bi bi-lightbulb-fill"></i>
                        <div>Tampil saat tombol <strong>Lihat Profil</strong> diklik. Tulis judul bagian dengan huruf <strong>tebal</strong>
                            (mis. Pengalaman Kerja, Pengalaman Organisasi, Pendidikan), lalu isi dengan daftar berpoin.</div>
                    </div>
                    <textarea id="profil" name="profil" rows="14" class="form-control tinymce-editor">{{ old('profil', $pimpinan->profil) }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="pm-actions">
                <a href="{{ route('pimpinan.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                @if ($isEdit && $pimpinan->is_active)
                    <a href="{{ route('homepage.pimpinan.detail', $pimpinan->slug) }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat Profil</a>
                @endif
                <button type="submit" class="btn pm-save ms-auto"><i class="bi bi-save me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('styles')
<style>
    .pm-form-card { border: 0; border-radius: 14px; box-shadow: 0 2px 10px rgba(16,24,40,.06); }
    .pm-form-card > .card-body { padding: 22px 24px 24px; }
    .pm-sec { display: flex; align-items: center; gap: 6px; font-size: 16px; font-weight: 800; color: #9f1521;
              margin: 0 0 16px; padding: 2px 0 2px 12px; border-left: 4px solid #FED802; line-height: 1.3; }
    .pm-help { display: flex; gap: 10px; align-items: flex-start; margin-bottom: 14px; padding: 10px 14px; border-radius: 10px;
               background: #fff8d6; border: 1px solid #f5dd6b; color: #5c4a00; font-size: 13.5px; line-height: 1.55; }
    .pm-help > i { color: #c9a400; font-size: 16px; margin-top: 1px; }
    .pm-form-card .tox-tinymce { border-radius: 10px !important; }
    .pm-photo-prev { width: 100%; max-width: 260px; margin: 0 auto; aspect-ratio: 9 / 15; border-radius: 14px; overflow: hidden;
                     border: 3px solid #9f1521; background: linear-gradient(160deg, #b81a28, #6d0d16); display: grid; place-items: center; }
    .pm-photo-prev img { width: 100%; height: 100%; object-fit: cover; object-position: top; }
    .pm-photo-prev span { color: #fff; font-size: 44px; font-weight: 800; letter-spacing: 2px; }
    .pm-actions { position: sticky; bottom: 0; z-index: 5; display: flex; gap: 8px; flex-wrap: wrap; background: #fff;
                  padding: 12px 16px; border-radius: 14px; box-shadow: 0 -4px 18px rgba(16,24,40,.08); }
    .pm-save { background: #9f1521; color: #fff; font-weight: 700; padding-left: 22px; padding-right: 22px; }
    .pm-save:hover { background: #7a0f19; color: #fff; }
</style>
@endpush

@push('scripts')
<script>
document.getElementById('foto').addEventListener('change', function () {
    var f = this.files && this.files[0], box = document.getElementById('fotoPrev');
    if (!f) return;
    var img = document.createElement('img');
    img.src = URL.createObjectURL(f);
    box.innerHTML = ''; box.appendChild(img);
});
</script>
@endpush
