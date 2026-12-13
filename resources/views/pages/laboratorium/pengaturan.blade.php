@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Pengaturan Laboratorium</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('lab.index') }}">Laboratorium</a></li>
            <li class="breadcrumb-item active">{{ $sarana->nama }}</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

@include('pages.laboratorium._lab-head', ['aktif' => 'edit', 'labs' => \App\Models\Sarana::kelolaanUntuk(auth()->user())->get(['id', 'nama'])])

<form action="{{ route('lab.update', $sarana) }}" method="POST" class="lb-form">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card ia-card mb-4">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-info-circle"></i> Informasi Operasional</h6>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="lokasi">Lokasi / Ruang</label>
                            <input type="text" id="lokasi" name="lokasi" maxlength="150" class="form-control" value="{{ old('lokasi', $sarana->lokasi) }}" placeholder="Contoh: Gedung B Lantai 2, Ruang B.204">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="kapasitas">Kapasitas (orang)</label>
                            <input type="number" id="kapasitas" name="kapasitas" min="1" max="1000" class="form-control" value="{{ old('kapasitas', $sarana->kapasitas) }}" placeholder="40">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="jam_operasional">Jam Operasional</label>
                            <input type="text" id="jam_operasional" name="jam_operasional" maxlength="150" class="form-control" value="{{ old('jam_operasional', $sarana->jam_operasional) }}" placeholder="Senin–Jumat 08.00–17.00 WIB, Sabtu 08.00–12.00 WIB">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="kepala_lab">Kepala Laboratorium</label>
                            <input type="text" id="kepala_lab" name="kepala_lab" maxlength="150" class="form-control" value="{{ old('kepala_lab', $sarana->kepala_lab) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="laboran">Laboran / Teknisi</label>
                            <input type="text" id="laboran" name="laboran" maxlength="150" class="form-control" value="{{ old('laboran', $sarana->laboran) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="kontak_wa">WhatsApp Lab</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-whatsapp text-success"></i></span>
                                <input type="text" id="kontak_wa" name="kontak_wa" maxlength="20" class="form-control @error('kontak_wa') is-invalid @enderror" value="{{ old('kontak_wa', $sarana->kontak_wa) }}" placeholder="081234567890">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email Lab</label>
                            <input type="email" id="email" name="email" maxlength="150" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $sarana->email) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card ia-card mb-4">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-list-check"></i> Tata Tertib Laboratorium</h6>
                    <textarea id="tata_tertib" name="tata_tertib" rows="9" class="form-control" placeholder="Satu aturan per baris, contoh:&#10;Wajib mengisi daftar hadir sebelum menggunakan laboratorium.&#10;Dilarang membawa makanan dan minuman ke dalam ruang lab.&#10;Matikan komputer dan rapikan meja setelah selesai.">{{ old('tata_tertib', $sarana->tata_tertib) }}</textarea>
                    <div class="ia-help"><i class="bi bi-info-circle"></i> Tulis satu aturan per baris; tampil sebagai daftar bernomor di website dan wajib disetujui pemohon peminjaman.</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ia-sticky">
                <div class="card ia-card mb-3">
                    <div class="card-body">
                        <h6 class="ia-sec"><i class="bi bi-door-open"></i> Peminjaman Ruang</h6>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" name="bisa_dipinjam" value="1" id="bisa_dipinjam" @checked(old('bisa_dipinjam', $sarana->bisa_dipinjam))>
                            <label class="form-check-label fw-bold" for="bisa_dipinjam">Terima pengajuan peminjaman</label>
                        </div>
                        <div class="ia-help ms-4 ps-2">Form peminjaman tampil di halaman lab. Pengajuan wajib H-{{ \App\Http\Controllers\LabPublikController::MIN_HARI }}, pukul {{ \App\Http\Controllers\LabPublikController::JAM_BUKA }}–{{ \App\Http\Controllers\LabPublikController::JAM_TUTUP }}, otomatis dicek bentrok dengan jadwal praktikum &amp; hari libur.</div>
                    </div>
                </div>
                <div class="card ia-card mb-3">
                    <div class="card-body">
                        <h6 class="ia-sec"><i class="bi bi-person-gear"></i> Akun Pengelola</h6>
                        @forelse ($sarana->pengelola as $u)
                            <div class="d-flex align-items-center gap-2 small mb-2"><i class="bi bi-person-circle text-muted fs-5"></i><span><b>{{ $u->name }}</b><br><span class="text-muted">{{ $u->email }}</span></span></div>
                        @empty
                            <div class="small text-muted mb-2">Belum ada akun laboran untuk lab ini.</div>
                        @endforelse
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('user.index') }}" class="small"><i class="bi bi-people me-1"></i>Atur di Manajemen Pengguna (peran "Pengelola Laboratorium")</a>
                        @endif
                    </div>
                </div>
                <div class="ia-actions-bar">
                    <a href="{{ route('lab.index') }}" class="btn btn-secondary" title="Kembali"><i class="bi bi-arrow-left"></i></a>
                    <button type="submit" class="btn ia-btn flex-fill"><i class="bi bi-save me-1"></i> Simpan Pengaturan</button>
                </div>
                @if (auth()->user()->isAdmin())
                    <div class="small text-muted mt-3"><i class="bi bi-images me-1"></i>Deskripsi, konten &amp; galeri foto lab diatur di <a href="{{ route('sarana.edit', $sarana) }}">Konten Beranda › Sarana Kampus</a>.</div>
                @endif
            </div>
        </div>
    </div>
</form>
@endsection

@include('pages.laboratorium._style')
