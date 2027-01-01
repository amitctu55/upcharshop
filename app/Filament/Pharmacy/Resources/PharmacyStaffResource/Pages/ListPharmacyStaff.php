<?php

namespace App\Filament\Pharmacy\Resources\PharmacyStaffResource\Pages;

use App\Filament\Pharmacy\Resources\PharmacyStaffResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPharmacyStaff extends ListRecords
{
    protected static string $resource = PharmacyStaffResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
