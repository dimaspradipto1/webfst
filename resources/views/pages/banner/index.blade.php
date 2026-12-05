@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Banner</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Banner</li>
        </ol>
    </nav>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header py-3">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-magic me-2 text-primary"></i>Model Transisi Slider Hero Beranda</h5>
        <small class="text-muted">Pilih efek pergantian banner. Pratinjau di bawah langsung berubah sebelum disimpan.</small>
    </div>
    <div class="card-body pt-3">
        <form action="{{ route('banner.slider-setting') }}" method="POST" id="heroFxForm">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="hero-fx-grid">
                        @foreach($effects as $key => $fx)
                            <label class="hero-fx-card">
                                <input type="radio" name="hero_slider_effect" value="{{ $key }}" {{ old('hero_slider_effect', $theme->hero_slider_effect ?? 'slide') === $key ? 'checked' : '' }}>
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
                            <label class="form-label fw-semibold mb-1">Durasi Tampil per Banner</label>
                            <div class="input-group">
                                <input type="number" name="hero_slider_interval" id="heroFxInterval" class="form-control" min="2000" max="20000" step="500" value="{{ old('hero_slider_interval', $theme->hero_slider_interval ?? 5000) }}">
                                <span class="input-group-text">ms</span>
                            </div>
                            <small class="text-muted">5000 ms = 5 detik</small>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold mb-1">Kecepatan Transisi</label>
                            <div class="input-group">
                                <input type="number" name="hero_slider_speed" id="heroFxSpeed" class="form-control" min="200" max="3000" step="100" value="{{ old('hero_slider_speed', $theme->hero_slider_speed ?? 900) }}">
                                <span class="input-group-text">ms</span>
                            </div>
                            <small class="text-muted">Disarankan 700–1200 ms</small>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i> Simpan Model Transisi</button>
                        <a href="{{ url('/') }}#hero-banner" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i> Lihat Beranda</a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold small text-muted"><i class="bi bi-eye me-1"></i> Pratinjau Langsung</span>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary" id="heroFxPrev" title="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
                            <button type="button" class="btn btn-outline-secondary" id="heroFxNext" title="Berikutnya"><i class="bi bi-chevron-right"></i></button>
                        </div>
                    </div>
                    <div class="rounded-3 overflow-hidden shadow-sm border">
                        @include('layouts.frontend.partials.hero-slider', [
                            'slides' => $previewBanners,
                            'sliderId' => 'heroFxPreview',
                            'effect' => $theme->hero_slider_effect ?? 'slide',
                            'interval' => $theme->hero_slider_interval ?? 5000,
                            'speed' => $theme->hero_slider_speed ?? 900,
                        ])
                    </div>
                    @if($previewBanners->count() < 2)
                        <div class="alert alert-warning small mt-2 mb-0 py-2">
                            <i class="bi bi-exclamation-triangle me-1"></i> Tambahkan minimal 2 banner aktif agar transisi terlihat.
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between py-3">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-image me-2 text-primary"></i>Daftar Banner Slider
        </h5>
        <a href="{{ route('banner.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Banner
        </a>
    </div>
    <div class="card-body pt-3">
        <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>
            <strong>Tips:</strong> Ukuran gambar ideal <strong>1920 × 780 px</strong>. Format: JPG, PNG, WebP.
            Atur <strong>Urutan</strong> untuk menentukan posisi tampilan di slider homepage.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <div class="table-responsive">
            {{ $dataTable->table([
                'class' => 'table table-striped table-bordered align-middle',
                'style' => 'width:100%',
            ]) }}
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/hero-slider.css') }}?v={{ filemtime(public_path('frontend/css/hero-slider.css')) }}">
<style>
    .hero-fx-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; }
    .hero-fx-card { cursor: pointer; margin: 0; }
    .hero-fx-card input { position: absolute; opacity: 0; pointer-events: none; }
    .hero-fx-body {
        display: flex; flex-direction: column; gap: 3px; height: 100%;
        padding: 12px; border: 2px solid #e9ecef; border-radius: 12px; background: #fff;
        transition: border-color .2s, box-shadow .2s, transform .2s;
    }
    .hero-fx-body i { font-size: 20px; color: var(--admin-primary, #9f1521); }
    .hero-fx-body strong { font-size: 13.5px; }
    .hero-fx-body small { font-size: 11.5px; color: #6c757d; line-height: 1.35; }
    .hero-fx-card:hover .hero-fx-body { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(0,0,0,.06); }
    .hero-fx-card input:checked + .hero-fx-body { border-color: var(--admin-primary, #9f1521); background: #fdf4f5; box-shadow: 0 0 0 3px rgba(159,21,33,.12); }
    .hero-fx-card input:focus-visible + .hero-fx-body { outline: 2px solid var(--admin-primary, #9f1521); outline-offset: 2px; }
    #heroFxPreview .fst-hero-stage { max-height: 340px; }
</style>
@endpush

@push('scripts')
<script src="{{ asset('frontend/js/hero-slider.js') }}?v={{ filemtime(public_path('frontend/js/hero-slider.js')) }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var el = document.getElementById('heroFxPreview');
        if (!el) return;
        window.FstHero.init(el.parentNode);
        var hero = el.fstHero;
        document.querySelectorAll('#heroFxForm input[name="hero_slider_effect"]').forEach(function (r) {
            r.addEventListener('change', function () { hero.setEffect(this.value); hero.next(); });
        });
        document.getElementById('heroFxInterval').addEventListener('input', function () { hero.setInterval(parseInt(this.value, 10) || 5000); });
        document.getElementById('heroFxSpeed').addEventListener('input', function () { hero.setSpeed(parseInt(this.value, 10) || 900); });
        document.getElementById('heroFxPrev').addEventListener('click', function () { hero.prev(); });
        document.getElementById('heroFxNext').addEventListener('click', function () { hero.next(); });
    });
</script>
    @if(app()->environment('production'))
        {!! str_replace('http:', 'https:', $dataTable->scripts()) !!}
    @else
        {!! $dataTable->scripts() !!}
    @endif
@endpush
