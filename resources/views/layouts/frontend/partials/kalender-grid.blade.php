{{--
  Grid 12 bulan Kalender Akademik.
  Variabel: $kalender (KalenderAkademik), $kegiatan (Collection KalenderKegiatan), $peta (array tanggal → kegiatan),
            $pick (bool, opsional: tanggal bisa diklik untuk menambah kegiatan — admin)
--}}
@php
    $pick = $pick ?? false;
    $todayStr = now(\App\Models\KalenderAkademik::TZ)->toDateString();
    $offGenap = $kalender->offsetGenap();
    $hari = ['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB'];
@endphp
<div class="kal-grid">
  @foreach ($kalender->bulan() as $m)
    @php
        $mEnd = $m->copy()->endOfMonth();
        $start = $m->copy()->subDays($m->dayOfWeek); // mulai hari Minggu
        $isNowMonth = substr($todayStr, 0, 7) === $m->format('Y-m');
        $notes = $kegiatan->filter(fn ($k) => $k->tanggal_mulai->lte($mEnd) && $k->akhir()->gte($m));
    @endphp
    <div class="kal-month {{ $isNowMonth ? 'is-now' : '' }}" id="bulan-{{ $m->format('Y-m') }}" data-sem="{{ $loop->index < $offGenap ? 1 : 2 }}">
      <div class="kal-mhead">
        <span>{{ $m->translatedFormat('F') }}@if ($isNowMonth)<em>BULAN INI</em>@endif</span>
        <b>{{ $m->year }}</b>
      </div>
      <div class="kal-wd">@foreach ($hari as $h)<div>{{ $h }}</div>@endforeach</div>
      <div class="kal-cells">
        @for ($i = 0; $i < 42; $i++)
          @php
              $d = $start->copy()->addDays($i);
              $key = $d->format('Y-m-d');
              $out = $d->month !== $m->month;
              $evs = $out ? [] : ($peta[$key] ?? []);
              $style = '';
              $tip = null;
              $jenis = '';
              // Sabtu/Ahad: abu-abu; warna "Kuliah" tidak berlaku di akhir pekan
              $wk = ! $out && in_array($d->dayOfWeek, [0, 6], true);
              $cEvs = $wk ? array_values(array_filter($evs, fn ($e) => $e->jenis !== 'perkuliahan')) : $evs;
              // Kuliah hanya warna latar: kalah oleh kegiatan lain di hari yang sama
              if (count($cEvs) > 1) {
                  $lain = array_values(array_filter($cEvs, fn ($e) => $e->jenis !== 'perkuliahan'));
                  $cEvs = $lain ?: $cEvs;
              }
              if ($cEvs) {
                  $warna = array_values(array_unique(array_map(fn ($e) => $e->warna, $cEvs)));
                  $style = count($warna) > 1
                      ? 'background:linear-gradient(135deg,' . $warna[0] . ' 0 50%,' . $warna[1] . ' 50% 100%);color:' . $cEvs[0]->warna_teks
                      : 'background:' . $warna[0] . ';color:' . $cEvs[0]->warna_teks;
              }
              if ($evs) {
                  $tip = $d->translatedFormat('l, j F Y') . "\n" . implode("\n", array_map(fn ($e) => '• ' . $e->nama, $evs));
                  $jenis = implode(' ', array_unique(array_map(fn ($e) => $e->jenis, $evs)));
              }
          @endphp
          <div class="kal-d c{{ $i % 7 }} {{ $out ? 'out' : '' }} {{ $d->dayOfWeek === 0 ? 'sun' : '' }} {{ $wk && ! $cEvs ? 'wkend' : '' }} {{ $evs ? 'has' : '' }} {{ ! $out && $key === $todayStr ? 'today' : '' }} {{ $pick && ! $out ? 'pick' : '' }}"
               @if ($style) style="{{ $style }}" @endif
               @if ($tip) data-tip="{{ $tip }}" @endif
               @if (! $out) data-date="{{ $key }}" data-jenis="{{ $jenis }}" @endif
               @if ($evs && count($evs) > 2) title="{{ count($evs) }} kegiatan" @endif>{{ $d->day }}@if (count($evs) > 2)<span class="n"></span>@endif</div>
        @endfor
      </div>
      <ul class="kal-notes">
        @forelse ($notes as $k)
          <li data-jenis="{{ $k->jenis }}"><i style="background:{{ $k->warna }}"></i><span><b>{{ $k->rentang_pendek }}</b> · {{ $k->nama }}</span></li>
        @empty
          <li class="empty">Tidak ada kegiatan khusus.</li>
        @endforelse
      </ul>
    </div>
  @endforeach
</div>
