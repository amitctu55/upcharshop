<?php

namespace App\Filament\Pharmacy\Resources\PurchaseResource\Pages;

use App\Filament\Pharmacy\Resources\PurchaseResource;
use App\Models\Purchase;
use App\Services\Pharmacy\StockService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePurchase extends CreateRecord
{
    protected static string $resource = PurchaseResource::class;

    protected array $lineItems = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->lineItems = $data['line_items'] ?? [];
        unset($data['line_items']);

        if (empty($data['tenant_id'])) {
            $data['tenant_id'] = auth()->user()->tenant_id;
        }
        $data['created_by'] = auth()->id();

        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        /** @var Purchase $purchase */
        $purchase = Purchase::create($data);
        app(StockService::class)->applyPurchaseItems($purchase, $this->lineItems);

        return $purchase;
    }
}
