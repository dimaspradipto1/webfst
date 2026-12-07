@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Data Staff</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Data Staff</li>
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
        Data staf tampil sebagai detail saat kotak bagan di halaman <strong>Struktur Organisasi</strong> diarahkan kursor.
        Hubungkan kotak bagan ke staf di menu <a href="{{ route('struktur-organisasi.index') }}">Struktur Organisasi</a>.
    </div>
    <a href="{{ route('staff.create') }}" class="btn pm-btn-main"><i class="bi bi-plus-lg me-1"></i> Tambah Staf</a>
</div>

<div class="card pm-card">
    <div class="pm-card-head">
        <span class="pm-pill">Staf Fakultas</span>
        <span class="pm-count">{{ $staffs->count() }} orang</span>
    </div>
    <div class="card-body p-0">
        @if ($staffs->isEmpty())
            <p class="text-center text-muted fst-italic my-4">Belum ada data staf.</p>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0 pm-table">
                    <thead>
                        <tr>
                            <th style="width:70px" class="text-center">Urutan</th>
                            <th style="width:84px">Foto</th>
                            <th>Nama &amp; Jabatan</th>
                            <th style="width:180px">Unit</th>
                            <th style="width:110px" class="text-center">Status</th>
                            <th style="width:120px" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($staffs as $s)
                            <tr>
                                <td class="text-center"><span class="badge bg-secondary">{{ $s->urutan }}</span></td>
                                <td>
                                    @if ($s->foto_url)
                                        <img src="{{ $s->foto_url }}" alt="" class="pm-thumb">
                                    @else
                                        <div class="pm-thumb pm-thumb-empty">{{ $s->inisial }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $s->nama }}</div>
                                    <div class="small text-muted">{!! nl2br(e($s->jabatan)) !!}</div>
                                </td>
                                <td class="small">{{ $s->unit ?: '—' }}</td>
                                <td class="text-center">
                                    @if ($s->is_active)
                                        <span class="badge rounded-pill pm-on">Tampil</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-secondary">Disembunyikan</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('staff.edit', $s) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    <form action="{{ route('staff.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data {{ addslashes($s->nama) }}?')">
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
@endsection

@push('styles')
<style>
    .pm-tip { padding: 10px 14px; border-radius: 12px; background: #fff8d6; border: 1px solid #f5dd6b; color: #5c4a00; font-size: 14px; }
    .pm-tip i { color: #c9a400; margin-right: 6px; }
    .pm-tip a { color: #9f1521; font-weight: 700; }
    .pm-btn-main { background: #9f1521; color: #fff; font-weight: 600; }
    .pm-btn-main:hover { background: #7a0f19; color: #fff; }
    .pm-card { border: 0; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 10px rgba(16,24,40,.06); }
    .pm-card-head { display: flex; align-items: center; gap: 10px; padding: 12px 16px; background: linear-gradient(90deg, #9f1521, #7a0f19); }
    .pm-pill { background: #FED802; color: #3b0a0f; font-weight: 800; font-size: 12px; letter-spacing: .8px; text-transform: uppercase; padding: 5px 14px; border-radius: 999px; }
    .pm-count { color: #fff; font-size: 13px; font-weight: 600; background: rgba(255,255,255,.15); padding: 3px 10px; border-radius: 999px; }
    .pm-table thead th { background: #f9fafb; font-size: 13px; color: #6b7280; font-weight: 700; }
    .pm-thumb { width: 56px; height: 70px; object-fit: cover; object-position: top; border-radius: 8px; border: 2px solid #f1e3e5; }
    .pm-thumb-empty { display: grid; place-items: center; background: linear-gradient(160deg, #b81a28, #6d0d16); color: #fff; font-weight: 800; }
    .pm-on { background: #9f1521; }
</style>
@endpush
