@extends('layouts.dashboard.template')

@section('content')
@php
    $S = \App\Models\Saran::class;
    $total = $hitung->sum();
    $slaAktif = request('sla') === '1';
    $adaFilter = collect(request()->only(['unit', 'jenis', 'kategori', 'prioritas', 'jabatan']))->filter()->isNotEmpty();
    $tugas = request('tugas') === 'saya';
    $adaCari = $q !== '';
    $url = fn (array $p) => request()->fullUrlWithQuery($p + ['page' => null]);
@endphp

<div class="sr-top">
    <div class="pagetitle mb-0">
        <h1>Saran &amp; Masukan</h1>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Saran &amp; Masukan</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('homepage.saran') }}" target="_blank" rel="noopener" class="btn btn-sm ia-btn-ghost"><i class="bi bi-box-arrow-up-right me-1"></i> Halaman Publik</a>
        @if ($penuh)<a href="{{ route('saran.jabatan.index') }}" class="btn btn-sm ia-btn-ghost"><i class="bi bi-person-badge me-1"></i> Jabatan &amp; Akun</a>@endif
        <a href="{{ route('saran.rekap') }}" class="btn btn-sm ia-btn"><i class="bi bi-bar-chart-line me-1"></i> Rekap &amp; Laporan</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

@if (! $penuh)
    @php $unitSaya = $prodi->pluck('judul')->map(fn ($j) => 'Prodi ' . $j)->merge($labs->pluck('nama'))->join(', '); @endphp
    <div class="sr-scope"><i class="bi bi-person-badge"></i><span>
        @if ($saya->isNotEmpty())Anda masuk sebagai <b>{{ $saya->pluck('nama')->join(', ') }}</b>. @endif
        Ditampilkan: saran yang <b>didisposisikan kepada Anda</b>@if ($unitSaya) serta saran untuk <b>{{ $unitSaya }}</b>@endif.</span></div>
@endif

@if ($saya->isNotEmpty())
    <div class="sr-mine">
        <a href="{{ route('saran.index') }}" class="{{ $tugas ? '' : 'active' }}"><i class="bi bi-inbox"></i> Semua yang dapat saya lihat</a>
        <a href="{{ route('saran.index', ['tugas' => 'saya']) }}" class="{{ $tugas ? 'active' : '' }}"><i class="bi bi-signpost-split"></i> Ditugaskan ke saya @if ($tugasSaya)<em>{{ $tugasSaya }}</em>@endif</a>
    </div>
@endif

{{-- Ringkasan: klik kartu untuk menyaring --}}
<div class="sr-kpis">
    <a href="{{ $url(['status' => null, 'sla' => null]) }}" class="sr-k {{ ! $status && ! $slaAktif ? 'on' : '' }}">
        <i class="bi bi-chat-square-text" style="--c:#9f1521;--b:#fbeef0"></i>
        <div><b>{{ $total }}</b><span>Total saran</span></div>
    </a>
    @foreach (['baru' => 'Perlu ditanggapi', 'diproses' => 'Sedang ditindaklanjuti', 'selesai' => 'Sudah selesai'] as $st => $ket)
        @php [$lbl, $fg, $bg, $ic] = $S::STATUS[$st]; @endphp
        <a href="{{ $url(['status' => $st, 'sla' => null]) }}" class="sr-k {{ $status === $st ? 'on' : '' }}">
            <i class="bi {{ $ic }}" style="--c:{{ $fg }};--b:{{ $bg }}"></i>
            <div><b>{{ $hitung[$st] ?? 0 }}</b><span>{{ $lbl }}</span><small>{{ $ket }}</small></div>
        </a>
    @endforeach
    <a href="{{ $url(['sla' => 1, 'status' => null]) }}" class="sr-k {{ $slaAktif ? 'on' : '' }} {{ $lewatSla ? 'alert-k' : '' }}" title="Belum ditanggapi lebih dari {{ $S::SLA_HARI }} hari">
        <i class="bi bi-alarm" style="--c:{{ $lewatSla ? '#b42318' : '#667085' }};--b:{{ $lewatSla ? '#fee4e2' : '#f2f4f7' }}"></i>
        <div><b>{{ $lewatSla }}</b><span>Lewat target</span><small>Belum ditanggapi &gt; {{ $S::SLA_HARI }} hari</small></div>
    </a>
</div>

