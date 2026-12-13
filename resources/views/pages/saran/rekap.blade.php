@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Rekap Saran &amp; Masukan</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('saran.index') }}">Saran &amp; Masukan</a></li>
            <li class="breadcrumb-item active">Rekap</li>
        </ol>
    </nav>
</div>

<div class="card ia-card mb-3 sr-noprint">
    <form class="ia-filter" method="GET" id="rkForm">
        <select name="ta" class="form-select form-select-sm" style="max-width:190px" onchange="this.form.dari.value='';this.form.sampai.value='';this.form.submit()">
            @foreach ($daftarTa as $t)<option value="{{ $t->id }}" @selected($kal && $kal->id === $t->id)>TA {{ $t->label }}</option>@endforeach
        </select>
        <select name="sem" class="form-select form-select-sm" style="max-width:170px" onchange="this.form.dari.value='';this.form.sampai.value='';this.form.submit()">
            <option value="">Satu tahun akademik</option>
            <option value="1" @selected($sem === 1)>Semester Gasal</option>
            <option value="2" @selected($sem === 2)>Semester Genap</option>
        </select>
        <span class="small text-muted">atau</span>
        <input type="date" name="dari" value="{{ request('dari') }}" class="form-control form-control-sm" style="max-width:150px" title="Dari tanggal">
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control form-control-sm" style="max-width:150px" title="Sampai tanggal">
        @include('pages.saran._unit-filter')
        <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-funnel"></i> Terapkan</button>
        <div class="ms-auto d-flex gap-2">
            <a href="{{ request()->fullUrlWithQuery(['format' => 'csv']) }}" class="btn btn-sm ia-btn"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Unduh Excel (CSV)</a>
            <button type="button" class="btn btn-sm ia-btn-ghost" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak / PDF</button>
        </div>
    </form>
</div>

<div class="d-flex flex-wrap align-items-baseline gap-2 mb-3">
    <h2 class="h5 fw-bold mb-0 text-dark">{{ $label }}</h2>
    <span class="text-muted small">{{ $a->translatedFormat('j M Y') }} – {{ $b->translatedFormat('j M Y') }}{{ request('unit') ? ' · unit terpilih' : '' }}</span>
</div>

