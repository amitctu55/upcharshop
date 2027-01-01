<?php

namespace App\Services\Pharmacy;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\StockMovement;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BulkMedicineImportService
{
    public function __construct(private readonly QrCodeService $qrCodeService)
    {
    }

    public static function sampleCsv(): string
    {
        $headers = [
            'name', 'generic_salt', 'brand', 'category', 'schedule_type',
            'dosage_form', 'pack_size', 'rack_shelf', 'batch_no', 'mfg_date',
            'expiry_date', 'purchase_price', 'mrp', 'selling_price', 'stock_qty', 'reorder_level',
        ];
        $rows = [
            ['Dolo 650mg Tablet', 'Paracetamol 650mg', 'Micro Labs', 'Fever & Pain', 'OTC', 'Tablet', '15 Tablets', 'A-01', 'DL650-26A', '2026-01-15', '2028-01-14', '21.50', '33.60', '30.00', '120', '20'],
            ['Augmentin 625 Duo', 'Amoxycillin 500mg + Clavulanic Acid 125mg', 'GSK', 'Antibiotics', 'Rx', 'Tablet', '10 Tablets', 'B-04', 'AUG625-9B', '2026-02-01', '2027-11-30', '145.00', '223.00', '198.00', '45', '15'],
        ];

        $out = fopen('php://temp', 'r+');
        fputcsv($out, $headers);
        foreach ($rows as $row) {
            fputcsv($out, $row);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $csv ?: '';
    }

    /**
     * Parse CSV or XLSX file into normalized associative rows.
     */
    public function parseFile(string $filePath, string $extension): array
    {
        $ext = strtolower($extension);
        if ($ext === 'xlsx') {
            return $this->parseXlsx($filePath);
        }

        return $this->parseCsv($filePath);
    }

    private function parseCsv(string $filePath): array
    {
        $handle = fopen($filePath, 'r');
        if (! $handle) {
            return [];
        }

        $headers = fgetcsv($handle);
        if (! $headers) {
            fclose($handle);
            return [];
        }
        $headers = array_map(fn ($h) => Str::snake(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', $h))), $headers);

        $rows = [];
        $lineNum = 1;
        while (($data = fgetcsv($handle)) !== false) {
            $lineNum++;
            if (count(array_filter($data, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }
            $row = [];
            foreach ($headers as $idx => $key) {
                if ($key !== '') {
                    $row[$key] = isset($data[$idx]) ? trim((string) $data[$idx]) : '';
                }
            }
            $row['_row_number'] = $lineNum;
            $rows[] = $row;
        }
        fclose($handle);

        return $rows;
    }

    private function parseXlsx(string $filePath): array
    {
        if (! class_exists(\ZipArchive::class)) {
            return [];
        }
        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [];
        }

        $sharedStrings = [];
        if (($ssXml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $xml = @simplexml_load_string($ssXml);
            if ($xml) {
                foreach ($xml->si as $si) {
                    $sharedStrings[] = isset($si->t) ? (string) $si->t : implode('', array_map(fn ($r) => (string) $r->t, iterator_to_array($si->r ?? [])));
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheetXml === false) {
            return [];
        }

        $xml = @simplexml_load_string($sheetXml);
        if (! $xml) {
            return [];
        }

        $rawRows = [];
        foreach ($xml->sheetData->row as $rowNode) {
            $rowValues = [];
            foreach ($rowNode->c as $cell) {
                $ref = (string) $cell['r'];
                $colLetters = preg_replace('/\d+/', '', $ref);
                $colIdx = $this->colLettersToIndex($colLetters);
                $type = (string) $cell['t'];
                $val = (string) $cell->v;
                if ($type === 's' && isset($sharedStrings[(int) $val])) {
                    $val = $sharedStrings[(int) $val];
                }
                $rowValues[$colIdx] = trim($val);
            }
            if (! empty($rowValues)) {
                $maxCol = max(array_keys($rowValues));
                $normalized = [];
                for ($i = 0; $i <= $maxCol; $i++) {
                    $normalized[] = $rowValues[$i] ?? '';
                }
                $rawRows[] = $normalized;
            }
        }

        if (count($rawRows) < 2) {
            return [];
        }

        $headers = array_map(fn ($h) => Str::snake(trim($h)), array_shift($rawRows));
        $rows = [];
        foreach ($rawRows as $idx => $data) {
            $row = [];
            foreach ($headers as $cIdx => $key) {
                if ($key !== '') {
                    $row[$key] = $data[$cIdx] ?? '';
                }
            }
            $row['_row_number'] = $idx + 2;
            $rows[] = $row;
        }

        return $rows;
    }

    private function colLettersToIndex(string $letters): int
    {
        $index = 0;
        $letters = strtoupper($letters);
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = ($index * 26) + (ord($letters[$i]) - 64);
        }

        return max(0, $index - 1);
    }

    /**
     * Validate parsed rows before import.
     *
     * @return array{valid: array<int, array<string, mixed>>, errors: array<int, array<string, mixed>>}
     */
    public function validateRows(array $rows): array
    {
        $valid = [];
        $errors = [];

        foreach ($rows as $row) {
            $rowErrors = [];
            $name = trim((string) ($row['name'] ?? ''));
            $batchNo = trim((string) ($row['batch_no'] ?? ''));
            $expiry = trim((string) ($row['expiry_date'] ?? ''));
            $mrp = $row['mrp'] ?? '';
            $stockQty = $row['stock_qty'] ?? '';

            if ($name === '') {
                $rowErrors[] = 'Medicine name is required';
            }
            if ($batchNo === '') {
                $rowErrors[] = 'Batch number is required';
            }
            if ($expiry === '' || strtotime($expiry) === false) {
                $rowErrors[] = 'Valid expiry_date (YYYY-MM-DD) is required';
            }
            if (! is_numeric($mrp) || (float) $mrp < 0) {
                $rowErrors[] = 'Valid MRP is required';
            }
            if (! is_numeric($stockQty) || (int) $stockQty < 0) {
                $rowErrors[] = 'Valid non-negative stock_qty is required';
            }

            if (! empty($rowErrors)) {
                $errors[] = [
                    'row_number' => $row['_row_number'] ?? '?',
                    'name'       => $name ?: '(empty)',
                    'batch_no'   => $batchNo ?: '(empty)',
                    'errors'     => $rowErrors,
                ];
            } else {
                $valid[] = $row;
            }
        }

        return ['valid' => $valid, 'errors' => $errors];
    }

    /**
     * Upsert validated rows by Medicine Name + Batch and auto-generate QR codes.
     *
     * @return array{inserted: int, updated: int, failed: int}
     */
    public function importValidRows(Tenant $tenant, array $validRows): array
    {
        $inserted = 0;
        $updated = 0;
        $failed = 0;

        DB::transaction(function () use ($tenant, $validRows, &$inserted, &$updated, &$failed) {
            foreach ($validRows as $row) {
                try {
                    $categoryId = null;
                    $catName = trim((string) ($row['category'] ?? ''));
                    if ($catName !== '') {
                        $cat = Category::firstOrCreate(
                            ['tenant_id' => $tenant->id, 'slug' => Str::slug($catName)],
                            ['name' => $catName, 'is_active' => true]
                        );
                        $categoryId = $cat->id;
                    }

                    $name = trim((string) $row['name']);
                    $slug = Str::slug($name);
                    $medicine = Medicine::where('tenant_id', $tenant->id)
                        ->where(fn ($q) => $q->where('slug', $slug)->orWhere('name', $name))
                        ->first();

                    $isNewMedicine = $medicine === null;
                    $qty = (int) $row['stock_qty'];
                    $mrp = (float) $row['mrp'];
                    $sellingPrice = is_numeric($row['selling_price'] ?? null) ? (float) $row['selling_price'] : $mrp;
                    $purchasePrice = is_numeric($row['purchase_price'] ?? null) ? (float) $row['purchase_price'] : round($mrp * 0.72, 2);
                    $schedule = strtoupper(trim((string) ($row['schedule_type'] ?? 'OTC'))) === 'RX' ? 'Rx' : 'OTC';

                    if ($isNewMedicine) {
                        $medicine = Medicine::create([
                            'tenant_id'      => $tenant->id,
                            'category_id'    => $categoryId,
                            'name'           => $name,
                            'slug'           => $slug,
                            'generic_salt'   => $row['generic_salt'] ?? null,
                            'brand'          => $row['brand'] ?? null,
                            'schedule_type'  => $schedule,
                            'dosage_form'    => $row['dosage_form'] ?? null,
                            'pack_size'      => $row['pack_size'] ?? null,
                            'rack_shelf'     => $row['rack_shelf'] ?? null,
                            'mrp'            => $mrp,
                            'selling_price'  => $sellingPrice,
                            'purchase_price' => $purchasePrice,
                            'stock_qty'      => $qty,
                            'reorder_level'  => is_numeric($row['reorder_level'] ?? null) ? (int) $row['reorder_level'] : 10,
                            'is_active'      => true,
                        ]);
                        $inserted++;
                    } else {
                        $medicine->update([
                            'category_id'    => $categoryId ?? $medicine->category_id,
                            'generic_salt'   => ($row['generic_salt'] ?? '') !== '' ? $row['generic_salt'] : $medicine->generic_salt,
                            'brand'          => ($row['brand'] ?? '') !== '' ? $row['brand'] : $medicine->brand,
                            'schedule_type'  => $schedule,
                            'rack_shelf'     => ($row['rack_shelf'] ?? '') !== '' ? $row['rack_shelf'] : $medicine->rack_shelf,
                            'mrp'            => $mrp,
                            'selling_price'  => $sellingPrice,
                            'purchase_price' => $purchasePrice,
                            'stock_qty'      => $medicine->stock_qty + $qty,
                        ]);
                        $updated++;
                    }

                    $batch = MedicineBatch::updateOrCreate(
                        [
                            'tenant_id'   => $tenant->id,
                            'medicine_id' => $medicine->id,
                            'batch_no'    => trim((string) $row['batch_no']),
                        ],
                        [
                            'mfg_date'       => ! empty($row['mfg_date']) ? date('Y-m-d', strtotime($row['mfg_date'])) : null,
                            'expiry_date'    => date('Y-m-d', strtotime($row['expiry_date'])),
                            'purchase_price' => $purchasePrice,
                            'mrp'            => $mrp,
                            'selling_price'  => $sellingPrice,
                            'qty_received'   => $qty,
                            'qty_available'  => $qty,
                            'is_active'      => true,
                        ]
                    );

                    StockMovement::create([
                        'tenant_id'     => $tenant->id,
                        'medicine_id'   => $medicine->id,
                        'batch_id'      => $batch->id,
                        'type'          => 'bulk_import',
                        'qty_change'    => $qty,
                        'balance_after' => $medicine->stock_qty,
                        'notes'         => "Bulk import batch {$batch->batch_no}",
                        'user_id'       => auth()->id(),
                    ]);

                    $this->qrCodeService->generateForMedicine($medicine, $batch);
                } catch (\Throwable $e) {
                    $failed++;
                }
            }

            AuditLog::record('medicines.bulk_imported', $tenant->id, null, [
                'inserted' => $inserted,
                'updated'  => $updated,
                'failed'   => $failed,
            ]);
        });

        return compact('inserted', 'updated', 'failed');
    }
}