<div class="card ia-card">
    {{-- Tab status --}}
    <div class="sr-tabs">
        <a href="{{ $url(['status' => null, 'sla' => null]) }}" class="{{ ! $status && ! $slaAktif ? 'active' : '' }}">Semua <em>{{ $total }}</em></a>
        @foreach ($S::STATUS as $k => $st)
            <a href="{{ $url(['status' => $k, 'sla' => null]) }}" class="{{ $status === $k ? 'active' : '' }}">{{ $st[0] }} <em>{{ $hitung[$k] ?? 0 }}</em></a>
        @endforeach
        @if ($slaAktif)<a href="{{ $url(['sla' => 1]) }}" class="active danger"><i class="bi bi-alarm"></i> Lewat target <em>{{ $lewatSla }}</em></a>@endif
    </div>

    {{-- Pencarian & filter --}}
    <form class="sr-toolbar" method="GET" role="search">
        @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        @if ($slaAktif)<input type="hidden" name="sla" value="1">@endif
        @if ($tugas)<input type="hidden" name="tugas" value="saya">@endif
        <div class="sr-search">
            <i class="bi bi-search"></i>
            <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari kode tiket, judul, isi, atau nama pelapor…" aria-label="Cari saran">
        </div>
        <div class="sr-filters">
            @include('pages.saran._unit-filter')
            <select name="jenis" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Jenis">
                <option value="">Semua jenis</option>
                @foreach ($S::JENIS as $k => $j)<option value="{{ $k }}" @selected(request('jenis') === $k)>{{ $j[0] }}</option>@endforeach
            </select>
            <select name="kategori" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Kategori">
                <option value="">Semua kategori</option>
                @foreach ($S::KATEGORI as $k)<option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $k }}</option>@endforeach
            </select>
            @if ($penuh && $jabatans->isNotEmpty())
                <select name="jabatan" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Penanggung jawab">
                    <option value="">Semua penanggung jawab</option>
                    <option value="none" @selected(request('jabatan') === 'none')>Belum didisposisikan</option>
                    @foreach ($jabatans->groupBy('grup') as $g => $list)
                        <optgroup label="{{ \App\Models\Jabatan::GRUP[$g][0] ?? $g }}">
                            @foreach ($list as $jb)<option value="{{ $jb->id }}" @selected(request('jabatan') == $jb->id)>{{ $jb->label }}</option>@endforeach
                        </optgroup>
                    @endforeach
                </select>
            @endif
            <select name="prioritas" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Prioritas">
                <option value="">Semua prioritas</option>
                @foreach ($S::PRIORITAS as $k => $p)<option value="{{ $k }}" @selected(request('prioritas') === $k)>Prioritas {{ strtolower($p) }}</option>@endforeach
            </select>
            <button class="btn btn-sm ia-btn px-3">Cari</button>
        </div>
    </form>

    @if ($adaFilter || $adaCari)
        <div class="sr-result">
            <span>Ditemukan <b>{{ $items->total() }}</b> saran
                @if ($adaCari) untuk “<b>{{ $q }}</b>”@endif</span>
            <a href="{{ route('saran.index', array_filter(['status' => $status, 'sla' => $slaAktif ? 1 : null, 'tugas' => $tugas ? 'saya' : null])) }}"><i class="bi bi-x-circle"></i> Hapus filter</a>
        </div>
    @endif

    @if ($items->isEmpty())
        <div class="ia-empty">
            <i class="bi bi-{{ $adaFilter || $adaCari ? 'search' : 'chat-square-heart' }}"></i>
            @if ($adaFilter || $adaCari)
                Tidak ada saran yang cocok dengan pencarian/filter.
            @elseif ($total === 0)
                Belum ada saran yang masuk.<div class="small mt-1">Bagikan tautan <a href="{{ route('homepage.saran') }}" target="_blank">halaman Saran &amp; Masukan</a> agar mahasiswa dan civitas dapat mengirim masukan.</div>
            @else
                Tidak ada saran pada status ini.
            @endif
        </div>
    @else
        <div class="sr-list" role="list">
            @foreach ($items as $s)
                @php
                    [$jl, $ji, $jc] = $S::JENIS[$s->jenis] ?? [ucfirst($s->jenis), 'bi-chat', '#475467'];
                    $masuk = $s->created_at->timezone(\App\Models\KalenderAkademik::TZ);
                @endphp
                <a href="{{ route('saran.show', $s) }}" class="sr-row {{ $s->status === 'baru' ? 'unread' : '' }}" role="listitem">
                    <span class="sr-av" style="--c:{{ $jc }}" title="{{ $jl }}"><i class="bi {{ $ji }}"></i></span>

                    <div class="sr-main">
                        <div class="sr-tags">
                            <span class="sr-jenis" style="color:{{ $jc }}">{{ $jl }}</span>
                            <span class="sr-dot">•</span>
                            <span class="sr-kat">{{ $s->kategori_label }}</span>
                            @if ($s->prioritas === 'tinggi')<span class="sr-flag"><i class="bi bi-flag-fill"></i> Prioritas tinggi</span>@endif
                            @if ($s->lampiran)<span class="sr-clip" title="Ada lampiran"><i class="bi bi-paperclip"></i></span>@endif
                        </div>
                        <div class="sr-judul">{{ $s->judul }}</div>
                        <div class="sr-cuplik">{{ \Illuminate\Support\Str::limit($s->isi, 140) }}</div>
                        <div class="sr-sub">
                            <span class="font-monospace">{{ $s->kode }}</span>
                            <span title="{{ $masuk->translatedFormat('l, j F Y H:i') }} WIB"><i class="bi bi-clock"></i> {{ $masuk->translatedFormat('j M Y, H:i') }}</span>
                        </div>
                    </div>

                    <div class="sr-who">
                        <div><i class="bi {{ $S::TUJUAN[$s->tujuan][1] ?? 'bi-building' }}"></i><span>{{ $s->unit }}</span></div>
                        @if ($s->jabatan)<div class="sr-pj" title="Penanggung jawab (disposisi)"><i class="bi bi-signpost-split"></i><span>{{ $s->jabatan->label }}</span></div>@endif
                        <div><i class="bi {{ $s->anonim ? 'bi-incognito' : 'bi-person' }}"></i><span>{{ $s->nama_tampil }} <em>· {{ $S::PELAPOR[$s->status_pelapor] ?? $s->status_pelapor }}</em></span></div>
                    </div>

                    <div class="sr-state">
                        @include('pages.saran._status', ['status' => $s->status])
                        @if ($s->lewat_sla)
                            <span class="sr-sla"><i class="bi bi-alarm"></i> {{ (int) $s->created_at->diffInDays(now()) }} hari belum ditanggapi</span>
                        @elseif ($s->rating)
                            <span class="sr-stars" title="Penilaian pelapor: {{ $s->rating }}/5">@for ($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $s->rating ? '-fill' : '' }}"></i>@endfor</span>
                        @else
                            <span class="sr-ago">{{ $s->created_at->diffForHumans() }}</span>
                        @endif
                    </div>

                    <i class="bi bi-chevron-right sr-go" aria-hidden="true"></i>
                </a>
            @endforeach
        </div>
        @if ($items->hasPages())
            <div class="sr-pager">
                <span>Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }}</span>
                {{ $items->links() }}
            </div>
        @endif
    @endif
