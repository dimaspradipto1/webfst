<?php

namespace App\Support;

/**
 * Mendeteksi kotak/card bergaris tepi gelap pada gambar bagan struktur organisasi.
 * Hasil dalam persen (0-100) agar tidak bergantung pada ukuran tampilan.
 */
class StrukturBoxDetector
{
    private const MAX_SIDE = 2600;

    /**
     * @return array<int, array{x: float, y: float, w: float, h: float}>
     */
    public static function detect(string $file): array
    {
        if (! function_exists('imagecreatefromstring') || ! is_file($file)) {
            return [];
        }

        $src = @imagecreatefromstring((string) file_get_contents($file));
        if (! $src) {
            return [];
        }

        $W0 = imagesx($src);
        $H0 = imagesy($src);
        $k = min(1, self::MAX_SIDE / max($W0, $H0));
        if ($k < 1) {
            $im = imagecreatetruecolor((int) round($W0 * $k), (int) round($H0 * $k));
            imagefill($im, 0, 0, imagecolorallocate($im, 255, 255, 255));
            imagecopyresampled($im, $src, 0, 0, 0, 0, imagesx($im), imagesy($im), $W0, $H0);
            imagedestroy($src);
        } else {
            $im = $src;
        }
        $W = imagesx($im);
        $H = imagesy($im);

        // peta piksel gelap per baris ('1' = gelap)
        $dark = [];
        for ($y = 0; $y < $H; $y++) {
            $row = '';
            for ($x = 0; $x < $W; $x++) {
                $c = imagecolorat($im, $x, $y);
                $a = ($c >> 24) & 127; // transparan dianggap putih
                $l = $a > 100 ? 255 : ((($c >> 16) & 255) * 3 + (($c >> 8) & 255) * 6 + ($c & 255)) / 10;
                $row .= $l < 110 ? '1' : '0';
            }
            $dark[$y] = $row;
        }
        imagedestroy($im);

        // segmen garis horizontal
        $minLen = max(30, (int) ($W * 0.018));
        $segs = [];
        for ($y = 0; $y < $H; $y++) {
            if (preg_match_all('/1{'.$minLen.',}/', $dark[$y], $m, PREG_OFFSET_CAPTURE)) {
                foreach ($m[0] as $g) {
                    $segs[] = [$g[1], $g[1] + strlen($g[0]) - 1, $y];
                }
            }
        }
        if (count($segs) > 4000) {
            return [];
        }

        $col = function (int $x, int $y1, int $y2) use ($dark, $W): float {
            $n = 0;
            for ($y = $y1; $y <= $y2; $y++) {
                if ($dark[$y][$x] === '1' || ($x > 0 && $dark[$y][$x - 1] === '1') || ($x + 1 < $W && $dark[$y][$x + 1] === '1')) {
                    $n++;
                }
            }

            return $n / max(1, $y2 - $y1 + 1);
        };

        // pasangan garis atas-bawah dengan sisi kiri & kanan tegak = persegi panjang
        $rects = [];
        $maxH = 0.25 * $H;
        foreach ($segs as $a) {
            foreach ($segs as $b) {
                $dy = $b[2] - $a[2];
                if ($dy <= 20 || $dy > $maxH || abs($a[0] - $b[0]) > 4 || abs($a[1] - $b[1]) > 4) {
                    continue;
                }
                $x1 = max($a[0], $b[0]);
                $x2 = min($a[1], $b[1]);
                if ($col($x1 + 1, $a[2], $b[2]) < .92 || $col($x2 - 1, $a[2], $b[2]) < .92) {
                    continue;
                }
                $rects[] = [$x1, $a[2], $x2, $b[2]];
            }
        }

        // gabungkan duplikat akibat garis tebal
        $uniq = [];
        foreach ($rects as $r) {
            foreach ($uniq as &$u) {
                if (abs($u[0] - $r[0]) <= 4 && abs($u[1] - $r[1]) <= 4 && abs($u[2] - $r[2]) <= 4 && abs($u[3] - $r[3]) <= 4) {
                    $u = [min($u[0], $r[0]), min($u[1], $r[1]), max($u[2], $r[2]), max($u[3], $r[3])];
                    continue 2;
                }
            }
            unset($u);
            $uniq[] = $r;
        }

        $contains = fn ($o, $r) => $r !== $o && $r[0] >= $o[0] - 2 && $r[1] >= $o[1] - 2 && $r[2] <= $o[2] + 2 && $r[3] <= $o[3] + 2;
        $width = fn ($r) => $r[2] - $r[0];
        $height = fn ($r) => $r[3] - $r[1];

        // 1) buang gabungan card bertumpuk (berisi kotak lain dengan lebar sama tapi lebih pendek)
        $uniq = array_values(array_filter($uniq, function ($r) use ($uniq, $contains, $width, $height) {
            foreach ($uniq as $s) {
                if ($contains($r, $s) && abs($width($s) - $width($r)) <= 6 && $height($s) < 0.75 * $height($r)) {
                    return false;
                }
            }

            return true;
        }));

        // 2) buang sel di dalam card (berada di dalam kotak yang ukurannya sebanding)
        $cards = array_values(array_filter($uniq, function ($r) use ($uniq, $contains, $width, $height) {
            foreach ($uniq as $o) {
                $frame = $height($o) > 2.2 * $height($r) && $width($o) > 1.6 * $width($r);
                if (! $frame && $contains($o, $r)) {
                    return false;
                }
            }

            return true;
        }));

        // 3) buang bingkai kelompok (berisi card lain)
        $cards = array_values(array_filter($cards, function ($r) use ($cards, $contains) {
            foreach ($cards as $s) {
                if ($contains($r, $s)) {
                    return false;
                }
            }

            return true;
        }));

        usort($cards, fn ($p, $q) => abs($p[1] - $q[1]) > 15 ? $p[1] <=> $q[1] : $p[0] <=> $q[0]);

        return array_map(fn ($r) => [
            'x' => round($r[0] / $W * 100, 3),
            'y' => round($r[1] / $H * 100, 3),
            'w' => round(($r[2] - $r[0]) / $W * 100, 3),
            'h' => round(($r[3] - $r[1]) / $H * 100, 3),
        ], $cards);
    }
}
