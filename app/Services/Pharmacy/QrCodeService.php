<?php

namespace App\Services\Pharmacy;

use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\MedicineQrCode;
use App\Models\Tenant;
use Illuminate\Support\Str;

/**
 * Pure-PHP ISO/IEC 18004 QR Code (Byte mode, ECC Level M) SVG generator
 * plus MedicineQrCode persistence helper. Zero external extension dependencies.
 */
class QrCodeService
{
    public function generateForTenant(Tenant $tenant, int $size = 240): string
    {
        $tenant->loadMissing('themeConfig');
        $slug = $tenant->qr_slug ?: $tenant->slug;
        $url = url("/{$slug}?src=qr");
        $fg = $tenant->themeConfig?->primary_color ?: '#0f172a';
        if (! preg_match('/^#[0-9a-fA-F]{6}$/', $fg)) {
            $fg = '#0f172a';
        }

        $svg = $this->renderSvg($url, $size, $fg, '#ffffff');
        $tenant->update([
            'qr_slug'        => $slug,
            'website_qr_svg' => $svg,
        ]);

        return $svg;
    }

    public function generateForMedicine(Medicine $medicine, ?MedicineBatch $batch = null): MedicineQrCode
    {
        $medicine->loadMissing('tenant');
        $batch = $batch ?? $medicine->nearestBatch();

        $tenantSlug = $medicine->tenant?->slug ?? 'demo';
        $payloadUrl = url("/{$tenantSlug}/medicine/{$medicine->slug}");

        $payloadJson = [
            'v'            => 1,
            'tenant'       => $tenantSlug,
            'medicine_id'  => $medicine->id,
            'name'         => $medicine->name,
            'generic_salt' => $medicine->generic_salt,
            'batch_no'     => $batch?->batch_no,
            'expiry_date'  => $batch?->expiry_date?->format('Y-m-d'),
            'mrp'          => (float) ($batch?->mrp ?? $medicine->mrp),
            'selling_price'=> (float) ($batch?->selling_price ?? $medicine->selling_price),
            'url'          => $payloadUrl,
        ];

        $svgMarkup = $this->renderSvg($payloadUrl, 180);

        $existing = MedicineQrCode::where('tenant_id', $medicine->tenant_id)
            ->where('medicine_id', $medicine->id)
            ->first();

        if ($existing) {
            $existing->update([
                'batch_id'     => $batch?->id,
                'payload_url'  => $payloadUrl,
                'payload_json' => $payloadJson,
                'svg_markup'   => $svgMarkup,
            ]);

            return $existing;
        }

        return MedicineQrCode::create([
            'tenant_id'     => $medicine->tenant_id,
            'medicine_id'   => $medicine->id,
            'batch_id'      => $batch?->id,
            'qr_code_token' => 'RX-' . strtoupper(Str::random(10)),
            'payload_url'   => $payloadUrl,
            'payload_json'  => $payloadJson,
            'svg_markup'    => $svgMarkup,
        ]);
    }

    public function renderSvg(string $data, int $size = 180, string $fg = '#0f172a', string $bg = '#ffffff'): string
    {
        $matrix = $this->encodeMatrix($data);
        $count = count($matrix);
        $quiet = 2;
        $total = $count + ($quiet * 2);

        $rects = [];
        for ($r = 0; $r < $count; $r++) {
            for ($c = 0; $c < $count; $c++) {
                if ($matrix[$r][$c]) {
                    $x = $c + $quiet;
                    $y = $r + $quiet;
                    $rects[] = "<rect x=\"{$x}\" y=\"{$y}\" width=\"1\" height=\"1\"/>";
                }
            }
        }

        $body = implode('', $rects);

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 {$total} {$total}\" width=\"{$size}\" height=\"{$size}\" shape-rendering=\"crispEdges\">"
            . "<rect width=\"{$total}\" height=\"{$total}\" fill=\"{$bg}\"/>"
            . "<g fill=\"{$fg}\">{$body}</g>"
            . '</svg>';
    }