@php $SLA = \App\Models\Saran::SLA_HARI; @endphp
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="sr-kpi"><b>{{ $ringkas['total'] }}</b><span>Saran masuk</span><small>{{ $ringkas['valid'] }} valid · {{ $ringkas['total'] - $ringkas['valid'] }} tidak diproses</small></div></div>
    <div class="col-6 col-lg-3"><div class="sr-kpi {{ $ringkas['persen'] >= 90 ? 'ok' : ($ringkas['valid'] ? 'warn' : '') }}"><b>{{ $ringkas['persen'] }}%</b><span>Ditanggapi</span><small>{{ $ringkas['dibalas'] }} dari {{ $ringkas['valid'] }} · selesai {{ $ringkas['persen_selesai'] }}%</small></div></div>
    <div class="col-6 col-lg-3"><div class="sr-kpi {{ $ringkas['rata_hari'] !== null && $ringkas['rata_hari'] <= $SLA ? 'ok' : ($ringkas['rata_hari'] !== null ? 'warn' : '') }}"><b>{{ $ringkas['rata_hari'] !== null ? $ringkas['rata_hari'] . ' hari' : '—' }}</b><span>Rata-rata waktu tanggapan</span><small>{{ $ringkas['persen_sla'] !== null ? $ringkas['persen_sla'] . '% ditanggapi ≤ ' . $SLA . ' hari' : 'Target ≤ ' . $SLA . ' hari' }}</small></div></div>
    <div class="col-6 col-lg-3"><div class="sr-kpi {{ $ringkas['rating'] >= 4 ? 'ok' : ($ringkas['rating'] ? 'warn' : '') }}"><b>{{ $ringkas['rating'] ? number_format($ringkas['rating'], 2, ',', '.') . ' / 5' : '—' }}</b><span>Kepuasan pelapor</span><small>{{ $ringkas['n_rating'] }} penilaian{{ $ringkas['rating'] ? ' · ' . number_format($ringkas['rating'] / 5 * 100, 1, ',', '.') . '%' : '' }}</small></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card ia-card mb-4">
            <div class="card-body">
                <h6 class="ia-sec"><i class="bi bi-bar-chart"></i> Saran Masuk per Bulan</h6>
                @php $maks = max(1, $bulan->max('n')); @endphp
                <div class="sr-bars">
                    @foreach ($bulan as $m)
                        <div><i style="height: {{ round($m['n'] / $maks * 100) }}%">@if ($m['n'])<em>{{ $m['n'] }}</em>@endif</i><small>{{ $m['label'] }}</small></div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card ia-card mb-4">
            <div class="card-body">
                <h6 class="ia-sec"><i class="bi bi-diagram-3"></i> Rekap per Unit</h6>
                @if ($perUnit->isEmpty())
                    <div class="ia-empty py-4"><i class="bi bi-inbox"></i>Belum ada data pada periode ini.</div>
                @else
                    <div class="table-responsive">
                        <table class="table ia-table table-sm mb-0">
                            <thead><tr><th>Unit</th><th class="text-center">Masuk</th><th class="text-center">Diterima</th><th class="text-center">Ditindak&shy;lanjuti</th><th class="text-center">Selesai</th><th class="text-center">Tdk diproses</th><th class="text-center">Rata² hari</th><th class="text-center">Kepuasan</th></tr></thead>
                            <tbody>
                                @foreach ($perUnit as $unit => $r)
                                    <tr>
                                        <td class="small fw-semibold text-dark">{{ $unit }}</td>
                                        <td class="text-center fw-bold">{{ $r['total'] }}</td>
                                        <td class="text-center">{{ $r['baru'] }}</td>
                                        <td class="text-center">{{ $r['diproses'] }}</td>
                                        <td class="text-center">{{ $r['selesai'] }}</td>
                                        <td class="text-center">{{ $r['ditolak'] }}</td>
                                        <td class="text-center">{{ $r['rata_hari'] ?? '—' }}</td>
                                        <td class="text-center">{{ $r['rating'] ? number_format($r['rating'], 1, ',', '.') : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        @php $tot = max(1, $ringkas['total']); @endphp
        <div class="card ia-card mb-4">
            <div class="card-body">
                <h6 class="ia-sec"><i class="bi bi-tags"></i> Per Kategori</h6>
                @forelse ($perKategori as $k => $n)
                    <div class="sr-hbar"><span class="text-truncate">{{ $k }}</span><div class="lb-bar"><i style="width:{{ round($n / $tot * 100) }}%;background:#9f1521"></i></div><b class="text-end">{{ $n }}</b></div>
                @empty
                    <p class="small text-muted mb-0">—</p>
                @endforelse
            </div>
        </div>
        <div class="card ia-card mb-4">
            <div class="card-body">
                <h6 class="ia-sec"><i class="bi bi-chat-square-text"></i> Per Jenis</h6>
                @foreach (\App\Models\Saran::JENIS as $k => [$jl, $ji, $jc])
                    @php $n = $perJenis[$k] ?? 0; @endphp
                    <div class="sr-hbar"><span><i class="bi {{ $ji }} me-1" style="color:{{ $jc }}"></i>{{ $jl }}</span><div class="lb-bar"><i style="width:{{ round($n / $tot * 100) }}%;background:{{ $jc }}"></i></div><b class="text-end">{{ $n }}</b></div>
                @endforeach
            </div>
        </div>
        <div class="card ia-card mb-4">
            <div class="card-body">
                <h6 class="ia-sec"><i class="bi bi-people"></i> Per Status Pelapor</h6>
                @forelse ($perPelapor as $k => $n)
                    <div class="sr-hbar"><span>{{ \App\Models\Saran::PELAPOR[$k] ?? $k }}</span><div class="lb-bar"><i style="width:{{ round($n / $tot * 100) }}%;background:#046B26"></i></div><b class="text-end">{{ $n }}</b></div>
                @empty
                    <p class="small text-muted mb-0">—</p>
                @endforelse
            </div>
        </div>
        <div class="ia-help small"><i class="bi bi-info-circle me-1"></i> Indikator yang lazim dipakai untuk AMI / IKU: <b>% saran ditanggapi</b>, <b>rata-rata waktu tanggapan</b> (target ≤ {{ $SLA }} hari), dan <b>kepuasan pelapor</b>. Unduh CSV untuk lampiran bukti (dapat dibuka di Excel).</div>
    </div>
</div>
@endsection

@include('pages.saran._style')
