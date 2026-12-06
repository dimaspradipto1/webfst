{{-- Section Fasilitas & Laboratorium — peta kampus isometrik ala game strategi (interaktif) --}}
@php
  $isoItems = ($saranas ?? collect())->values();
  $isoN = $isoItems->count();

  // ── Grid peta: kavling 3x3 tile dipisah jalan 1 tile ──
  $cols = 3;
  $rows = max(2, (int) ceil(max($isoN, 1) / $cols));
  $LOT = 3; $RD = 1;
  $W = $cols * $LOT + ($cols + 1) * $RD;
  $H = $rows * $LOT + ($rows + 1) * $RD;
  $hw = 34; $hh = 17;                 // proyeksi isometrik 2:1
  $ox = $H * $hw; $oy = 0;
  $P = function ($a, $b, $z = 0) use ($ox, $oy, $hw, $hh) {
      return [round($ox + ($a - $b) * $hw, 1), round($oy + ($a + $b) * $hh - $z, 1)];
  };
  $pl = fn (array $pts) => implode(' ', array_map(fn ($p) => $p[0] . ',' . $p[1], $pts));
  $box = function ($a, $b, $sw, $sd, $z0, $h) use ($P) {
      return [
          'top'   => [$P($a, $b, $z0 + $h), $P($a + $sw, $b, $z0 + $h), $P($a + $sw, $b + $sd, $z0 + $h), $P($a, $b + $sd, $z0 + $h)],
          'left'  => [$P($a, $b + $sd, $z0), $P($a + $sw, $b + $sd, $z0), $P($a + $sw, $b + $sd, $z0 + $h), $P($a, $b + $sd, $z0 + $h)],
          'right' => [$P($a + $sw, $b, $z0), $P($a + $sw, $b + $sd, $z0), $P($a + $sw, $b + $sd, $z0 + $h), $P($a + $sw, $b, $z0 + $h)],
      ];
  };
  $tree = function ($a, $b, $s = 1) use ($P) {
      [$x, $y] = $P($a, $b);
      $r = 7 * $s;
      return '<g class="iso-tree"><ellipse cx="' . ($x + 3) . '" cy="' . $y . '" rx="' . (8 * $s) . '" ry="' . (3.2 * $s) . '" fill="#64748b" opacity=".18"/>'
          . '<line x1="' . $x . '" y1="' . $y . '" x2="' . $x . '" y2="' . ($y - 9 * $s) . '" stroke="#8b6a4a" stroke-width="2"/>'
          . '<circle cx="' . $x . '" cy="' . ($y - 14 * $s) . '" r="' . $r . '" fill="#46a865"/>'
          . '<circle cx="' . ($x - 2 * $s) . '" cy="' . ($y - 16 * $s) . '" r="' . ($r * .5) . '" fill="#7fd08f" opacity=".85"/></g>';
  };

  // ── Kendaraan isometrik 3D (tanpa rotasi, digambar per arah jalan) ──
  $shade = function ($hex, $f) {
      $h = ltrim($hex, '#'); $o = '#';
      for ($k = 0; $k < 3; $k++) {
          $c = hexdec(substr($h, $k * 2, 2));
          $c = $f >= 1 ? $c + (255 - $c) * ($f - 1) : $c * $f;
          $o .= str_pad(dechex((int) max(0, min(255, round($c)))), 2, '0', STR_PAD_LEFT);
      }
      return $o;
  };
  // Renderer kendaraan: tiap part = balok [u0,u1,v0,v1,z0,z1,warna,decal]; decal = gambar 2D (tampak samping/depan)
  // yang dipetakan ke sisi balok dengan matriks affine → roda, kaca, pintu, logo, lampu tampil seperti mobil utuh.
  $veh = function (array $parts, string $dir) use ($hw, $hh, $shade, $pl) {
      $K = 38;
      $map = fn ($u, $v) => match ($dir) { 'a+' => [$u, $v], 'a-' => [-$u, -$v], 'b+' => [-$v, $u], default => [$v, -$u] };
      $Q = function ($u, $v, $z) use ($map, $hw, $hh) { [$a, $b] = $map($u, $v); return [round(($a - $b) * $hw, 2), round(($a + $b) * $hh - $z, 2)]; };
      $nrm = ['+u' => [1, 0], '-u' => [-1, 0], '+v' => [0, 1], '-v' => [0, -1]];
      $vis = function ($f) use ($map, $nrm) { [$na, $nb] = $map(...$nrm[$f]); return $na + $nb > 0 ? ($na > 0 ? 'dark' : 'base') : false; };
      $mtx = function ($f, $plane) use ($Q, $K) {
          if ($f[1] === 'v') { $o = $Q(0, $plane, 0); $e = $Q(1, $plane, 0); }
          else               { $o = $Q($plane, 0, 0); $e = $Q($plane, 1, 0); }
          $ex = ($e[0] - $o[0]) / $K; $ey = ($e[1] - $o[1]) / $K;
          return ['matrix(' . round($ex, 4) . ',' . round($ey, 4) . ',0,1,' . $o[0] . ',' . $o[1] . ')', $ex < 0];
      };
      $art = function ($f, $plane, $d) use ($mtx) {
          [$m, $mir] = $mtx($f, $plane);
          $svg = $d['svg'] ?? '';
          foreach ($d['txt'] ?? [] as [$x, $y, $t, $fs, $c]) {
              $tf = $mir ? ' transform="translate(' . $x . ',' . $y . ') scale(-1,1)"' : ' transform="translate(' . $x . ',' . $y . ')"';
              $svg .= '<text' . $tf . ' text-anchor="middle" font-family="Inter,Arial,sans-serif" font-weight="800" font-size="' . $fs . '" fill="' . $c . '">' . $t . '</text>';
          }
          return '<g transform="' . $m . '">' . $svg . '</g>';
      };
      // urutan gambar: topological sort (balok yang di belakang/bawah digambar dulu)
      $bb = array_map(function ($p) use ($map) {
          [$a0, $b0] = $map($p[0], $p[2]); [$a1, $b1] = $map($p[1], $p[3]);
          return [min($a0, $a1), max($a0, $a1), min($b0, $b1), max($b0, $b1), $p[4], $p[5]];
      }, $parts);
      $behind = fn ($A, $B) => $A[1] <= $B[0] + 1e-6 || $A[3] <= $B[2] + 1e-6 || $A[5] <= $B[4] + 1e-6;
      $left = array_keys($parts); $ord = [];
      while ($left) {
          foreach ($left as $k => $i) {
              $free = true;
              foreach ($left as $j) { if ($j !== $i && $behind($bb[$j], $bb[$i]) && ! $behind($bb[$i], $bb[$j])) { $free = false; break; } }
              if ($free) { $ord[] = $parts[$i]; unset($left[$k]); continue 2; }
          }
          $ord[] = $parts[array_shift($left)];
      }
      $parts = $ord;
      $all = array_merge(...array_map(fn ($p) => [[$p[0], $p[2]], [$p[1], $p[3]]], $parts));
      $um = min(array_column($all, 0)); $uM = max(array_column($all, 0)); $vm = min(array_column($all, 1)); $vM = max(array_column($all, 1));
      $svg = '<polygon fill="#0f172a" opacity=".2" points="' . $pl([$Q($um, $vm, -1), $Q($uM, $vm, -1), $Q($uM, $vM, -1), $Q($um, $vM, -1)]) . '" transform="translate(3,1.5)"/>';
      $late = '';
      foreach ($parts as $p) {
          [$u0, $u1, $v0, $v1, $z0, $z1, $col] = $p; $dec = $p[7] ?? [];
          $faces = [
              '+u' => [[$u1, $v0], [$u1, $v1], $u1], '-u' => [[$u0, $v0], [$u0, $v1], $u0],
              '+v' => [[$u0, $v1], [$u1, $v1], $v1], '-v' => [[$u0, $v0], [$u1, $v0], $v0],
          ];
          foreach ($faces as $f => [$c1, $c2, $plane]) {
              $vz = $vis($f); if (! $vz) continue;
              $svg .= '<polygon fill="' . ($vz === 'dark' ? $shade($col, .8) : $col) . '" points="' . $pl([$Q($c1[0], $c1[1], $z0), $Q($c2[0], $c2[1], $z0), $Q($c2[0], $c2[1], $z1), $Q($c1[0], $c1[1], $z1)]) . '"/>';
              foreach (['', 'late'] as $L) {
                  $key = $L ? $f . '!' : $f;
                  $ds = $dec[$key] ?? ($f[1] === 'v' ? ($dec[($L ? '±v!' : '±v')] ?? null) : null);
                  if (! $ds) continue;
                  $g = $art($f, $plane, $ds);
                  if ($L) $late .= $g; else $svg .= $g;
              }
          }
          $svg .= '<polygon fill="' . $shade($col, 1.16) . '" points="' . $pl([$Q($u0, $v0, $z1), $Q($u1, $v0, $z1), $Q($u1, $v1, $z1), $Q($u0, $v1, $z1)]) . '"/>';
      }
      return $svg . $late;
  };
  $wheels = function (array $us, $r = 3.4) {
      $s = '';
      foreach ($us as $u) { $x = round($u * 38, 1); $s .= '<circle cx="' . $x . '" cy="-' . $r . '" r="' . $r . '" fill="#111827"/><circle cx="' . $x . '" cy="-' . $r . '" r="' . round($r * .42, 2) . '" fill="#cbd5e1"/>'; }
      return ['svg' => $s];
  };
  // Kabin truk (tampak samping & depan)
  $cab = function ($u0, $u1, $col, $win = '#bfdbfe') {
      $x0 = round($u0 * 38, 1); $x1 = round($u1 * 38, 1);
      return [$u0, $u1, -.16, .16, 5, 20, $col, [
          '±v' => ['svg' => '<polygon points="' . ($x0 + 2.5) . ',-11.5 ' . ($x0 + 2.5) . ',-18 ' . ($x1 - 4.5) . ',-18 ' . ($x1 - 1.2) . ',-11.5" fill="' . $win . '"/>'
              . '<path d="M' . ($x0 + 2.5) . ' -6.5 H' . ($x1 - 2) . '" stroke="#0f172a" stroke-opacity=".25" stroke-width=".7"/>'
              . '<rect x="' . ($x1 - 6) . '" y="-10" width="2.4" height=".9" rx=".4" fill="#0f172a" opacity=".45"/>'],
          '+u' => ['svg' => '<rect x="-5.3" y="-18.5" width="10.6" height="6.5" rx="1.2" fill="' . $win . '"/><rect x="-5.3" y="-18.5" width="10.6" height="2" fill="#fff" opacity=".35"/>'
              . '<rect x="-3.6" y="-10.2" width="7.2" height="3" rx=".6" fill="#1e293b"/>'
              . '<rect x="-5.6" y="-10" width="1.7" height="2.4" rx=".5" fill="#fef9c3"/><rect x="3.9" y="-10" width="1.7" height="2.4" rx=".5" fill="#fef9c3"/>'],
      ]];
  };
  $carParts = function ($col) {
      $glass = '#1e293b';
      return [
          [-.26, .26, -.11, .11, 1.5, 7, $col, [
              '+u' => ['svg' => '<rect x="-3.6" y="-5.6" width="1.6" height="1.4" rx=".4" fill="#fef9c3"/><rect x="2" y="-5.6" width="1.6" height="1.4" rx=".4" fill="#fef9c3"/>'],
              '-u' => ['svg' => '<rect x="-3.6" y="-5.6" width="1.6" height="1.4" fill="#ef4444"/><rect x="2" y="-5.6" width="1.6" height="1.4" fill="#ef4444"/>'],
              '±v!' => ['svg' => '<circle cx="-6" cy="-2.6" r="2.6" fill="#111827"/><circle cx="-6" cy="-2.6" r="1" fill="#cbd5e1"/><circle cx="6" cy="-2.6" r="2.6" fill="#111827"/><circle cx="6" cy="-2.6" r="1" fill="#cbd5e1"/>'],
          ]],
          [-.12, .1, -.095, .095, 7, 12, $col, [
              '±v' => ['svg' => '<polygon points="-4,-7.6 -3.4,-11.4 2.6,-11.4 3.6,-7.6" fill="' . $glass . '" opacity=".85"/><rect x="-.4" y="-11.4" width=".8" height="3.8" fill="#fff" opacity=".5"/>'],
              '+u' => ['svg' => '<rect x="-3.2" y="-11.4" width="6.4" height="3.8" rx=".6" fill="' . $glass . '" opacity=".85"/>'],
              '-u' => ['svg' => '<rect x="-3.2" y="-11.4" width="6.4" height="3.8" rx=".6" fill="' . $glass . '" opacity=".85"/>'],
          ]],
      ];
  };

  $accents = ['#2563eb', '#1d4ed8', '#3b82f6', '#2f6fed', '#1e40af', '#4f7cf7'];
  $heights = [78, 104, 64, 92, 116, 70, 86, 100, 60];

  // ── Bangun kavling & objek ──
  $grounds = '';
  $objects = [];     // [depth, svg]
  $pins = [];
  $minY = PHP_INT_MAX;

  for ($r = 0; $r < $rows; $r++) {
      for ($c = 0; $c < $cols; $c++) {
          $i = $r * $cols + $c;
          $la = $RD + $c * ($LOT + $RD);
          $lb = $RD + $r * ($LOT + $RD);
          $s = $isoItems[$i] ?? null;
          $lotPts = [$P($la, $lb), $P($la + $LOT, $lb), $P($la + $LOT, $lb + $LOT), $P($la, $lb + $LOT)];

          if (! $s) {
              // Taman kampus
              $grounds .= '<polygon class="iso-park" points="' . $pl($lotPts) . '"/>';
              $svg = '';
              foreach ([[0.7, 0.8, 1], [2.1, 0.9, .85], [1.3, 1.9, 1.1], [2.4, 2.3, .9], [0.6, 2.5, .8]] as [$ta, $tb, $ts]) {
                  $svg .= $tree($la + $ta, $lb + $tb, $ts);
              }
              $objects[] = [$la + $lb + 1.5, $svg];
              continue;
          }

          $grounds .= '<polygon class="iso-lotg" points="' . $pl($lotPts) . '"/>';
          $rfa = $la + .4;
          $grounds .= '<polygon class="iso-ramp" points="' . $pl([$P($rfa + .62, $lb + 2.6), $P($rfa + 1.58, $lb + 2.6), $P($rfa + 1.58, $lb + 3), $P($rfa + .62, $lb + 3)]) . '"/>';
          $grounds .= '<polyline class="iso-hz-b" points="' . $pl([$P($rfa + .62, $lb + 2.68), $P($rfa + 1.58, $lb + 2.68)]) . '"/>'
              . '<polyline class="iso-hz" points="' . $pl([$P($rfa + .62, $lb + 2.68), $P($rfa + 1.58, $lb + 2.68)]) . '"/>'
              . '<polyline class="iso-hz-b" points="' . $pl([$P($rfa + .62, $lb + 2.97), $P($rfa + 1.58, $lb + 2.97)]) . '"/>'
              . '<polyline class="iso-hz" points="' . $pl([$P($rfa + .62, $lb + 2.97), $P($rfa + 1.58, $lb + 2.97)]) . '"/>';
          $acc = $accents[$i % count($accents)];
          $h = $heights[$i % count($heights)];
          $type = $i % 3;
          $fa = $la + 0.4; $fb = $lb + 0.4; $sw = 2.2; $sd = 2.2;
          $bx = $box($fa, $fb, $sw, $sd, 0, $h);

          $g = '<g class="iso-bld" data-i="' . $i . '" style="--acc:' . $acc . '" tabindex="-1">';
          // cincin seleksi & bayangan
          $ring = [$P($fa - .3, $fb - .3), $P($fa + $sw + .3, $fb - .3), $P($fa + $sw + .3, $fb + $sd + .3), $P($fa - .3, $fb + $sd + .3)];
          $g .= '<polygon class="iso-ring" points="' . $pl($ring) . '"/>';
          $shadow = [$P($fa + $sw, $fb), $P($fa + $sw + 1.1, $fb + .3), $P($fa + $sw + 1.1, $fb + $sd + .3), $P($fa + $sw, $fb + $sd)];
          $g .= '<polygon points="' . $pl($shadow) . '" fill="#64748b" opacity=".16"/>';
          // badan gedung
          $g .= '<polygon class="iso-f-r" points="' . $pl($bx['right']) . '"/>';
          $g .= '<polygon class="iso-f-l" points="' . $pl($bx['left']) . '"/>';
          $g .= '<polygon class="iso-f-t" points="' . $pl($bx['top']) . '"/>';

          // jendela (menyala acak deterministik)
          $m = 4; $rowsW = max(1, (int) floor(($h - 18) / 15));
          for ($k = 0; $k < $m; $k++) {
              for ($j = 0; $j < $rowsW; $j++) {
                  $z0 = 12 + $j * 15; $z1 = $z0 + 7;
                  $al = $fa + ($k + .22) * ($sw / $m); $ar = $fa + ($k + .78) * ($sw / $m);
                  $on = (($i * 7 + $k * 3 + $j * 5) % 5) < 3;
                  $cls = $on ? 'iso-w on' : 'iso-w';
                  $dl = $on ? ' style="animation-delay:-' . ((($i * 13 + $k * 7 + $j * 11) % 90) / 10) . 's"' : '';
                  $g .= '<polygon class="' . $cls . '"' . $dl . ' points="' . $pl([$P($al, $fb + $sd, $z0), $P($ar, $fb + $sd, $z0), $P($ar, $fb + $sd, $z1), $P($al, $fb + $sd, $z1)]) . '"/>';
                  $bl = $fb + ($k + .22) * ($sd / $m); $br = $fb + ($k + .78) * ($sd / $m);
                  $on2 = (($i * 5 + $k * 7 + $j * 3) % 5) < 2;
                  $cls2 = $on2 ? 'iso-w on' : 'iso-w';
                  $dl2 = $on2 ? ' style="animation-delay:-' . ((($i * 17 + $k * 5 + $j * 13) % 90) / 10) . 's"' : '';
                  $g .= '<polygon class="' . $cls2 . '"' . $dl2 . ' points="' . $pl([$P($fa + $sw, $bl, $z0), $P($fa + $sw, $br, $z0), $P($fa + $sw, $br, $z1), $P($fa + $sw, $bl, $z1)]) . '"/>';
              }
          }
          // pintu masuk bercahaya
          // pintu basement (rolling door) — terbuka saat truk masuk/keluar
          $T = 15 + ($i % 3) * 1.5; $beg = '-' . round($i * 2.7, 1) . 's';
          $gate = $pl([$P($fa + .7, $fb + $sd, 0), $P($fa + 1.5, $fb + $sd, 0), $P($fa + 1.5, $fb + $sd, 28), $P($fa + .7, $fb + $sd, 28)]);
          $g .= '<polygon class="iso-gate-hole" points="' . $gate . '"/>';
          $g .= '<clipPath id="isoGate' . $i . '"><polygon points="' . $gate . '"/></clipPath>';
          $g .= '<g clip-path="url(#isoGate' . $i . ')"><g><polygon class="iso-door" points="' . $gate . '"/>';
          for ($sl = 3; $sl < 28; $sl += 3.4) {
              $g .= '<polyline class="iso-gate-slat" points="' . $pl([$P($fa + .7, $fb + $sd, $sl), $P($fa + 1.5, $fb + $sd, $sl)]) . '"/>';
          }
          $g .= '<animateTransform attributeName="transform" type="translate" dur="' . $T . 's" begin="' . $beg . '" repeatCount="indefinite"'
              . ' values="0 0;0 0;0 -27;0 -27;0 0;0 0;0 -27;0 -27;0 0;0 0" keyTimes="0;.22;.27;.33;.37;.57;.62;.68;.72;1"/></g></g>';
          $g .= '<polygon class="iso-door-r" points="' . $pl([$P($fa + $sw, $fb + .7, 0), $P($fa + $sw, $fb + 1.5, 0), $P($fa + $sw, $fb + 1.5, 17), $P($fa + $sw, $fb + .7, 17)]) . '"/>';
          // tumpukan kardus & palet di depan pintu
          foreach ([[1.75, $sd + .25, 0, 9], [2.1, $sd + .25, 0, 9], [1.75, $sd + .25, 9, 8], [.15, $sd + .3, 0, 9]] as [$ca, $cb, $cz, $chh]) {
              $cr = $box($fa + $ca, $fb + $cb, .32, .32, $cz, $chh);
              $g .= '<polygon fill="#d98f45" points="' . $pl($cr['right']) . '"/><polygon fill="#eaa75e" points="' . $pl($cr['left']) . '"/><polygon fill="#f6c890" points="' . $pl($cr['top']) . '"/>';
          }
          // garis neon tepi atap
          $g .= '<polyline class="iso-neon" points="' . $pl([$P($fa, $fb + $sd, $h), $P($fa + $sw, $fb + $sd, $h), $P($fa + $sw, $fb, $h)]) . '"/>';

          // atap bervariasi
          $topY = $P($fa, $fb, $h)[1];
          if ($type === 0) {
              foreach ([[.25, .3], [.25, 1.25]] as [$pa, $pb]) {
                  $g .= '<polygon class="iso-solar" points="' . $pl([$P($fa + $pa, $fb + $pb, $h + 3), $P($fa + $pa + 1.6, $fb + $pb, $h + 3), $P($fa + $pa + 1.6, $fb + $pb + .7, $h + 1), $P($fa + $pa, $fb + $pb + .7, $h + 1)]) . '"/>';
              }
          } elseif ($type === 1) {
              $tw = $box($fa + .6, $fb + .6, 1.0, 1.0, $h, 26);
              $g .= '<polygon class="iso-f-r" points="' . $pl($tw['right']) . '"/>';
              $g .= '<polygon class="iso-f-l" points="' . $pl($tw['left']) . '"/>';
              $g .= '<polygon class="iso-f-t" points="' . $pl($tw['top']) . '"/>';
              $g .= '<polyline class="iso-neon" points="' . $pl([$tw['left'][3], $tw['left'][2], $tw['right'][3]]) . '"/>';
              [$axx, $ayy] = $P($fa + 1.1, $fb + 1.1, $h + 26);
              $g .= '<line x1="' . $axx . '" y1="' . $ayy . '" x2="' . $axx . '" y2="' . ($ayy - 24) . '" stroke="#94a3b8" stroke-width="1.5"/>';
              $g .= '<circle class="iso-beacon" cx="' . $axx . '" cy="' . ($ayy - 25) . '" r="2.6"/>';
              $topY = min($topY, $ayy - 28);
          } else {
              foreach ([[.4, .5], [1.2, .5], [.4, 1.3]] as [$pa, $pb]) {
                  $ac = $box($fa + $pa, $fb + $pb, .5, .5, $h, 7);
                  $g .= '<polygon fill="#c3cede" points="' . $pl($ac['right']) . '"/><polygon fill="#dde5f0" points="' . $pl($ac['left']) . '"/><polygon fill="#eef2f8" points="' . $pl($ac['top']) . '"/>';
              }
              [$bxx, $byy] = $P($fa + 1.8, $fb + 1.8, $h);
              $g .= '<circle class="iso-beacon is-y" cx="' . $bxx . '" cy="' . ($byy - 3) . '" r="2.4"/>';
          }
          $g .= '</g>';

          // truk lab: datang lewat jalan depan → masuk basement → keluar lagi
          $nm = \Illuminate\Support\Str::lower($s->nama);
          $kind = \Illuminate\Support\Str::contains($nm, ['logistik', 'rantai', 'kapal', 'konstruksi', 'pelabuhan', 'gudang']) ? 'container'
              : (\Illuminate\Support\Str::contains($nm, ['produksi', 'ergonomi', 'industri', 'manufaktur', 'mesin', 'material']) ? 'flatbed' : 'box');
          $dA = $la + 1.5; $lane = $lb + 3.27;
          [$s1x, $s1y] = $P($la - 1.2, $lane); [$s2x, $s2y] = $P($dA, $lane); [$s3x, $s3y] = $P($dA, $lb + 2.95); [$s4x, $s4y] = $P($la + 4.6, $lane);
          $seg1 = 1.5 + 1.2; $seg2 = $lane - ($lb + 2.95); $seg4 = 4.6 - 1.5;
          $dk = round(($seg1 + $seg2) / ($seg1 + 2 * $seg2 + $seg4), 4);
          $t1 = round(.02 + .28 * $seg1 / ($seg1 + $seg2), 4);           // belok masuk basement
          $t2 = round(.62 + .30 * $seg2 / ($seg2 + $seg4), 4);           // selesai mundur keluar ke jalan
          $tpath = "M{$s1x},{$s1y} L{$s2x},{$s2y} L{$s3x},{$s3y} L{$s2x},{$s2y} L{$s4x},{$s4y}";
          $chassis = fn ($u0, $u1, $wu) => [$u0, min($u1, .46), -.15, .15, 1.5, 5, '#1f2937', ['±v!' => $wheels($wu)]];
          $bumper = [.46, .5, -.16, .16, 2, 5.5, '#cbd5e1'];
          $rear = ['svg' => '<path d="M0 -6 V-22" stroke="#0f172a" stroke-opacity=".25" stroke-width=".7"/><rect x="-5.5" y="-7.5" width="1.6" height="1.4" fill="#ef4444"/><rect x="3.9" y="-7.5" width="1.6" height="1.4" fill="#ef4444"/>'];
          if ($kind === 'container') {
              $ribs = '';
              for ($rx = -20; $rx <= 3; $rx += 2.6) $ribs .= '<path d="M' . $rx . ' -6 V-22.5" stroke="#fff" stroke-opacity=".28" stroke-width=".7"/>';
              $tp = [$chassis(-.58, .5, [-.48, -.34, -.2, .33]),
                     [-.58, .1, -.17, .17, 5, 23, $acc, ['±v' => ['svg' => $ribs . '<rect x="-21.5" y="-23" width="24.8" height="18" fill="none" stroke="#0f172a" stroke-opacity=".2" stroke-width=".8"/>', 'txt' => [[-9.5, -12.5, 'FST LOGISTIK', 3.1, '#ffffff']]], '-u' => $rear]],
                     $cab(.13, .46, '#f8fafc', '#93c5fd'), $bumper];
          } elseif ($kind === 'flatbed') {
              $tp = [$chassis(-.48, .5, [-.36, -.2, .33]),
                     [-.48, .1, -.17, .17, 5, 7.5, '#64748b', ['±v' => ['svg' => '<rect x="-18" y="-7.5" width="21.8" height="1" fill="#facc15"/>']]],
                     [-.44, -.17, -.13, .11, 7.5, 16, '#eaa75e', ['±v' => ['svg' => '<path d="M-11.6 -7.5 V-16" stroke="#c27a35" stroke-width="1"/>']]],
                     [-.13, .07, -.11, .13, 7.5, 14.5, '#f0b874', ['±v' => ['svg' => '<path d="M-2.3 -7.5 V-14.5" stroke="#c27a35" stroke-width="1"/>']]],
                     $cab(.13, .46, $acc), $bumper];
          } else {
              $tp = [$chassis(-.5, .5, [-.38, -.22, .33]),
                     [-.5, .1, -.17, .17, 5, 24, '#f8fafc', ['±v' => [
                         'svg' => '<rect x="-18.5" y="-9" width="21.5" height="2" fill="' . $acc . '"/><circle cx="-7.5" cy="-18" r="3.2" fill="' . $acc . '"/><path d="M-9 -18 l1.2 1.2 2.4-2.4" stroke="#fff" stroke-width=".9" fill="none"/>',
                         'txt' => [[-7.5, -11.2, 'FST UIS', 3.6, '#1e3a8a']]], '-u' => $rear]],
                     $cab(.13, .46, $acc), $bumper];
          }
          $vis = fn ($vals) => '<animate attributeName="visibility" calcMode="discrete" dur="' . $T . 's" begin="' . $beg . '" repeatCount="indefinite" values="' . $vals . '" keyTimes="0;' . $t1 . ';' . $t2 . '"/>';
          $truck = '<g class="iso-truck iso-truck-' . $kind . '" opacity="0">'
              . '<g>' . $veh($tp, 'a+') . $vis('visible;hidden;visible') . '</g>'
              . '<g visibility="hidden">' . $veh($tp, 'b-') . $vis('hidden;visible;hidden') . '</g>'
              . '<animateMotion dur="' . $T . 's" begin="' . $beg . '" repeatCount="indefinite" calcMode="linear"'
              . ' keyPoints="0;0;' . $dk . ';' . $dk . ';1;1" keyTimes="0;.02;.30;.62;.92;1" path="' . $tpath . '"/>'
              . '<animate attributeName="opacity" dur="' . $T . 's" begin="' . $beg . '" repeatCount="indefinite"'
              . ' values="0;1;1;0;0;1;1;0;0" keyTimes="0;.04;.28;.31;.62;.65;.88;.92;1"/></g>';
          $objects[] = [$la + $lb + 2.95, $truck];

          // pohon di depan kavling
          $g .= $tree($la + 2.85, $lb + 2.85, .8) . $tree($la + .2, $lb + 2.8, .7);
          $objects[] = [$la + $lb + 1.5, $g];

          // posisi pin & fokus kamera (dalam koordinat svg)
          [$px, $py] = $P($fa + $sw / 2, $fb + $sd / 2, $h + ($type === 1 ? 52 : 26));
          [$fx, $fy] = $P($fa + $sw / 2, $fb + $sd / 2, $h * .45);
          $pins[] = ['i' => $i, 'x' => $px, 'y' => $py, 'fx' => $fx, 'fy' => $fy, 'acc' => $acc, 's' => $s];
          $minY = min($minY, $topY, $py - 34);
      }
  }

  // lampu jalan di persimpangan
  for ($r = 0; $r <= $rows; $r++) {
      for ($c = 0; $c <= $cols; $c++) {
          $a = $c * ($LOT + $RD) + .5; $b = $r * ($LOT + $RD) + .5;
          [$lx, $ly] = $P($a + .45, $b + .45);
          $objects[] = [$a + $b + .9, '<g class="iso-lamp"><circle class="iso-glow" cx="' . $lx . '" cy="' . ($ly - 17) . '" r="13" fill="url(#isoLampGlow)"/>'
              . '<line x1="' . $lx . '" y1="' . $ly . '" x2="' . $lx . '" y2="' . ($ly - 16) . '" stroke="#94a3b8" stroke-width="1.6"/>'
              . '<circle cx="' . $lx . '" cy="' . ($ly - 17) . '" r="2.2" fill="#ffe9a8"/></g>'];
      }
  }
  usort($objects, fn ($x, $y) => $x[0] <=> $y[0]);

  // garis tengah jalan + kendaraan
  $roadLines = '';
  $roads = [];   // [axis, posisi, panjang]
  for ($c = 0; $c <= $cols; $c++) {
      $a = $c * ($LOT + $RD) + .5;
      [$x1, $y1] = $P($a, 0); [$x2, $y2] = $P($a, $H);
      $roadLines .= '<line class="iso-dash" x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '"/>';
      $roads[] = ['b', $a, $H];
  }
  for ($r = 0; $r <= $rows; $r++) {
      $b = $r * ($LOT + $RD) + .5;
      [$x1, $y1] = $P(0, $b); [$x2, $y2] = $P($W, $b);
      $roadLines .= '<line class="iso-dash" x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '"/>';
      $roads[] = ['a', $b, $W];
  }
  $vehicles = '';
  $carColors = ['#2563eb', '#f1f5f9', '#1e40af', '#f59e0b', '#e2e8f0', '#3b82f6'];
  foreach ([[1, false, 11], [count($roads) - 2, true, 14], [2, true, 9.5], [$cols + 1, false, 12.5], [0, false, 16], [$cols + 2, true, 10.5]] as $vi => [$ri, $rev, $dur]) {
      if (! isset($roads[$ri])) continue;
      [$ax, $pos, $len] = $roads[$ri];
      $off = $rev ? .22 : -.22;                       // lajur kiri/kanan sesuai arah
      $from = $rev ? $len : 0; $to = $rev ? 0 : $len;
      if ($ax === 'b') { [$x1, $y1] = $P($pos + $off, $from); [$x2, $y2] = $P($pos + $off, $to); $dir = $rev ? 'b-' : 'b+'; }
      else             { [$x1, $y1] = $P($from, $pos + $off); [$x2, $y2] = $P($to, $pos + $off); $dir = $rev ? 'a-' : 'a+'; }
      $col = $carColors[$vi % count($carColors)];
      $vehicles .= '<g class="iso-car">' . $veh($carParts($col), $dir)
          . '<animateMotion dur="' . $dur . 's" repeatCount="indefinite" begin="-' . ($vi * 2.3) . 's" path="M' . $x1 . ',' . $y1 . ' L' . $x2 . ',' . $y2 . '"/></g>';
  }

  // papan dasar (diorama) + viewBox
  $base = [$P(0, 0), $P($W, 0), $P($W, $H), $P(0, $H)];
  $slabR = [$P($W, 0), $P($W, $H), $P($W, $H, -16), $P($W, 0, -16)];
  $slabL = [$P(0, $H), $P($W, $H), $P($W, $H, -16), $P(0, $H, -16)];
  $vbX = -14;
  $vbY = min(-10, $minY - 8);
  $vbW = ($W + $H) * $hw + 28;
  $vbH = ($W + $H) * $hh + 16 + 14 - $vbY;
  $pct = fn ($x, $y) => [round(($x - $vbX) / $vbW * 100, 3), round(($y - $vbY) / $vbH * 100, 3)];

  $totalFoto = (int) $isoItems->sum('images_count');
  $isoDesc = fn ($s) => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) ($s->deskripsi ?: 'Fasilitas yang mendukung kegiatan akademik dan riset mahasiswa.'))))), 170);
