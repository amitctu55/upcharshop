<?php

namespace App\Filament\Pharmacy\Resources;

use App\Filament\Pharmacy\Resources\TenantResource\Pages;
use App\Models\Tenant;
use App\Models\TenantThemeConfig;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationGroup = 'Super Admin';
    protected static ?string $navigationLabel = 'Pharmacy Tenants';

    public static function canViewAny(): bool
    {
        $u = auth()->user();
        return $u?->isSuperAdmin() || $u?->can('tenants.manage') ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Tenant')->tabs([
                Forms\Components\Tabs\Tab::make('Identity & Compliance')->schema([
                    Forms\Components\TextInput::make('name')->required(),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('custom_domain')->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('tagline'),
                    Forms\Components\TextInput::make('drug_license_no')->label('Drug License No.'),
                    Forms\Components\TextInput::make('pharmacist_in_charge'),
                    Forms\Components\TextInput::make('pharmacist_reg_no'),
                    Forms\Components\TextInput::make('gstin'),
                    Forms\Components\Select::make('status')->options([
                        'active' => 'Active',
                        'suspended' => 'Suspended',
                        'maintenance' => 'Maintenance',
                    ])->default('active')->required(),
                    Forms\Components\Toggle::make('is_demo')->label('Demo Storefront'),
                ])->columns(2),
                Forms\Components\Tabs\Tab::make('Contact')->schema([
                    Forms\Components\TextInput::make('phone'),
                    Forms\Components\TextInput::make('whatsapp'),
                    Forms\Components\TextInput::make('email')->email(),
                    Forms\Components\TextInput::make('city'),
                    Forms\Components\Textarea::make('address')->rows(2)->columnSpanFull(),
                ])->columns(2),
                Forms\Components\Tabs\Tab::make('Theme & Features')->schema([
                    Forms\Components\Select::make('themeConfig.theme_key')
                        ->label('Theme Preset')
                        ->options(collect(TenantThemeConfig::THEMES)->mapWithKeys(fn ($v, $k) => [$k => $v['name']]))
                        ->default('retail-chemist-pro'),
                    Forms\Components\ColorPicker::make('themeConfig.primary_color')->label('Primary Color')->default('#0d9488'),
                    Forms\Components\ColorPicker::make('themeConfig.secondary_color')->label('Secondary Color')->default('#0f172a'),
                    Forms\Components\ColorPicker::make('themeConfig.bg_color')->label('Background Color')->default('#f8fafc'),
                    Forms\Components\Toggle::make('features.qr_labels')->label('QR Labels')->default(true),
                    Forms\Components\Toggle::make('features.bulk_upload')->label('Bulk CSV/XLSX Upload')->default(true),
                    Forms\Components\Toggle::make('features.whatsapp_orders')->label('WhatsApp Orders')->default(true),
                ])->columns(2),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('slug'),
            Tables\Columns\TextColumn::make('custom_domain')->placeholder('—'),
            Tables\Columns\TextColumn::make('themeConfig.theme_key')->label('Theme')->badge(),
            Tables\Columns\TextColumn::make('medicines_count')->counts('medicines')->label('Medicines'),
            Tables\Columns\IconColumn::make('is_demo')->boolean()->label('Demo'),
            Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                'active' => 'success',
                'suspended' => 'danger',
                default => 'warning',
            }),
        ])->actions([
            Tables\Actions\Action::make('visit')
                ->label('Storefront')
                ->url(fn (Tenant $record) => route('pharmacy.home', $record->slug), shouldOpenInNewTab: true)
                ->icon('heroicon-o-arrow-top-right-on-square'),
            Tables\Actions\EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTenants::route('/'),
            'create' => Pages\CreateTenant::route('/create'),
            'edit'   => Pages\EditTenant::route('/{record}/edit'),
        ];
    }
}
