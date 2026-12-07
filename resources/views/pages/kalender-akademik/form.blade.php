@extends('layouts.dashboard.template')

@php
    $isEdit = $kalender->exists;
    $jenisList = \App\Models\KalenderJenis::semua()->mapWithKeys(fn ($j) => [$j->kode => [$j->nama, $j->warna]])->all();
    $defaultJenis = array_key_exists('perkuliahan', $jenisList) ? 'perkuliahan' : array_key_first($jenisList);
    $rutin = old('jadwal_rutin', $kalender->jadwal_rutin ?: []);
    $bulanNama = collect(range(1, 12))->mapWithKeys(fn ($b) => [$b => \Illuminate\Support\Carbon::create(2000, $b, 1)->translatedFormat('F')]);
    $thisYear = (int) now()->format('Y');
    $kegErr = old('_kegiatan') && $errors->any();
@endphp

@section('content')
<div class="pagetitle">
    <h1>{{ $isEdit ? 'Kalender Akademik ' . $kalender->label : 'Tambah Tahun Akademik' }}</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('akademik.kalender') }}">Kalender Akademik</a></li>
            <li class="breadcrumb-item active">{{ $isEdit ? $kalender->label : 'Tambah' }}</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        @if ($isEdit && $kalender->is_active)
            <a href="{{ route('homepage.kalender-akademik', ['ta' => $kalender->tahun_mulai]) }}" target="_blank" class="alert-link ms-1">Lihat di website <i class="bi bi-box-arrow-up-right"></i></a>
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any() && ! $kegErr)
    <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 mt-1 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row g-4">
    {{-- ══ Kolom kiri: kegiatan & pratinjau ══ --}}
    <div class="{{ $isEdit ? 'col-xl-8' : 'col-lg-8' }}">
        @if ($isEdit)
            <div class="card ia-card mb-4" id="kegiatan">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <h6 class="ia-sec mb-0 me-auto"><i class="bi bi-list-check"></i> Kegiatan Akademik <span class="badge bg-light text-dark ms-1">{{ $kegiatan->count() }}</span></h6>
                        <form action="{{ route('akademik.kalender.libur', $kalender) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger" title="Tambahkan 1 Jan, 1 Mei, 1 Jun, 17 Agu, 25 Des"><i class="bi bi-flag"></i> Isi Libur Nasional Tetap</button>
                        </form>
                        <a href="{{ route('akademik.kalender.jenis') }}" class="btn btn-sm btn-outline-secondary" title="Atur nama & warna keterangan"><i class="bi bi-palette"></i> Keterangan Warna</a>
                        <button type="button" class="btn btn-sm ia-btn" data-kg-add><i class="bi bi-plus-lg"></i> Tambah Kegiatan</button>
                    </div>

                    <div class="kg-filter mb-2">
                        <button type="button" class="active" data-f="">Semua</button>
                        @foreach ($jenisList as $j => [$jl, $jc])
                            @if ($kegiatan->contains('jenis', $j))
                                <button type="button" data-f="{{ $j }}"><i style="background:{{ $jc }}"></i>{{ $jl }} <small>{{ $kegiatan->where('jenis', $j)->count() }}</small></button>
                            @endif
                        @endforeach
                    </div>

                    @if ($kegiatan->isEmpty())
                        <div class="ia-empty"><i class="bi bi-calendar-plus"></i>Belum ada kegiatan. Klik <strong>Tambah Kegiatan</strong> atau klik tanggal pada pratinjau kalender di bawah.</div>
                    @else
                        <div class="table-responsive kg-table-wrap">
                            <table class="table ia-table mb-0">
                                <thead><tr><th style="width:210px">Tanggal</th><th>Kegiatan</th><th style="width:96px" class="text-center">Aksi</th></tr></thead>
                                <tbody>
                                    @foreach ($kegiatan as $k)
                                        <tr data-jenis="{{ $k->jenis }}">
                                            <td>
                                                <div class="fw-bold" style="font-size:13.5px">{{ $k->rentang }}</div>
                                                <div class="ia-meta">{{ $k->tanggal_mulai->translatedFormat('l') }}{{ $k->jumlah_hari > 1 ? ' · ' . $k->jumlah_hari . ' hari' : '' }}</div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $k->nama }}</div>
                                                <span class="kg-jenis" style="--c:{{ $k->warna }}"><i></i>{{ $k->label_jenis }}</span>
                                                @if ($k->keterangan)<div class="ia-meta mt-1">{{ $k->keterangan }}</div>@endif
                                            </td>
                                            <td>
                                                <div class="ia-actions">
                                                    <button type="button" class="btn btn-warning btn-sm" title="Edit"
                                                        data-kg-edit="{{ route('akademik.kalender.kegiatan.update', [$kalender, $k]) }}"
                                                        data-id="{{ $k->id }}" data-nama="{{ $k->nama }}" data-jenis="{{ $k->jenis }}"
                                                        data-mulai="{{ $k->tanggal_mulai->format('Y-m-d') }}" data-selesai="{{ optional($k->tanggal_selesai)->format('Y-m-d') }}"
                                                        data-keterangan="{{ $k->keterangan }}" data-jenjang="{{ $k->jenjang ?: 'semua' }}"><i class="bi bi-pencil"></i></button>
                                                    <form action="{{ route('akademik.kalender.kegiatan.destroy', [$kalender, $k]) }}" method="POST" data-confirm="Hapus kegiatan “{{ $k->nama }}”?">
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

            <div class="card ia-card mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <h6 class="ia-sec mb-0 me-auto"><i class="bi bi-calendar3"></i> Pratinjau Kalender</h6>
                        <span class="small text-muted"><i class="bi bi-hand-index"></i> Klik tanggal untuk menambah kegiatan</span>
                    </div>
                    <div class="kal-legend">
                        @foreach ($jenisList as $j => [$jl, $jc])
                            <button type="button" style="cursor:default"><i style="background:{{ $jc }}"></i>{{ $jl }}</button>
                        @endforeach
                        <button type="button" style="cursor:default"><i style="background:#D9D9D9"></i>Sabtu/Ahad</button>
                    </div>
                    <div id="kalAdminGrid">
                        @include('layouts.frontend.partials.kalender-grid', ['kalender' => $kalender, 'kegiatan' => $kegiatan, 'peta' => $peta, 'pick' => true])
                    </div>
                </div>
            </div>
        @else
            <div class="card ia-card mb-4">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-info-circle"></i> Langkah Membuat Kalender</h6>
                    <ol class="small text-muted mb-0 ps-3" style="line-height:1.9">
                        <li>Tentukan <strong>tahun akademik</strong> serta periode <strong>Semester Gasal</strong> &amp; <strong>Genap</strong> (dari tanggal – sampai tanggal).</li>
                        <li>Unggah file PDF resmi atau tempel link Google Drive (opsional, bisa menyusul).</li>
                        <li>Klik <strong>Simpan</strong>, lalu tambahkan kegiatan: perkuliahan, registrasi &amp; KRS, UTS/UAS, libur, yudisium/wisuda.</li>
                        <li>Aktifkan agar kalender tampil di website.</li>
                    </ol>
                </div>
            </div>
        @endif

        <div class="card ia-card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h6 class="ia-sec mb-0 me-auto"><i class="bi bi-arrow-repeat"></i> Jadwal Rutin Bulanan</h6>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="rtAdd"><i class="bi bi-plus-lg"></i> Tambah Jadwal</button>
                </div>
                <div class="ia-help mb-3">Tampil di kotak kanan bagian Keterangan website, mis. <strong>Seminar Proposal</strong> atau <strong>Yudisium</strong> yang berlangsung setiap bulan. Disimpan bersama tombol <strong>Simpan Pengaturan</strong>.</div>
                <div id="rtList">
                    @foreach ($rutin as $gi => $g)
                        @include('pages.kalender-akademik._rutin', ['gi' => $gi, 'g' => $g])
                    @endforeach
                </div>
                <div class="ia-empty py-3 {{ count($rutin) ? 'd-none' : '' }}" id="rtEmpty"><i class="bi bi-arrow-repeat" style="font-size:28px"></i>Belum ada jadwal rutin.</div>
                <div class="text-end mt-2"><button type="submit" form="kalForm" class="btn btn-sm ia-btn"><i class="bi bi-save me-1"></i> Simpan Jadwal Rutin</button></div>
                <template id="rtTpl">@include('pages.kalender-akademik._rutin', ['gi' => '__G__', 'g' => ['judul' => '', 'catatan' => 'Setiap bulan, pada hari kerja', 'baris' => [['tanggal' => '', 'label' => 'Pendaftaran'], ['tanggal' => '', 'label' => 'Pelaksanaan']]]])</template>
                <template id="rtRowTpl">@include('pages.kalender-akademik._rutin-baris', ['gi' => '__G__', 'bi' => '__B__', 'b' => ['tanggal' => '', 'label' => '']])</template>
            </div>
        </div>

        <div class="card ia-card mb-4">
            <div class="card-body">
                <h6 class="ia-sec"><i class="bi bi-card-text"></i> Keterangan</h6>
                <textarea id="keterangan" name="keterangan" form="kalForm" class="tinymce-editor">{{ old('keterangan', $kalender->keterangan) }}</textarea>
                <div class="ia-help">Paragraf pengantar di bagian “Keterangan” pada website.</div>
            </div>
        </div>
    </div>

    {{-- ══ Kolom kanan: pengaturan ══ --}}
    <div class="{{ $isEdit ? 'col-xl-4' : 'col-lg-4' }}">
        <form action="{{ $isEdit ? route('akademik.kalender.update', $kalender) : route('akademik.kalender.store') }}" method="POST" enctype="multipart/form-data" id="kalForm" class="ia-sticky">
            @csrf
            @if ($isEdit) @method('PUT') @endif
            <div class="card ia-card mb-3">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-gear"></i> Pengaturan</h6>
                    @php
                        $selTa = (int) old('tahun_mulai', $kalender->tahun_mulai);
                        [$s1a, $s1b] = $kalender->rentangSemester(1);
                        [$s2a, $s2b] = $kalender->rentangSemester(2);
                        $tgl = fn ($f, $d) => old($f, $d->format('Y-m-d'));
                    @endphp
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="tahun_mulai">Tahun Akademik <span class="text-danger">*</span></label>
                        <select id="tahun_mulai" name="tahun_mulai" class="form-select @error('tahun_mulai') is-invalid @enderror">
                            @foreach (range(min($thisYear - 6, $selTa), max($thisYear + 3, $selTa)) as $y)
                                <option value="{{ $y }}" @selected($selTa === $y)>{{ $y }}/{{ $y + 1 }}</option>
                            @endforeach
                        </select>
                    </div>

                    <label class="form-label fw-semibold mb-2">Semester <span class="text-danger">*</span></label>
                    <div class="kal-sem-box mb-3">
                        @foreach ([['gasal', 'Gasal', $s1a, $s1b], ['genap', 'Genap', $s2a, $s2b]] as [$kd, $nm, $da, $db])
                            <div class="kal-sem-row d-block">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="kal-sem-tag {{ $kd }}">Semester {{ $nm }}</span>
                                    <small class="text-muted" id="sem{{ $nm }}Txt"></small>
                                </div>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="small text-muted mb-1" for="{{ $kd }}_mulai">Dari tanggal</label>
                                        <input type="date" id="{{ $kd }}_mulai" name="{{ $kd }}_mulai" required class="form-control form-control-sm @error($kd . '_mulai') is-invalid @enderror" value="{{ $tgl($kd . '_mulai', $da) }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="small text-muted mb-1" for="{{ $kd }}_selesai">Sampai tanggal</label>
                                        <input type="date" id="{{ $kd }}_selesai" name="{{ $kd }}_selesai" required class="form-control form-control-sm @error($kd . '_selesai') is-invalid @enderror" value="{{ $tgl($kd . '_selesai', $db) }}">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="ia-help m-0 px-3 py-2 border-top bg-white"><i class="bi bi-info-circle"></i> Kalender di website menampilkan bulan dari awal Gasal sampai akhir Genap.</div>
                    </div>
                    @if ($isEdit && $kegiatan->count())
                        <div class="ia-help mt-n2 mb-3"><i class="bi bi-exclamation-circle"></i> Mengubah tahun/semester tidak memindahkan tanggal kegiatan yang sudah ada.</div>
                    @endif

                    <div class="kal-active-box">
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active" @checked(old('is_active', $kalender->is_active))>
                            <label class="form-check-label fw-bold" for="is_active">Aktif — tampilkan di website</label>
                        </div>
                        <div class="ia-help ms-4 ps-2">Nonaktifkan untuk menyembunyikan kalender (mis. masih draf).</div>
                    </div>

                    @unless ($isEdit)
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="isi_libur" value="1" id="isi_libur" checked>
                            <label class="form-check-label small" for="isi_libur">Isi otomatis libur nasional bertanggal tetap (1 Jan, 1 Mei, 1 Jun, 17 Agu, 25 Des)</label>
                        </div>
                    @endunless
                </div>
            </div>

            <div class="card ia-card mb-3">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-file-earmark-pdf"></i> Dokumen PDF</h6>
                    @if ($isEdit && $kalender->file_pdf)
                        <div class="kal-file mb-2">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                            <a href="{{ asset('storage/' . $kalender->file_pdf) }}" target="_blank" class="text-truncate">{{ $kalender->file_nama ?: basename($kalender->file_pdf) }}</a>
                            <div class="form-check ms-auto m-0" title="Hapus file">
                                <input class="form-check-input" type="checkbox" name="hapus_pdf" value="1" id="hapus_pdf">
                                <label class="form-check-label small text-danger" for="hapus_pdf">Hapus</label>
                            </div>
                        </div>
                    @endif
                    <label class="form-label fw-semibold small mb-1" for="file_pdf">{{ $isEdit && $kalender->file_pdf ? 'Ganti file PDF' : 'Unggah file PDF' }}</label>
                    <input type="file" id="file_pdf" name="file_pdf" accept="application/pdf" class="form-control form-control-sm @error('file_pdf') is-invalid @enderror">
                    <div class="ia-help">PDF, maks. 10 MB.</div>

                    <div class="kal-or"><span>atau</span></div>

                    <label class="form-label fw-semibold small mb-1" for="link_pdf">Link PDF (Google Drive)</label>
                    <input type="url" id="link_pdf" name="link_pdf" class="form-control form-control-sm @error('link_pdf') is-invalid @enderror" value="{{ old('link_pdf', $kalender->link_pdf) }}" placeholder="https://drive.google.com/file/d/.../view">
                    <div class="ia-help">Dipakai bila tidak ada file yang diunggah.</div>

                    <label class="form-label fw-semibold small mb-1 mt-3" for="link_pdf_en">Link English Version <span class="text-muted fw-normal">(opsional)</span></label>
                    <input type="url" id="link_pdf_en" name="link_pdf_en" class="form-control form-control-sm @error('link_pdf_en') is-invalid @enderror" value="{{ old('link_pdf_en', $kalender->link_pdf_en) }}" placeholder="https://drive.google.com/...">
                </div>
            </div>

            <div class="ia-actions-bar">
                <a href="{{ route('akademik.kalender') }}" class="btn btn-secondary" title="Kembali"><i class="bi bi-arrow-left"></i></a>
                <button type="submit" class="btn ia-btn flex-fill"><i class="bi bi-save me-1"></i> {{ $isEdit ? 'Simpan Pengaturan' : 'Simpan & Lanjut Isi Kegiatan' }}</button>
            </div>
        </form>
    </div>
