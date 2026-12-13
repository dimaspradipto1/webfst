@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Peminjaman Ruang Laboratorium</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('lab.index') }}">Laboratorium</a></li>
            <li class="breadcrumb-item active">Peminjaman</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="ia-head">
    <div class="ia-stats">
        @foreach (['menunggu' => 'y', 'disetujui' => 'g', 'selesai' => 'g', 'ditolak' => ''] as $st => $cls)
            <a href="{{ request()->fullUrlWithQuery(['status' => $st, 'page' => null]) }}" class="ia-stat {{ $cls }} text-decoration-none">
                <i class="bi {{ \App\Models\LabPeminjaman::STATUS[$st][3] }}"></i><div><b>{{ $hitung[$st] ?? 0 }}</b><span>{{ \App\Models\LabPeminjaman::STATUS[$st][0] }}</span></div>
            </a>
        @endforeach
    </div>
    <a href="{{ route('homepage.lab.cek') }}" target="_blank" class="btn ia-btn-ghost"><i class="bi bi-box-arrow-up-right me-1"></i> Halaman Lacak Publik</a>
</div>

<div class="card ia-card">
    <form class="ia-filter" method="GET">
        <div class="ia-tabs">
            <a href="{{ request()->fullUrlWithQuery(['status' => null, 'page' => null]) }}" class="{{ ! $status ? 'active' : '' }}">Semua</a>
            @foreach (\App\Models\LabPeminjaman::STATUS as $k => $s)
                <a href="{{ request()->fullUrlWithQuery(['status' => $k, 'page' => null]) }}" class="{{ $status === $k ? 'active' : '' }}">{{ $k === 'menunggu' ? 'Menunggu' : $s[0] }} <small class="opacity-75">{{ $hitung[$k] ?? 0 }}</small></a>
            @endforeach
        </div>
        @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <select name="waktu" class="form-select form-select-sm ms-auto" style="max-width:150px" onchange="this.form.submit()">
            <option value="">Semua waktu</option>
            <option value="mendatang" @selected($waktu === 'mendatang')>Mendatang</option>
            <option value="lewat" @selected($waktu === 'lewat')>Sudah lewat</option>
        </select>
        @if ($labs->count() > 1)
            <select name="lab" class="form-select form-select-sm" style="max-width:220px" onchange="this.form.submit()">
                <option value="">Semua laboratorium</option>
                @foreach ($labs as $l)<option value="{{ $l->id }}" @selected($lab === $l->id)>{{ $l->nama }}</option>@endforeach
            </select>
        @endif
        <div class="input-group input-group-sm" style="max-width:240px">
            <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Kode / nama / NIM...">
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </div>
    </form>

    @if ($items->isEmpty())
        <div class="ia-empty"><i class="bi bi-door-open"></i>Belum ada pengajuan peminjaman pada daftar ini.</div>
    @else
        <div class="table-responsive">
            <table class="table ia-table mb-0">
                <thead><tr><th>Pemohon</th><th>Laboratorium</th><th>Waktu</th><th style="width:170px">Status</th><th style="width:60px"></th></tr></thead>
                <tbody>
                    @foreach ($items as $p)
                        <tr>
                            <td>
                                <a href="{{ route('lab.peminjaman.show', $p) }}" class="ia-title">{{ $p->nama }}</a>
                                <div class="ia-meta">{{ \App\Models\LabPeminjaman::JENIS[$p->jenis_pemohon] ?? $p->jenis_pemohon }} · {{ $p->identitas }} · <span class="font-monospace">{{ $p->kode }}</span></div>
                                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($p->keperluan, 70) }}</div>
                            </td>
                            <td class="small"><i class="bi {{ $p->sarana->icon ?: 'bi-cpu' }} me-1 text-muted"></i>{{ $p->sarana->nama }}<div class="ia-meta">{{ $p->jumlah_peserta }} orang</div></td>
                            <td class="small"><b class="text-dark">{{ $p->tanggal->translatedFormat('D, j M Y') }}</b><div class="ia-meta">{{ $p->jam }} WIB</div></td>
                            <td>@include('pages.laboratorium._status', ['status' => $p->status])<div class="ia-meta mt-1">diajukan {{ $p->created_at->diffForHumans() }}</div></td>
                            <td><a href="{{ route('lab.peminjaman.show', $p) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $items->links() }}</div>
    @endif
</div>
@endsection

@include('pages.laboratorium._style')
