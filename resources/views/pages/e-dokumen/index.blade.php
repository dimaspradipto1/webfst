@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>E-Dokumen</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Portal</li>
            <li class="breadcrumb-item active">E-Dokumen</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any())
    <div class="alert alert-warning alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="ia-head">
    <div class="ia-stats">
        <div class="ia-stat"><i class="bi bi-folder2-open"></i><div><b>{{ $stats['total'] }}</b><span>Total dokumen</span></div></div>
        <div class="ia-stat g"><i class="bi bi-eye"></i><div><b>{{ $stats['tampil'] }}</b><span>Tampil di website</span></div></div>
        <div class="ia-stat y"><i class="bi bi-link-45deg"></i><div><b>{{ $stats['tanpa_link'] }}</b><span>Belum ada link/file</span></div></div>
        <div class="ia-stat g"><i class="bi bi-cursor"></i><div><b>{{ number_format($stats['dilihat'], 0, ',', '.') }}</b><span>Total dibuka</span></div></div>
    </div>
    <a href="{{ route('homepage.e-dokumen') }}" target="_blank" class="btn ia-btn-ghost"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Website</a>
    <a href="{{ route('e-dokumen.create') }}" class="btn ia-btn"><i class="bi bi-plus-lg me-1"></i> Tambah Dokumen</a>
</div>

@if ($stats['tanpa_link'])
    <div class="alert alert-light border small d-flex gap-2 align-items-center">
        <i class="bi bi-info-circle text-warning fs-5"></i>
        <div><strong>{{ $stats['tanpa_link'] }} dokumen</strong> belum memiliki link atau file sehingga belum tampil di website. Klik <i class="bi bi-pencil"></i> untuk menempelkan link Google Drive atau mengunggah file.</div>
    </div>
@endif

<div class="card ia-card">
    <form class="ia-filter" method="GET">
        <div class="ia-tabs">
            @foreach (['' => 'Semua', 'aktif' => 'Tampil', 'nonaktif' => 'Disembunyikan'] as $k => $label)
                <a href="{{ request()->fullUrlWithQuery(['status' => $k ?: null]) }}" class="{{ (string) $status === $k ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
        <input type="hidden" name="status" value="{{ $status }}">
        <select name="kategori" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach (array_keys(\App\Models\EDokumen::KATEGORI) as $k)
                <option value="{{ $k }}" @selected($kategori === $k)>{{ $k }}</option>
            @endforeach
        </select>
        <div class="input-group input-group-sm ms-auto" style="max-width:280px">
            <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari dokumen...">
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </div>
    </form>

    @if ($items->isEmpty())
        <div class="ia-empty"><i class="bi bi-folder-x"></i>Tidak ada dokumen pada daftar ini.</div>
    @else
        <div class="table-responsive">
            <table class="table ia-table mb-0">
                <thead>
                    <tr>
                        <th style="width:60px" class="text-center">Urut</th>
                        <th>Nama Dokumen</th>
                        <th style="width:150px">Sumber</th>
                        <th style="width:90px" class="text-center">Dibuka</th>
                        <th style="width:120px" class="text-center">Tampil</th>
                        <th style="width:120px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $d)
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ $d->urutan }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="ed-adm-ic"><i class="bi {{ $d->ikon }}"></i></span>
                                    <div>
                                        <a href="{{ route('e-dokumen.edit', $d) }}" class="ia-title">{{ $d->nama }}</a>
                                        <div class="ia-meta"><span class="ia-badge kat">{{ $d->kategori }}</span> @if ($d->deskripsi) · {{ \Illuminate\Support\Str::limit($d->deskripsi, 70) }}@endif</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($d->url)
                                    <a href="{{ $d->url }}" target="_blank" rel="noopener" class="small fw-semibold" style="color:#9f1521"><i class="bi {{ $d->file_path ? 'bi-file-earmark-arrow-down' : 'bi-link-45deg' }}"></i> {{ $d->sumber }}</a>
                                    @if ($d->ukuran)<div class="ia-meta">{{ $d->ukuran }}</div>@endif
                                @else
                                    <span class="ia-badge off"><i class="bi bi-exclamation-circle"></i>Belum ada</span>
                                @endif
                            </td>
                            <td class="text-center">{{ number_format($d->dilihat, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <form action="{{ route('e-dokumen.toggle', $d) }}" method="POST" class="d-inline-flex">
                                    @csrf @method('PATCH')
                                    <div class="form-check form-switch m-0 ed-switch" title="{{ $d->url ? ($d->is_active ? 'Sembunyikan' : 'Tampilkan') : 'Lengkapi link/file terlebih dahulu' }}">
                                        <input class="form-check-input" type="checkbox" role="switch" @checked($d->is_active) @disabled(! $d->url && ! $d->is_active) onchange="this.form.submit()">
                                    </div>
                                </form>
                            </td>
                            <td>
                                <div class="ia-actions">
                                    <a href="{{ route('e-dokumen.edit', $d) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('e-dokumen.destroy', $d) }}" method="POST" data-confirm="Hapus dokumen “{{ $d->nama }}”?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@include('pages.informasi._style')

@push('styles')
<style>
    .ed-adm-ic { flex: none; width: 36px; height: 36px; border-radius: 10px; background: #fbeef0; color: #9f1521; display: grid; place-items: center; font-size: 16px; }
    .ed-switch .form-check-input { width: 2.4em; height: 1.25em; cursor: pointer; }
    .ed-switch .form-check-input:checked { background-color: #046B26; border-color: #046B26; }
</style>
@endpush
