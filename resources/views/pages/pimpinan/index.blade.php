@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Profil Pimpinan</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Profil Pimpinan</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div class="pm-tip flex-grow-1">
        <i class="bi bi-info-circle-fill"></i>
        Pimpinan dikelompokkan per baris seperti di website. Atur posisi dengan kolom <strong>Urutan</strong> (angka kecil tampil lebih dulu). Total: <strong>{{ $total }}</strong> pimpinan.
    </div>
    <a href="{{ route('homepage.pimpinan') }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman</a>
    <a href="{{ route('pimpinan.create') }}" class="btn pm-btn-main"><i class="bi bi-plus-lg me-1"></i> Tambah Pimpinan</a>
</div>

@foreach ($kelompok as $key => $label)
    @php $list = $grouped[$key] ?? collect(); @endphp
    <div class="card pm-card mb-4">
        <div class="pm-card-head">
            <span class="pm-pill">{{ $label }}</span>
            <span class="pm-count">{{ $list->count() }} orang</span>
            <a href="{{ route('pimpinan.create', ['kelompok' => $key]) }}" class="btn btn-sm pm-add ms-auto"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
        </div>
        <div class="card-body p-0">
            @if ($list->isEmpty())
                <p class="text-center text-muted fst-italic my-4">Belum ada data pada kelompok ini.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0 pm-table">
                        <thead>
                            <tr>
                                <th style="width:70px" class="text-center">Urutan</th>
                                <th style="width:84px">Foto</th>
                                <th>Nama &amp; Jabatan</th>
                                <th style="width:120px" class="text-center">Profil</th>
                                <th style="width:100px" class="text-center">Status</th>
                                <th style="width:120px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($list as $p)
                                <tr>
                                    <td class="text-center"><span class="badge bg-secondary">{{ $p->urutan }}</span></td>
                                    <td>
                                        @if ($p->foto_url)
                                            <img src="{{ $p->foto_url }}" alt="" class="pm-thumb">
                                        @else
                                            <div class="pm-thumb pm-thumb-empty">{{ $p->inisial }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $p->nama }}</div>
                                        <div class="small text-muted">{!! nl2br(e($p->jabatan)) !!}</div>
                                        @if ($p->unit)<div class="small text-muted">{{ $p->unit }}</div>@endif
                                    </td>
                                    <td class="text-center">
                                        @if ($p->hasProfil())
                                            <span class="badge rounded-pill text-bg-success"><i class="bi bi-check2"></i> Lengkap</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-light border">Belum diisi</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($p->is_active)
                                            <span class="badge rounded-pill pm-on">Tampil</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-secondary">Disembunyikan</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('pimpinan.edit', $p) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                        <form action="{{ route('pimpinan.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus profil {{ addslashes($p->nama) }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash-fill"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endforeach
@endsection

@push('styles')
<style>
    .pm-tip { padding: 10px 14px; border-radius: 12px; background: #fff8d6; border: 1px solid #f5dd6b; color: #5c4a00; font-size: 14px; }
    .pm-tip i { color: #c9a400; margin-right: 6px; }
    .pm-btn-main { background: #9f1521; color: #fff; font-weight: 600; }
    .pm-btn-main:hover { background: #7a0f19; color: #fff; }
    .pm-card { border: 0; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 10px rgba(16,24,40,.06); }
    .pm-card-head { display: flex; align-items: center; gap: 10px; padding: 12px 16px; background: linear-gradient(90deg, #9f1521, #7a0f19); }
    .pm-pill { background: #FED802; color: #3b0a0f; font-weight: 800; font-size: 12px; letter-spacing: .8px; text-transform: uppercase; padding: 5px 14px; border-radius: 999px; }
    .pm-count { color: #fff; font-size: 13px; font-weight: 600; background: rgba(255,255,255,.15); padding: 3px 10px; border-radius: 999px; }
    .pm-add { background: #fff; color: #9f1521; font-weight: 600; }
    .pm-add:hover { background: #FED802; color: #3b0a0f; }
    .pm-table thead th { background: #f9fafb; font-size: 13px; color: #6b7280; font-weight: 700; }
    .pm-thumb { width: 56px; height: 80px; object-fit: cover; object-position: top; border-radius: 8px; border: 2px solid #f1e3e5; }
    .pm-thumb-empty { display: grid; place-items: center; background: linear-gradient(160deg, #b81a28, #6d0d16); color: #fff; font-weight: 800; }
    .pm-on { background: #9f1521; }
</style>
@endpush
