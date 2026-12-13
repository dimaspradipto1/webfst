@extends('layouts.dashboard.template')

@php
    $hariAda = $items->pluck('hari')->unique();
    $hariTampil = collect(range(1, 6))->merge($hariAda->contains(7) ? [7] : [])->all();
    $warna = ['#9f1521', '#046B26', '#1570EF', '#B54708', '#0E9384', '#6941C6'];
    $warnaMk = $items->pluck('mata_kuliah')->unique()->values()->flip()->map(fn ($i) => $warna[$i % count($warna)]);
    $err = $errors->any() && old('_form');
@endphp

@section('content')
<div class="pagetitle">
    <h1>Jadwal Praktikum</h1>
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

@include('pages.laboratorium._lab-head', ['aktif' => 'jadwal'])

@if ($daftar->isEmpty())
    <div class="card ia-card"><div class="ia-empty"><i class="bi bi-calendar-x"></i>Belum ada Kalender Akademik. Buat Tahun Akademik terlebih dahulu di menu Akademik › Kalender Akademik.</div></div>
@else
<form class="d-flex flex-wrap gap-2 align-items-center mb-3" method="GET">
    <select name="ta" class="form-select form-select-sm" style="max-width:200px" onchange="this.form.submit()">
        @foreach ($daftar as $d)
            <option value="{{ $d->id }}" @selected($d->id === $kal?->id)>TA {{ $d->label }}</option>
        @endforeach
    </select>
    <div class="ia-tabs">
        @foreach ([1, 2] as $s)
            <a href="{{ route('lab.jadwal', [$sarana, 'ta' => $kal?->id, 'sem' => $s]) }}" class="{{ $sem === $s ? 'active' : '' }}">{{ \App\Models\KalenderAkademik::namaSemester($s) }}</a>
        @endforeach
    </div>
    @if ($kal)
        <span class="small text-muted"><i class="bi bi-calendar-range me-1"></i>{{ $kal->periodeSemester($sem) }}</span>
    @endif
    <span class="ms-auto small text-muted">{{ $items->count() }} jadwal</span>
    @if ($sumber->count())
        <div class="dropdown">
            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-copy me-1"></i>Salin dari</button>
            <ul class="dropdown-menu dropdown-menu-end">
                @foreach ($sumber as $sb)
                    <li><button type="submit" form="salin-{{ $loop->index }}" class="dropdown-item small">{{ $sb['label'] }} <span class="text-muted">({{ $sb['n'] }})</span></button></li>
                @endforeach
            </ul>
        </div>
    @endif
</form>
@foreach ($sumber as $sb)
    <form id="salin-{{ $loop->index }}" action="{{ route('lab.jadwal.salin', $sarana) }}" method="POST" class="d-none" data-confirm="Salin {{ $sb['n'] }} jadwal dari {{ $sb['label'] }} ke periode ini? Jadwal yang bentrok akan dilewati.">
        @csrf
        <input type="hidden" name="dari_ta" value="{{ $sb['ta'] }}"><input type="hidden" name="dari_sem" value="{{ $sb['sem'] }}">
        <input type="hidden" name="ke_ta" value="{{ $kal?->id }}"><input type="hidden" name="ke_sem" value="{{ $sem }}">
    </form>
