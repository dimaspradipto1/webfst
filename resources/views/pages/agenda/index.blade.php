@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Agenda</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Informasi</li>
            <li class="breadcrumb-item active">Agenda</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="ia-head">
    <div class="ia-stats">
        <div class="ia-stat"><i class="bi bi-calendar-event-fill"></i><div><b>{{ $stats['aktif'] }}</b><span>Mendatang &amp; berlangsung</span></div></div>
        <div class="ia-stat y"><i class="bi bi-calendar3"></i><div><b>{{ $stats['bulan_ini'] }}</b><span>Bulan ini</span></div></div>
        <div class="ia-stat g"><i class="bi bi-check2-circle"></i><div><b>{{ $stats['selesai'] }}</b><span>Selesai</span></div></div>
    </div>
    <a href="{{ route('homepage.agenda') }}" target="_blank" class="btn ia-btn-ghost"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Website</a>
    <a href="{{ route('agenda.create') }}" class="btn ia-btn"><i class="bi bi-plus-lg me-1"></i> Tambah Agenda</a>
</div>

<div class="card ia-card">
    <form class="ia-filter" method="GET">
        <div class="ia-tabs">
            @foreach (['aktif' => 'Mendatang & Berlangsung', 'selesai' => 'Selesai', 'draft' => 'Draft (' . $stats['draft'] . ')', 'semua' => 'Semua'] as $k => $label)
                <a href="{{ request()->fullUrlWithQuery(['waktu' => $k, 'page' => null]) }}" class="{{ $waktu === $k ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
        <input type="hidden" name="waktu" value="{{ $waktu }}">
        <select name="kategori" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach (array_keys(\App\Models\Agenda::KATEGORI) as $k)
                <option value="{{ $k }}" @selected($kategori === $k)>{{ $k }}</option>
            @endforeach
        </select>
        <div class="input-group input-group-sm ms-auto" style="max-width:280px">
            <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari agenda / lokasi...">
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
        </div>
    </form>

    @if ($items->isEmpty())
        <div class="ia-empty"><i class="bi bi-calendar-x"></i>Tidak ada agenda pada daftar ini.</div>
    @else
        <div class="table-responsive">
            <table class="table ia-table mb-0">
                <thead>
                    <tr>
                        <th>Agenda</th>
                        <th style="width:230px">Waktu</th>
                        <th style="width:200px">Tempat</th>
                        <th style="width:130px" class="text-center">Status</th>
                        <th style="width:130px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $a)
                        <tr>
                            <td>
                                <div class="d-flex gap-3 align-items-center">
                                    <div class="ia-date"><small>{{ $a->tanggal_mulai->translatedFormat('M') }}</small><b>{{ $a->tanggal_mulai->format('d') }}</b></div>
                                    <div>
                                        <a href="{{ route('agenda.edit', $a) }}" class="ia-title">{{ $a->judul }}</a>
                                        <div class="mt-1 d-flex flex-wrap gap-1">
                                            <span class="ia-badge kat"><i class="bi {{ $a->ikon }}"></i>{{ $a->kategori }}</span>
                                            @if ($a->is_penting)<span class="ia-badge pin"><i class="bi bi-star-fill"></i>Unggulan</span>@endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="ia-meta">
                                <div><i class="bi bi-calendar3 me-1"></i>{{ $a->rentang_tanggal }}</div>
                                <div><i class="bi bi-clock me-1"></i>{{ $a->rentang_waktu ?? 'Sepanjang hari' }}</div>
                            </td>
                            <td class="ia-meta">
                                <i class="bi {{ $a->mode_label[1] }} me-1"></i>{{ $a->mode === 'daring' ? 'Daring' : \Illuminate\Support\Str::limit($a->lokasi, 40) }}
                            </td>
                            <td class="text-center">
                                @if ($a->status === 'draft')
                                    <span class="ia-badge draft">Draft</span>
                                @else
                                    @php [$label, $cls] = $a->status_label; @endphp
                                    <span class="ia-badge {{ ['upcoming' => 'wait', 'live' => 'live', 'done' => 'draft'][$cls] }}">{{ $label }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="ia-actions">
                                    <a href="{{ route('homepage.agenda.detail', $a->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('agenda.edit', $a) }}" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    <form action="{{ route('agenda.destroy', $a) }}" method="POST" class="m-0" data-confirm="Hapus agenda &quot;{{ $a->judul }}&quot;?">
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
