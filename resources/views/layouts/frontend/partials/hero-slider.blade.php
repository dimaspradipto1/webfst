{{--
  Hero Slider FST (multi transisi).
  Param: $slides (koleksi Banner), opsional $sliderId, $effect, $interval, $speed
--}}
@php
  $sliderId = $sliderId ?? 'fstHero';
  $effect   = $effect   ?? ($themeSetting->hero_slider_effect ?? 'slide');
  $interval = $interval ?? ($themeSetting->hero_slider_interval ?? 5000);
  $speed    = $speed    ?? ($themeSetting->hero_slider_speed ?? 900);
  $slides   = collect($slides ?? [])->filter(fn ($b) => !empty($b->url) || !empty($b->gambar))->values();
@endphp

<div class="fst-hero" id="{{ $sliderId }}" data-effect="{{ $effect }}" data-interval="{{ (int) $interval }}" data-speed="{{ (int) $speed }}"
     role="region" aria-roledescription="carousel" aria-label="Banner Fakultas Sains dan Teknologi">
  <div class="fst-hero-stage">
    @forelse($slides as $banner)
      @php $imgUrl = asset('storage/' . ($banner->url ?? $banner->gambar)); @endphp
      <div class="fst-hero-slide {{ $loop->first ? 'is-active' : '' }}" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} dari {{ $slides->count() }}">
        <div class="fst-hero-backdrop" style="background-image: url('{{ $imgUrl }}');"></div>
        <img src="{{ $imgUrl }}" alt="{{ $banner->judul ?? 'Banner Fakultas Sains dan Teknologi' }}" class="fst-hero-img"
             {{ $loop->first ? 'fetchpriority=high' : 'loading=lazy' }} decoding="async" draggable="false">
      </div>
    @empty
      <div class="fst-hero-slide is-active">
        <div class="d-flex align-items-center justify-content-center h-100 text-center text-white px-3" style="background: var(--uis-purple, #9f1521);">
          <div>
            <i class="bi bi-images" style="font-size: 44px; color: var(--uis-yellow, #fed802);"></i>
            <p class="mt-2 mb-0" style="font-size: 14px; opacity: .85;">Banner dapat diunggah melalui menu Admin <strong>Konten Beranda ➔ Banner</strong>.</p>
          </div>
        </div>
      </div>
    @endforelse
  </div>

  @if($slides->count() > 1)
    <button type="button" class="fst-hero-nav prev" aria-label="Banner sebelumnya"><i class="bi bi-chevron-left"></i></button>
    <button type="button" class="fst-hero-nav next" aria-label="Banner berikutnya"><i class="bi bi-chevron-right"></i></button>
    <div class="fst-hero-dots">
      @foreach($slides as $banner)
        <button type="button" class="fst-hero-dot {{ $loop->first ? 'is-active' : '' }}" aria-label="Tampilkan banner {{ $loop->iteration }}"></button>
      @endforeach
    </div>
  @endif
</div>
