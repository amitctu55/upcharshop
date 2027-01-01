<?php

namespace App\Filament\Pharmacy\Resources\MedicineResource\Pages;

use App\Filament\Pharmacy\Resources\MedicineResource;
use App\Services\Pharmacy\QrCodeService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMedicine extends EditRecord
{
    protected static string $resource = MedicineResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }

    protected function afterSave(): void
    {
        app(QrCodeService::class)->generateForMedicine($this->record);
    }
}