@endphp

<section class="iso-section" id="fasilitas">
  <div class="iso-bgfx" aria-hidden="true"></div>
  <div class="container position-relative">
    <div class="iso-head" data-aos="fade-up">
      <span class="iso-badge"><i class="bi bi-joystick"></i> Smart Campus Lab · Mode Jelajah</span>
      <h2 class="iso-title">Fasilitas &amp; Laboratorium <em>Teknologi</em></h2>
      <p class="iso-desc">Jelajahi peta kampus FST seperti game strategi — klik gedung untuk zoom dan lihat laboratoriumnya.</p>
    </div>

    @if($isoN)
    <div class="iso-stage" id="isoStage" data-n="{{ $isoN }}">
      <div class="iso-viewport" id="isoViewport">
        <div class="iso-grid" aria-hidden="true"></div>
        <div class="iso-world" id="isoWorld" style="aspect-ratio: {{ $vbW }} / {{ $vbH }};" data-ratio="{{ round($vbW / $vbH, 5) }}">
          <svg viewBox="{{ $vbX }} {{ $vbY }} {{ $vbW }} {{ $vbH }}" role="img" aria-label="Peta isometrik laboratorium FST">
            <defs>
              <radialGradient id="isoLampGlow"><stop offset="0" stop-color="#ffe9a8" stop-opacity=".75"/><stop offset="1" stop-color="#ffe9a8" stop-opacity="0"/></radialGradient>
            </defs>
            <polygon class="iso-slab-r" points="{{ $pl($slabR) }}"/>
            <polygon class="iso-slab-l" points="{{ $pl($slabL) }}"/>
            <polygon class="iso-base" points="{{ $pl($base) }}"/>
            {!! $grounds !!}
            {!! $roadLines !!}
            {!! $vehicles !!}
            @foreach($objects as $o){!! $o[1] !!}@endforeach
          </svg>

          @foreach($pins as $pin)
            @php [$x, $y] = $pct($pin['x'], $pin['y']); [$fx, $fy] = $pct($pin['fx'], $pin['fy']); @endphp
            <button type="button" class="iso-pin" data-i="{{ $pin['i'] }}" data-fx="{{ $fx }}" data-fy="{{ $fy }}"
                    style="left: {{ $x }}%; top: {{ $y }}%; --acc: {{ $pin['acc'] }};" aria-label="Lihat {{ $pin['s']->nama }}">
              <span class="iso-pin-ic"><i class="bi {{ $pin['s']->icon ?: 'bi-cpu' }}"></i></span>
              <span class="iso-pin-tx"><b>LAB.{{ str_pad($pin['i'] + 1, 2, '0', STR_PAD_LEFT) }}</b><span class="iso-pin-nm"> {{ \Illuminate\Support\Str::limit($pin['s']->nama, 30) }}</span></span>
            </button>
          @endforeach
        </div>

        {{-- HUD kiri atas --}}
        <div class="iso-hud">
          <div class="iso-hud-title"><span class="iso-live"></span> FST CAMPUS OPS <span class="iso-clock" id="isoClock">--:--:--</span></div>
          <div class="iso-res">
            <span title="Laboratorium"><i class="bi bi-buildings"></i> {{ str_pad($isoN, 2, '0', STR_PAD_LEFT) }} <small>Lab</small></span>
            <span title="Aktif digunakan"><i class="bi bi-lightning-charge-fill"></i> {{ str_pad($isoN, 2, '0', STR_PAD_LEFT) }} <small>Aktif</small></span>
            @if($totalFoto)<span title="Dokumentasi"><i class="bi bi-images"></i> {{ $totalFoto }} <small>Foto</small></span>@endif
          </div>
        </div>

        {{-- Dock pilihan unit --}}
        <div class="iso-dock" id="isoDock">
          <button type="button" class="iso-chip is-home" data-i="-1"><i class="bi bi-map"></i> Peta</button>
          @foreach($isoItems as $i => $s)
            <button type="button" class="iso-chip" data-i="{{ $i }}"><b>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</b> {{ \Illuminate\Support\Str::limit($s->nama, 22) }}</button>
          @endforeach
        </div>
        <div class="iso-hint"><i class="bi bi-hand-index-thumb"></i> Klik gedung untuk zoom</div>
      </div>

      {{-- Panel unit terpilih --}}
      <aside class="iso-panel" id="isoPanel" aria-live="polite">
        <div class="iso-panel-head">
          <span><i class="bi bi-crosshair"></i> <span id="isoPanelTitle">RINGKASAN PETA</span></span>
          <span class="iso-panel-code" id="isoPanelCode">{{ str_pad($isoN, 2, '0', STR_PAD_LEFT) }} UNIT</span>
        </div>

        <div class="iso-unit is-in" data-i="-1">
          <div class="iso-ov">
            <div class="iso-ov-ic"><i class="bi bi-map-fill"></i></div>
            <h3>Peta Laboratorium FST</h3>
            <p>{{ $isoN }} laboratorium aktif tersebar di kampus Fakultas Sains dan Teknologi. Mode jelajah otomatis akan mengunjungi setiap gedung — atau klik gedung untuk memilih sendiri.</p>
            <ul class="iso-ov-list">
              @foreach($isoItems->take(6) as $i => $s)
                <li data-i="{{ $i }}"><span style="background: {{ $accents[$i % count($accents)] }}"></span>{{ \Illuminate\Support\Str::limit($s->nama, 34) }}</li>
              @endforeach
            </ul>
          </div>
        </div>

        @foreach($isoItems as $i => $s)
          <article class="iso-unit" data-i="{{ $i }}" hidden>
            <div class="iso-unit-media" style="--acc: {{ $accents[$i % count($accents)] }}">
              @if($s->cover_url)
                <span class="iso-unit-bg" style="background-image:url('{{ $s->cover_url }}')"></span>
                <img src="{{ $s->cover_url }}" alt="{{ $s->nama }}" loading="lazy">
              @else
                <div class="iso-unit-ic"><i class="bi {{ $s->icon ?: 'bi-cpu' }}"></i></div>
              @endif
              <span class="iso-unit-code">LAB.{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="iso-unit-body">
              <h3><i class="bi {{ $s->icon ?: 'bi-cpu' }}"></i> {{ $s->nama }}</h3>
              <p>{{ $isoDesc($s) }}</p>
              <div class="iso-unit-meta">
                <span class="iso-ok">Aktif digunakan</span>
                @if($s->images_count)<span><i class="bi bi-images"></i> {{ $s->images_count }} foto</span>@endif
              </div>
              <a href="{{ $s->detail_url }}" class="iso-go">Masuk Gedung <i class="bi bi-arrow-right"></i></a>
            </div>
          </article>
        @endforeach

        <div class="iso-panel-foot">
          <button type="button" id="isoPrev" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
          <button type="button" id="isoHome" aria-label="Kembali ke peta"><i class="bi bi-map"></i></button>
          <button type="button" id="isoNext" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
          <div class="iso-tour"><span id="isoMode">AUTO TOUR</span><div class="iso-prog"><i id="isoProg"></i></div></div>
        </div>
      </aside>
    </div>
    @else
      <div class="iso-empty">Belum ada data sarana yang dipublikasikan.</div>
    @endif
  </div>
</section>

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/fasilitas-iso.css') }}?v={{ filemtime(public_path('frontend/css/fasilitas-iso.css')) }}">
@endpush

@push('scripts')
<script>
(function () {
  var stage = document.getElementById('isoStage');
  if (!stage) return;
  var vp = document.getElementById('isoViewport');
  var world = document.getElementById('isoWorld');
  var panel = document.getElementById('isoPanel');
  var ratio = parseFloat(world.dataset.ratio) || 1.6;
  var n = parseInt(stage.dataset.n, 10) || 0;
  var pins = [].slice.call(stage.querySelectorAll('.iso-pin'));
  var blds = [].slice.call(stage.querySelectorAll('.iso-bld'));
  var units = [].slice.call(stage.querySelectorAll('.iso-unit'));
  var chips = [].slice.call(stage.querySelectorAll('.iso-chip'));
  var titleEl = document.getElementById('isoPanelTitle');
  var codeEl = document.getElementById('isoPanelCode');
  var modeEl = document.getElementById('isoMode');
  var progEl = document.getElementById('isoProg');
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var sel = -1, base = { l: 0, t: 0, w: 0, h: 0 };
  var pad = function (v) { return (v < 10 ? '0' : '') + v; };

  function isDesktop() { return window.innerWidth >= 992; }

  // Ukur & posisikan dunia agar muat di viewport (sisakan ruang panel di desktop)
  function layout() {
    var vw = vp.clientWidth, vh = vp.clientHeight;
    var reserveR = isDesktop() ? panel.offsetWidth + 34 : 0;
    var reserveB = 52, reserveT = 46;
    var aw = Math.max(200, vw - reserveR - 16), ah = Math.max(160, vh - reserveB - reserveT);
    var h = Math.min(ah, aw / ratio), w = h * ratio;
    base = { l: 8 + (aw - w) / 2, t: reserveT + (ah - h) / 2, w: w, h: h, aw: aw, ah: ah };
    world.style.width = w + 'px';
    world.style.height = h + 'px';
    world.style.left = base.l + 'px';
    world.style.top = base.t + 'px';
    camera(sel, true);
  }

  function camera(i, instant) {
    if (instant) world.style.transition = 'none';
    if (i < 0 || !pins[i]) {
      world.style.transform = 'translate(0px,0px) scale(1)';
      world.style.setProperty('--s', 1);
    } else {
      var p = pins[i];
      var s = isDesktop() ? 1.75 : 1.5;
      var px = parseFloat(p.dataset.fx) / 100 * base.w, py = parseFloat(p.dataset.fy) / 100 * base.h;
      var fx = 8 + base.aw / 2, fy = 46 + base.ah * 0.56;
      var tx = fx - base.l - px * s, ty = fy - base.t - py * s;
      world.style.transform = 'translate(' + tx.toFixed(1) + 'px,' + ty.toFixed(1) + 'px) scale(' + s + ')';
      world.style.setProperty('--s', s);
    }
    if (instant) { void world.offsetWidth; world.style.transition = ''; }
  }

  function select(i) {
    sel = i;
    stage.classList.toggle('has-sel', i >= 0);
    blds.forEach(function (b) { b.classList.toggle('is-sel', +b.dataset.i === i); });
    pins.forEach(function (p) { p.classList.toggle('is-sel', +p.dataset.i === i); });
    chips.forEach(function (c) { c.classList.toggle('is-sel', +c.dataset.i === i); });
    units.forEach(function (u) {
      var on = +u.dataset.i === i;
      u.hidden = !on;
      u.classList.remove('is-in');
      if (on) { void u.offsetWidth; u.classList.add('is-in'); }
    });
    titleEl.textContent = i < 0 ? 'RINGKASAN PETA' : 'UNIT TERPILIH';
    codeEl.textContent = i < 0 ? pad(n) + ' UNIT' : 'LAB.' + pad(i + 1) + ' / ' + pad(n);
    var chip = chips.filter(function (c) { return +c.dataset.i === i; })[0];
    if (chip && chip.scrollIntoView && chip.parentNode.scrollWidth > chip.parentNode.clientWidth) {
      chip.parentNode.scrollTo({ left: chip.offsetLeft - 40, behavior: 'smooth' });
    }
    camera(i, false);
  }

  // ── Auto tour (berjalan terus; jeda saat interaksi manual) ──
  var DUR_MAP = 3500, DUR_UNIT = 6000, MANUAL_HOLD = 15000;
  var elapsed = 0, manualUntil = 0, hover = false, last = Date.now(), seen = false;
  // tur dimulai saat peta pertama kali terlihat, agar pengunjung melihat peta utuh dulu
  if ('IntersectionObserver' in window) {
    var sio = new IntersectionObserver(function (en) { if (en[0].isIntersecting) { seen = true; sio.disconnect(); } }, { threshold: 0.35 });
    sio.observe(stage);
  } else { seen = true; }
  function stepDur() { return sel < 0 ? DUR_MAP : DUR_UNIT; }
  function nextIndex(from) { return from + 1 >= n ? -1 : from + 1; }
  setInterval(function () {
    var now = Date.now(), dt = now - last; last = now;
    var manual = now < manualUntil;
    modeEl.textContent = manual ? 'MANUAL' : 'AUTO TOUR';
    stage.classList.toggle('is-manual', manual);
    if (manual || hover || document.hidden || !seen) return;
    elapsed += Math.min(dt, 500);
    progEl.style.width = Math.min(100, elapsed / stepDur() * 100) + '%';
    if (elapsed >= stepDur()) { elapsed = 0; select(nextIndex(sel)); }
  }, 100);
  function manual(i) { manualUntil = Date.now() + MANUAL_HOLD; elapsed = 0; progEl.style.width = '0%'; select(i); }

  pins.forEach(function (p) { p.addEventListener('click', function () { manual(+this.dataset.i); }); });
  blds.forEach(function (b) { b.addEventListener('click', function () { manual(+this.dataset.i); }); });
  chips.forEach(function (c) { c.addEventListener('click', function () { manual(+this.dataset.i); }); });
  stage.querySelectorAll('.iso-ov-list li').forEach(function (li) { li.addEventListener('click', function () { manual(+this.dataset.i); }); });
  document.getElementById('isoNext').addEventListener('click', function () { manual(sel + 1 >= n ? 0 : sel + 1); });
  document.getElementById('isoPrev').addEventListener('click', function () { manual(sel <= 0 ? n - 1 : sel - 1); });
  document.getElementById('isoHome').addEventListener('click', function () { manual(-1); });
  panel.addEventListener('mouseenter', function () { hover = true; });
  panel.addEventListener('mouseleave', function () { hover = false; });
  vp.addEventListener('click', function (e) {
    if (e.target === vp || e.target.classList.contains('iso-grid')) manual(-1);
  });

  // Jam HUD
  var clock = document.getElementById('isoClock');
  setInterval(function () {
    var d = new Date();
    clock.textContent = pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds());
  }, 1000);

  if (reduce) stage.classList.add('is-reduced');
  layout();
  var rt;
  window.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(layout, 120); });
  if ('ResizeObserver' in window) new ResizeObserver(function () { clearTimeout(rt); rt = setTimeout(layout, 120); }).observe(vp);
})();
</script>
@endpush
