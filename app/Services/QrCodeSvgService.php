<?php

namespace App\Services;

/**
 * Self-contained QR Code SVG generator (ISO/IEC 18004 Byte mode, EC Level L)
 * so 2FA otpauth:// secrets are rendered locally without third-party APIs.
 */
class QrCodeSvgService
{
    /**
     * Version capacities (Level L, Byte mode): [version => [dataCodewords, ecPerBlock, blocksG1, dataG1, blocksG2, dataG2]]
     *
     * @var array<int, array{int, int, int, int, int, int}>
     */
    private const array VERSION_SPECS = [
        1 => [19, 7, 1, 19, 0, 0],
        2 => [34, 10, 1, 34, 0, 0],
        3 => [55, 15, 1, 55, 0, 0],
        4 => [80, 20, 1, 80, 0, 0],
        5 => [108, 26, 1, 108, 0, 0],
        6 => [136, 18, 2, 68, 0, 0],
        7 => [156, 20, 2, 78, 0, 0],
        8 => [194, 24, 2, 97, 0, 0],
        9 => [232, 30, 2, 116, 0, 0],
        10 => [274, 18, 2, 68, 2, 69],
    ];

    /**
     * Alignment pattern center coordinates per version.
     *
     * @var array<int, list<int>>
     */
    private const array ALIGNMENT_POSITIONS = [
        1 => [],
        2 => [6, 18],
        3 => [6, 22],
        4 => [6, 26],
        5 => [6, 30],
        6 => [6, 34],
        7 => [6, 22, 38],
        8 => [6, 24, 42],
        9 => [6, 26, 46],
        10 => [6, 28, 50],
    ];

