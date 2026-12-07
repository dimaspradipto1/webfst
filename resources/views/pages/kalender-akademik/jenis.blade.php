@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Keterangan Warna Kalender</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('akademik.kalender') }}">Kalender Akademik</a></li>
            <li class="breadcrumb-item active">Keterangan Warna</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i>
        <ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <form action="{{ route('akademik.kalender.jenis.simpan') }}" method="POST" id="jnForm" class="card ia-card">
            @csrf
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <h6 class="ia-sec mb-0 me-auto"><i class="bi bi-palette"></i> Daftar Keterangan</h6>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="jnAdd"><i class="bi bi-plus-lg"></i> Tambah Keterangan</button>
                </div>
                <div class="ia-help mb-3">Atur urutan dengan tombol <i class="bi bi-arrow-up"></i><i class="bi bi-arrow-down"></i>. Keterangan <strong>paling atas</strong> diprioritaskan warnanya bila satu tanggal memiliki beberapa kegiatan (mis. Libur Nasional menimpa Perkuliahan).</div>

                <div id="jnList">
                    @foreach ($items as $j)
                        <div class="jn-row" data-row>
                            <div class="jn-ord">
                                <button type="button" class="btn btn-sm btn-light" data-up title="Naik"><i class="bi bi-arrow-up"></i></button>
                                <button type="button" class="btn btn-sm btn-light" data-down title="Turun"><i class="bi bi-arrow-down"></i></button>
                            </div>
                            <input type="color" name="jenis[{{ $j->id }}][warna]" value="{{ strtolower($j->warna) }}" class="form-control form-control-color" title="Pilih warna">
                            <input type="text" name="jenis[{{ $j->id }}][nama]" value="{{ old('jenis.' . $j->id . '.nama', $j->nama) }}" maxlength="100" class="form-control" required>
                            <input type="hidden" name="jenis[{{ $j->id }}][urutan]" value="{{ $j->urutan }}" data-urutan>
                            <span class="jn-pakai {{ ($pakai[$j->kode] ?? 0) ? '' : 'nol' }}">{{ $pakai[$j->kode] ?? 0 }} kegiatan</span>
                            @if ($pakai[$j->kode] ?? 0)
                                <button type="button" class="btn btn-sm btn-light" disabled title="Masih dipakai kegiatan"><i class="bi bi-lock"></i></button>
                            @else
                                <button type="submit" form="jnDel{{ $j->id }}" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            @endif
                        </div>
                    @endforeach
                </div>
                <template id="jnTpl">
                    <div class="jn-row is-new" data-row>
                        <div class="jn-ord">
                            <button type="button" class="btn btn-sm btn-light" data-up title="Naik"><i class="bi bi-arrow-up"></i></button>
                            <button type="button" class="btn btn-sm btn-light" data-down title="Turun"><i class="bi bi-arrow-down"></i></button>
                        </div>
                        <input type="color" name="baru[__N__][warna]" value="#0e9384" class="form-control form-control-color" title="Pilih warna">
                        <input type="text" name="baru[__N__][nama]" maxlength="100" class="form-control" placeholder="Nama keterangan, mis. Dies Natalis">
                        <input type="hidden" name="baru[__N__][urutan]" value="999" data-urutan>
                        <span class="jn-pakai nol">baru</span>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-remove title="Batal"><i class="bi bi-x-lg"></i></button>
                    </div>
                </template>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('akademik.kalender') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i></a>
                <button class="btn ia-btn flex-fill"><i class="bi bi-save me-1"></i> Simpan Keterangan</button>
            </div>
        </form>
        @foreach ($items as $j)
            @unless ($pakai[$j->kode] ?? 0)
                <form id="jnDel{{ $j->id }}" action="{{ route('akademik.kalender.jenis.hapus', $j) }}" method="POST" class="d-none" data-confirm="Hapus keterangan “{{ $j->nama }}”?">
                    @csrf @method('DELETE')
                </form>
            @endunless
        @endforeach
    </div>

    <div class="col-lg-4">
        <div class="card ia-card ia-sticky">
            <div class="card-body">
                <h6 class="ia-sec"><i class="bi bi-eye"></i> Pratinjau</h6>
                <div class="d-flex flex-wrap gap-2" id="jnPreview"></div>
                <hr>
                <p class="small text-muted mb-0"><i class="bi bi-lightbulb text-warning"></i> Contoh keterangan tambahan: <em>Dies Natalis, Minggu Pengganti, Dialog Lembaga, Registrasi Biaya Pendidikan, Perkuliahan Pascasarjana</em>. Warna teks pada tanggal otomatis menyesuaikan (hitam/putih) agar tetap terbaca.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@include('pages.informasi._style')

