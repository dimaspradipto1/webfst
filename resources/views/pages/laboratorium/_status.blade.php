@php [$lbl, $fg, $bg, $ic] = \App\Models\LabPeminjaman::STATUS[$status] ?? [ucfirst($status), '#475467', '#EAECF0', 'bi-circle']; @endphp
<span class="lb-st" style="color:{{ $fg }};background:{{ $bg }}"><i class="bi {{ $ic }}"></i>{{ $lbl }}</span>
