{{-- Kartu informasi operasional laboratorium (sidebar halaman detail fasilitas) --}}
@php
    $info = collect([
        ['bi-geo-alt', 'Lokasi', $sarana->lokasi],
        ['bi-people', 'Kapasitas', $sarana->kapasitas ? $sarana->kapasitas . ' orang' : null],
        ['bi-clock', 'Jam operasional', $sarana->jam_operasional],
        ['bi-person-badge', 'Kepala laboratorium', $sarana->kepala_lab],
        ['bi-person-gear', 'Laboran', $sarana->laboran],
    ])->filter(fn ($r) => filled($r[2]));
@endphp
<div class="fd-panel mb-4 lbi" style="padding: 24px;">
  <h2 class="fd-h" style="font-size: 17px; margin-bottom: 14px;"><i class="bi bi-info-circle"></i> Info Laboratorium</h2>
  @foreach ($info as [$ic, $lbl, $val])
    <div class="lbi-row"><i class="bi {{ $ic }}"></i><div><small>{{ $lbl }}</small><b>{{ $val }}</b></div></div>
  @endforeach
  @if ($sarana->wa_nomor || $sarana->email)
    <div class="d-flex flex-wrap gap-2 mt-3">
      @if ($sarana->wa_nomor)<a href="https://wa.me/{{ $sarana->wa_nomor }}?text={{ rawurlencode('Halo ' . $sarana->nama . ' FST UIS, saya ingin bertanya.') }}" target="_blank" rel="noopener" class="lbi-btn wa"><i class="bi bi-whatsapp"></i> WhatsApp</a>@endif
      @if ($sarana->email)<a href="mailto:{{ $sarana->email }}" class="lbi-btn"><i class="bi bi-envelope"></i> Email</a>@endif
    </div>
  @endif
  @if ($sarana->bisa_dipinjam)
    <a href="#pinjam" class="lbi-cta"><i class="bi bi-calendar-plus"></i> Ajukan Peminjaman</a>
    <a href="{{ route('homepage.lab.cek') }}" class="lbi-link"><i class="bi bi-search"></i> Lacak status pengajuan</a>
  @endif
  <a href="{{ route('homepage.saran', ['tujuan' => 'lab', 'unit' => $sarana->slug]) }}#kirim" class="lbi-link"><i class="bi bi-chat-square-heart"></i> Beri saran untuk laboratorium ini</a>
</div>