    /**
     * Encodes UTF-8 string into a QR boolean matrix (ECC Level L, Versions 1-10).
     */
    private function encodeMatrix(string $text): array
    {
        $bytes = array_values(unpack('C*', $text) ?: []);
        $len = count($bytes);

        // Version capacities (ECC L, Byte mode): [version => [dataCodewords, ecCodewordsPerBlock, numBlocks, alignPatternPos]]
        $specs = [
            1  => [19, 7, 1, []],
            2  => [34, 10, 1, [6, 18]],
            3  => [55, 15, 1, [6, 22]],
            4  => [80, 20, 1, [6, 26]],
            5  => [108, 26, 1, [6, 30]],
            6  => [136, 18, 2, [6, 34]],
            7  => [156, 20, 2, [6, 22, 38]],
            8  => [194, 24, 2, [6, 24, 42]],
            9  => [232, 30, 2, [6, 26, 46]],
            10 => [274, 18, 4, [6, 28, 50]],
        ];

        $version = 10;
        foreach ($specs as $v => $spec) {
            $headerBits = $v <= 9 ? 12 : 20;
            $maxBytes = intdiv(($spec[0] * 8) - $headerBits, 8);
            if ($len <= $maxBytes) {
                $version = $v;
                break;
            }
        }

        [$totalDataCw, $ecCwPerBlock, $numBlocks, $alignPos] = $specs[$version];
        $maxBytes = intdiv(($totalDataCw * 8) - ($version <= 9 ? 12 : 20), 8);
        if ($len > $maxBytes) {
            $bytes = array_slice($bytes, 0, $maxBytes);
            $len = $maxBytes;
        }

        // Build bit stream: Mode 0100 (Byte), Char count (8 or 16 bits), Data bytes, Terminator, Pad
        $bits = '0100';
        $bits .= str_pad(decbin($len), $version <= 9 ? 8 : 16, '0', STR_PAD_LEFT);
        foreach ($bytes as $b) {
            $bits .= str_pad(decbin($b), 8, '0', STR_PAD_LEFT);
        }
        $capBits = $totalDataCw * 8;
        $bits .= str_repeat('0', min(4, $capBits - strlen($bits)));
        while (strlen($bits) % 8 !== 0) {
            $bits .= '0';
        }
        $padBytes = ['11101100', '00010001'];
        $padIdx = 0;
        while (strlen($bits) < $capBits) {
            $bits .= $padBytes[$padIdx % 2];
            $padIdx++;
        }

        $dataCw = [];
        for ($i = 0; $i < strlen($bits); $i += 8) {
            $dataCw[] = bindec(substr($bits, $i, 8));
        }

        // Split into blocks & compute Reed-Solomon EC
        $baseBlockLen = intdiv($totalDataCw, $numBlocks);
        $extraBlocks = $totalDataCw % $numBlocks;
        $blocks = [];
        $ecBlocks = [];
        $offset = 0;
        for ($b = 0; $b < $numBlocks; $b++) {
            $bLen = $baseBlockLen + ($b >= ($numBlocks - $extraBlocks) ? 1 : 0);
            $block = array_slice($dataCw, $offset, $bLen);
            $offset += $bLen;
            $blocks[] = $block;
            $ecBlocks[] = $this->rsEncode($block, $ecCwPerBlock);
        }

        // Interleave data and EC codewords
        $codewords = [];
        $maxBlockLen = $baseBlockLen + ($extraBlocks > 0 ? 1 : 0);
        for ($i = 0; $i < $maxBlockLen; $i++) {
            foreach ($blocks as $block) {
                if (isset($block[$i])) {
                    $codewords[] = $block[$i];
                }
            }
        }
        for ($i = 0; $i < $ecCwPerBlock; $i++) {
            foreach ($ecBlocks as $ec) {
                $codewords[] = $ec[$i];
            }
        }

        // Initialize matrix
        $size = 17 + ($version * 4);
        $matrix = array_fill(0, $size, array_fill(0, $size, null));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        // Finder patterns + separators
        $this->placeFinder($matrix, $reserved, 0, 0, $size);
        $this->placeFinder($matrix, $reserved, 0, $size - 7, $size);
        $this->placeFinder($matrix, $reserved, $size - 7, 0, $size);

        // Alignment patterns
        if (! empty($alignPos)) {
            foreach ($alignPos as $r) {
                foreach ($alignPos as $c) {
                    if ($reserved[$r][$c]) {
                        continue;
                    }
                    $this->placeAlignment($matrix, $reserved, $r, $c);
                }
            }
        }

        // Timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            $val = ($i % 2 === 0);
            if (! $reserved[6][$i]) {
                $matrix[6][$i] = $val;
                $reserved[6][$i] = true;
            }
            if (! $reserved[$i][6]) {
                $matrix[$i][6] = $val;
                $reserved[$i][6] = true;
            }
        }

        // Dark module & reserve format info areas
        $matrix[$size - 8][8] = true;
        $reserved[$size - 8][8] = true;
        for ($i = 0; $i < 9; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }
        for ($i = $size - 8; $i < $size; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }
        if ($version >= 7) {
            for ($r = 0; $r < 6; $r++) {
                for ($c = $size - 11; $c < $size - 8; $c++) {
                    $reserved[$r][$c] = true;
                    $reserved[$c][$r] = true;
                }
            }
        }

