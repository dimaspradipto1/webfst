@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Struktur Organisasi</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Struktur Organisasi</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold text-primary">
                    <i class="bi bi-diagram-3 me-2"></i>Unggah Struktur Organisasi (PNG)
                </h5>
            </div>
            <div class="card-body pt-4">
                <form action="{{ route('struktur-organisasi.store') }}" method="POST" enctype="multipart/form-data" id="strukturForm">
                    @csrf
                    <input type="hidden" name="struktur_b64" id="struktur_b64" disabled>
                    
                    <div class="mb-4">
                        <label for="url_struktur" class="form-label fw-bold">Pilih Gambar Struktur Organisasi</label>
                        <input class="form-control @error('url_struktur') is-invalid @enderror" type="file" id="url_struktur" name="url_struktur" accept="image/png,image/jpeg,image/webp">
                        <div class="form-text text-muted">Format: <strong>PNG</strong> (disarankan), JPG, atau WebP. Maks. <strong>20 MB</strong>. Gunakan resolusi tinggi (lebar ≥ 3840 px / 4K) agar tetap tajam saat diperbesar di website.</div>
                        @error('url_struktur')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="strukturPrev" class="mt-3 d-none">
                            <div class="small fw-semibold text-muted mb-1">Gambar yang akan diunggah:</div>
                            <img alt="" class="img-fluid rounded border" style="max-height:220px">
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-primary" id="strukturSubmit">
                            <i class="bi bi-cloud-upload me-1"></i> Simpan Gambar
                        </button>

                        @if(isset($struktur) && $struktur->url_struktur)
                            <button type="button" class="btn btn-danger" onclick="Swal.fire({title: 'Hapus Struktur Organisasi?', text: 'Gambar struktur organisasi akan dihapus permanen!', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d', confirmButtonText: '<i class=\'bi bi-trash me-1\'></i> Ya, Hapus', cancelButtonText: 'Batal', reverseButtons: true, customClass: { popup: 'rounded-4 shadow-lg border-0', confirmButton: 'px-4 py-2 rounded-3 fw-semibold', cancelButton: 'px-4 py-2 rounded-3 fw-semibold' }}).then((result) => { if(result.isConfirmed) { document.getElementById('delete-form').submit(); } })">
                                <i class="bi bi-trash me-1"></i> Hapus Gambar
                            </button>
                        @endif
                    </div>
                </form>

                @if(isset($struktur) && $struktur->url_struktur)
                    <form id="delete-form" action="{{ route('struktur-organisasi.destroy', $struktur->id) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-eye me-2"></i>Pratinjau Struktur Organisasi
                </h5>
            </div>
            <div class="card-body pt-4 text-center">
                @if(isset($struktur) && $struktur->url_struktur)
                    <div class="bg-light p-3 rounded border text-center d-inline-block w-100">
                        <img src="{{ asset($struktur->url_struktur) }}" alt="Struktur Organisasi" class="img-fluid rounded border shadow-sm" style="max-height: 450px;">
                    </div>
                    <div class="mt-2 text-muted small">Path: <code>{{ $struktur->url_struktur }}</code></div>
                @else
                    <div class="py-5 text-center text-muted">
                        <i class="bi bi-image fs-1 d-block mb-3 text-secondary"></i>
                        <span>Belum ada gambar struktur organisasi yang diunggah. Tampilan di halaman utama/Tentang Kami akan tetap kosong.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Gambar dibersihkan (metadata dibuang) lewat canvas lalu dikirim sebagai base64
// agar tidak diblokir firewall hosting (403 Forbidden / ModSecurity).
(function () {
    var form = document.getElementById('strukturForm');
    if (!form) return;
    var input = document.getElementById('url_struktur');
    var hidden = document.getElementById('struktur_b64');
    var btn = document.getElementById('strukturSubmit');
    var prev = document.getElementById('strukturPrev');
    var MAX_SIDE = 8000, sending = false; // jaga resolusi tinggi (4K+) agar zoom tetap tajam

    input.addEventListener('change', function () {
        var f = input.files && input.files[0];
        if (!f) { prev.classList.add('d-none'); return; }
        prev.querySelector('img').src = URL.createObjectURL(f);
        prev.classList.remove('d-none');
    });

    function toBase64(file) {
        return new Promise(function (resolve, reject) {
            var img = new Image();
            img.onload = function () {
                var w = img.naturalWidth, h = img.naturalHeight, k = Math.min(1, MAX_SIDE / Math.max(w, h));
                var c = document.createElement('canvas');
                c.width = Math.round(w * k); c.height = Math.round(h * k);
                var ctx = c.getContext('2d');
                var isPng = file.type === 'image/png';
                if (!isPng) { ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, c.width, c.height); }
                ctx.drawImage(img, 0, 0, c.width, c.height);
                var url = c.toDataURL(isPng ? 'image/png' : 'image/jpeg', 0.92);
                URL.revokeObjectURL(img.src);
                resolve(url.split(',')[1]);
            };
            img.onerror = reject;
            img.src = URL.createObjectURL(file);
        });
    }

    form.addEventListener('submit', function (e) {
        if (sending) return;
        var f = input.files && input.files[0];
        if (!f) return; // biarkan validasi server menampilkan pesan
        e.preventDefault();
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengunggah...';
        toBase64(f).then(function (b64) {
            hidden.value = b64;
            hidden.disabled = false;
            input.disabled = true;
        }).catch(function () {
            // gagal diproses di browser: kirim file apa adanya
        }).finally(function () {
            sending = true;
            form.submit();
        });
    });
})();
</script>
@endpush