    public function renderSvg(string $payload, int $size = 220): string
    {
        $matrix = $this->encode($payload);
        $count = count($matrix);
        $quiet = 4;
        $total = $count + ($quiet * 2);

        $rects = [];
        for ($r = 0; $r < $count; $r++) {
            for ($c = 0; $c < $count; $c++) {
                if ($matrix[$r][$c]) {
                    $x = $c + $quiet;
                    $y = $r + $quiet;
                    $rects[] = sprintf('<rect x="%d" y="%d" width="1" height="1"/>', $x, $y);
                }
            }
        }

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %d %d" width="%d" height="%d" shape-rendering="crispEdges"><rect width="%d" height="%d" fill="#ffffff"/><g fill="#0f172a">%s</g></svg>',
            $total,
            $total,
            $size,
            $size,
            $total,
            $total,
            implode('', $rects),
        );
    }

    /**
     * @return array<int, array<int, bool>>
     */
    private function encode(string $payload): array
    {
        $bytes = array_values(unpack('C*', $payload) ?: []);
        $len = count($bytes);

        $version = 1;
        foreach (self::VERSION_SPECS as $v => $spec) {
            $headerBits = $v <= 9 ? 12 : 20; // 4-bit mode + 8/16-bit length
            $maxBytes = (int) floor(($spec[0] * 8 - $headerBits) / 8);
            if ($len <= $maxBytes) {
                $version = $v;
                break;
            }
            $version = $v;
        }

        [$totalDataCw, $ecPerBlock, $b1, $d1, $b2, $d2] = self::VERSION_SPECS[$version];

        // Build bit stream: Mode 0100 (Byte) + char count + payload bytes + terminator + padding
        $bits = '0100';
        $countBits = $version <= 9 ? 8 : 16;
        $bits .= str_pad(decbin($len), $countBits, '0', STR_PAD_LEFT);
        foreach ($bytes as $b) {
            $bits .= str_pad(decbin($b), 8, '0', STR_PAD_LEFT);
        }

        $maxBits = $totalDataCw * 8;
        $bits .= str_repeat('0', min(4, max(0, $maxBits - strlen($bits))));
        while (strlen($bits) % 8 !== 0) {
            $bits .= '0';
        }

        $padBytes = ['11101100', '00010001'];
        $padIdx = 0;
        while (strlen($bits) < $maxBits) {
            $bits .= $padBytes[$padIdx % 2];
            $padIdx++;
        }

        $dataCodewords = [];
        for ($i = 0; $i < strlen($bits); $i += 8) {
            $dataCodewords[] = (int) bindec(substr($bits, $i, 8));
        }

        // Split into blocks and compute Reed-Solomon EC codewords
        $dataBlocks = [];
        $ecBlocks = [];
        $offset = 0;

        for ($i = 0; $i < $b1; $i++) {
            $block = array_slice($dataCodewords, $offset, $d1);
            $offset += $d1;
            $dataBlocks[] = $block;
            $ecBlocks[] = $this->rsEncode($block, $ecPerBlock);
        }
        for ($i = 0; $i < $b2; $i++) {
            $block = array_slice($dataCodewords, $offset, $d2);
            $offset += $d2;
            $dataBlocks[] = $block;
            $ecBlocks[] = $this->rsEncode($block, $ecPerBlock);
        }

        // Interleave data and EC codewords
        $finalCodewords = [];
        $maxDataLen = max($d1, $d2);
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($dataBlocks as $block) {
                if (isset($block[$i])) {
                    $finalCodewords[] = $block[$i];
                }
            }
        }
        for ($i = 0; $i < $ecPerBlock; $i++) {
            foreach ($ecBlocks as $block) {
                if (isset($block[$i])) {
                    $finalCodewords[] = $block[$i];
                }
            }
        }

        $finalBits = '';
        foreach ($finalCodewords as $cw) {
            $finalBits .= str_pad(decbin($cw), 8, '0', STR_PAD_LEFT);
        }

        $size = $version * 4 + 17;
        $modules = array_fill(0, $size, array_fill(0, $size, false));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        $this->placeFinder($modules, $reserved, 0, 0);
        $this->placeFinder($modules, $reserved, $size - 7, 0);
        $this->placeFinder($modules, $reserved, 0, $size - 7);
        $this->placeTiming($modules, $reserved, $size);
        $this->placeAlignment($modules, $reserved, $version);
        $this->reserveFormatAndVersion($modules, $reserved, $size, $version);

        // Place data bits in zig-zag
        $bitIdx = 0;
        $bitLen = strlen($finalBits);
        $upward = true;
        for ($right = $size - 1; $right >= 1; $right -= 2) {
            if ($right === 6) {
                $right = 5;
            }
            for ($step = 0; $step < $size; $step++) {
                $r = $upward ? ($size - 1 - $step) : $step;
                for ($dx = 0; $dx <= 1; $dx++) {
                    $c = $right - $dx;
                    if (! $reserved[$r][$c]) {
                        $dark = $bitIdx < $bitLen && $finalBits[$bitIdx] === '1';
                        $bitIdx++;
                        // Apply Mask 0: (r + c) % 2 === 0
                        if ((($r + $c) % 2) === 0) {
                            $dark = ! $dark;
                        }
                        $modules[$r][$c] = $dark;
                    }
                }
            }
            $upward = ! $upward;
        }

        $this->placeFormatInfo($modules, $size, 0);
        if ($version >= 7) {
            $this->placeVersionInfo($modules, $size, $version);
        }

        return $modules;
    }

    /**
     * @param  array<int, array<int, bool>>  $modules
     * @param  array<int, array<int, bool>>  $reserved
     */
    private function placeFinder(array &$modules, array &$reserved, int $row, int $col): void
    {
        $size = count($modules);
        for ($dr = -1; $dr <= 7; $dr++) {
            for ($dc = -1; $dc <= 7; $dc++) {
                $r = $row + $dr;
                $c = $col + $dc;
                if ($r < 0 || $r >= $size || $c < 0 || $c >= $size) {
                    continue;
                }
                $reserved[$r][$c] = true;
                $isDark = ($dr >= 0 && $dr <= 6 && ($dc === 0 || $dc === 6))
                    || ($dc >= 0 && $dc <= 6 && ($dr === 0 || $dr === 6))
                    || ($dr >= 2 && $dr <= 4 && $dc >= 2 && $dc <= 4);
                $modules[$r][$c] = $isDark;
            }
        }
    }

    /**
     * @param  array<int, array<int, bool>>  $modules
     * @param  array<int, array<int, bool>>  $reserved
     */
    private function placeTiming(array &$modules, array &$reserved, int $size): void
    {
        for ($i = 8; $i < $size - 8; $i++) {
            $dark = ($i % 2) === 0;
            $modules[6][$i] = $dark;
            $reserved[6][$i] = true;
            $modules[$i][6] = $dark;
            $reserved[$i][6] = true;
        }
    }

    /**
     * @param  array<int, array<int, bool>>  $modules
     * @param  array<int, array<int, bool>>  $reserved
     */
    private function placeAlignment(array &$modules, array &$reserved, int $version): void
    {
        $positions = self::ALIGNMENT_POSITIONS[$version];
        if ($positions === []) {
            return;
        }

        $first = $positions[0];
        $last = $positions[count($positions) - 1];

        foreach ($positions as $r) {
            foreach ($positions as $c) {
                if (($r === $first && $c === $first)
                    || ($r === $first && $c === $last)
                    || ($r === $last && $c === $first)) {
                    continue;
                }
                for ($dr = -2; $dr <= 2; $dr++) {
                    for ($dc = -2; $dc <= 2; $dc++) {
                        $reserved[$r + $dr][$c + $dc] = true;
                        $modules[$r + $dr][$c + $dc] = max(abs($dr), abs($dc)) !== 1;
                    }
                }
            }
        }
    }

    /**
     * @param  array<int, array<int, bool>>  $modules
     * @param  array<int, array<int, bool>>  $reserved
     */
    private function reserveFormatAndVersion(array &$modules, array &$reserved, int $size, int $version): void
    {
        for ($i = 0; $i <= 8; $i++) {
            if ($i !== 6) {
                $reserved[8][$i] = true;
                $reserved[$i][8] = true;
            }
        }
        for ($i = $size - 8; $i < $size; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }
        // Dark module
        $modules[$size - 8][8] = true;
        $reserved[$size - 8][8] = true;

        if ($version >= 7) {
            for ($i = 0; $i < 6; $i++) {
                for ($j = 0; $j < 3; $j++) {
                    $reserved[$i][$size - 11 + $j] = true;
                    $reserved[$size - 11 + $j][$i] = true;
                }
            }
        }
    }

    /**
     * @param  array<int, array<int, bool>>  $modules
     */
    private function placeFormatInfo(array &$modules, int $size, int $mask): void
    {
        // EC Level L = 01, Mask = $mask (000) -> 5-bit data = 01000 = 8
        $data = (0b01 << 3) | $mask;
        $rem = $data << 10;
        for ($i = 14; $i >= 10; $i--) {
            if (($rem >> $i) & 1) {
                $rem ^= 0x537 << ($i - 10);
            }
        }
        $bits = (($data << 10) | $rem) ^ 0x5412;

        for ($i = 0; $i < 15; $i++) {
            $dark = (($bits >> $i) & 1) === 1;
            if ($i < 6) {
                $modules[$i][8] = $dark;
            } elseif ($i < 8) {
                $modules[$i + 1][8] = $dark;
            } else {
                $modules[$size - 15 + $i][8] = $dark;
            }

            if ($i < 8) {
                $modules[8][$size - 1 - $i] = $dark;
            } elseif ($i < 9) {
                $modules[8][7] = $dark;
            } else {
                $modules[8][14 - $i] = $dark;
            }
        }
    }

    /**
     * @param  array<int, array<int, bool>>  $modules
     */
    private function placeVersionInfo(array &$modules, int $size, int $version): void
    {
        $rem = $version << 12;
        for ($i = 17; $i >= 12; $i--) {
            if (($rem >> $i) & 1) {
                $rem ^= 0x1F25 << ($i - 12);
            }
        }
        $bits = ($version << 12) | $rem;

        for ($i = 0; $i < 18; $i++) {
            $dark = (($bits >> $i) & 1) === 1;
            $r = intdiv($i, 3);
            $c = $size - 11 + ($i % 3);
            $modules[$r][$c] = $dark;
            $modules[$c][$r] = $dark;
        }
    }

    /**
     * @param  list<int>  $data
     * @return list<int>
     */
    private function rsEncode(array $data, int $ecCount): array
    {
        $gen = [1];
        for ($i = 0; $i < $ecCount; $i++) {
            $gen = $this->gfPolyMul($gen, [1, $this->gfExp($i)]);
        }

        $res = array_merge($data, array_fill(0, $ecCount, 0));
        $dataLen = count($data);
        for ($i = 0; $i < $dataLen; $i++) {
            $coef = $res[$i];
            if ($coef !== 0) {
                for ($j = 0; $j < count($gen); $j++) {
                    $res[$i + $j] ^= $this->gfMul($gen[$j], $coef);
                }
            }
        }

        return array_slice($res, $dataLen);
    }

    /**
     * @param  array<int, int>  $p
     * @param  array<int, int>  $q
     * @return array<int, int>
     */
    private function gfPolyMul(array $p, array $q): array
    {
        $res = array_fill(0, count($p) + count($q) - 1, 0);
        foreach ($p as $i => $pi) {
            foreach ($q as $j => $qj) {
                $res[$i + $j] ^= $this->gfMul($pi, $qj);
            }
        }

        return $res;
    }

    private function gfExp(int $n): int
    {
        $x = 1;
        $n %= 255;
        for ($i = 0; $i < $n; $i++) {
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }

        return $x;
    }

    private function gfMul(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }
        $res = 0;
        for ($i = 0; $i < 8; $i++) {
            if ($b & 1) {
                $res ^= $a;
            }
            $hi = $a & 0x80;
            $a = ($a << 1) & 0xFF;
            if ($hi) {
                $a ^= 0x1D;
            }
            $b >>= 1;
        }

        return $res;
    }
}
