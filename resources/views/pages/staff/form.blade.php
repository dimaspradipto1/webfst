@extends('layouts.dashboard.template')

@php $isEdit = $staff->exists; @endphp

@section('content')
<div class="pagetitle">
    <h1>{{ $isEdit ? 'Edit' : 'Tambah' }} Data Staff</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('staff.index') }}">Data Staff</a></li>
            <li class="breadcrumb-item active">{{ $isEdit ? 'Edit' : 'Tambah' }}</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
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

<form action="{{ $isEdit ? route('staff.update', $staff) : route('staff.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card pm-form-card h-100">
                <div class="card-body">
                    <h6 class="pm-sec"><i class="bi bi-image me-1"></i> Foto Staf</h6>
                    <div class="pm-photo-prev" id="fotoPrev">
                        @if ($staff->foto_url)
                            <img src="{{ $staff->foto_url }}" alt="">
                        @else
                            <span>{{ $staff->exists ? $staff->inisial : 'FOTO' }}</span>
                        @endif
                    </div>
                    <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp" class="form-control mt-3 @error('foto') is-invalid @enderror">
                    <div class="form-text">Foto potret, maks. 20 MB. Tampil di panel detail bagan struktur organisasi.</div>
                    @if ($staff->foto)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapus_foto">
                            <label class="form-check-label text-danger" for="hapus_foto">Hapus foto saat ini</label>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card pm-form-card h-100">
                <div class="card-body">
                    <h6 class="pm-sec"><i class="bi bi-person-badge me-1"></i> Data Staf</h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="nama">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                            <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $staff->nama) }}" required placeholder="Contoh: M. Ansar, S.E., M.M">
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-semibold" for="jabatan">Jabatan <span class="text-danger">*</span></label>
                            <textarea id="jabatan" name="jabatan" rows="2" class="form-control" required placeholder="Contoh: Staff Tata Usaha">{{ old('jabatan', $staff->jabatan) }}</textarea>
                            <div class="form-text">Gunakan baris baru untuk jabatan rangkap.</div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold" for="unit">Unit / Bagian</label>
                            <input type="text" id="unit" name="unit" class="form-control" value="{{ old('unit', $staff->unit) }}" placeholder="Contoh: Humas dan Publikasi">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="email">Email <span class="badge bg-secondary fw-normal" style="font-size:10px">Opsional</span></label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $staff->email) }}" placeholder="nama@uis.ac.id">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold" for="urutan">Urutan</label>
                            <input type="number" id="urutan" name="urutan" min="0" class="form-control" value="{{ old('urutan', $staff->urutan) }}">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $staff->is_active))>
                                <label class="form-check-label fw-semibold" for="is_active">Tampilkan di website</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="deskripsi">Deskripsi Singkat <span class="badge bg-secondary fw-normal" style="font-size:10px">Opsional</span></label>
                            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control" maxlength="2000" placeholder="Tugas / tanggung jawab singkat, mis. Mengelola administrasi akademik dan persuratan fakultas.">{{ old('deskripsi', $staff->deskripsi) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="pm-actions">
                <a href="{{ route('staff.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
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
    .pm-sec { display: flex; align-items: center; gap: 6px; font-size: 16px; font-weight: 800; color: #9f1521; margin: 0 0 16px; padding: 2px 0 2px 12px; border-left: 4px solid #FED802; }
    .pm-photo-prev { width: 100%; max-width: 240px; margin: 0 auto; aspect-ratio: 3 / 4; border-radius: 14px; overflow: hidden;
                     border: 3px solid #9f1521; background: linear-gradient(160deg, #b81a28, #6d0d16); display: grid; place-items: center; }
    .pm-photo-prev img { width: 100%; height: 100%; object-fit: cover; object-position: top; }
    .pm-photo-prev span { color: #fff; font-size: 44px; font-weight: 800; letter-spacing: 2px; }
    .pm-actions { display: flex; gap: 8px; flex-wrap: wrap; background: #fff; padding: 12px 16px; border-radius: 14px; box-shadow: 0 -4px 18px rgba(16,24,40,.08); }
    .pm-save { background: #9f1521; color: #fff; font-weight: 700; padding-left: 22px; padding-right: 22px; }
    .pm-save:hover { background: #7a0f19; color: #fff; }
</style>
@endpush

@push('scripts')
<script>
document.getElementById('foto').addEventListener('change', function () {
    var f = this.files && this.files[0], box = document.getElementById('fotoPrev');
    if (!f) return;
    var img = document.createElement('img'); img.src = URL.createObjectURL(f);
    box.innerHTML = ''; box.appendChild(img);
});
</script>
@endpush
