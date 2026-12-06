@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div>
        <h1>Kelola Halaman: {{ $layanan->judul }}</h1>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('layanan.index') }}">Program Studi</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($layanan->judul, 40) }}</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('homepage.layanan.detail', $layanan->slug ?: $layanan->id) }}" target="_blank" class="btn btn-outline-primary btn-sm px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Publik
        </a>
        <a href="{{ route('layanan.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-list-ul me-1"></i> Semua Program Studi
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Periksa kembali data Anda:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form action="{{ route('layanan.update-detail', $layanan->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="hidden" name="active_tab" id="prodiActiveTab" value="{{ request('tab') }}">

    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-white border-bottom pt-3 pb-0">
            <ul class="nav nav-tabs card-header-tabs" id="prodiEditorTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-profil" type="button" role="tab">
                        <i class="bi bi-building me-1"></i> 1. Profil & Layanan Kami
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-kaprodi" type="button" role="tab">
                        <i class="bi bi-person-badge me-1"></i> 2. Kaprodi & Visi Misi
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-info" type="button" role="tab">
                        <i class="bi bi-file-earmark-text me-1"></i> 3. Pengumuman, E-Pedoman & E-Surat
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-fasilitas" type="button" role="tab">
                        <i class="bi bi-building-gear me-1"></i> 4. Keunggulan & Fasilitas
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-kurikulum" type="button" role="tab">
                        <i class="bi bi-journal-bookmark me-1"></i> 5. Kurikulum ({{ $jumlahKurikulum }} MK)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-banner" type="button" role="tab">
                        <i class="bi bi-images me-1"></i> 6. Banner Hero ({{ count($layanan->hero_banners ?? []) }})
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body pt-4">
            <div class="tab-content">

                {{-- TAB 1: PROFIL SINGKAT & LAYANAN KAMI --}}
                <div class="tab-pane fade show active" id="tab-profil" role="tabpanel">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-building me-1"></i> 1. Profil Singkat Program Studi</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Nama Program Studi <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" value="{{ old('judul', $layanan->judul) }}" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Badge / Dasar Hukum</label>
                            <input type="text" name="dasar_hukum" class="form-control" value="{{ old('dasar_hukum', $layanan->dasar_hukum) }}" placeholder="Contoh: Terakreditasi Baik Sekali — BAN-PT / LAM INFOKOM">
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Profil Program Studi</label>
                            <textarea id="deskripsi" name="deskripsi" rows="8" class="form-control tinymce-editor" placeholder="Tuliskan deskripsi profil resmi Program Studi ini...">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                            <div class="form-text text-muted">Deskripsi profil program studi dalam satu narasi utuh yang ditampilkan di halaman publik program studi (mendukung format bold, italic, paragraf, dan daftar).</div>
                        </div>

                        <div class="col-12">
                            <div class="card bg-light border-0 p-3 rounded-3">
                                <h6 class="fw-bold text-dark mb-3">
                                    <i class="bi bi-image-fill me-2 text-primary"></i>Foto Profil / Gedung Program Studi
                                </h6>
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-7">
                                        <label class="form-label fw-semibold small">Upload Foto Profil / Gedung (JPG, PNG, WebP — Maksimal 20 MB)</label>
                                        <input type="file" name="gambar_banner" id="inputGambarBanner" class="form-control" accept="image/jpeg,image/png,image/webp" data-preview-target="previewGambarBanner">
                                        <div class="form-text small text-muted">Ditampilkan di samping deskripsi profil pada bagian atas halaman Program Studi.</div>
                                    </div>
                                    <div class="col-md-5">
                                        <div id="previewGambarBanner" class="rounded-3 border bg-white text-center overflow-hidden shadow-sm d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                            @if($layanan->gambar_banner)
                                                <img src="{{ asset('storage/' . $layanan->gambar_banner) }}" alt="Foto Prodi" class="w-100" style="max-height: 170px; object-fit: cover;">
                                            @else
                                                <div class="text-muted py-4 small">
                                                    <i class="bi bi-image fs-4 d-block mb-1"></i>Belum ada foto diunggah
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="fw-bold text-primary mb-0"><i class="bi bi-grid-3x3-gap-fill me-1"></i> Grid "LAYANAN KAMI" (8 Menu Cepat Prodi)</h6>
                            <small class="text-muted">Ditampilkan sebagai 2 baris × 4 kolom kotak shortcut di bawah profil singkat.</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddLayananKami">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Item
                        </button>
                    </div>

                    <div class="row g-3" id="layananKamiContainer">
                        @foreach($layananKami as $i => $lk)
                            <div class="col-md-6 layanan-kami-row">
                                <div class="p-3 border rounded-3 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary">Item #{{ $i + 1 }}</span>
                                        <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row"><i class="bi bi-trash"></i></button>
                                    </div>
                                    <input type="hidden" name="layanan_kami[{{ $i }}][icon]" value="{{ $lk['icon'] ?? 'bi-grid-fill' }}">
                                    <input type="hidden" name="layanan_kami[{{ $i }}][existing_image]" value="{{ $lk['image'] ?? '' }}">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-12">
                                            <label class="form-label small mb-1">Nama Layanan</label>
                                            <input type="text" name="layanan_kami[{{ $i }}][label]" class="form-control form-control-sm" value="{{ $lk['label'] ?? '' }}" placeholder="SIAKAD / Kurikulum">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small mb-1">Link URL</label>
                                            <input type="text" name="layanan_kami[{{ $i }}][url]" class="form-control form-control-sm" value="{{ $lk['url'] ?? '#' }}" placeholder="https://... atau #kurikulum-prodi">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small mb-1">Upload Gambar / Ikon Layanan (JPG, PNG, WebP — Maks 20 MB)</label>
                                            <div class="d-flex align-items-center gap-2">
                                                @if(!empty($lk['image']))
                                                    <img src="{{ asset('storage/' . $lk['image']) }}" alt="{{ $lk['label'] ?? 'Icon' }}" class="rounded border bg-white p-1 flex-shrink-0" style="width: 40px; height: 40px; object-fit: contain;">
                                                @endif
                                                <input type="file" name="layanan_kami_images[{{ $i }}]" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- TAB 2: KAPRODI & VISI MISI TUJUAN --}}
                <div class="tab-pane fade" id="tab-kaprodi" role="tabpanel">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-person-badge-fill me-1"></i> Sambutan Ketua Program Studi (Kaprodi)</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Foto Kaprodi</label>
                            <div id="previewFotoKaprodi" class="rounded-3 border bg-light text-center overflow-hidden shadow-sm d-flex align-items-center justify-content-center mb-2" style="width: 180px; height: 220px;">
                                @if($layanan->foto_kaprodi)
                                    <img src="{{ asset('storage/' . $layanan->foto_kaprodi) }}" alt="Foto Kaprodi" class="w-100 h-100" style="object-fit: cover;">
                                @else
                                    <div class="text-muted p-3 small">
                                        <i class="bi bi-person-bounding-box fs-1 d-block mb-1 text-secondary"></i>
                                        Preview Foto Kaprodi
                                    </div>
                                @endif
                            </div>
                            <input type="file" name="foto_kaprodi" id="inputFotoKaprodi" class="form-control" accept="image/jpeg,image/png,image/webp" data-preview-target="previewFotoKaprodi">
                            <div class="form-text small">Format JPG/PNG/WebP (Potret 3:4). Maks 20 MB. Preview tampil otomatis saat memilih file.</div>
                        </div>
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label fw-semibold">Nama Lengkap & Gelar Kaprodi</label>
                                    <input type="text" name="nama_kaprodi" class="form-control" value="{{ old('nama_kaprodi', $layanan->nama_kaprodi) }}" placeholder="Contoh: Dr. Ns. Nama Kaprodi, M.Kes.">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold">Jabatan</label>
                                    <input type="text" name="jabatan_kaprodi" class="form-control" value="{{ old('jabatan_kaprodi', $layanan->jabatan_kaprodi ?? 'Ketua Program Studi') }}" placeholder="Ketua Program Studi">
                                </div>
                                <div class="col-12">
                                    <label for="sambutan_kaprodi" class="form-label fw-semibold">Sambutan Singkat Kaprodi</label>
                                    <textarea id="sambutan_kaprodi" name="sambutan_kaprodi" rows="6" class="form-control tinymce-editor" placeholder="Tuliskan sambutan singkat Ketua Program Studi...">{{ old('sambutan_kaprodi', $layanan->sambutan_kaprodi) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-bullseye me-1"></i> Tab Visi, Misi, Tujuan & Profil Lulusan</h6>
                    <div class="row g-4">
                        <div class="col-12">
                            <label for="visi_prodi" class="form-label fw-semibold">Visi Program Studi</label>
                            <textarea id="visi_prodi" name="visi" rows="5" class="form-control tinymce-editor" placeholder="Tuliskan Visi Program Studi...">{{ old('visi', $layanan->visi) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label for="misi_prodi" class="form-label fw-semibold">Misi Program Studi</label>
                            <textarea id="misi_prodi" name="misi" rows="6" class="form-control tinymce-editor" placeholder="Tuliskan Misi Program Studi...">{{ old('misi', $layanan->misi) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label for="tujuan_prodi" class="form-label fw-semibold">Tujuan Program Studi</label>
                            <textarea id="tujuan_prodi" name="tujuan" rows="6" class="form-control tinymce-editor" placeholder="Tuliskan Tujuan Program Studi...">{{ old('tujuan', $layanan->tujuan) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label for="profil_lulusan_prodi" class="form-label fw-semibold">Profil Lulusan & Capaian Pembelajaran <small class="text-muted">(tampil di bawah tab Visi/Misi/Tujuan)</small></label>
                            <textarea id="profil_lulusan_prodi" name="profil_lulusan" rows="6" class="form-control tinymce-editor" placeholder="Tuliskan Profil Lulusan & Capaian Pembelajaran...">{{ old('profil_lulusan', $layanan->profil_lulusan) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- TAB 3: PENGUMUMAN, E-PEDOMAN & E-SURAT (SIDEBAR KANAN) --}}
                <div class="tab-pane fade" id="tab-info" role="tabpanel">
                    {{-- A. PENGUMUMAN --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="fw-bold text-primary mb-0"><i class="bi bi-megaphone-fill me-1"></i> 1. Pengumuman Prodi</h6>
                            <small class="text-muted">Jika dikosongkan, otomatis menampilkan pengumuman terbaru dari Berita kategori Pengumuman.</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddPengumuman">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Pengumuman
                        </button>
                    </div>

                    <div class="row g-3 mb-4" id="pengumumanContainer">
                        @foreach($pengumumanItems as $pi => $pg)
                            <div class="col-md-6 pengumuman-row">
                                <div class="p-3 border rounded-3 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary">Pengumuman #{{ $pi + 1 }}</span>
                                        <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row"><i class="bi bi-trash"></i></button>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Judul Pengumuman</label>
                                        <input type="text" name="pengumuman_items[{{ $pi }}][judul]" class="form-control form-control-sm" value="{{ $pg['judul'] ?? '' }}" placeholder="Contoh: Pengumuman UTS (Mahasiswa) T.A 2026/2027 Gasal">
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-5">
                                            <label class="form-label small mb-1">Tanggal</label>
                                            <input type="text" name="pengumuman_items[{{ $pi }}][tanggal]" class="form-control form-control-sm" value="{{ $pg['tanggal'] ?? '' }}" placeholder="17 Oktober 2026">
                                        </div>
                                        <div class="col-7">
                                            <label class="form-label small mb-1">Link Detail / File (opsional)</label>
                                            <input type="text" name="pengumuman_items[{{ $pi }}][url]" class="form-control form-control-sm" value="{{ $pg['url'] ?? '#' }}" placeholder="https://... atau #">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-4">

                    {{-- B. E-PEDOMAN DAN PANDUAN --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="fw-bold text-primary mb-0"><i class="bi bi-file-earmark-pdf-fill me-1"></i> 2. E-Pedoman dan Panduan</h6>
                            <small class="text-muted">Ditampilkan sebagai daftar accordion bertanda (+) di sidebar kanan halaman Prodi. Bisa upload PDF (maks 20 MB) atau link eksternal.</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddEpedoman">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Pedoman
                        </button>
                    </div>

                    <div class="row g-3 mb-4" id="epedomanContainer">
                        @foreach($epedomanItems as $ei => $ep)
                            <div class="col-md-6 epedoman-row">
                                <div class="p-3 border rounded-3 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-secondary">Pedoman #{{ $ei + 1 }}</span>
                                        <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row"><i class="bi bi-trash"></i></button>
                                    </div>
                                    <input type="hidden" name="epedoman_items[{{ $ei }}][existing_file]" value="{{ $ep['file'] ?? '' }}">
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Judul Pedoman / Panduan</label>
                                        <input type="text" name="epedoman_items[{{ $ei }}][judul]" class="form-control form-control-sm" value="{{ $ep['judul'] ?? '' }}" placeholder="Contoh: Pedoman Akademik FST">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Deskripsi Singkat (tampil saat diklik)</label>
                                        <textarea name="epedoman_items[{{ $ei }}][deskripsi]" rows="2" class="form-control form-control-sm">{{ $ep['deskripsi'] ?? '' }}</textarea>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label small mb-1">Upload File (PDF/DOC, maks 20 MB)</label>
                                            <input type="file" name="epedoman_files[{{ $ei }}]" class="form-control form-control-sm" accept=".pdf,.doc,.docx">
                                            @if(!empty($ep['file']))
                                                <small class="text-success d-block mt-1"><i class="bi bi-check-circle me-1"></i>File terunggah</small>
                                            @endif
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small mb-1">Atau Link URL / Google Drive</label>
                                            <input type="text" name="epedoman_items[{{ $ei }}][url]" class="form-control form-control-sm" value="{{ $ep['url'] ?? '' }}" placeholder="https://...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-4">

                    {{-- C. E-SURAT --}}
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-envelope-paper-fill me-1"></i> 3. E-Surat</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Judul Seksi E-Surat</label>
                            <input type="text" name="esurat_judul" class="form-control" value="{{ old('esurat_judul', $layanan->esurat_judul ?? 'E-Surat') }}" placeholder="E-Surat">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Teks Tombol</label>
                            <input type="text" name="esurat_button_text" class="form-control" value="{{ old('esurat_button_text', $layanan->esurat_button_text ?? 'Klik Disini >') }}" placeholder="Klik Disini >">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Link URL E-Surat</label>
                            <input type="text" name="esurat_url" class="form-control" value="{{ old('esurat_url', $layanan->esurat_url ?? '/kontak') }}" placeholder="https://... atau /kontak">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi E-Surat</label>
                            <textarea name="esurat_deskripsi" rows="3" class="form-control" placeholder="Bagi mahasiswa Fakultas Sains dan Teknologi yang ingin mengajukan surat izin penelitian untuk Kerja Praktek (KP) serta pengajuan Judul Skripsi, silakan mengklik tautan di bawah ini.">{{ old('esurat_deskripsi', $layanan->esurat_deskripsi ?? 'Bagi mahasiswa Fakultas Sains dan Teknologi yang ingin mengajukan surat izin penelitian untuk Kerja Praktek (KP) serta pengajuan Judul Skripsi, silakan mengklik tautan di bawah ini.') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- TAB 4: STRIP KEUNGGULAN, CTA & FASILITAS --}}
                <div class="tab-pane fade" id="tab-fasilitas" role="tabpanel">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-stars me-1"></i> Strip 3 Keunggulan & Box CTA</h6>
                    <div class="row g-3 mb-3">
                        @for($k = 0; $k < 3; $k++)
                            @php $ks = $keunggulanStrip[$k] ?? ['icon' => 'bi-award-fill', 'judul' => '', 'subjudul' => '']; @endphp
                            <div class="col-md-4">
                                <div class="p-3 border rounded-3 bg-light">
                                    <div class="fw-bold small text-primary mb-2">Kartu Keunggulan #{{ $k + 1 }}</div>
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Icon (bi-...)</label>
                                        <input type="text" name="keunggulan_strip[{{ $k }}][icon]" class="form-control form-control-sm" value="{{ $ks['icon'] ?? 'bi-award-fill' }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Judul</label>
                                        <input type="text" name="keunggulan_strip[{{ $k }}][judul]" class="form-control form-control-sm" value="{{ $ks['judul'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label class="form-label small mb-1">Subjudul</label>
                                        <input type="text" name="keunggulan_strip[{{ $k }}][subjudul]" class="form-control form-control-sm" value="{{ $ks['subjudul'] ?? '' }}">
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Judul Box CTA</label>
                            <input type="text" name="cta_judul" class="form-control" value="{{ old('cta_judul', $layanan->cta_judul ?? 'Tertarik Bergabung Bersama Kami?') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Teks Tombol CTA</label>
                            <input type="text" name="cta_button_text" class="form-control" value="{{ old('cta_button_text', $layanan->cta_button_text ?? 'Daftar Sekarang') }}">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">URL Tombol CTA</label>
                            <input type="text" name="cta_button_url" class="form-control" value="{{ old('cta_button_url', $layanan->cta_button_url ?? '/kontak') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Box CTA</label>
                            <input type="text" name="cta_deskripsi" class="form-control" value="{{ old('cta_deskripsi', $layanan->cta_deskripsi ?? 'Mulai langkah karir profesional Anda di Fakultas Sains dan Teknologi.') }}">
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="fw-bold text-primary mb-0"><i class="bi bi-building-check me-1"></i> Fasilitas & Laboratorium Program Studi</h6>
                            <small class="text-muted">Tampil dengan tab vertikal interaktif di kiri dan foto fasilitas di kanan.</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddFasilitas">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Fasilitas
                        </button>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Judul Section Fasilitas</label>
                            <input type="text" name="fasilitas_judul" class="form-control" value="{{ old('fasilitas_judul', $layanan->fasilitas_judul ?? 'Tumbuh Bersama, Terhubung Lebih Erat, dan Berkembang Dalam Kebersamaan.') }}">
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Deskripsi Section Fasilitas</label>
                            <textarea name="fasilitas_deskripsi" rows="2" class="form-control">{{ old('fasilitas_deskripsi', $layanan->fasilitas_deskripsi ?? 'Berbagai fasilitas praktikum, laboratorium modern, dan ruang belajar disiapkan untuk menunjang kompetensi mahasiswa secara optimal.') }}</textarea>
                        </div>
                    </div>

                    <div class="row g-3" id="fasilitasContainer">
                        @foreach($fasilitasItems as $fi => $fas)
                            @php
                                $fasFotos = !empty($fas['fotos']) && is_array($fas['fotos'])
                                    ? $fas['fotos']
                                    : (!empty($fas['foto']) ? [$fas['foto']] : []);
                            @endphp
                            <div class="col-md-6 fasilitas-row">
                                <div class="p-3 border rounded-3 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-secondary">Fasilitas #{{ $fi + 1 }}</span>
                                        <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row"><i class="bi bi-trash"></i></button>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Nama Fasilitas / Lab</label>
                                        <input type="text" name="fasilitas_items[{{ $fi }}][nama]" class="form-control form-control-sm" value="{{ $fas['nama'] ?? '' }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small mb-1">Deskripsi Singkat</label>
                                        <textarea name="fasilitas_items[{{ $fi }}][deskripsi]" rows="2" class="form-control form-control-sm">{{ $fas['deskripsi'] ?? '' }}</textarea>
                                    </div>
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <label class="form-label small mb-0 fw-semibold">Foto Fasilitas (Bisa Pilih Banyak / Maks 20 MB)</label>
                                            <span class="badge bg-primary" style="font-size: 10px;">Multi Upload</span>
                                        </div>
                                        @if(!empty($fasFotos))
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                @foreach($fasFotos as $fPath)
                                                    <div class="position-relative border rounded bg-white p-1" style="width: 86px;">
                                                        <input type="hidden" name="fasilitas_items[{{ $fi }}][existing_fotos][]" value="{{ $fPath }}">
                                                        <img src="{{ asset('storage/' . $fPath) }}" alt="Foto Fasilitas" class="rounded w-100" style="height: 58px; object-fit: cover;">
                                                        <label class="d-flex align-items-center gap-1 mt-1 mb-0 text-danger" style="font-size: 10px; cursor: pointer;">
                                                            <input type="checkbox" name="fasilitas_items[{{ $fi }}][delete_fotos][]" value="{{ $fPath }}"> Hapus
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                        <input type="file" name="fasilitas_fotos[{{ $fi }}][]" class="form-control form-control-sm fasilitas-multi-input" accept="image/jpeg,image/png,image/webp" multiple>
                                        <div class="fasilitas-new-preview d-flex flex-wrap gap-2 mt-2"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- TAB 6: BANNER HERO PRODI --}}
                @php $heroBanners = collect($layanan->hero_banners ?? [])->sortBy('urutan')->values(); @endphp
                <div class="tab-pane fade" id="tab-banner" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h6 class="fw-bold text-primary mb-0"><i class="bi bi-images me-1"></i> Banner Hero {{ $layanan->judul }}</h6>
                            <small class="text-muted">Slider gambar besar di bagian paling atas halaman publik Program Studi (efek transisi sama seperti Banner Hero beranda). Ukuran ideal <strong>1920 × 780 px</strong>.</small>
                        </div>
                        @if(!empty($layanan->slug))
                            <a href="{{ route('homepage.layanan.detail', $layanan->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Prodi</a>
                        @endif
                    </div>

                    {{-- Model transisi + pratinjau (sama seperti Banner Hero beranda) --}}
                    @php
                        $prodiFx = old('hero_effect', $layanan->hero_effect ?: ($theme->hero_slider_effect ?? 'slide'));
                        $prodiInterval = old('hero_interval', $layanan->hero_interval ?: ($theme->hero_slider_interval ?? 5000));
                        $prodiSpeed = old('hero_speed', $layanan->hero_speed ?: ($theme->hero_slider_speed ?? 900));
                        $previewSlides = $heroBanners->filter(fn ($b) => ($b['aktif'] ?? true) && !empty($b['gambar']))
                            ->map(fn ($b) => (object) ['url' => $b['gambar'], 'judul' => $b['judul'] ?? $layanan->judul])->values();
                    @endphp
                    <div class="card border-0 bg-light rounded-3 p-3 mb-4">
                        <h6 class="fw-bold mb-1"><i class="bi bi-magic me-1 text-primary"></i> Model Transisi Slider</h6>
                        <small class="text-muted d-block mb-3">Pilih efek pergantian banner untuk prodi ini. Pratinjau langsung berubah sebelum disimpan.</small>
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="hero-fx-grid">
                                    @foreach($heroEffects as $fxKey => $fx)
                                        <label class="hero-fx-card">
                                            <input type="radio" name="hero_effect" value="{{ $fxKey }}" {{ $prodiFx === $fxKey ? 'checked' : '' }}>
                                            <span class="hero-fx-body">
                                                <i class="bi {{ $fx['icon'] }}"></i>
                                                <strong>{{ $fx['label'] }}</strong>
                                                <small>{{ $fx['desc'] }}</small>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="row g-3 mt-1">
                                    <div class="col-sm-6">
                                        <label class="form-label fw-semibold small mb-1">Durasi Tampil per Banner</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="hero_interval" id="prodiFxInterval" class="form-control" min="2000" max="20000" step="500" value="{{ $prodiInterval }}">
                                            <span class="input-group-text">ms</span>
                                        </div>
                                        <small class="text-muted">5000 ms = 5 detik</small>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label fw-semibold small mb-1">Kecepatan Transisi</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="hero_speed" id="prodiFxSpeed" class="form-control" min="200" max="3000" step="100" value="{{ $prodiSpeed }}">
                                            <span class="input-group-text">ms</span>
                                        </div>
                                        <small class="text-muted">Disarankan 700–1200 ms</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="fw-semibold small text-muted"><i class="bi bi-eye me-1"></i> Pratinjau Langsung</span>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-secondary" id="prodiFxPrev" title="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
                                        <button type="button" class="btn btn-outline-secondary" id="prodiFxNext" title="Berikutnya"><i class="bi bi-chevron-right"></i></button>
                                    </div>
                                </div>
                                <div class="rounded-3 overflow-hidden shadow-sm border">
                                    @include('layouts.frontend.partials.hero-slider', [
                                        'slides' => $previewSlides,
                                        'sliderId' => 'prodiFxPreview',
                                        'effect' => $prodiFx,
                                        'interval' => $prodiInterval,
                                        'speed' => $prodiSpeed,
                                    ])
                                </div>
                                @if($previewSlides->count() < 2)
                                    <div class="alert alert-warning small mt-2 mb-0 py-2">
                                        <i class="bi bi-exclamation-triangle me-1"></i> Tambahkan minimal 2 banner aktif agar transisi terlihat.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 p-3 rounded-3 mb-4">
                        <label class="form-label fw-semibold small mb-1"><i class="bi bi-cloud-arrow-up-fill me-1 text-primary"></i> Unggah Banner Baru (bisa pilih beberapa sekaligus — JPG, PNG, WebP, maks. 20 MB / file)</label>
                        <input type="file" name="hero_banner_baru[]" id="inputHeroBannerBaru" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
                        <div id="previewHeroBannerBaru" class="row g-2 mt-1"></div>
                        <div class="form-text small">Banner baru ditambahkan di urutan terakhir setelah tombol <strong>Simpan</strong> ditekan.</div>
                    </div>

                    @if($heroBanners->isEmpty())
                        <div class="text-center text-muted border rounded-3 py-5">
                            <i class="bi bi-image fs-1 d-block mb-2"></i>
                            Belum ada banner hero. Halaman prodi menampilkan judul program studi tanpa slider.
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($heroBanners as $hi => $hb)
                                <div class="col-md-6 col-xl-4">
                                    <div class="card h-100 border shadow-sm rounded-3 overflow-hidden hero-banner-item">
                                        <div class="position-relative bg-dark" style="aspect-ratio: 1920 / 780;">
                                            <img src="{{ asset('storage/' . $hb['gambar']) }}" alt="Banner {{ $hi + 1 }}" class="w-100 h-100" style="object-fit: cover;">
                                            <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2">Slide {{ $hi + 1 }}</span>
                                        </div>
                                        <div class="card-body p-3">
                                            <input type="hidden" name="hero_banners[{{ $hi }}][gambar]" value="{{ $hb['gambar'] }}">
                                            <div class="row g-2">
                                                <div class="col-8">
                                                    <label class="form-label small fw-semibold mb-1">Judul / Alt Teks</label>
                                                    <input type="text" name="hero_banners[{{ $hi }}][judul]" class="form-control form-control-sm" value="{{ $hb['judul'] ?? '' }}" maxlength="255">
                                                </div>
                                                <div class="col-4">
                                                    <label class="form-label small fw-semibold mb-1">Urutan</label>
                                                    <input type="number" name="hero_banners[{{ $hi }}][urutan]" class="form-control form-control-sm" value="{{ $hb['urutan'] ?? $hi + 1 }}" min="0">
                                                </div>
                                            </div>
                                            <div class="form-check form-switch mt-2">
                                                <input class="form-check-input" type="checkbox" name="hero_banners[{{ $hi }}][aktif]" value="1" id="heroAktif{{ $hi }}" {{ ($hb['aktif'] ?? true) ? 'checked' : '' }}>
                                                <label class="form-check-label small fw-semibold" for="heroAktif{{ $hi }}">Aktif (tampil di slider)</label>
                                            </div>
                                            <div class="form-check mt-1">
                                                <input class="form-check-input hero-banner-del" type="checkbox" name="hero_banners[{{ $hi }}][hapus]" value="1" id="heroDel{{ $hi }}">
                                                <label class="form-check-label small text-danger" for="heroDel{{ $hi }}"><i class="bi bi-trash me-1"></i>Hapus banner ini saat disimpan</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan Banner Hero</button>
                    </div>
                </div>

                {{-- TAB 5: KURIKULUM PRODI --}}
                <div class="tab-pane fade" id="tab-kurikulum" role="tabpanel">
                    @php
                        $kurikulumReturnUrl = route('layanan.edit-detail', $layanan->id) . '?tab=kurikulum';
                    @endphp
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h6 class="fw-bold text-primary mb-0"><i class="bi bi-journal-bookmark-fill me-1"></i> Daftar Mata Kuliah {{ $layanan->judul }}</h6>
                            <small class="text-muted">Otomatis tersinkronisasi dengan menu <strong>Akademik → Kurikulum Program Studi</strong> ({{ $jumlahKurikulum }} mata kuliah aktif).</small>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('kurikulum.create', ['layanan_id' => $layanan->id, 'return_to' => $kurikulumReturnUrl]) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Mata Kuliah
                            </a>
                            <a href="{{ route('kurikulum.index') }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square me-1"></i> Kelola Semua Kurikulum
                            </a>
                        </div>
                    </div>

                    @if(isset($prodiCourses) && $prodiCourses->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">No</th>
                                        <th>Kode MK</th>
                                        <th>Nama Mata Kuliah</th>
                                        <th class="text-center">Semester</th>
                                        <th class="text-center">SKS</th>
                                        <th class="text-center">Kategori</th>
                                        <th class="text-center" style="width: 110px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($prodiCourses as $idx => $mk)
                                        <tr>
                                            <td class="text-center">{{ $idx + 1 }}</td>
                                            <td class="font-monospace fw-semibold">{{ $mk->kode_mk }}</td>
                                            <td>{{ $mk->nama_mk }}</td>
                                            <td class="text-center">{{ $mk->semester }}</td>
                                            <td class="text-center">{{ $mk->sks }}</td>
                                            <td class="text-center"><span class="badge bg-light text-dark border">{{ $mk->kategori ?? 'Wajib' }}</span></td>
                                            <td class="text-center">
                                                <a href="{{ route('kurikulum.edit', ['kurikulum' => $mk->id, 'return_to' => $kurikulumReturnUrl]) }}" class="btn btn-sm btn-warning py-0 px-2" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger py-0 px-2 btn-delete-prodi-mk" data-mk-id="{{ $mk->id }}" data-mk-name="{{ $mk->nama_mk }}" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 rounded-4 bg-light border text-center">
                            <i class="bi bi-journal-x fs-1 text-muted mb-2 d-block"></i>
                            <h6 class="fw-bold mb-1">Belum Ada Mata Kuliah untuk {{ $layanan->judul }}</h6>
                            <p class="text-muted small mb-3">Klik tombol <strong>Tambah Mata Kuliah</strong> di atas agar otomatis tampil di halaman publik.</p>
                        </div>
                    @endif
                </div>

            </div>
        </div>

        <div class="card-footer bg-white py-3 d-flex justify-content-between align-items-center">
            <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Perubahan akan langsung tampil di halaman publik Program Studi.</small>
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                <i class="bi bi-save me-1"></i> Simpan Perubahan Halaman Prodi
            </button>
        </div>
    </div>
</form>

<form id="deleteProdiMkForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
    <input type="hidden" name="return_to" value="{{ route('layanan.edit-detail', $layanan->id) }}?tab=kurikulum">
</form>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/hero-slider.css') }}?v={{ filemtime(public_path('frontend/css/hero-slider.css')) }}">
<style>
    .hero-fx-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; }
    .hero-fx-card { cursor: pointer; margin: 0; }
    .hero-fx-card input { position: absolute; opacity: 0; pointer-events: none; }
    .hero-fx-body { display: flex; flex-direction: column; gap: 3px; height: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 12px; background: #fff; transition: border-color .2s, box-shadow .2s, transform .2s; }
    .hero-fx-body i { font-size: 20px; color: var(--admin-primary, #9f1521); }
    .hero-fx-body strong { font-size: 13.5px; }
    .hero-fx-body small { font-size: 11.5px; color: #6c757d; line-height: 1.35; }
    .hero-fx-card:hover .hero-fx-body { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(0,0,0,.06); }
    .hero-fx-card input:checked + .hero-fx-body { border-color: var(--admin-primary, #9f1521); background: #fdf4f5; box-shadow: 0 0 0 3px rgba(159,21,33,.12); }
    #prodiFxPreview .fst-hero-stage { max-height: 300px; }
</style>
@endpush

@push('scripts')
<script src="{{ asset('frontend/js/hero-slider.js') }}?v={{ filemtime(public_path('frontend/js/hero-slider.js')) }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Auto-open tab from query string (?tab=kurikulum, etc.)
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab');
    if (activeTab) {
        const tabBtn = document.querySelector('#prodiEditorTabs button[data-bs-target="#tab-' + activeTab + '"]');
        if (tabBtn && window.bootstrap && window.bootstrap.Tab) {
            new window.bootstrap.Tab(tabBtn).show();
        }
    }

    // Ingat tab aktif agar setelah simpan kembali ke tab yang sama
    document.querySelectorAll('#prodiEditorTabs button[data-bs-toggle="tab"]').forEach(function (btn) {
        btn.addEventListener('shown.bs.tab', function () {
            document.getElementById('prodiActiveTab').value = btn.getAttribute('data-bs-target').replace('#tab-', '');
        });
    });

    // Pratinjau langsung model transisi prodi
    const fxEl = document.getElementById('prodiFxPreview');
    if (fxEl && window.FstHero) {
        window.FstHero.init(fxEl.parentNode);
        const hero = fxEl.fstHero;
        if (hero) {
            document.querySelectorAll('input[name="hero_effect"]').forEach(function (r) {
                r.addEventListener('change', function () { hero.setEffect(this.value); hero.next(); });
            });
            document.getElementById('prodiFxInterval').addEventListener('input', function () { hero.setInterval(parseInt(this.value, 10) || 5000); });
            document.getElementById('prodiFxSpeed').addEventListener('input', function () { hero.setSpeed(parseInt(this.value, 10) || 900); });
            document.getElementById('prodiFxPrev').addEventListener('click', function () { hero.prev(); });
            document.getElementById('prodiFxNext').addEventListener('click', function () { hero.next(); });
            // slider di tab tersembunyi: hitung ulang saat tab Banner dibuka
            const bt = document.querySelector('#prodiEditorTabs button[data-bs-target="#tab-banner"]');
            if (bt) bt.addEventListener('shown.bs.tab', function () { window.dispatchEvent(new Event('resize')); });
        }
    }

    // Pratinjau banner hero baru
    const heroInput = document.getElementById('inputHeroBannerBaru');
    if (heroInput) {
        heroInput.addEventListener('change', function () {
            const box = document.getElementById('previewHeroBannerBaru');
            box.innerHTML = '';
            Array.from(heroInput.files).forEach(function (f) {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-3';
                const img = document.createElement('img');
                img.className = 'w-100 rounded-2 border';
                img.style.cssText = 'aspect-ratio:1920/780;object-fit:cover;';
                img.src = URL.createObjectURL(f);
                col.appendChild(img);
                box.appendChild(col);
            });
        });
    }
    // Tandai kartu banner yang akan dihapus
    document.querySelectorAll('.hero-banner-del').forEach(function (cb) {
        cb.addEventListener('change', function () {
            cb.closest('.hero-banner-item').style.opacity = cb.checked ? '.45' : '';
        });
    });

    // SweetAlert2 delete for Mata Kuliah right from Tab 5
    document.addEventListener('click', function (e) {
        const delBtn = e.target.closest('.btn-delete-prodi-mk');
        if (!delBtn) return;
        const mkId = delBtn.getAttribute('data-mk-id');
        const mkName = delBtn.getAttribute('data-mk-name') || 'matakuliah ini';
        const form = document.getElementById('deleteProdiMkForm');
        if (!form || !mkId) return;

        Swal.fire({
            title: 'Hapus "' + mkName + '"?',
            text: 'Data matakuliah yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-trash-fill me-1"></i> Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(function (result) {
            if (result.isConfirmed) {
                form.action = "{{ url('admin-kurikulum') }}/" + mkId;
                form.dataset.swalConfirmed = 'true';
                HTMLFormElement.prototype.submit.call(form);
            }
        });
    });
    let lkIndex = {{ count($layananKami) }};
    let fasIndex = {{ count($fasilitasItems) }};
    let pgIndex = {{ count($pengumumanItems) }};
    let epIndex = {{ count($epedomanItems) }};

    document.getElementById('btnAddPengumuman')?.addEventListener('click', function () {
        const container = document.getElementById('pengumumanContainer');
        const idx = pgIndex++;
        const col = document.createElement('div');
        col.className = 'col-md-6 pengumuman-row';
        col.innerHTML = `
            <div class="p-3 border rounded-3 bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-primary">Pengumuman Baru</span>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row"><i class="bi bi-trash"></i></button>
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Judul Pengumuman</label>
                    <input type="text" name="pengumuman_items[${idx}][judul]" class="form-control form-control-sm" placeholder="Judul pengumuman...">
                </div>
                <div class="row g-2">
                    <div class="col-5">
                        <label class="form-label small mb-1">Tanggal</label>
                        <input type="text" name="pengumuman_items[${idx}][tanggal]" class="form-control form-control-sm" placeholder="17 Oktober 2026">
                    </div>
                    <div class="col-7">
                        <label class="form-label small mb-1">Link Detail / File</label>
                        <input type="text" name="pengumuman_items[${idx}][url]" class="form-control form-control-sm" value="#">
                    </div>
                </div>
            </div>`;
        container.appendChild(col);
    });

    document.getElementById('btnAddEpedoman')?.addEventListener('click', function () {
        const container = document.getElementById('epedomanContainer');
        const idx = epIndex++;
        const col = document.createElement('div');
        col.className = 'col-md-6 epedoman-row';
        col.innerHTML = `
            <div class="p-3 border rounded-3 bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-secondary">Pedoman Baru</span>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row"><i class="bi bi-trash"></i></button>
                </div>
                <input type="hidden" name="epedoman_items[${idx}][existing_file]" value="">
                <div class="mb-2">
                    <label class="form-label small mb-1">Judul Pedoman / Panduan</label>
                    <input type="text" name="epedoman_items[${idx}][judul]" class="form-control form-control-sm" placeholder="Nama pedoman / panduan...">
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Deskripsi Singkat</label>
                    <textarea name="epedoman_items[${idx}][deskripsi]" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small mb-1">Upload File (PDF/DOC, maks 20 MB)</label>
                        <input type="file" name="epedoman_files[${idx}]" class="form-control form-control-sm" accept=".pdf,.doc,.docx">
                    </div>
                    <div class="col-6">
                        <label class="form-label small mb-1">Atau Link URL / Google Drive</label>
                        <input type="text" name="epedoman_items[${idx}][url]" class="form-control form-control-sm" placeholder="https://...">
                    </div>
                </div>
            </div>`;
        container.appendChild(col);
    });

    document.getElementById('btnAddLayananKami')?.addEventListener('click', function () {
        const container = document.getElementById('layananKamiContainer');
        const idx = lkIndex++;
        const col = document.createElement('div');
        col.className = 'col-md-6 layanan-kami-row';
        col.innerHTML = `
            <div class="p-3 border rounded-3 bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-primary">Item Baru</span>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row"><i class="bi bi-trash"></i></button>
                </div>
                <input type="hidden" name="layanan_kami[${idx}][icon]" value="bi-grid-fill">
                <input type="hidden" name="layanan_kami[${idx}][existing_image]" value="">
                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label small mb-1">Nama Layanan</label>
                        <input type="text" name="layanan_kami[${idx}][label]" class="form-control form-control-sm" placeholder="Nama layanan...">
                    </div>
                    <div class="col-12">
                        <label class="form-label small mb-1">Link URL</label>
                        <input type="text" name="layanan_kami[${idx}][url]" class="form-control form-control-sm" value="#">
                    </div>
                    <div class="col-12">
                        <label class="form-label small mb-1">Upload Gambar / Ikon Layanan (Maks 20 MB)</label>
                        <input type="file" name="layanan_kami_images[${idx}]" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                    </div>
                </div>
            </div>`;
        container.appendChild(col);
    });

    document.getElementById('btnAddFasilitas')?.addEventListener('click', function () {
        const container = document.getElementById('fasilitasContainer');
        const idx = fasIndex++;
        const col = document.createElement('div');
        col.className = 'col-md-6 fasilitas-row';
        col.innerHTML = `
            <div class="p-3 border rounded-3 bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-secondary">Fasilitas Baru</span>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row"><i class="bi bi-trash"></i></button>
                </div>
                <input type="hidden" name="fasilitas_items[${idx}][existing_foto]" value="">
                <div class="mb-2">
                    <label class="form-label small mb-1">Nama Fasilitas / Lab</label>
                    <input type="text" name="fasilitas_items[${idx}][nama]" class="form-control form-control-sm" placeholder="Nama fasilitas...">
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Deskripsi Singkat</label>
                    <textarea name="fasilitas_items[${idx}][deskripsi]" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small mb-0 fw-semibold">Foto Fasilitas (Bisa Pilih Banyak / Maks 20 MB)</label>
                        <span class="badge bg-primary" style="font-size: 10px;">Multi Upload</span>
                    </div>
                    <input type="file" name="fasilitas_fotos[${idx}][]" class="form-control form-control-sm fasilitas-multi-input" accept="image/jpeg,image/png,image/webp" multiple>
                    <div class="fasilitas-new-preview d-flex flex-wrap gap-2 mt-2"></div>
                </div>
            </div>`;
        container.appendChild(col);
    });

    document.addEventListener('change', function (e) {
        const input = e.target;
        if (!input || input.type !== 'file') return;

        // Multi-preview for Fasilitas images
        if (input.classList.contains('fasilitas-multi-input')) {
            const previewWrap = input.parentElement?.querySelector('.fasilitas-new-preview');
            if (!previewWrap) return;
            previewWrap.innerHTML = '';
            Array.from(input.files || []).forEach(function (file) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    const img = document.createElement('img');
                    img.src = ev.target.result;
                    img.className = 'rounded border shadow-sm';
                    img.style.width = '78px';
                    img.style.height = '58px';
                    img.style.objectFit = 'cover';
                    previewWrap.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
            return;
        }

        const targetId = input.getAttribute('data-preview-target');
        if (!targetId) return;
        const box = document.getElementById(targetId);
        if (!box || !input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = function (ev) {
            box.innerHTML = `<img src="${ev.target.result}" alt="Preview" class="w-100 h-100" style="object-fit: cover; max-height: 220px;">`;
        };
        reader.readAsDataURL(input.files[0]);
    });

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-remove-row');
        if (btn) {
            const row = btn.closest('.layanan-kami-row, .fasilitas-row, .pengumuman-row, .epedoman-row');
            if (row) row.remove();
        }
    });
});
</script>
@endpush
