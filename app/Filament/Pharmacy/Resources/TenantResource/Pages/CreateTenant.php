<?php

namespace App\Filament\Pharmacy\Resources\TenantResource\Pages;

use App\Filament\Pharmacy\Resources\TenantResource;
use App\Models\TenantThemeConfig;
use Filament\Resources\Pages\CreateRecord;

class CreateTenant extends CreateRecord
{
    protected static string $resource = TenantResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        unset($data['themeConfig']);
        return $data;
    }

    protected function afterCreate(): void
    {
        $raw = $this->form->getRawState()['themeConfig'] ?? [];
        TenantThemeConfig::updateOrCreate(
            ['tenant_id' => $this->record->id],
            [
                'theme_key'       => $raw['theme_key'] ?? 'retail-chemist-pro',
                'primary_color'   => $raw['primary_color'] ?? '#0d9488',
                'secondary_color' => $raw['secondary_color'] ?? '#0f172a',
                'bg_color'        => $raw['bg_color'] ?? '#f8fafc',
            ]
        );
    }
}
