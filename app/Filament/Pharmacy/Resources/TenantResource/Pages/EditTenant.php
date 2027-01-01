<?php

namespace App\Filament\Pharmacy\Resources\TenantResource\Pages;

use App\Filament\Pharmacy\Resources\TenantResource;
use App\Models\TenantThemeConfig;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTenant extends EditRecord
{
    protected static string $resource = TenantResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $cfg = $this->record->themeConfig;
        if ($cfg) {
            $data['themeConfig'] = $cfg->toArray();
        }
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['themeConfig']);
        return $data;
    }

    protected function afterSave(): void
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
