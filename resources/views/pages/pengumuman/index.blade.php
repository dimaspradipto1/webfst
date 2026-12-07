@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Pengumuman</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Informasi</li>
            <li class="breadcrumb-item active">Pengumuman</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="ia-head">
    <div class="ia-stats">
        <div class="ia-stat"><i class="bi bi-megaphone-fill"></i><div><b>{{ $stats['terbit'] }}</b><span>Tayang di website</span></div></div>
        <div class="ia-stat y"><i class="bi bi-pin-angle-fill"></i><div><b>{{ $stats['penting'] }}</b><span>Disematkan (penting)</span></div></div>
        <div class="ia-stat g"><i class="bi bi-file-earmark"></i><div><b>{{ $stats['draft'] }}</b><span>Draft</span></div></div>
    </div>
    <a href="{{ route('homepage.pengumuman') }}" target="_blank" class="btn ia-btn-ghost"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Website</a>
    <a href="{{ route('pengumuman.create') }}" class="btn ia-btn"><i class="bi bi-plus-lg me-1"></i> Buat Pengumuman</a>
</div>

<div class="card ia-card">
    <form class="ia-filter" method="GET">
        <div class="ia-tabs">
            @foreach (['' => 'Semua', 'terbit' => 'Tayang', 'terjadwal' => 'Terjadwal', 'berakhir' => 'Berakhir', 'draft' => 'Draft'] as $k => $label)
                <a href="{{ request()->fullUrlWithQuery(['status' => $k ?: null, 'page' => null]) }}" class="{{ (string) $status === (string) $k ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
        <input type="hidden" name="status" value="{{ $status }}">
        <select name="kategori" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach (array_keys(\App\Models\Pengumuman::KATEGORI) as $k)
                <option value="{{ $k }}" @selected($kategori === $k)>{{ $k }}</option>
            @endforeach
        </select>
        <div class="input-group input-group-sm ms-auto" style="max-width:280px">
            <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari judul pengumuman...">
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </div>
    </form>

    @if ($items->isEmpty())
        <div class="ia-empty"><i class="bi bi-megaphone"></i>Belum ada pengumuman{{ $q || $kategori || $status ? ' yang sesuai filter' : '' }}.</div>
    @else
        <div class="table-responsive">
            <table class="table ia-table mb-0">
                <thead>
                    <tr>
                        <th>Pengumuman</th>
                        <th style="width:150px">Terbit</th>
                        <th style="width:150px">Berlaku hingga</th>
                        <th style="width:110px" class="text-center">Status</th>
                        <th style="width:80px" class="text-center">Dilihat</th>
                        <th style="width:130px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $p)
                        @php
                            $terjadwal = $p->status === 'terbit' && $p->terbit_at && $p->terbit_at->isFuture();
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('pengumuman.edit', $p) }}" class="ia-title">{{ $p->judul }}</a>
                                <div class="mt-1 d-flex flex-wrap gap-1 align-items-center">
                                    <span class="ia-badge kat"><i class="bi {{ $p->ikon }}"></i>{{ $p->kategori }}</span>
                                    @if ($p->is_penting)<span class="ia-badge pin"><i class="bi bi-pin-angle-fill"></i>Penting</span>@endif
                                    @if ($p->lampiran_url)<span class="ia-meta"><i class="bi bi-paperclip"></i> Lampiran</span>@endif
                                </div>
                            </td>
                            <td class="ia-meta">{{ $p->tanggal->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }}</td>
                            <td class="ia-meta">{{ $p->berlaku_hingga ? $p->berlaku_hingga->translatedFormat('d M Y') : 'Tanpa batas' }}</td>
                            <td class="text-center">
                                @if ($p->status === 'draft')
                                    <span class="ia-badge draft">Draft</span>
                                @elseif ($terjadwal)
                                    <span class="ia-badge wait">Terjadwal</span>
                                @elseif ($p->kedaluwarsa)
                                    <span class="ia-badge off">Berakhir</span>
                                @else
                                    <span class="ia-badge on">Tayang</span>
                                @endif
                            </td>
                            <td class="text-center ia-meta">{{ number_format($p->dilihat, 0, ',', '.') }}</td>
                            <td>
                                <div class="ia-actions">
                                    <a href="{{ route('homepage.pengumuman.detail', $p->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('pengumuman.edit', $p) }}" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    <form action="{{ route('pengumuman.destroy', $p) }}" method="POST" class="m-0" data-confirm="Hapus pengumuman &quot;{{ $p->judul }}&quot;?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash-fill"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())
            <div class="p-3 border-top">{{ $items->links('pagination::bootstrap-5') }}</div>
        @endif
    @endif
</div>
@endsection

@include('pages.informasi._style')