</div>

@if ($isEdit)
{{-- ══ Modal kegiatan ══ --}}
<div class="modal fade" id="kgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" id="kgForm" action="{{ old('_kegiatan_action', route('akademik.kalender.kegiatan.store', $kalender)) }}">
            @csrf
            <input type="hidden" name="_kegiatan" value="1">
            <input type="hidden" name="_kegiatan_action" id="kgAction" value="{{ old('_kegiatan_action', route('akademik.kalender.kegiatan.store', $kalender)) }}">
            <input type="hidden" name="_method" id="kgMethod" value="{{ old('_method') === 'PUT' ? 'PUT' : 'POST' }}">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="kgTitle" style="color:#9f1521">{{ old('_method') === 'PUT' ? 'Edit Kegiatan' : 'Tambah Kegiatan' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if ($kegErr)
                    <div class="alert alert-danger py-2 small"><ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="kgNama">Nama Kegiatan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="kgNama" name="nama" maxlength="255" required value="{{ $kegErr ? old('nama') : '' }}" placeholder="Contoh: Ujian Tengah Semester (UTS) Ganjil">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
                    <div class="kg-jenis-pick">
                        @foreach ($jenisList as $j => [$jl, $jc])
                            <input type="radio" name="jenis" value="{{ $j }}" id="kgj_{{ $j }}" @checked(($kegErr ? old('jenis') : $defaultJenis) === $j)>
                            <label for="kgj_{{ $j }}" style="--c:{{ $jc }}"><i></i>{{ $jl }}</label>
                        @endforeach
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold" for="kgMulai">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="kgMulai" name="tanggal_mulai" required min="{{ $kalender->mulai()->format('Y-m-d') }}" max="{{ $kalender->selesai()->format('Y-m-d') }}" value="{{ $kegErr ? old('tanggal_mulai') : '' }}">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold" for="kgSelesai">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="kgSelesai" name="tanggal_selesai" min="{{ $kalender->mulai()->format('Y-m-d') }}" max="{{ $kalender->selesai()->format('Y-m-d') }}" value="{{ $kegErr ? old('tanggal_selesai') : '' }}">
                    </div>
                </div>
                <div class="ia-help mb-3" id="kgDurasi">Kosongkan tanggal selesai untuk kegiatan satu hari.</div>
                <div>
                    <label class="form-label fw-semibold" for="kgKet">Keterangan <span class="text-muted fw-normal">(opsional)</span></label>
                    <input type="text" class="form-control" id="kgKet" name="keterangan" maxlength="500" value="{{ $kegErr ? old('keterangan') : '' }}" placeholder="Contoh: Khusus mahasiswa semester 1">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn ia-btn"><i class="bi bi-save me-1"></i> Simpan Kegiatan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@include('pages.informasi._style')

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/kalender.css') }}?v={{ @filemtime(public_path('frontend/css/kalender.css')) }}">
<style>
    #kalAdminGrid .kal-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    @media (max-width: 1399.98px) { #kalAdminGrid .kal-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575.98px) { #kalAdminGrid .kal-grid { grid-template-columns: 1fr; } }
    #kalAdminGrid .kal-d { font-size: 13px; border-radius: 7px; }
    #kalAdminGrid .kal-notes { font-size: 11.5px; }
    #kalAdminGrid .kal-mhead em { display: none; }
    .kal-legend button { font-size: 11.5px; }
    .kg-filter { display: flex; flex-wrap: wrap; gap: 5px; }
    .kg-filter button { display: inline-flex; align-items: center; gap: 6px; border: 1px solid #e4e7ec; background: #fff; border-radius: 999px; padding: 4px 11px; font-size: 12px; font-weight: 600; color: #475467; }
    .kg-filter button i { width: 10px; height: 10px; border-radius: 3px; display: inline-block; }
    .kg-filter button small { color: #98a2b3; }
    .kg-filter button.active { border-color: #9f1521; background: #fbeef0; color: #9f1521; }
    .kg-table-wrap { max-height: 520px; overflow: auto; border: 1px solid #f0f1f3; border-radius: 10px; }
    .kg-table-wrap thead th { position: sticky; top: 0; z-index: 1; }
    .kg-jenis { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #475467; }
    .kg-jenis i { width: 10px; height: 10px; border-radius: 3px; background: var(--c); display: inline-block; box-shadow: inset 0 0 0 1px rgba(0,0,0,.15); }
    .kg-jenis-pick { display: flex; flex-wrap: wrap; gap: 6px; }
    .kg-jenis-pick input { display: none; }
    .kg-jenis-pick label { display: inline-flex; align-items: center; gap: 7px; border: 1.5px solid #e4e7ec; border-radius: 10px; padding: 6px 11px; font-size: 12.5px; font-weight: 600; color: #475467; cursor: pointer; margin: 0; }
    .kg-jenis-pick label i { width: 14px; height: 14px; border-radius: 4px; background: var(--c); box-shadow: inset 0 0 0 1px rgba(0,0,0,.15); }
    .kg-jenis-pick input:checked + label { border-color: var(--c); box-shadow: 0 0 0 2px color-mix(in srgb, var(--c) 25%, transparent); color: #1f2937; font-weight: 700; }
    .kal-active-box { background: #f6fef9; border: 1px solid #c8ebd4; border-radius: 12px; padding: 12px 14px; }
    .kal-active-box .form-check-input:checked { background-color: #046B26; border-color: #046B26; }
    .kal-file { display: flex; align-items: center; gap: 8px; padding: 8px 10px; background: #fdf7f8; border: 1px solid #f1d6da; border-radius: 10px; font-size: 13px; }
    .kal-file > i { color: #D92D20; font-size: 18px; }
    .rt-grp { border: 1px solid #f1d6da; border-radius: 12px; padding: 12px 14px; margin-bottom: 12px; background: #fffafa; }
    .rt-row { display: grid; grid-template-columns: 140px 1fr 34px; gap: 6px; margin-bottom: 6px; }
    .kal-sem-box { border: 1px solid #f1d6da; border-radius: 12px; overflow: hidden; }
    .kal-sem-row { display: flex; align-items: flex-end; gap: 10px; padding: 10px 12px; background: #fffafa; }
    .kal-sem-row + .kal-sem-row { border-top: 1px dashed #f1d6da; background: #fff; }
    .kal-sem-tag { flex: none; align-self: center; font-size: 11.5px; font-weight: 800; letter-spacing: .4px; padding: 4px 10px; border-radius: 999px; min-width: 62px; text-align: center; }
    .kal-sem-tag.gasal { background: #FED802; color: #3b2a00; }
    .kal-sem-tag.genap { background: #9f1521; color: #fff; }
    .kal-sem-range { flex: none; width: 92px; font-size: 11.5px; font-weight: 700; color: #475467; line-height: 1.3; text-align: right; padding-bottom: 4px; }
    .kal-or { display: flex; align-items: center; gap: 10px; margin: 14px 0 10px; color: #98a2b3; font-size: 12px; }
    .kal-or::before, .kal-or::after { content: ""; flex: 1; height: 1px; background: #eaecf0; }
</style>
@endpush

@push('scripts')
<script>
// Editor keterangan berada di luar <form> (atribut form="kalForm") → pastikan isinya tersalin sebelum submit
document.getElementById('kalForm').addEventListener('submit', function () {
    if (window.tinymce) tinymce.triggerSave();
}, true);

// Lama tiap semester (dari–sampai)
(function () {
    function el(id) { return document.getElementById(id); }
    function upd(nm, kd) {
        var a = el(kd + '_mulai').value, b = el(kd + '_selesai').value, t = el('sem' + nm + 'Txt');
        if (!a || !b) { t.textContent = ''; return; }
        var hari = Math.round((new Date(b) - new Date(a)) / 864e5) + 1;
        t.innerHTML = hari > 0 ? '±' + Math.round(hari / 30.44) + ' bulan · ' + Math.round(hari / 7) + ' minggu' : '<span class="text-danger">Tanggal tidak valid</span>';
    }
    [['Gasal', 'gasal'], ['Genap', 'genap']].forEach(function (x) {
        ['_mulai', '_selesai'].forEach(function (f) { el(x[1] + f).addEventListener('change', function () { upd(x[0], x[1]); }); });
        upd(x[0], x[1]);
    });
    // Ganti Tahun Akademik saat menambah → geser tanggal semester mengikuti selisih tahun
    var ta = el('tahun_mulai'), prev = +ta.value;
    ta.addEventListener('change', function () {
        var d = +ta.value - prev; prev = +ta.value;
        ['gasal_mulai', 'gasal_selesai', 'genap_mulai', 'genap_selesai'].forEach(function (id) {
            var v = el(id).value; if (!v) return;
            el(id).value = (+v.slice(0, 4) + d) + v.slice(4);
        });
        upd('Gasal', 'gasal'); upd('Genap', 'genap');
    });
})();

// Jadwal rutin bulanan (input berada di luar <form>, memakai atribut form="kalForm")
(function () {
    var list = document.getElementById('rtList'), empty = document.getElementById('rtEmpty');
    var seq = Date.now();
    function sync() { empty.classList.toggle('d-none', list.children.length > 0); }
    document.getElementById('rtAdd').addEventListener('click', function () {
        var html = document.getElementById('rtTpl').innerHTML.replace(/__G__/g, 'g' + (seq++));
        list.insertAdjacentHTML('beforeend', html);
        sync();
        list.lastElementChild.querySelector('input').focus();
    });
    list.addEventListener('click', function (e) {
        var del = e.target.closest('[data-rt-del]');
        if (del) { del.closest(del.dataset.rtDel).remove(); sync(); return; }
        var add = e.target.closest('[data-rt-row]');
        if (add) {
            var grp = add.closest('.rt-grp');
            var html = document.getElementById('rtRowTpl').innerHTML.replace(/__G__/g, grp.dataset.g).replace(/__B__/g, 'b' + (seq++));
            grp.querySelector('.rt-rows').insertAdjacentHTML('beforeend', html);
        }
    });
})();
</script>
@endpush

@if ($isEdit)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('kgModal');
    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    var f = document.getElementById('kgForm');
    var storeUrl = @json(route('akademik.kalender.kegiatan.store', $kalender));
    var $ = function (id) { return document.getElementById(id); };

    function durasi() {
        var a = $('kgMulai').value, b = $('kgSelesai').value;
        if (a && b) {
            var n = Math.round((new Date(b) - new Date(a)) / 864e5) + 1;
            $('kgDurasi').textContent = n > 0 ? 'Durasi: ' + n + ' hari.' : 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
            $('kgDurasi').style.color = n > 0 ? '' : '#dc2626';
        } else {
            $('kgDurasi').textContent = 'Kosongkan tanggal selesai untuk kegiatan satu hari.';
            $('kgDurasi').style.color = '';
        }
    }
    $('kgMulai').addEventListener('change', function () {
        if ($('kgSelesai').value && $('kgSelesai').value < this.value) $('kgSelesai').value = '';
        $('kgSelesai').min = this.value || $('kgSelesai').getAttribute('min');
        durasi();
    });
    $('kgSelesai').addEventListener('change', durasi);

    function open(data) {
        var edit = !!data.url;
        f.action = $('kgAction').value = edit ? data.url : storeUrl;
        $('kgMethod').value = edit ? 'PUT' : 'POST';
        $('kgTitle').textContent = edit ? 'Edit Kegiatan' : 'Tambah Kegiatan';
        $('kgNama').value = data.nama || '';
        $('kgMulai').value = data.mulai || '';
        $('kgSelesai').value = data.selesai || '';
        $('kgKet').value = data.keterangan || '';
        var r = f.querySelector('input[name="jenis"][value="' + (data.jenis || @json($defaultJenis)) + '"]');
        if (r) r.checked = true;
        var jj = f.querySelector('input[name="jenjang"][value="' + (data.jenjang || 'semua') + '"]');
        if (jj) jj.checked = true;
        f.querySelectorAll('.alert').forEach(function (a) { a.remove(); });
        durasi();
        modal.show();
        setTimeout(function () { $('kgNama').focus(); }, 300);
    }

    document.querySelectorAll('[data-kg-add]').forEach(function (b) { b.addEventListener('click', function () { open({}); }); });
    document.querySelectorAll('[data-kg-edit]').forEach(function (b) {
        b.addEventListener('click', function () {
            open({ url: b.dataset.kgEdit, nama: b.dataset.nama, jenis: b.dataset.jenis, mulai: b.dataset.mulai, selesai: b.dataset.selesai, keterangan: b.dataset.keterangan, jenjang: b.dataset.jenjang });
        });
    });
    document.querySelectorAll('#kalAdminGrid .kal-d.pick').forEach(function (d) {
        d.addEventListener('click', function () { open({ mulai: d.dataset.date }); });
    });

    // Filter tabel per jenis
    document.querySelectorAll('.kg-filter button').forEach(function (b) {
        b.addEventListener('click', function () {
            document.querySelectorAll('.kg-filter button').forEach(function (x) { x.classList.toggle('active', x === b); });
            document.querySelectorAll('.kg-table-wrap tbody tr').forEach(function (tr) {
                tr.style.display = !b.dataset.f || tr.dataset.jenis === b.dataset.f ? '' : 'none';
            });
        });
    });

    @if ($kegErr)
        f.action = $('kgAction').value;
        durasi();
        modal.show();
    @endif
});
</script>
@endpush
@endif
