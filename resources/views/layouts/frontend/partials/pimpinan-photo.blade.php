{{-- Foto pimpinan (fallback inisial). Param: $p (Pimpinan) --}}
<div class="pmp-photo {{ $p->foto_url ? 'has-img' : '' }}">
  @if($p->foto_url)
    <img src="{{ $p->foto_url }}" alt="{{ $p->nama }}" loading="lazy">
  @else
    <div class="pmp-initial"><div>{{ $p->inisial }}<small>Foto belum tersedia</small></div></div>
  @endif
</div>
