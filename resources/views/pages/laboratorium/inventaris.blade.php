@extends('layouts.dashboard.template')

@php $err = $errors->any() && old('_form') === 'tambah'; @endphp

@section('content')
<div class="pagetitle">
    <h1>Inventaris Laboratorium</h1>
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

@include('pages.laboratorium._lab-head', ['aktif' => 'inventaris'])

<div class="ia-stats mb-3">
    <div class="ia-stat"><i class="bi bi-box-seam"></i><div><b>{{ number_format($stat['total'], 0, ',', '.') }}</b><span>Total unit · {{ $stat['jenis'] }} jenis</span></div></div>
    <div class="ia-stat g"><i class="bi bi-check-circle" style="background:#dcfce7;color:#166534"></i><div><b>{{ number_format($stat['baik'], 0, ',', '.') }}</b><span>Kondisi baik{{ $stat['total'] ? ' · ' . round($stat['baik'] / $stat['total'] * 100) . '%' : '' }}</span></div></div>
    <div class="ia-stat y"><i class="bi bi-wrench"></i><div><b>{{ number_format($stat['rr'], 0, ',', '.') }}</b><span>Rusak ringan</span></div></div>
    <div class="ia-stat"><i class="bi bi-x-octagon"></i><div><b>{{ number_format($stat['rb'], 0, ',', '.') }}</b><span>Rusak berat</span></div></div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card ia-card">
            <form class="ia-filter" method="GET">
                <div class="ia-tabs">
                    <a href="{{ request()->fullUrlWithQuery(['kategori' => null]) }}" class="{{ ! $kat ? 'active' : '' }}">Semua</a>
                    @foreach ($semua->pluck('kategori')->unique()->sort() as $k)
                        <a href="{{ request()->fullUrlWithQuery(['kategori' => $k]) }}" class="{{ $kat === $k ? 'active' : '' }}">{{ $k }}</a>
                    @endforeach
                </div>
                @if ($kat)<input type="hidden" name="kategori" value="{{ $kat }}">@endif
                <div class="input-group input-group-sm ms-auto" style="max-width:240px">
                    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari barang...">
                    <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
                </div>
            </form>
            @if ($items->isEmpty())
                <div class="ia-empty"><i class="bi bi-box-seam"></i>{{ $semua->isEmpty() ? 'Belum ada inventaris. Tambahkan melalui form di samping.' : 'Tidak ada barang yang cocok.' }}</div>
            @else
                <div class="table-responsive">
                    <table class="table ia-table mb-0">
                        <thead><tr><th>Barang</th><th style="width:170px">Kondisi</th><th style="width:70px" class="text-center">Web</th><th style="width:100px" class="text-center">Aksi</th></tr></thead>
                        <tbody>
                            @foreach ($items as $i)
                                @php $t = max(1, $i->total); @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex gap-2 align-items-start">
                                            <span class="lb-ic sm"><i class="bi {{ $i->ikon }}"></i></span>
                                            <div>
                                                <b class="text-dark">{{ $i->nama }}</b>
                                                <div class="ia-meta">{{ $i->kategori }}{{ $i->kode ? ' · ' . $i->kode : '' }}{{ $i->tahun_pengadaan ? ' · ' . $i->tahun_pengadaan : '' }}</div>
                                                @if ($i->spesifikasi)<div class="small text-muted">{{ \Illuminate\Support\Str::limit($i->spesifikasi, 110) }}</div>@endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-bold text-dark mb-1">{{ $i->total }} {{ $i->satuan }}</div>
                                        <div class="lb-bar mb-1"><i style="width:{{ $i->jumlah_baik / $t * 100 }}%;background:#046B26"></i><i style="width:{{ $i->jumlah_rusak_ringan / $t * 100 }}%;background:#F79009"></i><i style="width:{{ $i->jumlah_rusak_berat / $t * 100 }}%;background:#D92D20"></i></div>
                                        <div class="ia-meta"><span class="text-success">{{ $i->jumlah_baik }} baik</span>@if ($i->jumlah_rusak_ringan) · <span class="text-warning">{{ $i->jumlah_rusak_ringan }} RR</span>@endif @if ($i->jumlah_rusak_berat) · <span class="text-danger">{{ $i->jumlah_rusak_berat }} RB</span>@endif</div>
                                    </td>
                                    <td class="text-center">{!! $i->tampil_publik ? '<i class="bi bi-eye text-success" title="Tampil di website"></i>' : '<i class="bi bi-eye-slash text-muted" title="Disembunyikan"></i>' !!}</td>
                                    <td>
                                        <div class="ia-actions">
                                            <button type="button" class="btn btn-warning btn-sm" title="Edit" data-bs-toggle="modal" data-bs-target="#invEdit"
                                                data-url="{{ route('lab.inventaris.update', [$sarana, $i]) }}" data-json="{{ json_encode($i->only(['nama', 'kategori', 'kode', 'spesifikasi', 'jumlah_baik', 'jumlah_rusak_ringan', 'jumlah_rusak_berat', 'satuan', 'tahun_pengadaan', 'urutan', 'keterangan', 'tampil_publik'])) }}"><i class="bi bi-pencil"></i></button>
                                            <form action="{{ route('lab.inventaris.destroy', [$sarana, $i]) }}" method="POST" data-confirm="Hapus inventaris “{{ $i->nama }}”?">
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
    </div>

    <div class="col-xl-4">
        <div class="card ia-card ia-sticky">
            <div class="card-body">
                <h6 class="ia-sec"><i class="bi bi-plus-circle"></i> Tambah Inventaris</h6>
                <form action="{{ route('lab.inventaris.store', $sarana) }}" method="POST" class="lb-form">
                    @csrf
                    <input type="hidden" name="_form" value="tambah">
                    @include('pages.laboratorium._inventaris-fields', ['v' => $err ? old() + ['tampil_publik' => (bool) old('tampil_publik')] : [], 'px' => 'add'])
                    <button type="submit" class="btn ia-btn w-100 mt-3"><i class="bi bi-plus-lg me-1"></i> Tambah Barang</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="invEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content lb-form" method="POST" id="invEditForm">
            @csrf @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Inventaris</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">@include('pages.laboratorium._inventaris-fields', ['v' => [], 'px' => 'ed'])</div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn ia-btn"><i class="bi bi-save me-1"></i>Simpan</button></div>
        </form>
    </div>
</div>
@endsection

@include('pages.laboratorium._style')

@push('scripts')
<script>
document.getElementById('invEdit').addEventListener('show.bs.modal', function (e) {
    var b = e.relatedTarget; if (!b) return;
    var f = document.getElementById('invEditForm'), d = JSON.parse(b.dataset.json);
    f.action = b.dataset.url;
    Object.keys(d).forEach(function (k) {
        var el = f.querySelector('[name="' + k + '"]'); if (!el) return;
        if (el.type === 'checkbox') el.checked = !!d[k]; else el.value = d[k] == null ? '' : d[k];
    });
});
</script>
@endpush
