{{-- Layanan Terkait — "Pelabuhan Layanan FST": kapal maroon dimuati kontainer berlogo layanan oleh 2 crane kuning --}}
@php
  $ptItems = $layananTerkaits->values();
  $ptN = $ptItems->count();
  $ptMax = min($ptN, 16);                 // kapasitas kontainer layanan di adegan

  $hw = 40; $hh = 20; $K = sqrt($hw * $hw + $hh * $hh);
  $W = 17.5; $QB = 5.8;                  // panjang dermaga & tepi dermaga (b)
  $P = fn ($a, $b, $z = 0) => [round(($a - $b) * $hw, 1), round(($a + $b) * $hh - $z, 1)];
  $pl = fn (array $pts) => implode(' ', array_map(fn ($p) => $p[0] . ',' . $p[1], $pts));
  $shade = function ($hex, $f) {
      $h = ltrim($hex, '#'); $o = '#';
      for ($k = 0; $k < 3; $k++) {
          $c = hexdec(substr($h, $k * 2, 2));
          $c = $f >= 1 ? $c + (255 - $c) * ($f - 1) : $c * $f;
          $o .= str_pad(dechex((int) max(0, min(255, round($c)))), 2, '0', STR_PAD_LEFT);
      }
      return $o;
  };
  // balok isometrik: sisi +a (gelap), sisi +b (dasar), atas (terang)
  $blk = function ($a0, $a1, $b0, $b1, $z0, $z1, $col) use ($P, $pl, $shade) {
      return '<polygon fill="' . $shade($col, .74) . '" points="' . $pl([$P($a1, $b0, $z0), $P($a1, $b1, $z0), $P($a1, $b1, $z1), $P($a1, $b0, $z1)]) . '"/>'
          . '<polygon fill="' . $col . '" points="' . $pl([$P($a0, $b1, $z0), $P($a1, $b1, $z0), $P($a1, $b1, $z1), $P($a0, $b1, $z1)]) . '"/>'
          . '<polygon fill="' . $shade($col, 1.18) . '" points="' . $pl([$P($a0, $b0, $z1), $P($a1, $b0, $z1), $P($a1, $b1, $z1), $P($a0, $b1, $z1)]) . '"/>';
  };
  // matriks affine untuk menggambar 2D di sisi +b (x = sepanjang a, y = -z)
  $faceB = function ($a0, $b1, $z0) use ($P, $hw, $hh, $K) {
      [$x, $y] = $P($a0, $b1, $z0);
      return 'matrix(' . round($hw / $K, 4) . ',' . round($hh / $K, 4) . ',0,1,' . $x . ',' . $y . ')';
  };
  $faceA = function ($a1, $b0, $z0) use ($P, $hw, $hh, $K) {
      [$x, $y] = $P($a1, $b0, $z0);
      return 'matrix(' . round(-$hw / $K, 4) . ',' . round($hh / $K, 4) . ',0,1,' . $x . ',' . $y . ')';
  };

  // ── Kontainer ──
  $CL = 1.6; $CW = .62; $CH = 30;
  $palette = ['#039B23', '#fed802', '#e5e7eb', '#5c0b13', '#9f1521', '#64748b', '#fed802', '#d97706'];
  $cont = function ($ac, $bc, $z0, $col, $item = null) use ($CL, $CW, $CH, $K, $blk, $faceB, $faceA) {
      $a0 = $ac - $CL / 2; $a1 = $ac + $CL / 2; $b0 = $bc - $CW / 2; $b1 = $bc + $CW / 2;
      $len = round($CL * $K, 1); $wid = round($CW * $K, 1);
      $svg = $blk($a0, $a1, $b0, $b1, $z0, $z0 + $CH, $col);
      $rib = '';
      for ($x = 3; $x < $len - 2; $x += 4.4) $rib .= 'M' . round($x, 1) . ' -2V-' . ($CH - 2);
      $svg .= '<g transform="' . $faceB($a0, $b1, $z0) . '"><path d="' . $rib . '" stroke="#000" stroke-opacity=".16" stroke-width="1"/>'
          . '<rect x=".6" y="-' . ($CH - .6) . '" width="' . ($len - 1.2) . '" height="' . ($CH - 1.2) . '" fill="none" stroke="#000" stroke-opacity=".22" stroke-width="1"/>';
      if ($item) {
          $pw = $len - 16; $ph = $CH - 8;
          $svg .= '<rect x="8" y="-' . ($CH - 4) . '" width="' . $pw . '" height="' . $ph . '" rx="2" fill="#fff"/>';
          if ($item->logo_url) {
              $svg .= '<image href="' . e($item->logo_url) . '" x="10" y="-' . ($CH - 6) . '" width="' . ($pw - 4) . '" height="' . ($ph - 4) . '" preserveAspectRatio="xMidYMid meet"/>';
          } else {
              $svg .= '<text x="' . (8 + $pw / 2) . '" y="-' . ($CH / 2 - 3) . '" text-anchor="middle" font-family="Inter,Arial,sans-serif" font-weight="800" font-size="8" fill="#9f1521">' . e(\Illuminate\Support\Str::limit($item->nama, 12, '')) . '</text>';
          }
      }
      $svg .= '</g>';
      // pintu kontainer di sisi pendek (+a)
      $svg .= '<g transform="' . $faceA($a1, $b0, $z0) . '"><path d="M' . round($wid / 2, 1) . ' -2V-' . ($CH - 2) . 'M' . round($wid * .25, 1) . ' -3V-' . ($CH - 3) . 'M' . round($wid * .75, 1) . ' -3V-' . ($CH - 3) . '" stroke="#000" stroke-opacity=".25" stroke-width="1"/></g>';
      return $svg;
  };

  // ── Slot lapangan penumpukan & dek kapal ──
  $yardCols = [[1.9, 3.8, 5.7, 7.6], [10.4, 12.3, 14.2, 16.1]];
  $yardRows = [2.45, 1.6];                 // depan, tengah (layanan); baris belakang .75 = dekorasi
  $shipCols = [[3.5, 5.2, 6.9, 8.55], [10.5, 12.15, 13.8]];
  $shipRows = [6.76, 7.51, 8.26];
  $SHIPDECK = 34; $TIERS = 2; $DECK = $SHIPDECK + $TIERS * 30;   // kontainer layanan ditaruh di atas tumpukan

  $svc = [];  // data kontainer layanan
  $used = [];
  $perCrane = [0, 0];
  for ($k = 0; $k < $ptMax; $k++) {
      $c = $k % 2; $j = $perCrane[$c]++;
      $ya = $yardCols[$c][$j % 4]; $yb = $yardRows[intdiv($j, 4)];
      $used["$ya|$yb"] = true;
      $svc[$k] = ['c' => $c, 'a' => $ya, 'b' => $yb, 'col' => $palette[$k % count($palette)]];
  }
  foreach ([0, 1] as $c) {
      $slots = [];
      foreach ($shipCols[$c] as $sa) foreach ($shipRows as $sb) $slots[] = [$sa, $sb];
      usort($slots, fn ($x, $y) => ($x[0] + $x[1]) <=> ($y[0] + $y[1]));
      $q = 0;
      foreach ($svc as $k => $s) if ($s['c'] === $c) { $svc[$k]['sa'] = $slots[$q][0]; $svc[$k]['sb'] = $slots[$q][1]; $q++; }
  }

  // kontainer dekorasi (baris belakang bertumpuk + slot kosong)
  $yard = [];
  $di = 0;
  foreach (array_merge($yardCols[0], $yardCols[1]) as $ci => $ya) {
      $yard[] = [$ya + .75, $ya, .75, 0, $palette[($ci * 3 + 1) % 8], null, null];
      if ($ci % 3 !== 1) $yard[] = [$ya + .75, $ya, .75, $CH, $palette[($ci * 5 + 2) % 8], null, null];
      foreach ($yardRows as $ri => $yb) {
          if (! isset($used["$ya|$yb"]) && (($ci + $ri) % 2 === 0)) $yard[] = [$ya + $yb, $ya, $yb, 0, $palette[($ci + $ri * 3) % 8], null, null];
      }
  }
  foreach ($svc as $k => $s) $yard[] = [$s['a'] + $s['b'], $s['a'], $s['b'], 0, $s['col'], $ptItems[$k], $k];
  usort($yard, fn ($x, $y) => [$x[0], $x[3]] <=> [$y[0], $y[3]]);

  // ── Crane (2 unit) ──
  $park = [1.9, 16.1];
  $B0 = 6.2; $Z0 = 130;
  $Y = '#fed802';
  // tinggi crane (gaya STS): kaki 140, portal 134–141, trolley 141.5–146, boom 146–153
  $craneA = function ($ac) use ($blk, $P, $Y) {
      $s = '';
      $parts = [
          [$ac - 1.07, $ac - .87, 3.5, 3.7, 0, 140], [$ac + .87, $ac + 1.07, 3.5, 3.7, 0, 140],
          [$ac - 1.07, $ac + 1.07, 3.5, 3.7, 134, 141],
          [$ac - 1.07, $ac - .87, 3.7, 5.2, 134, 141], [$ac + .87, $ac + 1.07, 3.7, 5.2, 134, 141],
          [$ac - 1.07, $ac - .87, 3.7, 5.2, 10, 15], [$ac + .87, $ac + 1.07, 3.7, 5.2, 10, 15],
          [$ac - 1.07, $ac - .87, 5.2, 5.4, 0, 140], [$ac + .87, $ac + 1.07, 5.2, 5.4, 0, 140],
          [$ac - 1.07, $ac + 1.07, 5.2, 5.4, 134, 141],
      ];
      foreach ($parts as [$a0, $a1, $b0, $b1, $z0, $z1]) $s .= $blk($a0, $a1, $b0, $b1, $z0, $z1, $Y);
      // bracing diagonal sisi kaki
      foreach ([$ac - .97, $ac + .97] as $la) {
          [$x1, $y1] = $P($la, 3.7, 15); [$x2, $y2] = $P($la, 5.2, 134); [$x3, $y3] = $P($la, 5.2, 15); [$x4, $y4] = $P($la, 3.7, 134);
          $s .= '<path d="M' . $x1 . ' ' . $y1 . 'L' . $x2 . ' ' . $y2 . 'M' . $x3 . ' ' . $y3 . 'L' . $x4 . ' ' . $y4 . '" stroke="#e0b800" stroke-width="2.2"/>';
      }
      foreach ([[$ac - 1.17, 3.45], [$ac + .77, 3.45], [$ac - 1.17, 5.15], [$ac + .77, 5.15]] as [$wa, $wb]) $s .= $blk($wa, $wa + .4, $wb, $wb + .3, 0, 5, '#374151');
      return $s;
  };
  $craneB = function ($ac) use ($blk, $P, $Y, $faceB) {
      $s = $blk($ac - .35, $ac + .35, .3, 9.6, 146, 153, $Y);
      $s .= $blk($ac - .12, $ac + .12, 4.15, 4.4, 153, 185, $Y);
      // tali penahan boom (forestay & backstay) berpasangan: tali baja gelap dengan pilinan terang
      $d = '';
      foreach ([-.3, .3] as $off) {
          [$tx, $ty] = $P($ac + $off * .3, 4.27, 185);
          foreach ([9.5, 7.2, .4, 2.0] as $bb) { [$ex, $ey] = $P($ac + $off, $bb, 153); $d .= 'M' . $tx . ' ' . $ty . 'L' . $ex . ' ' . $ey; }
      }
      $s .= '<path class="pt-rope-s" d="' . $d . '"/><path class="pt-rope-h" d="' . $d . '"/>';
      $s .= $blk($ac - .55, $ac + .55, 3.0, 4.1, 153, 167, '#f3f4f6');
      $s .= '<g transform="' . $faceB($ac - .55, 4.1, 153) . '"><rect x="4" y="-11" width="12" height="6" fill="#1e293b"/><text x="34" y="-4.5" text-anchor="middle" font-family="Inter,Arial,sans-serif" font-weight="900" font-size="7.5" fill="#9f1521">FST</text></g>';
      [$lx, $ly] = $P($ac, 9.55, 153);
      $s .= '<circle class="pt-beacon" cx="' . $lx . '" cy="' . ($ly - 3) . '" r="2.4"/>';
      return $s;
  };
  $trolley = fn ($ac) => $blk($ac - .38, $ac + .38, $B0 - .32, $B0 + .32, 141.5, 146, '#374151')
      . $blk($ac + .38, $ac + .72, $B0 - .22, $B0 + .22, 131, 141.5, '#f8fafc')
      . '<g transform="' . $faceB($ac + .38, $B0 + .22, 131) . '"><rect x="2" y="-9" width="11" height="4.5" fill="#1e293b"/></g>';
  // spreader + headblock (blok katrol tempat tali baja menggantung)
  $spreader = fn ($ac) => $blk($ac - .85, $ac + .85, $B0 - .33, $B0 + .33, $Z0, $Z0 + 3, '#f59e0b')
      . $blk($ac - .42, $ac + .42, $B0 - .2, $B0 + .2, $Z0 + 3, $Z0 + 6.5, '#1f2937')
      . $blk($ac - .3, $ac + .3, $B0 - .12, $B0 + .12, $Z0 + 6.5, $Z0 + 8, '#fbbf24');

  // ── Kapal: lambung 3D (haluan runcing & naik, lambung melebar), anjungan di buritan ──
  $bm = 7.575; $W0 = 1.375; $zB = $SHIPDECK; $zK = -2;
  $bowA = .7; $sternA = 16.6;
  $hwA = function ($a) use ($W0, $bowA, $sternA) {
      if ($a <= $bowA) return 0;
      if ($a < 3.2) return $W0 * pow(($a - $bowA) / (3.2 - $bowA), .55);
      if ($a > 16.2) return $W0 * (1 - ($a - 16.2) / ($sternA - 16.2) * .1);
      return $W0;
  };
  $topZ = fn ($a) => $zB + ($a < 2.7 ? 10 + 6 * pow((2.7 - $a) / 2.0, 1.4) : 0);
  $secs = [$bowA, .8, 1.0, 1.3, 1.7, 2.1, 2.5, 2.69, 2.71, 2.9, 3.2, 4.5, 6, 8, 10, 12, 14, 15.5, 16.2, $sternA];
  // titik sisi lambung pada parameter t (0 = dek, 1 = garis air), sisi s (+1 = +b, -1 = -b)
  $hp = function ($a, $t, $sd) use ($P, $bm, $hwA, $topZ, $zK) {
      $zt = $topZ($a); $w = $hwA($a);
      $z = $zt - $t * ($zt - $zK); $ww = $w * (1 - .12 * $t);
      return $P($a, $bm + $sd * $ww, $z);
  };
  $tAt = fn ($a, $z) => max(0, min(1, ($topZ($a) - $z) / ($topZ($a) - $zK)));
  $bands = [[null, 12, '#9f1521'], [12, 9.5, '#f8fafc'], [9.5, null, '#6b0f17']];
  $hull = '';
  // dek (dari tepi -b ke buritan lalu kembali di tepi +b)
  $deckPts = [];
  foreach ($secs as $a) $deckPts[] = $hp($a, 0, -1);
  foreach (array_reverse($secs) as $a) $deckPts[] = $hp($a, 0, 1);
  $hull .= '<polygon fill="#5c0b13" points="' . $pl($deckPts) . '"/>';
  $inner = [];
  foreach ([3.0, 16.0] as $a) $inner[] = $P($a, $bm - $W0 + .25, $zB);
  foreach ([16.0, 3.0] as $a) $inner[] = $P($a, $bm + $W0 - .25, $zB);
  $hull .= '<polygon fill="#3f0a10" points="' . $pl($inner) . '"/>';
  // sisi +b (terlihat) per pita warna, diarsir sesuai arah permukaan
  for ($i = 0; $i < count($secs) - 1; $i++) {
      $a0 = $secs[$i]; $a1 = $secs[$i + 1];
      $dw = $hwA($a1) - $hwA($a0); $da = $a1 - $a0; $len = sqrt($dw * $dw + $da * $da) ?: 1;
      $na = -$dw / $len; $nb = $da / $len;          // normal ke luar (+b)
      $f = ($nb * 1 + max($na, 0) * .74 + max(-$na, 0) * 1.12) / max(.0001, $nb + abs($na));
      foreach ($bands as [$zHi, $zLo, $col]) {
          $t0a = $zHi === null ? 0 : $tAt($a0, $zHi); $t0b = $zHi === null ? 0 : $tAt($a1, $zHi);
          $t1a = $zLo === null ? 1 : $tAt($a0, $zLo); $t1b = $zLo === null ? 1 : $tAt($a1, $zLo);
          $hull .= '<polygon fill="' . $shade($col, $f) . '" stroke="' . $shade($col, $f) . '" stroke-width=".4" points="' . $pl([$hp($a0, $t0a, 1), $hp($a1, $t0b, 1), $hp($a1, $t1b, 1), $hp($a0, $t1a, 1)]) . '"/>';
      }
  }
  // transom buritan (+a)
  foreach ($bands as [$zHi, $zLo, $col]) {
      $ta = $zHi === null ? 0 : $tAt($sternA, $zHi); $tb = $zLo === null ? 1 : $tAt($sternA, $zLo);
      $hull .= '<polygon fill="' . $shade($col, .72) . '" points="' . $pl([$hp($sternA, $ta, -1), $hp($sternA, $ta, 1), $hp($sternA, $tb, 1), $hp($sternA, $tb, -1)]) . '"/>';
  }
  // pagar dek, buih garis air, jangkar
  $rail = []; foreach ($secs as $a) $rail[] = $hp($a, 0, 1);
  $railB = []; foreach ($secs as $a) $railB[] = $hp($a, 0, -1);
  $hull .= '<polyline points="' . $pl($railB) . '" fill="none" stroke="#d1a3a8" stroke-width="1.1" opacity=".8"/>';
  $hull .= '<polyline points="' . $pl($rail) . '" fill="none" stroke="#f3d5d8" stroke-width="1.3"/>';
  $foam = []; foreach ($secs as $a) $foam[] = $hp($a, 1, 1);
  $hull .= '<polyline class="pt-foam" points="' . $pl($foam) . '" fill="none"/>';
  [$hx, $hy] = $hp(1.7, .3, 1);
  $hull .= '<ellipse cx="' . $hx . '" cy="' . $hy . '" rx="3.2" ry="2.2" fill="#1f0306"/><path d="M' . $hx . ' ' . ($hy + 2) . 'v7" stroke="#9ca3af" stroke-width="1.2"/>';
  $hull .= '<g transform="' . $faceB(4.4, $bm + $W0, 18) . '"><text x="0" y="-2" font-family="Inter,Arial,sans-serif" font-weight="900" font-size="8.5" fill="#fed802" letter-spacing="1">KM. FST UIS</text></g>';
  $hull .= '<g transform="' . $faceB(13.0, $bm + $W0, 18) . '"><text x="0" y="-2" font-family="Inter,Arial,sans-serif" font-weight="700" font-size="6.5" fill="#fff" opacity=".85">BATAM</text></g>';

  // ── Haluan: dek depan (forecastle) naik, pemecah ombak, mesin jangkar, tiang depan ──
  $fz = $zB + 10;
  $hull .= '<polygon fill="#4a0a10" points="' . $pl([$hp(.95, 0, -1), $hp(2.7, 0, -1), $hp(2.7, 0, 1), $hp(.95, 0, 1)]) . '"/>';
  // dinding depan forecastle (menghadap +a) dari dek utama ke dek depan
  $hull .= '<polygon fill="' . $shade('#9f1521', .74) . '" points="' . $pl([$P(2.7, $bm - $W0, $zB), $P(2.7, $bm + $W0, $zB), $P(2.7, $bm + $W0, $fz), $P(2.7, $bm - $W0, $fz)]) . '"/>';
  $hull .= $blk(2.45, 2.62, $bm - 1.15, $bm + 1.15, $fz, $fz + 9, '#e5e7eb');           // pemecah ombak
  foreach ([[1.3, -.55], [1.3, .35], [1.9, -.55], [1.9, .35]] as [$wa, $wb]) $hull .= $blk($wa, $wa + .28, $bm + $wb, $bm + $wb + .22, $fz + 6, $fz + 11, '#334155');
  [$fmx, $fmy] = $P(1.6, $bm, $fz + 6);
  $hull .= '<line x1="' . $fmx . '" y1="' . $fmy . '" x2="' . $fmx . '" y2="' . ($fmy - 34) . '" stroke="#e5e7eb" stroke-width="1.6"/><line x1="' . ($fmx - 6) . '" y1="' . ($fmy - 26) . '" x2="' . ($fmx + 6) . '" y2="' . ($fmy - 26) . '" stroke="#e5e7eb" stroke-width="1.2"/><circle class="pt-beacon" cx="' . $fmx . '" cy="' . ($fmy - 35) . '" r="1.8"/>';

  // ── Tumpukan kontainer muatan (warna-warni, 2 tingkat) di seluruh bay ──
  $cargoPal = ['#9f1521', '#fed802', '#e5e7eb', '#64748b', '#d97706', '#5c0b13', '#1e3a8a', '#b91c1c', '#f59e0b', '#94a3b8'];
  $cargo = [];
  $ci = 0;
  foreach (array_merge($shipCols[0], $shipCols[1]) as $sa) foreach ($shipRows as $sb) for ($tr = 0; $tr < $TIERS; $tr++) {
      $cargo[] = [round($sa + $sb + $tr * .01, 3), $cont($sa, $sb, $SHIPDECK + $tr * $CH, $cargoPal[($ci * 7 + $tr * 3 + (int) ($sa * 3)) % count($cargoPal)])];
      $ci++;
  }
  usort($cargo, fn ($x, $y) => $x[0] <=> $y[0]);

  // ── Anjungan (accommodation) bertingkat di buritan + sayap anjungan + radar + cerobong ──
  $sa0 = 14.75; $sa1 = 16.3; $sbA = 6.65; $sbB = 8.5;
  $bridge = $blk($sa0, $sa1, $sbA, $sbB, $zB, 118, '#f8fafc');
  $winB = ''; $winA = '';
  for ($lv = 0; $lv < 6; $lv++) {
      $y = -(10 + $lv * 13);
      $winB .= '<rect x="4" y="' . ($y - 4) . '" width="' . round(($sa1 - $sa0) * $K - 8, 1) . '" height="3.2" fill="#1e293b" opacity=".75"/>';
      $winA .= '<rect x="5" y="' . ($y - 4) . '" width="' . round(($sbB - $sbA) * $K - 10, 1) . '" height="3.2" fill="#1e293b" opacity=".75"/>';
      $winB .= '<path d="M0 ' . ($y + 3) . 'H' . round(($sa1 - $sa0) * $K, 1) . '" stroke="#cbd5e1" stroke-width=".8"/>';
  }
  $bridge .= '<g transform="' . $faceB($sa0, $sbB, $zB) . '">' . $winB . '</g><g transform="' . $faceA($sa1, $sbA, $zB) . '">' . $winA . '</g>';
  $bridge .= $blk($sa0 - .1, $sa1 - .25, 6.15, 9.0, 118, 124, '#e5e7eb');     // dek anjungan + sayap
  $bridge .= '<g transform="' . $faceB($sa0 - .1, 9.0, 118) . '"><rect x="6" y="-5" width="' . round(($sa1 - .25 - $sa0 + .1) * $K - 12, 1) . '" height="3" fill="#0f172a"/></g>';
  $bridge .= $blk($sa0 + .3, $sa1 - .5, 7.0, 8.15, 124, 130, '#f1f5f9');
  [$rmx, $rmy] = $P($sa0 + .6, 7.55, 130);
  $bridge .= '<line x1="' . $rmx . '" y1="' . $rmy . '" x2="' . $rmx . '" y2="' . ($rmy - 22) . '" stroke="#e5e7eb" stroke-width="1.6"/><rect x="' . ($rmx - 7) . '" y="' . ($rmy - 18) . '" width="14" height="2.2" fill="#e5e7eb"/><circle class="pt-beacon" cx="' . $rmx . '" cy="' . ($rmy - 23) . '" r="2"/>';
  $bridge .= $blk(16.0, 16.5, 7.25, 7.9, 100, 138, '#9f1521') . $blk(16.0, 16.5, 7.25, 7.9, 124, 129, '#fed802') . $blk(16.0, 16.5, 7.25, 7.9, 138, 140, '#1f2937');

  // ── Darat, laut, rel, lampu ──
  $ground = '';
  $ground .= '<polygon class="pt-sea" points="' . $pl([$P(-22, $QB), $P(40, $QB), $P(40, 12.5), $P(-22, 12.5)]) . '"/>';
  $waves = '';
  foreach ([6.0, 9.4, 10.3, 11.2, 12.0] as $wi => $wb) {
      [$x1, $y1] = $P(-22, $wb); [$x2, $y2] = $P(40, $wb);
      $waves .= '<line class="pt-wave" style="animation-delay:-' . ($wi * 1.7) . 's" x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '"/>';
  }
  $ground .= '<polygon class="pt-wall-a" points="' . $pl([$P($W, 0), $P($W, $QB), $P($W, $QB, -18), $P($W, 0, -18)]) . '"/>';
  $ground .= '<polygon class="pt-wall-b" points="' . $pl([$P(0, $QB), $P($W, $QB), $P($W, $QB, -18), $P(0, $QB, -18)]) . '"/>';
  $ground .= '<polygon class="pt-land" points="' . $pl([$P(0, 0), $P($W, 0), $P($W, $QB), $P(0, $QB)]) . '"/>';
  $ground .= '<polygon class="pt-road" points="' . $pl([$P(0, 3.3), $P($W, 3.3), $P($W, 5.55), $P(0, 5.55)]) . '"/>';
  foreach ([3.6, 5.3] as $rb) { [$x1, $y1] = $P(0, $rb); [$x2, $y2] = $P($W, $rb); $ground .= '<line class="pt-rail" x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '"/>'; }
  [$x1, $y1] = $P(0, 5.65); [$x2, $y2] = $P($W, 5.65);
  $ground .= '<line class="pt-edge" x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '"/>';
  foreach (array_merge($yardCols[0], $yardCols[1]) as $ya) foreach ([.75, 1.6, 2.45] as $yb) {
      $ground .= '<polygon class="pt-slot" points="' . $pl([$P($ya - .85, $yb - .36), $P($ya + .85, $yb - .36), $P($ya + .85, $yb + .36), $P($ya - .85, $yb + .36)]) . '"/>';
  }
  // fender di dinding dermaga
  for ($fa = 1; $fa < $W; $fa += 2.2) $ground .= '<polygon fill="#111827" points="' . $pl([$P($fa, $QB, -3), $P($fa + .35, $QB, -3), $P($fa + .35, $QB, -12), $P($fa, $QB, -12)]) . '"/>';
  $lamps = '';
  foreach ([.2, 4.5, 9.0, 13.3, 17.3] as $la) {
      [$lx, $ly] = $P($la, .15);
      $lamps .= '<circle cx="' . $lx . '" cy="' . ($ly - 46) . '" r="20" fill="url(#ptGlow)"/><line x1="' . $lx . '" y1="' . $ly . '" x2="' . $lx . '" y2="' . ($ly - 45) . '" stroke="#6b7280" stroke-width="2"/><rect x="' . ($lx - 4) . '" y="' . ($ly - 48) . '" width="8" height="3" rx="1" fill="#fff4b0"/>';
  }

  $vbX = -335; $vbY = -150; $vbW = 1050; $vbH = 683;
  $ptDesc = fn ($it) => trim(strip_tags($it->deskripsi ?? '')) ?: 'Akses layanan digital terpadu Fakultas Sains dan Teknologi';
  $ptJson = $ptItems->map(fn ($it) => ['nama' => $it->nama, 'desc' => $ptDesc($it), 'url' => $it->url ?: '#', 'logo' => $it->logo_url, 'icon' => $it->icon ?: 'bi-globe'])->values()->all();
@endphp

<section class="layanan-terkait-section pt-section" id="layanan-terkait">
  <div class="container position-relative">
    <div class="mirror-hall-badge" data-aos="fade-down">
      <span><i class="bi bi-grid-3x3-gap-fill me-1"></i> PORTAL DIGITAL & SISTEM INFORMASI</span>
    </div>
    <div class="text-center mb-3" data-aos="fade-up">
      <h2 class="layanan-terkait-title">{{ $layananTerkaitSetting->judul_seksi ?? 'LAYANAN TERKAIT' }}</h2>
      @if(!empty($layananTerkaitSetting?->subjudul_seksi))
        <p class="layanan-terkait-desc">“{{ $layananTerkaitSetting->subjudul_seksi }}”</p>
      @endif
    </div>


    <div class="row g-3 align-items-stretch">
      <div class="col-lg-8">
        <div class="pt-stage" id="ptPort" data-n="{{ $ptMax }}" data-hw="{{ $hw }}" data-hh="{{ $hh }}">
          <svg class="pt-svg" viewBox="{{ $vbX }} {{ $vbY }} {{ $vbW }} {{ $vbH }}" role="img" aria-label="Pelabuhan layanan digital FST">
            <defs>
              <radialGradient id="ptGlow"><stop offset="0" stop-color="#ffe9a8" stop-opacity=".55"/><stop offset="1" stop-color="#ffe9a8" stop-opacity="0"/></radialGradient>
            </defs>
            <g class="pt-ground">{!! $ground !!}</g>
            <g class="pt-waves">{!! $waves !!}</g>
            <g id="ptYard">
              @foreach($yard as [$key, $ya, $yb, $yz, $col, $item, $k])
                @if($item)
                  <g class="pt-ct is-svc" data-k="{{ $k }}" data-key="{{ $key }}" data-ha="{{ $ya }}" data-hb="{{ $yb }}" data-sa="{{ $svc[$k]['sa'] }}" data-sb="{{ $svc[$k]['sb'] }}" data-c="{{ $svc[$k]['c'] }}" tabindex="0" role="button" aria-label="{{ $item->nama }}"><title>{{ $item->nama }}</title>{!! $cont($ya, $yb, $yz, $col, $item) !!}</g>
                @else
                  <g class="pt-ct" data-key="{{ $key + ($yz ? .01 : 0) }}">{!! $cont($ya, $yb, $yz, $col) !!}</g>
                @endif
              @endforeach
            </g>
            @foreach([0, 1] as $c)
              <g class="pt-crane-a" id="ptCraneA{{ $c }}" data-a0="{{ $park[$c] }}">{!! $craneA($park[$c]) !!}</g>
            @endforeach
            <g id="ptShip">
              <g class="pt-hull">{!! $hull !!}</g>
              <g id="ptDeck">@foreach($cargo as [$ck, $csvg])<g class="pt-ct" data-key="{{ $ck }}">{!! $csvg !!}</g>@endforeach</g>
              <g class="pt-bridge">{!! $bridge !!}</g>
            </g>
            @foreach([0, 1] as $c)
              <g id="ptTrol{{ $c }}">{!! $trolley($park[$c]) !!}</g>
              @foreach([0, 1, 2, 3] as $r)<g class="pt-rope" id="ptRope{{ $c }}{{ $r }}"><line class="pt-rope-s"/><line class="pt-rope-h"/></g>@endforeach
            @endforeach
            <g id="ptCarry"></g>
            @foreach([0, 1] as $c)
              <g id="ptSpr{{ $c }}">{!! $spreader($park[$c]) !!}</g>
            @endforeach
            @foreach([0, 1] as $c)
              <g id="ptCraneB{{ $c }}">{!! $craneB($park[$c]) !!}</g>
            @endforeach
            <g class="pt-lamps">{!! $lamps !!}</g>
          </svg>
    
          <div class="pt-hud">
            <span class="pt-hud-t"><i class="pt-live"></i> PORT FST · TERMINAL LAYANAN <b id="ptClock">--:--</b></span>
            <span class="pt-hud-c"><i class="bi bi-box-seam"></i> Muatan <b id="ptLoad">0/{{ $ptMax }}</b></span>
            <span class="pt-hud-c"><i class="bi bi-life-preserver"></i> <b id="ptShipSt">Bersandar</b></span>
          </div>
          <div class="pt-hint"><i class="bi bi-hand-index-thumb"></i> Klik kontainer untuk melihat layanan</div>
        </div>
      </div>
      <div class="col-lg-4 pt-man-col">
        <aside class="pt-man" id="ptMan">
          <div class="pt-man-head">
            <span><i class="bi bi-clipboard-check"></i> MANIFEST MUATAN</span>
            <b id="ptManCount">0/{{ $ptN }}</b>
          </div>
          <div class="pt-man-sub"><i class="bi bi-life-preserver"></i> KM. FST UIS · <span id="ptManSt">Bersandar</span></div>
          <div class="pt-man-list" id="ptManList">
            @foreach($ptItems as $k => $it)
              @php $mc = $k < $ptMax ? $svc[$k]['col'] : '#64748b'; @endphp
              <a class="pt-box is-wait" data-k="{{ $k }}" href="{{ $it->url ?: '#' }}" target="_blank" rel="noopener noreferrer" style="--c: {{ $mc }}" title="{{ $it->nama }}">
                <span class="pt-box-logo">@if($it->logo_url)<img src="{{ $it->logo_url }}" alt="" loading="lazy">@else<i class="bi {{ $it->icon ?: 'bi-globe' }}"></i>@endif</span>
                <span class="pt-box-tx">
                  <small>CTR-{{ sprintf('%02d', $k + 1) }} · <em class="pt-box-st">Menunggu</em></small>
                  <strong>{{ $it->nama }}</strong>
                  <span>{{ \Illuminate\Support\Str::limit($ptDesc($it), 58) }}</span>
                </span>
                <i class="bi bi-box-arrow-up-right pt-box-go"></i>
              </a>
            @endforeach
          </div>
        </aside>
      </div>
    </div>
  </div>

  <script type="application/json" id="ptData">{!! json_encode($ptJson, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
</section>

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/layanan-pelabuhan.css') }}?v={{ filemtime(public_path('frontend/css/layanan-pelabuhan.css')) }}">
@endpush

@push('scripts')
<script>
(function () {
  var root = document.getElementById('ptPort');
  if (!root) return;
  var HW = +root.dataset.hw, HH = +root.dataset.hh, N = +root.dataset.n;
  var data = JSON.parse(document.getElementById('ptData').textContent || '[]');
  var CH = {{ $CH }}, DECK = {{ $DECK }}, B0 = {{ $B0 }}, Z0 = {{ $Z0 }}, TRAVEL = 126, PARKZ = 130, PARK = [{{ $park[0] }}, {{ $park[1] }}];
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var SPEED = reduce ? 0.35 : 1;
  var $ = function (id) { return document.getElementById(id); };
  var yard = $('ptYard'), deck = $('ptDeck'), carry = $('ptCarry'), ship = $('ptShip');
  var pad = function (v) { return (v < 10 ? '0' : '') + v; };

  function S(a, b, z) { return [(a - b) * HW, (a + b) * HH - z]; }
  function D(da, db, dz) { return 'translate(' + ((da - db) * HW).toFixed(1) + ',' + ((da + db) * HH - dz).toFixed(1) + ')'; }

  // ── data kontainer layanan ──
  var cts = [];
  [].forEach.call(root.querySelectorAll('.pt-ct.is-svc'), function (g) {
    cts[+g.dataset.k] = { el: g, k: +g.dataset.k, c: +g.dataset.c, ha: +g.dataset.ha, hb: +g.dataset.hb, sa: +g.dataset.sa, sb: +g.dataset.sb, key: +g.dataset.key, state: 'yard' };
  });

  // ── crane ──
  var cranes = [0, 1].map(function (c) {
    return { a0: PARK[c], a: PARK[c], tb: B0, hz: PARKZ, load: null,
      A: $('ptCraneA' + c), B: $('ptCraneB' + c), T: $('ptTrol' + c), Sp: $('ptSpr' + c), R: [0, 1, 2, 3].map(function (r) { var g = $('ptRope' + c + r); return g.querySelectorAll('line'); }) };
  });
  var ROPES = [[-.34, -.26, -.22, -.1], [-.34, .26, -.22, .1], [.34, -.26, .22, -.1], [.34, .26, .22, .1]];
  function draw(cr) {
    var da = cr.a - cr.a0;
    cr.A.setAttribute('transform', D(da, 0, 0));
    cr.B.setAttribute('transform', D(da, 0, 0));
    cr.T.setAttribute('transform', D(da, cr.tb - B0, 0));
    cr.Sp.setAttribute('transform', D(da, cr.tb - B0, cr.hz - Z0));
    // 4 tali baja: dari sudut bawah trolley menyempit ke katrol headblock
    ROPES.forEach(function (o, i) {
      var s = S(cr.a + o[0], cr.tb + o[1], 141.5), e = S(cr.a + o[2], cr.tb + o[3], cr.hz + 8);
      [].forEach.call(cr.R[i], function (ln) {
        ln.setAttribute('x1', s[0]); ln.setAttribute('y1', s[1]); ln.setAttribute('x2', e[0]); ln.setAttribute('y2', e[1]);
      });
    });
    if (cr.load) cr.load.el.setAttribute('transform', D(cr.a - cr.load.ha, cr.tb - cr.load.hb, cr.hz - CH));
  }
  cranes.forEach(draw);

  // ── engine animasi (berhenti saat section tidak terlihat) ──
  var visible = false;
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (en) { visible = en[0].isIntersecting; }, { threshold: 0.15 }).observe(root);
  } else visible = true;
  function anim(ms, fn) {
    ms = ms * SPEED;
    return new Promise(function (res) {
      var el = 0, last = performance.now();
      function f() {
        var now = performance.now(), dt = Math.max(0, Math.min(now - last, 200)); last = now;
        if (visible && !document.hidden) el += dt;
        var t = Math.max(0, Math.min(1, el / ms));
        fn(t < .5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2);
        if (t < 1) requestAnimationFrame(f); else res();
      }
      requestAnimationFrame(f);
    });
  }
  function wait(ms) { return anim(ms, function () {}); }
  function moveTo(cr, a, b) {
    var a1 = cr.a, b1 = cr.tb;
    var ms = Math.max(600, Math.abs(a - a1) * 320, Math.abs(b - b1) * 260);
    return anim(ms, function (t) { cr.a = a1 + (a - a1) * t; cr.tb = b1 + (b - b1) * t; draw(cr); });
  }
  function hoist(cr, z) {
    var z1 = cr.hz;
    return anim(Math.max(450, Math.abs(z - z1) * 14), function (t) { cr.hz = z1 + (z - z1) * t; draw(cr); });
  }
  function insertSorted(layer, g, key) {
    g.dataset.key = key;
    var kids = layer.children;
    for (var i = 0; i < kids.length; i++) if (+kids[i].dataset.key > key) { layer.insertBefore(g, kids[i]); return; }
    layer.appendChild(g);
  }

  // ── manifest (panel kanan) ──
  var boxes = [].slice.call(document.querySelectorAll('#ptManList .pt-box'));
  var manCount = $('ptManCount'), manSt = $('ptManSt'), manList = $('ptManList');
  var manualUntil = 0, loaded = 0;
  function setBox(k, state) {
    var b = boxes[k]; if (!b) return;
    b.classList.remove('is-wait', 'is-load', 'is-done', 'is-new');
    b.classList.add('is-' + state);
    b.querySelector('.pt-box-st').textContent = state === 'wait' ? 'Menunggu' : (state === 'load' ? 'Sedang dimuat' : '✓ Dimuat');
    if (state === 'done') { void b.offsetWidth; b.classList.add('is-new'); }
  }
  function reveal(b) {
    if (!b || !manList) return;
    var top = b.offsetTop - manList.offsetTop, bot = top + b.offsetHeight;
    if (top < manList.scrollTop || bot > manList.scrollTop + manList.clientHeight) manList.scrollTo({ top: top - 8, behavior: 'smooth' });
  }
  function select(k, manual) {
    if (!manual && Date.now() < manualUntil) return;
    if (manual) manualUntil = Date.now() + 12000;
    cts.forEach(function (c) { if (c) c.el.classList.toggle('is-sel', c.k === k); });
    boxes.forEach(function (b) { b.classList.toggle('is-sel', +b.dataset.k === k); });
    reveal(boxes[k]);
  }
  var queues = [[], []];
  function pick(k) {
    select(k, true);
    var ct = cts[k]; if (!ct || ct.state !== 'yard') return;
    var q = queues[ct.c], i = q.indexOf(k);
    if (i > 0) { q.splice(i, 1); q.unshift(k); }
  }
  root.addEventListener('click', function (e) { var g = e.target.closest('.pt-ct.is-svc'); if (g) pick(+g.dataset.k); });
  root.addEventListener('keydown', function (e) { if (e.key === 'Enter') { var g = e.target.closest('.pt-ct.is-svc'); if (g) pick(+g.dataset.k); } });
  boxes.forEach(function (b) { b.addEventListener('mouseenter', function () { var c = cts[+this.dataset.k]; cts.forEach(function (x) { if (x) x.el.classList.toggle('is-hl', x === c); }); });
    b.addEventListener('mouseleave', function () { cts.forEach(function (x) { if (x) x.el.classList.remove('is-hl'); }); }); });

  // ── jam & status ──
  var st = $('ptShipSt'), ld = $('ptLoad'), clk = $('ptClock');
  setInterval(function () { var d = new Date(); clk.textContent = pad(d.getHours()) + ':' + pad(d.getMinutes()); }, 1000);
  function status(s) { st.textContent = s; manSt.textContent = s; root.dataset.ship = s; }

  // ── kerja crane: ambil dari lapangan → angkat → taruh di dek ──
  async function work(c) {
    var cr = cranes[c];
    while (queues[c].length) {
      var ct = cts[queues[c].shift()];
      await moveTo(cr, ct.ha, ct.hb);
      await hoist(cr, CH + 0);
      ct.state = 'lift'; cr.load = ct; carry.appendChild(ct.el); setBox(ct.k, 'load'); select(ct.k, false);
      await hoist(cr, TRAVEL);
      await moveTo(cr, ct.sa, ct.sb);
      await hoist(cr, DECK + CH);
      cr.load = null; ct.state = 'ship';
      ct.el.setAttribute('transform', D(ct.sa - ct.ha, ct.sb - ct.hb, DECK));
      insertSorted(deck, ct.el, ct.sa + ct.sb + .05);
      loaded++; ld.textContent = loaded + '/' + N; setBox(ct.k, 'done'); manCount.textContent = loaded + '/' + boxes.length;
      await hoist(cr, TRAVEL);
    }
    await hoist(cr, TRAVEL);
    await moveTo(cr, PARK[c], B0);
    await hoist(cr, PARKZ);
  }

  async function cycle() {
    for (;;) {
      queues = [[], []];
      cts.forEach(function (ct) { if (ct) queues[ct.c].push(ct.k); });
      status('Bersandar · Muat');
      await Promise.all([work(0), work(1)]);
      status('Muatan penuh');
      await wait(1600);
      status('Berlayar');
      await anim(4200, function (t) { ship.setAttribute('transform', D(-24 * t * t, 0, 0)); ship.style.opacity = t > .75 ? (1 - (t - .75) / .25) : 1; });
      // kontainer kembali ke lapangan, kapal baru datang
      cts.forEach(function (ct) { if (!ct) return; ct.state = 'yard'; ct.el.removeAttribute('transform'); insertSorted(yard, ct.el, ct.key); ct.el.classList.add('is-back'); });
      setTimeout(function () { cts.forEach(function (ct) { if (ct) ct.el.classList.remove('is-back'); }); }, 900);
      loaded = 0; ld.textContent = '0/' + N; manCount.textContent = '0/' + boxes.length; cts.forEach(function (ct) { if (ct) setBox(ct.k, 'wait'); });
      status('Kapal datang');
      await anim(3800, function (t) { var u = 1 - t; ship.setAttribute('transform', D(24 * u * u, 0, 0)); ship.style.opacity = t < .2 ? t / .2 : 1; });
      ship.removeAttribute('transform');
      await wait(700);
    }
  }
  // yard awal: sort ulang data-key layanan agar insertSorted konsisten
  boxes.forEach(function (b) { if (!cts[+b.dataset.k]) setBox(+b.dataset.k, 'done'); });
  cycle();
})();
</script>
@endpush
