@extends('layouts.frontend.template')

@section('title', 'E-Dokumen — Fakultas Sains dan Teknologi UIS')
@section('meta_description', 'E-Dokumen Fakultas Sains dan Teknologi Universitas Ibnu Sina Batam: pedoman akademik, panduan kerja praktek, KPM, penulisan skripsi, laporan praktikum, SOP dan formulir.')
@section('meta_keywords', 'e-dokumen fst uis, pedoman akademik, panduan skripsi, panduan kerja praktek, sop fakultas sains dan teknologi')

@section('content')
<div class="about-hero">
  <div class="container">
    <div class="about-hero-content" data-aos="fade-up">
      <h1 class="about-hero-title">E-<em>Dokumen</em></h1>
      <p class="text-white-50 mb-2" style="max-width:720px">Dokumen resmi Fakultas Sains dan Teknologi Universitas Ibnu Sina: pedoman, panduan, SOP, dan formulir.</p>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
        <span>/</span>
        <span>Portal</span>
        <span>/</span>
        <span class="active">E-Dokumen</span>
      </div>
    </div>
  </div>
</div>

<section class="ed-section">
  <div class="container">
    <div class="ed-card" data-aos="fade-up">
      <form class="ed-toolbar" method="GET" action="{{ route('homepage.e-dokumen') }}">
        <div class="ed-chips">
          <a href="{{ route('homepage.e-dokumen', array_filter(['q' => $q])) }}" class="{{ ! $kategori ? 'active' : '' }}">Semua <small>{{ $counts->sum() }}</small></a>
          @foreach (\App\Models\EDokumen::KATEGORI as $k => $ic)
            @if (($counts[$k] ?? 0) > 0)
              <a href="{{ route('homepage.e-dokumen', array_filter(['kategori' => $k, 'q' => $q])) }}" class="{{ $kategori === $k ? 'active' : '' }}"><i class="bi {{ $ic }}"></i>{{ $k }} <small>{{ $counts[$k] }}</small></a>
            @endif
          @endforeach
        </div>
        @if ($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
        <div class="ed-search">
          <i class="bi bi-search"></i>
          <input type="search" name="q" value="{{ $q }}" placeholder="Cari dokumen..." aria-label="Cari dokumen" id="edSearch">
        </div>
      </form>

      @if ($items->isEmpty())
        <div class="ed-empty">
          <i class="bi bi-folder-x"></i>
          <h5>{{ $q || $kategori ? 'Dokumen tidak ditemukan' : 'Belum ada dokumen' }}</h5>
          <p class="mb-0">{{ $q || $kategori ? 'Coba kata kunci atau kategori lain.' : 'Dokumen resmi fakultas akan tersedia di sini.' }}</p>
        </div>
      @else
        <div class="table-responsive">
          <table class="ed-table" id="edTable">
            <thead>
              <tr>
                <th style="width:70px" class="text-center">No</th>
                <th>Nama Dokumen</th>
                <th style="width:150px" class="d-none d-md-table-cell">Kategori</th>
                <th style="width:170px" class="text-center">Link Dokumen</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($items as $d)
                <tr data-search="{{ strtolower($d->nama . ' ' . $d->deskripsi . ' ' . $d->kategori) }}">
                  <td class="text-center ed-no">{{ $loop->iteration }}</td>
                  <td>
                    <div class="ed-name">
                      <span class="ed-ic"><i class="bi {{ $d->ikon }}"></i></span>
                      <div>
                        <b>{{ $d->nama }}</b>
                        @if ($d->deskripsi)<small>{{ $d->deskripsi }}</small>@endif
                        <span class="ed-meta">{{ $d->sumber }}{{ $d->ukuran ? ' · ' . $d->ukuran : '' }} · Diperbarui {{ $d->updated_at?->translatedFormat('d M Y') }}</span>
                      </div>
                    </div>
                  </td>
                  <td class="d-none d-md-table-cell"><span class="ed-kat">{{ $d->kategori }}</span></td>
                  <td class="text-center">
                    <a href="{{ route('homepage.e-dokumen.buka', $d->id) }}" target="_blank" rel="noopener" class="ed-btn"><i class="bi bi-file-earmark-text-fill"></i> Dokumen</a>
                  </td>
                </tr>
              @endforeach
              <tr class="ed-nores" hidden><td colspan="4" class="text-center text-muted py-4">Tidak ada dokumen yang cocok.</td></tr>
            </tbody>
          </table>
        </div>
        <div class="ed-foot">Menampilkan <b id="edCount">{{ $items->count() }}</b> dokumen</div>
      @endif
    </div>
  </div>
</section>
@endsection

@push('styles')
<style>
  .ed-section { background: #f6f7f9; padding: 44px 0 70px; }
  .ed-card { background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(16,24,40,.07); padding: 24px; }
  .ed-toolbar { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin-bottom: 18px; }
  .ed-chips { display: flex; flex-wrap: wrap; gap: 6px; }
  .ed-chips a { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 999px; border: 1px solid #ececf1; font-size: 13.5px; font-weight: 700; color: #475467; text-decoration: none; background: #fff; transition: .15s; }
  .ed-chips a small { font-size: 11px; background: #f2f4f7; border-radius: 999px; padding: 1px 7px; color: #667085; }
  .ed-chips a:hover { border-color: #9f1521; color: #9f1521; }
  .ed-chips a.active { background: #9f1521; border-color: #9f1521; color: #fff; }
  .ed-chips a.active small { background: rgba(255,255,255,.2); color: #fff; }
  .ed-search { position: relative; min-width: 260px; flex: 0 1 320px; }
  .ed-search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #98a2b3; }
  .ed-search input { width: 100%; border: 1px solid #e4e7ec; border-radius: 999px; padding: 10px 16px 10px 38px; font-size: 14px; outline: none; }
  .ed-search input:focus { border-color: #9f1521; box-shadow: 0 0 0 3px rgba(159,21,33,.1); }
  .ed-table { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid #ececf1; border-radius: 14px; overflow: hidden; }
  .ed-table thead th { background: #5a0b12; color: #fff; font-size: 14px; font-weight: 700; padding: 14px 16px; }
  .ed-table tbody td { padding: 14px 16px; border-top: 1px solid #f0f1f3; vertical-align: middle; }
  .ed-table tbody tr:nth-child(even) td { background: #fcfcfd; }
  .ed-table tbody tr:hover td { background: #fdf5f6; }
  .ed-no { font-weight: 700; color: #667085; }
  .ed-name { display: flex; gap: 12px; align-items: center; }
  .ed-ic { flex: none; width: 40px; height: 40px; border-radius: 11px; background: #fbeef0; color: #9f1521; display: grid; place-items: center; font-size: 18px; }
  .ed-name b { display: block; color: #1f2937; font-size: 15px; }
  .ed-name small { display: block; color: #667085; font-size: 13px; margin-top: 2px; }
  .ed-meta { display: block; font-size: 11.5px; color: #98a2b3; margin-top: 3px; }
  .ed-kat { display: inline-block; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 999px; background: #fff8d6; color: #7a5c00; }
  .ed-btn { display: inline-flex; align-items: center; gap: 6px; background: #5a0b12; color: #fff !important; font-weight: 700; font-size: 14px; padding: 9px 20px; border-radius: 999px; text-decoration: none; transition: .15s; white-space: nowrap; }
  .ed-btn:hover { background: #9f1521; transform: translateY(-1px); box-shadow: 0 6px 14px rgba(159,21,33,.25); }
  .ed-foot { font-size: 13.5px; color: #667085; margin-top: 14px; }
  .ed-empty { text-align: center; padding: 56px 16px; color: #667085; }
  .ed-empty i { font-size: 46px; color: #d0a5ab; display: block; margin-bottom: 10px; }
  .ed-empty h5 { color: #1f2937; font-weight: 700; }
  @media (max-width: 575.98px) { .ed-card { padding: 16px; } .ed-search { min-width: 100%; } .ed-btn { padding: 8px 14px; font-size: 13px; } }
</style>
@endpush

@push('scripts')
<script>
// Pencarian instan (tanpa memuat ulang); Enter tetap mengirim ke server
(function () {
    var input = document.getElementById('edSearch'), table = document.getElementById('edTable');
    if (!input || !table) return;
    input.addEventListener('input', function () {
        var q = input.value.trim().toLowerCase(), n = 0;
        table.querySelectorAll('tbody tr[data-search]').forEach(function (tr) {
            var show = !q || tr.dataset.search.indexOf(q) !== -1;
            tr.hidden = !show;
            if (show) tr.querySelector('.ed-no').textContent = ++n;
        });
        table.querySelector('.ed-nores').hidden = n > 0;
        document.getElementById('edCount').textContent = n;
    });
})();
</script>
@endpush