</div>
@endsection

@include('pages.saran._style')
@push('styles')
<style>
    /* Tabs */
    .sr-tabs { display: flex; gap: 2px; overflow-x: auto; padding: 0 14px; border-bottom: 1px solid #eaecf0; scrollbar-width: none; }
    .sr-tabs a { flex: none; display: inline-flex; align-items: center; gap: 6px; padding: 14px 12px 12px; font-size: 14px; font-weight: 700; color: #667085; text-decoration: none; border-bottom: 3px solid transparent; margin-bottom: -1px; }
    .sr-tabs a:hover { color: #9f1521; }
    .sr-tabs a.active { color: #9f1521; border-bottom-color: #9f1521; }
    .sr-tabs a.danger { color: #b42318; border-bottom-color: #b42318; }
    .sr-tabs em { font-style: normal; font-size: 11.5px; font-weight: 700; min-width: 22px; text-align: center; padding: 1px 7px; border-radius: 999px; background: #f2f4f7; color: #475467; }
    .sr-tabs a.active em { background: #fbeef0; color: #9f1521; }

    /* Toolbar */
    .sr-toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; padding: 14px 18px; background: #fcfcfd; border-bottom: 1px solid #f0f1f3; }
    .sr-search { position: relative; flex: 1 1 280px; }
    .sr-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #98a2b3; pointer-events: none; }
    .sr-search .form-control { padding-left: 36px; height: 38px; border-radius: 10px; font-size: 14px; }
    .sr-filters { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .sr-filters .form-select { width: auto; max-width: 210px; height: 38px; border-radius: 10px; font-size: 13.5px; }
    .sr-filters .btn { height: 38px; border-radius: 10px; }
    .sr-toolbar .form-control:focus, .sr-toolbar .form-select:focus { border-color: #9f1521; box-shadow: 0 0 0 3px rgba(159,21,33,.12); }
    .sr-result { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; padding: 10px 18px; font-size: 13px; color: #475467; background: #fff; border-bottom: 1px solid #f0f1f3; }
    .sr-result a { color: #9f1521; font-weight: 600; text-decoration: none; }

    /* List */
    .sr-row { display: grid; grid-template-columns: 42px minmax(0, 1fr) minmax(180px, 240px) 190px 18px; gap: 16px; align-items: center; padding: 16px 18px 16px 15px; border-bottom: 1px solid #f0f1f3; border-left: 3px solid transparent; color: inherit; text-decoration: none; transition: background .12s; }
    .sr-row:last-child { border-bottom: 0; }
    .sr-row:hover { background: #fcf7f8; }
    .sr-row:hover .sr-judul { color: #9f1521; }
    .sr-row:hover .sr-go { color: #9f1521; transform: translateX(2px); }
    .sr-row.unread { border-left-color: #FED802; background: #fffdf4; }
    .sr-row.unread:hover { background: #fff9e0; }
    .sr-av { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; font-size: 18px; color: var(--c); background: color-mix(in srgb, var(--c) 12%, #fff); }
    .sr-tags { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; font-size: 12px; margin-bottom: 2px; }
    .sr-jenis { font-weight: 700; }
    .sr-dot { color: #d0d5dd; }
    .sr-kat { color: #667085; font-weight: 600; }
    .sr-flag { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 700; color: #b42318; background: #fee4e2; padding: 1px 8px; border-radius: 999px; }
    .sr-clip { color: #98a2b3; }
    .sr-judul { font-size: 15px; font-weight: 600; color: #1f2937; line-height: 1.35; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; transition: color .12s; }
    .sr-row.unread .sr-judul { font-weight: 800; }
    .sr-cuplik { font-size: 13px; color: #667085; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin-top: 1px; }
    .sr-sub { display: flex; flex-wrap: wrap; gap: 4px 14px; margin-top: 6px; font-size: 12px; color: #98a2b3; }
    .sr-sub .font-monospace { color: #475467; font-weight: 600; }
    .sr-who { display: grid; gap: 6px; font-size: 13px; color: #344054; min-width: 0; }
    .sr-who div { display: flex; gap: 7px; align-items: flex-start; min-width: 0; }
    .sr-who i { color: #98a2b3; margin-top: 1px; }
    .sr-who span { overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    .sr-who em { font-style: normal; color: #98a2b3; }
    .sr-who .sr-pj { color: #1849A9; font-weight: 700; }
    .sr-who .sr-pj i { color: #1849A9; }
    .sr-mine { display: inline-flex; flex-wrap: wrap; gap: 4px; background: #fff; padding: 4px; border-radius: 12px; box-shadow: 0 2px 10px rgba(16,24,40,.06); margin-bottom: 14px; }
    .sr-mine a { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 9px; font-size: 13.5px; font-weight: 700; color: #475467; text-decoration: none; }
    .sr-mine a.active { background: #9f1521; color: #fff; }
    .sr-mine em { font-style: normal; font-size: 11px; padding: 1px 7px; border-radius: 999px; background: #FED802; color: #3b2a00; }
    .sr-state { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; }
    .sr-state .sr-sla { font-size: 11px; }
    .sr-ago { font-size: 12px; color: #98a2b3; }
    .sr-go { color: #d0d5dd; font-size: 15px; transition: transform .15s, color .15s; }
    .sr-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 14px 18px; border-top: 1px solid #f0f1f3; font-size: 13px; color: #667085; }
    .sr-pager nav, .sr-pager .pagination { margin: 0; }

    @media (max-width: 1199.98px) {
        .sr-row { grid-template-columns: 42px minmax(0, 1fr) 180px 18px; }
        .sr-who { grid-column: 2; grid-row: 2; display: flex; flex-wrap: wrap; gap: 4px 16px; font-size: 12.5px; }
        .sr-state { grid-column: 3; grid-row: 1 / span 2; }
        .sr-go { grid-column: 4; grid-row: 1 / span 2; }
    }
    @media (max-width: 767.98px) {
        .sr-top .d-flex { width: 100%; }
        .sr-filters { width: 100%; }
        .sr-filters .form-select { flex: 1 1 calc(50% - 8px); max-width: none !important; }
        .sr-filters .form-select[name="unit"] { flex-basis: 100%; }
        .sr-kpis { grid-template-columns: 1fr 1fr; gap: 8px; }
        .sr-k { padding: 10px 12px; gap: 10px; }
        .sr-k:first-child { grid-column: 1 / -1; }
        .sr-k > i { width: 36px; height: 36px; font-size: 16px; border-radius: 10px; }
        .sr-k b { font-size: 20px; }
        .sr-k small { display: none; }
        .sr-row { grid-template-columns: 36px minmax(0, 1fr); gap: 6px 12px; padding: 14px; }
        .sr-av { width: 36px; height: 36px; font-size: 16px; border-radius: 10px; }
        .sr-who { grid-column: 2; grid-row: auto; }
        .sr-state { grid-column: 2; grid-row: auto; flex-direction: row; flex-wrap: wrap; align-items: center; }
        .sr-go { display: none; }
        .sr-judul { white-space: normal; }
    }
</style>
@endpush
