@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Saran &amp; Masukan</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Saran &amp; Masukan</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="ia-head">
    <div class="ia-stats">
        @foreach (['baru' => 'y', 'diproses' => '', 'selesai' => 'g'] as $st => $cls)
            <a href="{{ request()->fullUrlWithQuery(['status' => $st, 'sla' => null, 'page' => null]) }}" class="ia-stat {{ $cls }} text-decoration-none">
                <i class="bi {{ \App\Models\Saran::STATUS[$st][3] }}"></i><div><b>{{ $hitung[$st] ?? 0 }}</b><span>{{ \App\Models\Saran::STATUS[$st][0] }}</span></div>
            </a>
        @endforeach
        <a href="{{ request()->fullUrlWithQuery(['sla' => 1, 'status' => null, 'page' => null]) }}" class="ia-stat text-decoration-none" title="Belum ditanggapi lebih dari {{ \App\Models\Saran::SLA_HARI }} hari">
            <i class="bi bi-alarm" style="{{ $lewatSla ? 'background:#fee4e2;color:#b42318' : '' }}"></i><div><b style="{{ $lewatSla ? 'color:#b42318' : '' }}">{{ $lewatSla }}</b><span>Lewat {{ \App\Models\Saran::SLA_HARI }} hari</span></div>
        </a>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('saran.rekap') }}" class="btn ia-btn"><i class="bi bi-bar-chart-line me-1"></i> Rekap &amp; Laporan</a>
        <a href="{{ route('homepage.saran') }}" target="_blank" class="btn ia-btn-ghost"><i class="bi bi-box-arrow-up-right me-1"></i> Halaman Publik</a>
    </div>
</div>

@if (! $penuh)
    <div class="ia-help mb-3"><i class="bi bi-info-circle me-1"></i> Anda melihat saran untuk unit yang Anda kelola:
        <b>{{ $prodi->pluck('judul')->map(fn ($j) => 'Prodi ' . $j)->merge($labs->pluck('nama'))->join(', ') ?: '—' }}</b>.</div>
@endif

<div class="card ia-card">
    <form class="ia-filter" method="GET">
        <div class="ia-tabs">
            <a href="{{ request()->fullUrlWithQuery(['status' => null, 'sla' => null, 'page' => null]) }}" class="{{ ! $status && ! request('sla') ? 'active' : '' }}">Semua</a>
            @foreach (\App\Models\Saran::STATUS as $k => $st)
                <a href="{{ request()->fullUrlWithQuery(['status' => $k, 'sla' => null, 'page' => null]) }}" class="{{ $status === $k ? 'active' : '' }}">{{ $st[0] }} <small class="opacity-75">{{ $hitung[$k] ?? 0 }}</small></a>
            @endforeach
        </div>
        @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        @if (request('sla'))<input type="hidden" name="sla" value="1">@endif
        <div class="d-flex flex-wrap gap-2 ms-auto">
            @include('pages.saran._unit-filter')
            <select name="jenis" class="form-select form-select-sm" style="max-width:140px" onchange="this.form.submit()">
                <option value="">Semua jenis</option>
                @foreach (\App\Models\Saran::JENIS as $k => $j)<option value="{{ $k }}" @selected(request('jenis') === $k)>{{ $j[0] }}</option>@endforeach
            </select>
            <select name="kategori" class="form-select form-select-sm" style="max-width:200px" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\Saran::KATEGORI as $k)<option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $k }}</option>@endforeach
            </select>
            <div class="input-group input-group-sm" style="max-width:220px">
                <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Kode / judul / isi...">
                <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
            </div>
        </div>
    </form>

    @if ($items->isEmpty())
        <div class="ia-empty"><i class="bi bi-chat-square-heart"></i>Belum ada saran pada daftar ini.</div>
    @else
        <div class="table-responsive">
            <table class="table ia-table mb-0">
                <thead><tr><th>Saran</th><th>Unit Tujuan</th><th>Pelapor</th><th style="width:170px">Status</th><th style="width:60px"></th></tr></thead>
                <tbody>
                    @foreach ($items as $s)
                        @php [$jl, $ji, $jc] = \App\Models\Saran::JENIS[$s->jenis] ?? [$s->jenis, 'bi-chat', '#475467']; @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="sr-pri {{ $s->prioritas }}" title="Prioritas {{ \App\Models\Saran::PRIORITAS[$s->prioritas] ?? '' }}"></span>
                                    <span class="sr-jenis" style="color:{{ $jc }}"><i class="bi {{ $ji }}"></i>{{ $jl }}</span>
                                    <span class="ia-badge kat">{{ $s->kategori_label }}</span>
                                    @if ($s->lampiran)<i class="bi bi-paperclip text-muted" title="Ada lampiran"></i>@endif
                                </div>
                                <a href="{{ route('saran.show', $s) }}" class="ia-title">{{ $s->judul }}</a>
                                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($s->isi, 90) }}</div>
                                <div class="ia-meta"><span class="font-monospace">{{ $s->kode }}</span> · {{ $s->created_at->timezone(\App\Models\KalenderAkademik::TZ)->translatedFormat('j M Y, H:i') }}</div>
                            </td>
                            <td class="small"><i class="bi {{ \App\Models\Saran::TUJUAN[$s->tujuan][1] ?? 'bi-building' }} me-1 text-muted"></i>{{ $s->unit }}</td>
                            <td class="small">{{ $s->nama_tampil }}<div class="ia-meta">{{ \App\Models\Saran::PELAPOR[$s->status_pelapor] ?? $s->status_pelapor }}</div></td>
                            <td>
                                @include('pages.saran._status', ['status' => $s->status])
                                @if ($s->lewat_sla)<div class="mt-1"><span class="sr-sla"><i class="bi bi-alarm"></i>{{ (int) $s->created_at->diffInDays(now()) }} hari</span></div>
                                @elseif ($s->rating)<div class="mt-1 small sr-stars">@for ($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $s->rating ? '-fill' : '' }}"></i>@endfor</div>
                                @else<div class="ia-meta mt-1">{{ $s->created_at->diffForHumans() }}</div>@endif
                            </td>
                            <td><a href="{{ route('saran.show', $s) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-chevron-right"></i></a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $items->links() }}</div>
    @endif
</div>
@endsection

@include('pages.saran._style')