@push('styles')
<style>
    .jn-row { display: grid; grid-template-columns: 72px 52px 1fr 100px 36px; gap: 8px; align-items: center; padding: 8px; border: 1px solid #f0f1f3; border-radius: 12px; margin-bottom: 8px; background: #fff; }
    .jn-row.is-new { border-style: dashed; border-color: #e3c6ca; background: #fffafa; }
    .jn-ord { display: flex; gap: 4px; }
    .jn-ord .btn { width: 32px; height: 32px; padding: 0; }
    .jn-row .form-control-color { width: 52px; height: 38px; padding: 4px; }
    .jn-pakai { font-size: 12px; font-weight: 700; color: #046B26; text-align: center; }
    .jn-pakai.nol { color: #98a2b3; }
    .jn-prev { display: inline-flex; align-items: center; gap: 8px; border: 1px solid #ececf1; border-radius: 999px; padding: 5px 12px 5px 6px; font-size: 12.5px; font-weight: 700; color: #344054; }
    .jn-prev i { width: 26px; height: 26px; border-radius: 7px; display: grid; place-items: center; font-style: normal; font-size: 12px; font-weight: 800; }
    @media (max-width: 575.98px) { .jn-row { grid-template-columns: 72px 52px 1fr; } .jn-pakai { display: none; } }
</style>
@endpush

@push('scripts')
<script>
(function () {
    var list = document.getElementById('jnList'), n = 0;
    function kontras(hex) {
        var c = hex.replace('#', ''), rgb = [0, 2, 4].map(function (i) { var v = parseInt(c.substr(i, 2), 16) / 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); });
        return (0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2]) > 0.45 ? '#2b2100' : '#ffffff';
    }
    function refresh() {
        var prev = document.getElementById('jnPreview'); prev.innerHTML = '';
        list.querySelectorAll('[data-row]').forEach(function (row, i) {
            row.querySelector('[data-urutan]').value = (i + 1) * 10;
            var w = row.querySelector('input[type=color]').value, nm = row.querySelector('input[type=text]').value || '(tanpa nama)';
            var el = document.createElement('span'); el.className = 'jn-prev';
            el.innerHTML = '<i style="background:' + w + ';color:' + kontras(w) + '">17</i>';
            el.appendChild(document.createTextNode(nm));
            prev.appendChild(el);
        });
    }
    document.getElementById('jnAdd').addEventListener('click', function () {
        list.insertAdjacentHTML('beforeend', document.getElementById('jnTpl').innerHTML.replace(/__N__/g, n++));
        list.lastElementChild.querySelector('input[type=text]').focus();
        refresh();
    });
    list.addEventListener('click', function (e) {
        var row = e.target.closest('[data-row]'); if (!row) return;
        if (e.target.closest('[data-up]') && row.previousElementSibling) list.insertBefore(row, row.previousElementSibling);
        else if (e.target.closest('[data-down]') && row.nextElementSibling) list.insertBefore(row.nextElementSibling, row);
        else if (e.target.closest('[data-remove]')) row.remove();
        else return;
        refresh();
    });
    list.addEventListener('input', refresh);
    document.getElementById('jnForm').addEventListener('submit', refresh);
    refresh();
})();
</script>
@endpush
