<?php

namespace App\Filament\Pharmacy\Resources\MedicineResource\Pages;

use App\Filament\Pharmacy\Resources\MedicineResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMedicines extends ListRecords
{
    protected static string $resource = MedicineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('print_all_qr')
                ->label('Print A4 QR Labels')
                ->icon('heroicon-o-printer')
                ->url(fn () => route('pharmacy.qr-labels'), shouldOpenInNewTab: true)
                ->visible(fn () => auth()->user()?->isSuperAdmin() || auth()->user()?->can('qr.export')),
            Actions\CreateAction::make(),
        ];
    }
}