        // Place data bits in zig-zag
        $allBits = '';
        foreach ($codewords as $cw) {
            $allBits .= str_pad(decbin($cw), 8, '0', STR_PAD_LEFT);
        }
        $bitIdx = 0;
        $bitLen = strlen($allBits);
        $up = true;
        for ($col = $size - 1; $col >= 1; $col -= 2) {
            if ($col === 6) {
                $col--;
            }
            for ($i = 0; $i < $size; $i++) {
                $row = $up ? ($size - 1 - $i) : $i;
                for ($dc = 0; $dc < 2; $dc++) {
                    $c = $col - $dc;
                    if (! $reserved[$row][$c]) {
                        $bit = ($bitIdx < $bitLen) ? ($allBits[$bitIdx] === '1') : false;
                        $bitIdx++;
                        // Apply mask pattern 0: (row + col) % 2 === 0
                        if ((($row + $c) % 2) === 0) {
                            $bit = ! $bit;
                        }
                        $matrix[$row][$c] = $bit;
                    }
                }
            }
            $up = ! $up;
        }

        // Format info for ECC L (01) + Mask 0 (000) => precomputed 15-bit BCH: 111011111000100
        $formatBits = '111011111000100';
        $coords1 = [[8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8], [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8]];
        for ($i = 0; $i < 15; $i++) {
            $b = $formatBits[$i] === '1';
            [$r1, $c1] = $coords1[$i];
            $matrix[$r1][$c1] = $b;

            if ($i < 8) {
                $matrix[8][$size - 1 - $i] = $b;
            } else {
                $matrix[$size - 15 + $i][8] = $b;
            }
        }

        // Version info for versions >= 7 (precomputed 18-bit Golay)
        if ($version >= 7) {
            $verTable = [
                7  => 0x07C94,
                8  => 0x085BC,
                9  => 0x09A99,
                10 => 0x0A4D3,
            ];
            $vBits = str_pad(decbin($verTable[$version]), 18, '0', STR_PAD_LEFT);
            for ($i = 0; $i < 18; $i++) {
                $b = $vBits[17 - $i] === '1';
                $r = intdiv($i, 3);
                $c = $size - 11 + ($i % 3);
                $matrix[$r][$c] = $b;
                $matrix[$c][$r] = $b;
            }
        }

        return $matrix;
    }

    private function placeFinder(array &$matrix, array &$reserved, int $row, int $col, int $size): void
    {
        for ($r = -1; $r <= 7; $r++) {
            for ($c = -1; $c <= 7; $c++) {
                $rr = $row + $r;
                $cc = $col + $c;
                if ($rr < 0 || $rr >= $size || $cc < 0 || $cc >= $size) {
                    continue;
                }
                $reserved[$rr][$cc] = true;
                if ($r === -1 || $r === 7 || $c === -1 || $c === 7) {
                    $matrix[$rr][$cc] = false;
                } elseif ($r === 0 || $r === 6 || $c === 0 || $c === 6 || ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4)) {
                    $matrix[$rr][$cc] = true;
                } else {
                    $matrix[$rr][$cc] = false;
                }
            }
        }
    }

    private function placeAlignment(array &$matrix, array &$reserved, int $centerR, int $centerC): void
    {
        for ($r = -2; $r <= 2; $r++) {
            for ($c = -2; $c <= 2; $c++) {
                $rr = $centerR + $r;
                $cc = $centerC + $c;
                $reserved[$rr][$cc] = true;
                $matrix[$rr][$cc] = (abs($r) === 2 || abs($c) === 2 || ($r === 0 && $c === 0));
            }
        }
    }

    private function rsEncode(array $data, int $ecCount): array
    {
        // GF(256) log/antilog with primitive polynomial 0x11D (285)
        $exp = array_fill(0, 512, 0);
        $log = array_fill(0, 256, 0);
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            $exp[$i] = $x;
            $log[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            $exp[$i] = $exp[$i - 255];
        }

        // Generator polynomial
        $gen = [1];
        for ($i = 0; $i < $ecCount; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            for ($j = 0; $j < count($gen); $j++) {
                $next[$j] ^= $gen[$j];
                $next[$j + 1] ^= $gen[$j] === 0 ? 0 : $exp[$log[$gen[$j]] + $i];
            }
            $gen = $next;
        }

        $res = array_merge($data, array_fill(0, $ecCount, 0));
        for ($i = 0; $i < count($data); $i++) {
            $coef = $res[$i];
            if ($coef !== 0) {
                for ($j = 0; $j < count($gen); $j++) {
                    if ($gen[$j] !== 0) {
                        $res[$i + $j] ^= $exp[$log[$coef] + $log[$gen[$j]]];
                    }
                }
            }
        }

        return array_slice($res, count($data));
    }
}
