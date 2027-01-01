<?php

namespace App\Services\Pharmacy;

use App\Models\AuditLog;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function __construct(private readonly QrCodeService $qrCodeService)
    {
    }

    /**
     * Apply purchase line items: upsert batches, increment medicine stock,
     * update latest cost/MRP/selling price, log stock movements, and refresh QR codes.
     */
    public function applyPurchaseItems(Purchase $purchase, array $items): void
    {
        DB::transaction(function () use ($purchase, $items) {
            $subtotal = 0;

            foreach ($items as $item) {
                $medicine = Medicine::where('tenant_id', $purchase->tenant_id)
                    ->findOrFail($item['medicine_id']);

                $qty = (int) $item['qty'];
                $purchasePrice = (float) $item['purchase_price'];
                $mrp = (float) $item['mrp'];
                $sellingPrice = (float) ($item['selling_price'] ?? $mrp);
                $lineTotal = round($qty * $purchasePrice, 2);
                $subtotal += $lineTotal;

                $batch = MedicineBatch::firstOrNew([
                    'tenant_id'   => $purchase->tenant_id,
                    'medicine_id' => $medicine->id,
                    'batch_no'    => trim((string) $item['batch_no']),
                ]);

                $batch->mfg_date = $item['mfg_date'] ?? $batch->mfg_date;
                $batch->expiry_date = $item['expiry_date'];
                $batch->purchase_price = $purchasePrice;
                $batch->mrp = $mrp;
                $batch->selling_price = $sellingPrice;
                $batch->qty_received = ($batch->qty_received ?? 0) + $qty;
                $batch->qty_available = ($batch->qty_available ?? 0) + $qty;
                $batch->is_active = true;
                $batch->save();

                PurchaseItem::create([
                    'tenant_id'      => $purchase->tenant_id,
                    'purchase_id'    => $purchase->id,
                    'medicine_id'    => $medicine->id,
                    'batch_id'       => $batch->id,
                    'batch_no'       => $batch->batch_no,
                    'mfg_date'       => $batch->mfg_date,
                    'expiry_date'    => $batch->expiry_date,
                    'qty'            => $qty,
                    'purchase_price' => $purchasePrice,
                    'mrp'            => $mrp,
                    'selling_price'  => $sellingPrice,
                    'line_total'     => $lineTotal,
                ]);

                $medicine->stock_qty = ($medicine->stock_qty ?? 0) + $qty;
                $medicine->purchase_price = $purchasePrice;
                $medicine->mrp = $mrp;
                $medicine->selling_price = $sellingPrice;
                $medicine->save();

                StockMovement::create([
                    'tenant_id'      => $purchase->tenant_id,
                    'medicine_id'    => $medicine->id,
                    'batch_id'       => $batch->id,
                    'type'           => 'purchase',
                    'qty_change'     => $qty,
                    'balance_after'  => $medicine->stock_qty,
                    'reference_type' => Purchase::class,
                    'reference_id'   => $purchase->id,
                    'notes'          => "Invoice {$purchase->invoice_no} ({$purchase->supplier_name})",
                    'user_id'        => auth()->id(),
                ]);

                $this->qrCodeService->generateForMedicine($medicine, $batch);
            }

            $purchase->update([
                'subtotal'     => $subtotal,
                'total_amount' => round($subtotal + (float) $purchase->tax_amount, 2),
            ]);

            AuditLog::record('purchase.recorded', $purchase->tenant_id, $purchase, [
                'invoice_no' => $purchase->invoice_no,
                'items'      => count($items),
                'total'      => $purchase->total_amount,
            ]);
        });
    }

    /**
     * Dispense stock (FEFO by default) and log movement.
     */
    public function dispense(Medicine $medicine, int $qty, ?MedicineBatch $batch = null, ?string $notes = null): StockMovement
    {
        return DB::transaction(function () use ($medicine, $qty, $batch, $notes) {
            $qty = max(1, $qty);
            $actualDeduction = min($qty, max(0, $medicine->stock_qty));

            if ($batch && $batch->qty_available > 0) {
                $deduct = min($actualDeduction, $batch->qty_available);
                $batch->decrement('qty_available', $deduct);
            } else {
                $remaining = $actualDeduction;
                $batches = $medicine->batches()
                    ->where('qty_available', '>', 0)
                    ->orderBy('expiry_date')
                    ->get();

                foreach ($batches as $b) {
                    if ($remaining <= 0) {
                        break;
                    }
                    $take = min($remaining, $b->qty_available);
                    $b->decrement('qty_available', $take);
                    $remaining -= $take;
                    $batch ??= $b;
                }
            }

            $medicine->stock_qty = max(0, $medicine->stock_qty - $actualDeduction);
            $medicine->save();

            $movement = StockMovement::create([
                'tenant_id'     => $medicine->tenant_id,
                'medicine_id'   => $medicine->id,
                'batch_id'      => $batch?->id,
                'type'          => 'dispense',
                'qty_change'    => -$actualDeduction,
                'balance_after' => $medicine->stock_qty,
                'notes'         => $notes ?? 'Counter dispense',
                'user_id'       => auth()->id(),
            ]);

            AuditLog::record('medicine.dispensed', $medicine->tenant_id, $medicine, [
                'qty'           => $actualDeduction,
                'balance_after' => $medicine->stock_qty,
            ]);

            return $movement;
        });
    }
}
