<?php

namespace App\Filament\Pharmacy\Resources\PharmacyStaffResource\Pages;

use App\Filament\Pharmacy\Resources\PharmacyStaffResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePharmacyStaff extends CreateRecord
{
    protected static string $resource = PharmacyStaffResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['tenant_id'])) {
            $data['tenant_id'] = auth()->user()->tenant_id;
        }
        return $data;
    }
}