@endforeach

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card ia-card">
            <div class="card-body">
                @if ($items->isEmpty())
                    <div class="ia-empty"><i class="bi bi-calendar-week"></i>Belum ada jadwal praktikum pada periode ini. Tambahkan melalui form di samping{{ $sumber->count() ? ' atau gunakan "Salin dari"' : '' }}.</div>
                @else
                    <div class="lj-board" style="--n: {{ count($hariTampil) }}">
                        @foreach ($hariTampil as $h)
                            <div class="lj-day">
                                <div class="lj-dh">{{ \App\Models\LabJadwal::HARI[$h] }}</div>
                                @forelse ($items->where('hari', $h) as $j)
                                    <div class="lj-item" style="--c: {{ $warnaMk[$j->mata_kuliah] }}">
                                        <b>{{ $j->jam }}</b>
                                        <span class="nm">{{ $j->mata_kuliah }}</span>
                                        @if ($j->kelas || $j->prodi)<small>{{ collect([$j->kelas, $j->prodi])->filter()->join(' · ') }}</small>@endif
                                        @if ($j->dosen)<small><i class="bi bi-person"></i> {{ $j->dosen }}</small>@endif
                                        <div class="lj-act">
                                            <button type="button" class="btn btn-sm btn-light" title="Edit" data-bs-toggle="modal" data-bs-target="#ljEdit"
                                                data-url="{{ route('lab.jadwal.update', [$sarana, $j]) }}" data-json="{{ json_encode($j->only(['hari', 'mata_kuliah', 'kelas', 'prodi', 'dosen', 'keterangan']) + ['jam_mulai' => substr($j->jam_mulai, 0, 5), 'jam_selesai' => substr($j->jam_selesai, 0, 5)]) }}"><i class="bi bi-pencil"></i></button>
                                            <form action="{{ route('lab.jadwal.destroy', [$sarana, $j]) }}" method="POST" data-confirm="Hapus jadwal {{ $j->mata_kuliah }} ({{ $j->nama_hari }}, {{ $j->jam }})?">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="lj-none">—</div>
                                @endforelse
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card ia-card ia-sticky">
            <div class="card-body">
                <h6 class="ia-sec"><i class="bi bi-plus-circle"></i> Tambah Jadwal</h6>
                <form action="{{ route('lab.jadwal.store', $sarana) }}" method="POST" class="lb-form">
                    @csrf
                    <input type="hidden" name="_form" value="tambah">
                    <input type="hidden" name="kalender_akademik_id" value="{{ $kal?->id }}">
                    <input type="hidden" name="semester" value="{{ $sem }}">
                    @include('pages.laboratorium._jadwal-fields', ['v' => $err && old('_form') === 'tambah' ? old() : [], 'px' => 'add'])
                    <button type="submit" class="btn ia-btn w-100 mt-3"><i class="bi bi-plus-lg me-1"></i> Tambah ke {{ \App\Models\KalenderAkademik::namaSemester($sem) }} {{ $kal?->label }}</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal edit --}}
<div class="modal fade" id="ljEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content lb-form" method="POST" id="ljEditForm">
            @csrf @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="kalender_akademik_id" value="{{ $kal?->id }}">
            <input type="hidden" name="semester" value="{{ $sem }}">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Jadwal</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">@include('pages.laboratorium._jadwal-fields', ['v' => [], 'px' => 'ed'])</div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn ia-btn"><i class="bi bi-save me-1"></i>Simpan</button></div>
        </form>
    </div>
</div>
@endif
@endsection

@include('pages.laboratorium._style')

@push('styles')
<style>
    .lj-board { display: grid; grid-template-columns: repeat(var(--n), minmax(0, 1fr)); gap: 10px; }
    @media (max-width: 991.98px) { .lj-board { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .lj-dh { font-size: 12px; font-weight: 800; letter-spacing: .4px; text-transform: uppercase; color: #fff; background: #5a0b12; border-radius: 9px; padding: 7px 10px; margin-bottom: 8px; text-align: center; }
    .lj-item { position: relative; background: #fff; border: 1px solid #eaecf0; border-left: 4px solid var(--c); border-radius: 10px; padding: 8px 10px; margin-bottom: 8px; font-size: 12.5px; }
    .lj-item b { display: block; font-size: 12px; color: var(--c); }
    .lj-item .nm { display: block; font-weight: 700; color: #1f2937; line-height: 1.3; }
    .lj-item small { display: block; color: #667085; font-size: 11.5px; }
    .lj-act { position: absolute; top: 4px; right: 4px; display: none; gap: 2px; }
    .lj-act form { margin: 0; }
    .lj-act .btn { padding: 1px 6px; font-size: 12px; }
    .lj-item:hover .lj-act { display: flex; }
    .lj-none { text-align: center; color: #d0d5dd; padding: 10px 0; }
</style>
@endpush

@push('scripts')
<script>
document.getElementById('ljEdit')?.addEventListener('show.bs.modal', function (e) {
    var b = e.relatedTarget; if (!b) return;
    var f = document.getElementById('ljEditForm'), d = JSON.parse(b.dataset.json);
    f.action = b.dataset.url;
    Object.keys(d).forEach(function (k) { var el = f.querySelector('[name="' + k + '"]'); if (el) el.value = d[k] == null ? '' : d[k]; });
});
</script>
@endpush
