@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Laboratorium</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Laboratorium</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if (session('error'))
    <div class="alert alert-warning alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

@php
    $totMenunggu = $labs->sum('menunggu');
    $totUnit = $labs->sum(fn ($l) => (int) $l->unit_baik + (int) $l->unit_rr + (int) $l->unit_rb);
    $totBaik = $labs->sum(fn ($l) => (int) $l->unit_baik);
@endphp

<div class="ia-head">
    <div class="ia-stats">
        <div class="ia-stat"><i class="bi bi-pc-display"></i><div><b>{{ $labs->count() }}</b><span>Laboratorium</span></div></div>
        <div class="ia-stat y"><i class="bi bi-hourglass-split"></i><div><b>{{ $totMenunggu }}</b><span>Menunggu persetujuan</span></div></div>
        <div class="ia-stat g"><i class="bi bi-calendar-check"></i><div><b>{{ $labs->sum('mendatang') }}</b><span>Peminjaman mendatang</span></div></div>
        <div class="ia-stat g"><i class="bi bi-box-seam"></i><div><b>{{ number_format($totUnit, 0, ',', '.') }}</b><span>Unit inventaris{{ $totUnit ? ' · ' . round($totBaik / $totUnit * 100) . '% baik' : '' }}</span></div></div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if (auth()->user()->isAdmin())
            <a href="{{ route('lab.create') }}" class="btn ia-btn-ghost"><i class="bi bi-plus-lg me-1"></i> Tambah Laboratorium</a>
        @endif
        <a href="{{ route('lab.peminjaman') }}" class="btn ia-btn"><i class="bi bi-door-open me-1"></i> Kelola Peminjaman</a>
    </div>
</div>

@if ($labs->isEmpty())
    <div class="card ia-card"><div class="ia-empty"><i class="bi bi-pc-display"></i>
        Belum ada laboratorium yang ditugaskan kepada akun Anda. Hubungi admin untuk menambahkan Anda sebagai pengelola laboratorium.</div></div>
@else
<div class="row g-4">
    <div class="{{ $antrian->count() ? 'col-xl-8' : 'col-12' }}">
        <div class="row g-3">
            @foreach ($labs as $l)
                @php
                    $unit = (int) $l->unit_baik + (int) $l->unit_rr + (int) $l->unit_rb;
                    $pb = $unit ? round($l->unit_baik / $unit * 100) : 0;
                    $pr = $unit ? round($l->unit_rr / $unit * 100) : 0;
                @endphp
                <div class="col-md-6">
                    <div class="card ia-card h-100 mb-0">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <span class="lb-ic"><i class="bi {{ $l->icon ?: 'bi-cpu' }}"></i></span>
                                <div class="flex-fill min-w-0">
                                    <h6 class="fw-bold mb-1 text-dark">{{ $l->nama }}@unless ($l->is_active)<span class="ia-badge off ms-2" title="Tidak tampil di website">Disembunyikan</span>@endunless</h6>
                                    <div class="small text-muted text-truncate">{{ $l->lokasi ?: 'Lokasi belum diisi' }}{{ $l->kapasitas ? ' · ' . $l->kapasitas . ' orang' : '' }} · <i class="bi bi-images"></i> {{ $l->images_count }} foto</div>
                                </div>
                                @if ($l->bisa_dipinjam)
                                    <span class="ia-badge on" title="Menerima peminjaman"><i class="bi bi-unlock"></i>Dipinjamkan</span>
                                @endif
                            </div>
                            <div class="row g-2 text-center small mb-3">
                                <div class="col-4"><div class="border rounded-3 py-2"><b class="d-block fs-5 text-dark">{{ $l->jadwal_berjalan }}</b><span class="text-muted">Jadwal {{ $kal ? \App\Models\KalenderAkademik::namaSemester($sem) : '' }}</span></div></div>
                                <div class="col-4"><div class="border rounded-3 py-2 {{ $l->menunggu ? 'border-warning bg-warning-subtle' : '' }}"><b class="d-block fs-5 text-dark">{{ $l->menunggu }}</b><span class="text-muted">Menunggu</span></div></div>
                                <div class="col-4"><div class="border rounded-3 py-2"><b class="d-block fs-5 text-dark">{{ $unit }}</b><span class="text-muted">Unit alat</span></div></div>
                            </div>
                            @if ($unit)
                                <div class="lb-bar mb-1" title="Baik {{ $l->unit_baik }} · Rusak ringan {{ $l->unit_rr }} · Rusak berat {{ $l->unit_rb }}">
                                    <i style="width:{{ $pb }}%;background:#046B26"></i><i style="width:{{ $pr }}%;background:#F79009"></i><i style="width:{{ 100 - $pb - $pr }}%;background:#D92D20"></i>
                                </div>
                                <div class="small text-muted mb-3">{{ $pb }}% kondisi baik</div>
                            @endif
                            <div class="small text-muted mb-3"><i class="bi bi-person-gear me-1"></i>
                                {{ $l->pengelola->pluck('name')->join(', ') ?: 'Belum ada akun laboran' }}
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a href="{{ route('lab.profil', $l) }}" class="btn btn-sm btn-outline-secondary" title="Profil, konten & galeri"><i class="bi bi-pencil-square me-1"></i>Profil</a>
                                <a href="{{ route('lab.jadwal', $l) }}" class="btn btn-sm ia-btn"><i class="bi bi-calendar-week me-1"></i>Jadwal</a>
                                <a href="{{ route('lab.inventaris', $l) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-seam me-1"></i>Inventaris</a>
                                <a href="{{ route('lab.edit', $l) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-gear"></i></a>
                                <a href="{{ $l->detail_url }}" target="_blank" class="btn btn-sm btn-outline-secondary ms-auto" title="Lihat di website"><i class="bi bi-box-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @if ($antrian->count())
        <div class="col-xl-4">
            <div class="card ia-card">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-hourglass-split"></i> Perlu Diproses</h6>
                    @foreach ($antrian as $p)
                        <a href="{{ route('lab.peminjaman.show', $p) }}" class="d-flex gap-2 align-items-start py-2 border-bottom text-decoration-none">
                            <span class="lb-ic sm"><i class="bi {{ $p->sarana->icon ?: 'bi-cpu' }}"></i></span>
                            <span class="small flex-fill">
                                <b class="text-dark d-block">{{ $p->nama }}</b>
                                <span class="text-muted">{{ $p->sarana->nama }} · {{ $p->tanggal->translatedFormat('D, j M') }} · {{ $p->jam }}</span>
                            </span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    @endforeach
                    <a href="{{ route('lab.peminjaman', ['status' => 'menunggu']) }}" class="btn btn-sm btn-outline-secondary w-100 mt-3">Lihat semua ({{ $totMenunggu }})</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endif
@endsection

@include('pages.laboratorium._style')
