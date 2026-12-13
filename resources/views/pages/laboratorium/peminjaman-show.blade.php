@extends('layouts.dashboard.template')

@php
    $p = $peminjaman;
    $lab = $p->sarana;
    $pesan = [
        'disetujui' => "Halo {$p->nama}, pengajuan peminjaman {$lab->nama} dengan kode {$p->kode} pada {$p->waktu} telah DISETUJUI. Mohon hadir tepat waktu dan mematuhi tata tertib laboratorium. Terima kasih.",
        'ditolak' => "Halo {$p->nama}, mohon maaf pengajuan peminjaman {$lab->nama} dengan kode {$p->kode} pada {$p->waktu} TIDAK DAPAT DISETUJUI." . ($p->catatan_admin ? " Alasan: {$p->catatan_admin}" : ''),
        'menunggu' => "Halo {$p->nama}, kami dari {$lab->nama} FST UIS terkait pengajuan peminjaman kode {$p->kode} pada {$p->waktu}.",
    ];
    $waText = $pesan[$p->status] ?? $pesan['menunggu'];
    $waText .= "\n\nCek status: " . route('homepage.lab.cek', ['kode' => $p->kode]);
@endphp

@section('content')
<div class="pagetitle">
    <h1>Detail Peminjaman</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('lab.peminjaman') }}">Peminjaman</a></li>
            <li class="breadcrumb-item active">{{ $p->kode }}</li>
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
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="font-monospace fw-bold fs-5 text-dark">{{ $p->kode }}</span>
                    @include('pages.laboratorium._status', ['status' => $p->status])
                    <span class="ms-auto small text-muted">Diajukan {{ $p->created_at->timezone(\App\Models\KalenderAkademik::TZ)->translatedFormat('j M Y, H:i') }} WIB</span>
                </div>

                @if ($bentrok)
                    <div class="alert alert-warning small py-2"><i class="bi bi-exclamation-triangle-fill me-1"></i><b>Perhatian:</b> {{ $bentrok }}</div>
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="ia-sec"><i class="bi bi-calendar-event"></i> Waktu &amp; Tempat</h6>
                        <dl class="small mb-0">
                            <dt class="text-muted fw-normal">Laboratorium</dt><dd class="fw-bold text-dark"><i class="bi {{ $lab->icon ?: 'bi-cpu' }} me-1"></i>{{ $lab->nama }}</dd>
                            <dt class="text-muted fw-normal">Tanggal</dt><dd class="fw-bold text-dark">{{ $p->tanggal->translatedFormat('l, j F Y') }}</dd>
                            <dt class="text-muted fw-normal">Jam</dt><dd class="fw-bold text-dark">{{ $p->jam }} WIB</dd>
                            <dt class="text-muted fw-normal">Jumlah peserta</dt><dd class="fw-bold text-dark">{{ $p->jumlah_peserta }} orang{{ $lab->kapasitas ? ' (kapasitas ' . $lab->kapasitas . ')' : '' }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <h6 class="ia-sec"><i class="bi bi-person"></i> Pemohon</h6>
                        <dl class="small mb-0">
                            <dt class="text-muted fw-normal">Nama</dt><dd class="fw-bold text-dark">{{ $p->nama }}</dd>
                            <dt class="text-muted fw-normal">{{ \App\Models\LabPeminjaman::JENIS[$p->jenis_pemohon] ?? $p->jenis_pemohon }}</dt><dd class="fw-bold text-dark">{{ $p->identitas }}{{ $p->prodi ? ' · ' . $p->prodi : '' }}</dd>
                            <dt class="text-muted fw-normal">Kontak</dt>
                            <dd><a href="https://wa.me/{{ $p->wa_nomor }}" target="_blank" class="fw-bold text-success"><i class="bi bi-whatsapp"></i> {{ $p->no_hp }}</a>
                                @if ($p->email)<br><a href="mailto:{{ $p->email }}">{{ $p->email }}</a>@endif</dd>
                        </dl>
                    </div>
                    <div class="col-12">
                        <h6 class="ia-sec"><i class="bi bi-card-text"></i> Keperluan</h6>
                        <p class="small mb-0" style="white-space:pre-line">{{ $p->keperluan }}</p>
                    </div>
                    @if ($p->catatan_admin)
                        <div class="col-12">
                            <h6 class="ia-sec"><i class="bi bi-chat-left-text"></i> Catatan Pengelola</h6>
                            <p class="small mb-0" style="white-space:pre-line">{{ $p->catatan_admin }}</p>
                            @if ($p->diproses_at)<div class="ia-meta mt-1">Diproses {{ $p->pemroses?->name ? 'oleh ' . $p->pemroses->name . ' · ' : '' }}{{ $p->diproses_at->timezone(\App\Models\KalenderAkademik::TZ)->translatedFormat('j M Y, H:i') }} WIB</div>@endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card ia-card">
            <div class="card-body">
                <h6 class="ia-sec"><i class="bi bi-clock-history"></i> Pemakaian Lab pada {{ $p->tanggal->translatedFormat('l, j F Y') }}</h6>
                @php
                    $baris = $jadwalHariItu->map(fn ($j) => ['jam' => $j->jam, 'nm' => 'Praktikum ' . $j->mata_kuliah . ($j->kelas ? ' (' . $j->kelas . ')' : ''), 'st' => 'praktikum'])
                        ->merge($lainHariItu->map(fn ($x) => ['jam' => $x->jam, 'nm' => $x->nama . ' — ' . \Illuminate\Support\Str::limit($x->keperluan, 50), 'st' => $x->status, 'url' => route('lab.peminjaman.show', $x)]))
                        ->push(['jam' => $p->jam, 'nm' => 'Pengajuan ini', 'st' => 'ini'])
                        ->sortBy('jam')->values();
                @endphp
                @foreach ($baris as $b)
                    <div class="d-flex gap-3 align-items-center py-2 border-bottom small {{ $b['st'] === 'ini' ? 'fw-bold' : '' }}">
                        <span class="font-monospace" style="width:110px">{{ $b['jam'] }}</span>
                        <span class="flex-fill">@isset($b['url'])<a href="{{ $b['url'] }}">{{ $b['nm'] }}</a>@else{{ $b['nm'] }}@endisset</span>
                        @if ($b['st'] === 'praktikum')<span class="lb-st" style="background:#eef2f6;color:#475467">Jadwal praktikum</span>
                        @elseif ($b['st'] === 'ini')<span class="lb-st" style="background:#fbeef0;color:#9f1521">Pengajuan ini</span>
                        @else @include('pages.laboratorium._status', ['status' => $b['st']]) @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ia-sticky">
            <div class="card ia-card mb-3">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-check2-square"></i> Proses Pengajuan</h6>
                    <form action="{{ route('lab.peminjaman.status', $p) }}" method="POST" id="stForm">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" id="stVal">
                        <label class="form-label small fw-semibold" for="catatan_admin">Catatan untuk pemohon</label>
                        <textarea name="catatan_admin" id="catatan_admin" rows="3" maxlength="1000" class="form-control form-control-sm mb-2 @error('catatan_admin') is-invalid @enderror" placeholder="Wajib diisi bila menolak (alasan). Opsional untuk persetujuan, mis. ambil kunci di ruang laboran.">{{ old('catatan_admin', $p->catatan_admin) }}</textarea>
                        <div class="d-grid gap-2">
                            @if ($p->status === 'menunggu')
                                <button type="submit" class="btn btn-success" data-st="disetujui"><i class="bi bi-check-circle me-1"></i> Setujui</button>
                                <button type="submit" class="btn btn-outline-danger" data-st="ditolak"><i class="bi bi-x-circle me-1"></i> Tolak</button>
                            @elseif ($p->status === 'disetujui')
                                <button type="submit" class="btn btn-primary" data-st="selesai"><i class="bi bi-flag me-1"></i> Tandai Selesai</button>
                                <button type="submit" class="btn btn-outline-secondary" data-st="dibatalkan"><i class="bi bi-slash-circle me-1"></i> Batalkan</button>
                            @else
                                <button type="submit" class="btn btn-outline-secondary" data-st="menunggu"><i class="bi bi-arrow-counterclockwise me-1"></i> Kembalikan ke Menunggu</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
            <div class="card ia-card mb-3">
                <div class="card-body">
                    <h6 class="ia-sec"><i class="bi bi-whatsapp"></i> Kabari Pemohon</h6>
                    <p class="small text-muted mb-2">Kirim pemberitahuan status melalui WhatsApp (pesan otomatis terisi).</p>
                    <a href="https://wa.me/{{ $p->wa_nomor }}?text={{ rawurlencode($waText) }}" target="_blank" class="btn btn-success w-100"><i class="bi bi-whatsapp me-1"></i> Kirim via WhatsApp</a>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('lab.peminjaman') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i></a>
                <form action="{{ route('lab.peminjaman.destroy', $p) }}" method="POST" class="ms-auto" data-confirm="Hapus data peminjaman {{ $p->kode }} secara permanen?">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@include('pages.laboratorium._style')

@push('scripts')
<script>
document.querySelectorAll('#stForm [data-st]').forEach(function (b) {
    b.addEventListener('click', function () { document.getElementById('stVal').value = b.dataset.st; });
});
</script>
@endpush
