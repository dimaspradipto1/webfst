@extends('layouts.dashboard.template')

{{-- Profil, konten halaman & galeri laboratorium. $sarana null = tambah baru --}}
@section('content')
<div class="pagetitle">
    <h1>{{ $sarana ? 'Profil & Galeri Laboratorium' : 'Tambah Laboratorium' }}</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('lab.index') }}">Laboratorium</a></li>
            <li class="breadcrumb-item active">{{ $sarana->nama ?? 'Tambah' }}</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

@if ($sarana)
    @include('pages.laboratorium._lab-head', ['aktif' => 'profil', 'labs' => \App\Models\Sarana::kelolaanUntuk(auth()->user())->get(['id', 'nama'])])
@endif

<form action="{{ $sarana ? route('lab.profil.update', $sarana) : route('lab.store') }}" method="POST" enctype="multipart/form-data" id="saranaForm">
    @csrf
    @if ($sarana) @method('PUT') @endif
    @include('pages.sarana._form', ['sarana' => $sarana])

    <div class="ia-actions-bar mb-4">
        <a href="{{ route('lab.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        @if ($sarana)
            <a href="{{ $sarana->detail_url }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman</a>
        @endif
        <button type="submit" class="btn ia-btn ms-auto px-4"><i class="bi bi-save me-1"></i> {{ $sarana ? 'Simpan Perubahan' : 'Simpan Laboratorium' }}</button>
    </div>
</form>

@if ($sarana && auth()->user()->isAdmin())
    <div class="card ia-card border-danger-subtle mb-4">
        <div class="card-body d-flex flex-wrap align-items-center gap-3">
            <div class="me-auto">
                <b class="text-danger"><i class="bi bi-exclamation-octagon me-1"></i> Hapus laboratorium</b>
                <div class="small text-muted">Menghapus halaman lab, galeri foto, jadwal praktikum, inventaris, dan riwayat peminjaman lab ini. Tidak dapat dibatalkan — gunakan "Tampilkan di website" bila hanya ingin menyembunyikan.</div>
            </div>
            <form action="{{ route('lab.destroy', $sarana) }}" method="POST" data-confirm="Hapus {{ $sarana->nama }} beserta seluruh jadwal, inventaris, peminjaman, dan fotonya? Tindakan ini tidak dapat dibatalkan.">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i> Hapus</button>
            </form>
        </div>
    </div>
@endif
@endsection

@include('pages.laboratorium._style')
