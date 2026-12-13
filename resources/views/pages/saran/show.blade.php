@extends('layouts.dashboard.template')

@section('content')
@php
    $TZ = \App\Models\KalenderAkademik::TZ;
    [$jl, $ji, $jc] = \App\Models\Saran::JENIS[$s->jenis] ?? [$s->jenis, 'bi-chat', '#475467'];
@endphp
<div class="pagetitle">
    <h1>Detail Saran</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('saran.index') }}">Saran &amp; Masukan</a></li>
            <li class="breadcrumb-item active">{{ $s->kode }}</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card ia-card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="font-monospace fw-bold fs-5 text-dark">{{ $s->kode }}</span>
                    @include('pages.saran._status', ['status' => $s->status])
                    @if ($s->lewat_sla)<span class="sr-sla"><i class="bi bi-alarm"></i> Belum ditanggapi {{ (int) $s->created_at->diffInDays(now()) }} hari</span>@endif
                    <span class="ms-auto small text-muted">Masuk {{ $s->created_at->timezone($TZ)->translatedFormat('j M Y, H:i') }} WIB</span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="sr-jenis" style="color:{{ $jc }}"><i class="bi {{ $ji }}"></i>{{ $jl }}</span>
                    <span class="ia-badge kat">{{ $s->kategori_label }}</span>
                    <span class="small text-muted"><i class="bi {{ \App\Models\Saran::TUJUAN[$s->tujuan][1] ?? 'bi-building' }} me-1"></i>{{ $s->unit }}</span>
                </div>

                <h2 class="h5 fw-bold text-dark mb-2">{{ $s->judul }}</h2>
                <div class="sr-isi">{{ $s->isi }}</div>
                @if ($s->lampiran)
                    @php $isImg = in_array(strtolower(pathinfo($s->lampiran, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true); @endphp
                    <div class="mt-3">
                        @if ($isImg)
                            <a href="{{ route('saran.lampiran', $s) }}" target="_blank"><img src="{{ route('saran.lampiran', $s) }}" alt="Lampiran" class="rounded border" style="max-height:220px;max-width:100%"></a>
                        @else
                            <a href="{{ route('saran.lampiran', $s) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-pdf me-1"></i> Buka lampiran PDF</a>
                        @endif
                    </div>
                @endif

                <h6 class="ia-sec mt-4"><i class="bi bi-person"></i> Pelapor</h6>
                @if ($s->anonim)
                    <p class="small text-muted mb-0"><i class="bi bi-incognito me-1"></i> Dikirim secara <b>anonim</b> sebagai {{ \App\Models\Saran::PELAPOR[$s->status_pelapor] ?? $s->status_pelapor }} — identitas tidak disimpan.</p>
                @else
                    <dl class="row small mb-0">
                        <dt class="col-sm-3 text-muted fw-normal">Nama</dt><dd class="col-sm-9 fw-bold text-dark">{{ $s->nama }}</dd>
                        <dt class="col-sm-3 text-muted fw-normal">Status</dt><dd class="col-sm-9">{{ \App\Models\Saran::PELAPOR[$s->status_pelapor] ?? $s->status_pelapor }}{{ $s->identitas ? ' · ' . $s->identitas : '' }}</dd>
                        @if ($s->email)<dt class="col-sm-3 text-muted fw-normal">Email</dt><dd class="col-sm-9"><a href="mailto:{{ $s->email }}?subject={{ rawurlencode('Tanggapan saran ' . $s->kode) }}">{{ $s->email }}</a></dd>@endif
                        @if ($s->no_hp)<dt class="col-sm-3 text-muted fw-normal">WhatsApp</dt><dd class="col-sm-9"><a href="https://wa.me/{{ $s->wa_nomor }}" target="_blank" class="text-success fw-bold"><i class="bi bi-whatsapp"></i> {{ $s->no_hp }}</a></dd>@endif
                    </dl>
                @endif
                <div class="small mt-2 {{ $s->izin_publik ? 'text-success' : 'text-muted' }}"><i class="bi {{ $s->izin_publik ? 'bi-globe' : 'bi-lock' }} me-1"></i>{{ $s->izin_publik ? 'Pelapor mengizinkan saran & tanggapan ditampilkan di website (tanpa identitas).' : 'Pelapor tidak mengizinkan publikasi.' }}</div>

                @if ($s->rating)
                    <h6 class="ia-sec mt-4"><i class="bi bi-star"></i> Penilaian Pelapor</h6>
                    <div class="sr-stars fs-5">@for ($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $s->rating ? '-fill' : '' }}"></i>@endfor</div>
                    @if ($s->rating_komentar)<p class="small mb-0 mt-1">"{{ $s->rating_komentar }}"</p>@endif
                @endif
            </div>
        </div>

        <div class="card ia-card">
            <div class="card-body">
                <h6 class="ia-sec"><i class="bi bi-clock-history"></i> Riwayat Penanganan</h6>
                <div class="sr-log">
                    @foreach ($s->logs as $log)
                        @php [$al, $ai] = \App\Models\SaranLog::AKSI[$log->aksi] ?? [ucfirst($log->aksi), 'bi-dot']; @endphp
                        <div>
                            <i class="bi {{ $ai }}"></i>
                            <b>{{ $al }}</b>@if ($log->keterangan) — <span class="text-muted" style="white-space:pre-line">{{ \Illuminate\Support\Str::limit($log->keterangan, 200) }}</span>@endif
                            <div class="ia-meta">{{ $log->user?->name ?? ($log->aksi === 'rating' || $log->aksi === 'dibuat' ? 'Pelapor' : 'Sistem') }} · {{ $log->created_at?->timezone($TZ)->translatedFormat('j M Y, H:i') }} WIB</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ia-sticky">
            <div class="card ia-card mb-3">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-reply"></i> Tindak Lanjut</h6>
                    <form action="{{ route('saran.update', $s) }}" method="POST">
                        @csrf @method('PATCH')
                        <label class="form-label small fw-semibold" for="balasan">Tanggapan resmi <span class="text-muted fw-normal">(dilihat pelapor)</span></label>
                        <div class="mb-2"><textarea name="balasan" id="balasan" rows="6" class="sr-tiny form-control form-control-sm @error('balasan') is-invalid @enderror" placeholder="Terima kasih atas masukannya. Kami telah ...">{{ \App\Models\Saran::keEditor(old('balasan', $s->balasan)) }}</textarea></div>
                        @if ($s->dibalas_at)<div class="ia-meta mb-2">Ditanggapi {{ $s->pembalas?->name ? 'oleh ' . $s->pembalas->name . ' · ' : '' }}{{ $s->dibalas_at->timezone($TZ)->translatedFormat('j M Y, H:i') }} WIB ({{ $s->lama_tanggap }} hari)</div>@endif

                        <div class="row g-2 mb-2">
                            <div class="col-7">
                                <label class="form-label small fw-semibold" for="status">Status</label>
                                <select name="status" id="status" class="form-select form-select-sm">
                                    @foreach (\App\Models\Saran::STATUS as $k => $st)<option value="{{ $k }}" @selected(old('status', $s->status) === $k)>{{ $st[0] }}</option>@endforeach
                                </select>
                            </div>
                            <div class="col-5">
                                <label class="form-label small fw-semibold" for="prioritas">Prioritas</label>
                                <select name="prioritas" id="prioritas" class="form-select form-select-sm">
                                    @foreach (\App\Models\Saran::PRIORITAS as $k => $v)<option value="{{ $k }}" @selected(old('prioritas', $s->prioritas) === $k)>{{ $v }}</option>@endforeach
                                </select>
                            </div>
                        </div>

                        <label class="form-label small fw-semibold" for="catatan_internal">Catatan internal <span class="text-muted fw-normal">(tidak dilihat pelapor)</span></label>
                        <div class="mb-2"><textarea name="catatan_internal" id="catatan_internal" rows="3" class="sr-tiny form-control form-control-sm" data-h="140" placeholder="Mis. sudah dikoordinasikan dengan bagian sarpras">{{ \App\Models\Saran::keEditor(old('catatan_internal', $s->catatan_internal)) }}</textarea></div>

                        @if ($penuh)
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" role="switch" name="tampil_publik" value="1" id="tampil_publik" @checked(old('tampil_publik', $s->tampil_publik)) @disabled(! $s->izin_publik)>
                                <label class="form-check-label small" for="tampil_publik">Tampilkan di halaman publik "Saran yang telah ditanggapi"</label>
                                @if (! $s->izin_publik)<div class="ia-meta">Tidak tersedia — pelapor tidak mengizinkan publikasi.</div>@endif
                            </div>
                        @endif
                        <button class="btn btn-success w-100"><i class="bi bi-check2-circle me-1"></i> Simpan Tindak Lanjut</button>
                        <div class="ia-meta mt-2">Status otomatis menjadi <b>Ditindaklanjuti</b> saat tanggapan pertama dikirim. Status <b>Selesai</b> memerlukan tanggapan.</div>
                    </form>
                </div>
            </div>

            @if ($wa || $s->email)
                <div class="card ia-card mb-3">
                    <div class="card-body">
                        <h6 class="ia-sec"><i class="bi bi-send"></i> Kabari Pelapor</h6>
                        <div class="d-grid gap-2">
                            @if ($wa)<a href="{{ $wa }}" target="_blank" class="btn btn-success"><i class="bi bi-whatsapp me-1"></i> Kirim via WhatsApp</a>@endif
                            @if ($s->email)<a href="mailto:{{ $s->email }}?subject={{ rawurlencode('Tanggapan saran ' . $s->kode . ' — FST UIS') }}&body={{ rawurlencode(($s->balasan ?: 'Saran Anda sedang kami tindak lanjuti.') . "\n\nLacak: " . route('homepage.saran.lacak', ['kode' => $s->kode])) }}" class="btn btn-outline-secondary"><i class="bi bi-envelope me-1"></i> Kirim via Email</a>@endif
                        </div>
                    </div>
                </div>
            @endif

            @if ($penuh)
                <div class="card ia-card mb-3">
                    <div class="card-body">
                        <h6 class="ia-sec"><i class="bi bi-signpost-split"></i> Disposisi</h6>
                        @if ($s->jabatan)
                            <div class="sr-pj-now">
                                <small>Saat ini ditangani</small>
                                <b>{{ $s->jabatan->nama }}</b>
                                <span>{{ $s->jabatan->users->pluck('name')->join(', ') ?: 'Belum ada akun' }}@if ($s->disposisi_at) · sejak {{ $s->disposisi_at->timezone($TZ)->translatedFormat('j M Y') }}@endif</span>
                            </div>
                        @endif
                        <form action="{{ route('saran.disposisi', $s) }}" method="POST" id="dispForm" class="lb-form">
                            @csrf @method('PATCH')
                            <label class="form-label small" for="dispJabatan">Teruskan ke jabatan</label>
                            <select name="jabatan_id" id="dispJabatan" class="form-select form-select-sm mb-1 @error('jabatan_id') is-invalid @enderror">
                                <option value="">— Ditangani pengelola (Tata Usaha) —</option>
                                @foreach ($jabatans->groupBy('grup') as $g => $list)
                                    <optgroup label="{{ \App\Models\Jabatan::GRUP[$g][0] ?? $g }}">
                                        @foreach ($list as $jb)
                                            <option value="{{ $jb->id }}" @selected((int) old('jabatan_id', $s->jabatan_id) === $jb->id) @disabled($jb->users->isEmpty() && $s->jabatan_id !== $jb->id)>
                                                {{ $jb->nama }} — {{ $jb->users->isEmpty() ? 'belum ada akun' : $jb->users->pluck('name')->join(', ') }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <div class="ia-help mb-2">Hanya jabatan yang sudah memiliki akun yang dapat dipilih. <a href="{{ route('saran.jabatan.index') }}">Kelola jabatan &amp; akun</a></div>

                            <label class="form-label small" for="dispAlasan">Instruksi / catatan disposisi</label>
                            <input type="text" name="alasan" id="dispAlasan" maxlength="300" class="form-control form-control-sm mb-2" placeholder="Mis. Mohon ditindaklanjuti dan dilaporkan" value="{{ old('alasan') }}">

                            <details class="sr-unit-edit" @if ($errors->has('layanan_id') || $errors->has('sarana_id')) open @endif>
                                <summary>Koreksi unit tujuan <span class="text-muted">({{ $s->unit }})</span></summary>
                                <div class="pt-2">
                                    <select name="tujuan" id="dispTujuan" class="form-select form-select-sm mb-2">
                                        @foreach (\App\Models\Saran::TUJUAN as $k => $t)<option value="{{ $k }}" @selected(old('tujuan', $s->tujuan) === $k)>{{ $t[0] }}</option>@endforeach
                                    </select>
                                    <select name="layanan_id" class="form-select form-select-sm mb-2" data-for="prodi">
                                        <option value="">— Pilih program studi —</option>
                                        @foreach ($prodi as $p)<option value="{{ $p->id }}" @selected((int) old('layanan_id', $s->layanan_id) === $p->id)>{{ $p->judul }}</option>@endforeach
                                    </select>
                                    <select name="sarana_id" class="form-select form-select-sm mb-2" data-for="lab">
                                        <option value="">— Pilih laboratorium —</option>
                                        @foreach ($labs as $l)<option value="{{ $l->id }}" @selected((int) old('sarana_id', $s->sarana_id) === $l->id)>{{ $l->nama }}</option>@endforeach
                                    </select>
                                </div>
                            </details>
                            <button class="btn ia-btn btn-sm w-100 mt-2"><i class="bi bi-send me-1"></i> Simpan Disposisi</button>
                        </form>
                    </div>
                </div>
            @elseif ($s->jabatan)
                <div class="card ia-card mb-3">
                    <div class="card-body">
                        <h6 class="ia-sec"><i class="bi bi-signpost-split"></i> Disposisi</h6>
                        <div class="sr-pj-now mb-0">
                            <small>Didisposisikan kepada</small>
                            <b>{{ $s->jabatan->nama }}</b>
                            @if ($s->disposisi_at)<span>{{ $s->disposisi_at->timezone($TZ)->translatedFormat('j M Y, H:i') }} WIB</span>@endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="d-flex gap-2">
                <a href="{{ route('saran.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i></a>
                @if (auth()->user()->isAdmin())
                    <form action="{{ route('saran.destroy', $s) }}" method="POST" class="ms-auto" data-confirm="Hapus saran {{ $s->kode }} secara permanen? Data rekap juga akan berkurang.">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Editor ringkas untuk tanggapan & catatan; disimpan sebagai teks polos (tanpa tag HTML)
(function () {
    if (!window.tinymce) return;
    document.querySelectorAll('textarea.sr-tiny').forEach(function (el) {
        tinymce.init({
            target: el, height: parseInt(el.dataset.h || 230, 10), menubar: false, branding: false, promotion: false, statusbar: false,
            plugins: 'lists autolink link', toolbar: 'undo redo | bold italic | bullist numlist | link | removeformat',
            paste_as_text: true, placeholder: el.getAttribute('placeholder'),
            content_style: 'body { font-family: Nunito, Arial, sans-serif; font-size: 14px; line-height: 1.6; }'
        });
    });
})();
(function () {
    var t = document.getElementById('dispTujuan');
    if (!t) return;
    function sync() { document.querySelectorAll('#dispForm [data-for]').forEach(function (el) { el.classList.toggle('d-none', el.dataset.for !== t.value); }); }
    t.addEventListener('change', sync); sync();
})();
</script>
@endpush

@include('pages.saran._style')
