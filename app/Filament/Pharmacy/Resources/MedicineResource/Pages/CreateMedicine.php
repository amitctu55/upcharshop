<?php

namespace App\Filament\Pharmacy\Resources\MedicineResource\Pages;

use App\Filament\Pharmacy\Resources\MedicineResource;
use App\Services\Pharmacy\QrCodeService;
use Filament\Resources\Pages\CreateRecord;

class CreateMedicine extends CreateRecord
{
    protected static string $resource = MedicineResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['tenant_id'])) {
            $data['tenant_id'] = auth()->user()->tenant_id;
        }
        return $data;
    }

    protected function afterCreate(): void
    {
        app(QrCodeService::class)->generateForMedicine($this->record);
    }
}
