@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Kalender Akademik</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Akademik</li>
            <li class="breadcrumb-item active">Kalender Akademik</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="ia-head">
    <div class="ia-stats">
        <div class="ia-stat"><i class="bi bi-calendar2-range"></i><div><b>{{ $items->count() }}</b><span>Tahun akademik</span></div></div>
        <div class="ia-stat y"><i class="bi bi-eye"></i><div><b>{{ $items->where('is_active', true)->count() }}</b><span>Aktif di website</span></div></div>
        <div class="ia-stat g"><i class="bi bi-star"></i><div><b>{{ $berjalan?->label ?? '–' }}</b><span>Tampil default</span></div></div>
    </div>
    <a href="{{ route('homepage.kalender-akademik') }}" target="_blank" class="btn ia-btn-ghost"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Website</a>
    <a href="{{ route('akademik.kalender.jenis') }}" class="btn ia-btn-ghost"><i class="bi bi-palette me-1"></i> Keterangan Warna</a>
    <a href="{{ route('akademik.kalender.create') }}" class="btn ia-btn"><i class="bi bi-plus-lg me-1"></i> Tambah Tahun Akademik</a>
</div>

<div class="alert alert-light border small d-flex gap-2 align-items-start">
    <i class="bi bi-lightbulb text-warning fs-5"></i>
    <div>Hanya kalender berstatus <strong>Aktif</strong> yang tampil di website. Halaman Kalender Akademik otomatis membuka tahun akademik yang sedang berjalan; tahun aktif lainnya tampil sebagai <strong>Arsip</strong>.</div>
</div>

@if ($items->isEmpty())
    <div class="card ia-card"><div class="ia-empty"><i class="bi bi-calendar2-x"></i>Belum ada kalender akademik.<br><a href="{{ route('akademik.kalender.create') }}" class="btn ia-btn btn-sm mt-3"><i class="bi bi-plus-lg"></i> Buat Kalender Akademik</a></div></div>
@else
    <div class="row g-3">
        @foreach ($items as $k)
            @php $st = $k->status_waktu; @endphp
            <div class="col-md-6 col-xl-4">
                <div class="card ia-card h-100 kal-ta-card {{ $k->is_active ? '' : 'off' }}">
                    <div class="kal-ta-top">
                        <div>
                            <small>TAHUN AKADEMIK</small>
                            <b>{{ $k->label }}</b>
                            <span>{{ $k->periode }}</span>
                        </div>
                        <form action="{{ route('akademik.kalender.toggle', $k) }}" method="POST" class="kal-switch" title="{{ $k->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                            @csrf @method('PATCH')
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="act{{ $k->id }}" @checked($k->is_active) onchange="this.form.submit()">
                                <label class="form-check-label small fw-semibold" for="act{{ $k->id }}">{{ $k->is_active ? 'Aktif' : 'Nonaktif' }}</label>
                            </div>
                        </form>
                    </div>
                    <div class="card-body pt-2">
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @if ($berjalan && $berjalan->id === $k->id)
                                <span class="ia-badge pin"><i class="bi bi-star-fill"></i>Tampil default</span>
                            @endif
                            <span class="ia-badge {{ $st === 'berjalan' ? 'live' : ($st === 'mendatang' ? 'wait' : 'draft') }}">{{ ['berjalan' => 'Sedang berjalan', 'mendatang' => 'Akan datang', 'selesai' => 'Telah selesai'][$st] }}</span>
                            @unless ($k->is_active)<span class="ia-badge off"><i class="bi bi-eye-slash"></i>Disembunyikan</span>@endunless
                        </div>
                        <ul class="kal-ta-meta">
                            <li><i class="bi bi-1-circle"></i><span><b>Gasal</b> · {{ $k->periodeSemester(1) }}</span></li>
                            <li><i class="bi bi-2-circle"></i><span><b>Genap</b> · {{ $k->periodeSemester(2) }}</span></li>
                            <li><i class="bi bi-list-check"></i>{{ $k->kegiatan_count }} kegiatan</li>
                            <li><i class="bi bi-file-earmark-pdf"></i>{{ $k->pdf_url ? 'PDF tersedia' : 'PDF belum ada' }}{{ $k->link_pdf_en ? ' · English' : '' }}</li>
                            <li><i class="bi bi-clock-history"></i>Diperbarui {{ $k->updated_at?->diffForHumans() }}</li>
                        </ul>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0 pb-3 px-3 d-flex gap-2">
                        <a href="{{ route('akademik.kalender.edit', $k) }}" class="btn ia-btn btn-sm flex-fill"><i class="bi bi-pencil-square me-1"></i> Kelola Kegiatan</a>
                        @if ($k->is_active)
                            <a href="{{ route('homepage.kalender-akademik', ['ta' => $k->tahun_mulai]) }}" target="_blank" class="btn btn-outline-secondary btn-sm" title="Lihat di website"><i class="bi bi-eye"></i></a>
                        @endif
                        <form action="{{ route('akademik.kalender.destroy', $k) }}" method="POST" data-confirm="Hapus Kalender Akademik {{ $k->label }} beserta {{ $k->kegiatan_count }} kegiatannya? Tindakan ini tidak dapat dibatalkan.">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

@include('pages.informasi._style')

@push('styles')
<style>
    .kal-ta-card { transition: box-shadow .2s, transform .2s; }
    .kal-ta-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(16,24,40,.1); }
    .kal-ta-card.off { opacity: .75; }
    .kal-ta-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; padding: 18px 18px 8px; border-top: 4px solid #9f1521; }
    .kal-ta-card.off .kal-ta-top { border-top-color: #d0d5dd; }
    .kal-ta-top small { display: block; font-size: 10.5px; font-weight: 800; letter-spacing: 1px; color: #98a2b3; }
    .kal-ta-top b { display: block; font-size: 26px; font-weight: 900; color: #9f1521; line-height: 1.1; }
    .kal-ta-top span { font-size: 12.5px; color: #6b7280; }
    .kal-switch .form-check-input:checked { background-color: #046B26; border-color: #046B26; }
    .kal-ta-meta { list-style: none; padding: 0; margin: 0; font-size: 13px; color: #475467; }
    .kal-ta-meta li { display: flex; gap: 8px; padding: 3px 0; }
    .kal-ta-meta i { color: #9f1521; }
</style>
@endpush
