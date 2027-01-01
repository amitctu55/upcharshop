<?php

namespace App\Filament\Pharmacy\Resources;

use App\Filament\Pharmacy\Resources\PharmacyStaffResource\Pages;
use App\Models\User;
use App\Models\UserPermissionOverride;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PharmacyStaffResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Administration';
    protected static ?string $navigationLabel = 'Staff & RBAC';

    public static function canViewAny(): bool
    {
        $u = auth()->user();
        return $u?->isSuperAdmin() || $u?->can('staff.manage') ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        $q = parent::getEloquentQuery()->with(['roles', 'tenant']);
        $u = auth()->user();
        return $u->isSuperAdmin() ? $q->whereNotNull('tenant_id') : $q->where('tenant_id', $u->tenant_id);
    }

    public static function form(Form $form): Form
    {
        $u = auth()->user();
        $roles = $u?->isSuperAdmin()
            ? Role::whereIn('name', ['super_admin', 'pharmacy_admin', 'purchase_staff', 'dispenser_staff', 'content_staff'])->pluck('name', 'name')
            : Role::whereIn('name', ['pharmacy_admin', 'purchase_staff', 'dispenser_staff', 'content_staff'])->pluck('name', 'name');

        return $form->schema([
            Forms\Components\Select::make('tenant_id')
                ->relationship('tenant', 'name')
                ->required()
                ->visible(fn () => $u?->isSuperAdmin() ?? false)
                ->default(fn () => $u?->tenant_id),
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('phone'),
            Forms\Components\TextInput::make('password')
                ->password()
                ->required(fn (?User $record) => $record === null)
                ->dehydrated(fn (?string $state) => filled($state)),
            Forms\Components\Select::make('roles')
                ->relationship('roles', 'name')
                ->options($roles)
                ->multiple()
                ->required(),
            Forms\Components\CheckboxList::make('permissions')
                ->label('Direct Permission Overrides (Granular RBAC)')
                ->relationship('permissions', 'name')
                ->options(fn () => Permission::whereIn('name', [
                    'medicines.view', 'medicines.create', 'medicines.edit', 'medicines.delete',
                    'medicines.bulk_upload', 'qr.generate', 'qr.export',
                    'purchases.view', 'purchases.create', 'stock.adjust',
                    'gallery.manage', 'inquiries.manage', 'cms.edit', 'staff.manage',
                ])->pluck('name', 'id'))
                ->columns(3)
                ->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable(),
            Tables\Columns\TextColumn::make('email')->searchable(),
            Tables\Columns\TextColumn::make('tenant.name')->label('Pharmacy')->visible(fn () => auth()->user()?->isSuperAdmin() ?? false),
            Tables\Columns\TextColumn::make('roles.name')->badge(),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ])->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPharmacyStaff::route('/'),
            'create' => Pages\CreatePharmacyStaff::route('/create'),
            'edit'   => Pages\EditPharmacyStaff::route('/{record}/edit'),
        ];
    }
}
