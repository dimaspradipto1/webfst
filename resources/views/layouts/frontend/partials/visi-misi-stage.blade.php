{{--
  Panel Visi • Misi • Tujuan • Sasaran (konsep label kuning + kotak gelap di atas maroon).
  Params: $sections = [tipe => ['label','icon','items' => [string,...]]], $compact (bool), $intro (bool)
--}}
@php
  $compact = $compact ?? false;
  $intro = $intro ?? true;
@endphp
<div class="vmx-stage {{ $compact ? 'vmx-compact' : '' }}" @if($compact) id="vmxPreview" @endif>
  <div class="vmx-wrap">
    @if($intro)
      <div class="vmx-intro" data-aos="fade-up">
        <h2>Arah &amp; Landasan <em>Fakultas Sains dan Teknologi</em></h2>
        <p>Komitmen yang mengarahkan setiap langkah Tri Dharma Perguruan Tinggi di Fakultas Sains dan Teknologi Universitas Ibnu Sina.</p>
        <nav class="vmx-nav" aria-label="Navigasi Visi Misi">
          @foreach($sections as $tipe => $sec)
            @if(count($sec['items']))
              <a href="#vmx-{{ $tipe }}"><i class="bi {{ $sec['icon'] }}"></i>{{ $sec['label'] }}</a>
            @endif
          @endforeach
        </nav>
      </div>
    @endif

    @foreach($sections as $tipe => $sec)
      @if($compact || count($sec['items']))
        <div class="vmx-block" id="vmx-{{ $tipe }}" data-vmx-section="{{ $tipe }}" @unless($compact) data-aos="fade-up" @endunless>
          <span class="vmx-pill"><i class="bi {{ $sec['icon'] }}"></i>{{ $sec['label'] }}:</span>
          <div class="vmx-box" data-vmx-box>
            @if(!count($sec['items']))
              <p class="vmx-empty">Belum ada poin.</p>
            @elseif($tipe === 'visi')
              @foreach($sec['items'] as $isi)
                <p class="vmx-visi">{{ $isi }}</p>
              @endforeach
            @else
              <ol class="vmx-list">
                @foreach($sec['items'] as $isi)
                  <li>{{ $isi }}</li>
                @endforeach
              </ol>
            @endif
          </div>
        </div>
      @endif
    @endforeach
  </div>
</div>
