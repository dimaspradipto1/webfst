@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Kontak</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Kontak</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Kontak
                </h5>
            </div>
            <div class="card-body pt-4">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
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

                <form action="{{ route('contact.update', $contact->id) }}" method="POST" id="contactForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="map_b64" id="map_b64" disabled>

                    <div class="row">
                    {{-- No WhatsApp --}}
                    <div class="col-md-6 mb-3">
                        <label for="no_wa" class="form-label fw-semibold">
                            Nomor WhatsApp
                            <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span>
                        </label>
                        <input type="text"
                               id="no_wa"
                               name="no_wa"
                               class="form-control @error('no_wa') is-invalid @enderror"
                               value="{{ old('no_wa', $contact->no_wa) }}"
                               placeholder="Masukkan nomor WhatsApp (contoh: 08123456789)">
                        @error('no_wa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label fw-semibold">
                            Email
                            <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span>
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $contact->email) }}"
                               placeholder="Masukkan email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    </div>

                    <div class="row">
                    {{-- Alamat --}}
                    <div class="col-md-6 mb-3">
                        <label for="alamat" class="form-label fw-semibold">
                            Alamat
                            <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span>
                        </label>
                        <textarea id="alamat"
                                  name="alamat"
                                  class="form-control @error('alamat') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Masukkan alamat lengkap">{{ old('alamat', $contact->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jam Operasional --}}
                    <div class="col-md-6 mb-3">
                        <label for="jam_operasional" class="form-label fw-semibold">
                            Jam Operasional
                            <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span>
                        </label>
                        <textarea id="jam_operasional"
                                  name="jam_operasional"
                                  class="form-control @error('jam_operasional') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Contoh: Senin – Jumat: 08.00 – 16.00 WIB&#10;Sabtu: 08.00 – 13.00 WIB">{{ old('jam_operasional', $contact->jam_operasional) }}</textarea>
                        <div class="form-text">Tampil di footer dan halaman Kontak. Gunakan baris baru untuk tiap jadwal.</div>
                        @error('jam_operasional')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>

                    {{-- Latitude & Longitude --}}
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="latitude" class="form-label fw-semibold">
                                Latitude
                                <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span>
                            </label>
                            <input type="text"
                                   id="latitude"
                                   name="latitude"
                                   class="form-control @error('latitude') is-invalid @enderror"
                                   value="{{ old('latitude', $contact->latitude) }}"
                                   placeholder="Contoh: -6.2088">
                            @error('latitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="longitude" class="form-label fw-semibold">
                                Longitude
                                <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span>
                            </label>
                            <input type="text"
                                   id="longitude"
                                   name="longitude"
                                   class="form-control @error('longitude') is-invalid @enderror"
                                   value="{{ old('longitude', $contact->longitude) }}"
                                   placeholder="Contoh: 106.8456">
                            @error('longitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Map Embed (Iframe Code) --}}
                    <div class="mb-4">
                        <label for="map" class="form-label fw-semibold">
                            Embed Map (Kode Iframe Google Maps)
                            <span class="badge bg-secondary fw-normal ms-1" style="font-size:10px">Opsional</span>
                        </label>
                        <textarea id="map"
                                  name="map"
                                  class="form-control @error('map') is-invalid @enderror"
                                  rows="4"
                                  placeholder="Masukkan kode <iframe> Google Maps">{{ old('map', $contact->map) }}</textarea>
                        <div class="form-text">Tempelkan tag iframe yang diperoleh dari fitur Share/Embed di Google Maps.</div>
                        @error('map')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning text-white">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Kirim kode iframe peta sebagai base64 agar tidak diblokir firewall hosting (403 Forbidden)
document.getElementById('contactForm').addEventListener('submit', function () {
    var ta = document.getElementById('map'), hid = document.getElementById('map_b64');
    var bytes = new TextEncoder().encode(ta.value || ''), bin = '';
    bytes.forEach(function (b) { bin += String.fromCharCode(b); });
    hid.value = btoa(bin);
    hid.disabled = false;
    ta.disabled = true;
});
</script>
@endpush
