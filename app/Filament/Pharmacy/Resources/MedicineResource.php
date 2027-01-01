<?php

namespace App\Filament\Pharmacy\Resources;

use App\Filament\Pharmacy\Resources\MedicineResource\Pages;
use App\Models\Category;
use App\Models\Medicine;
use App\Services\Pharmacy\StockService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class MedicineResource extends Resource
{
    protected static ?string $model = Medicine::class;
    protected static ?string $navigationIcon = 'heroicon-o-beaker';
    protected static ?string $navigationGroup = 'Inventory & Stock';

    public static function canViewAny(): bool
    {
        $u = auth()->user();
        return $u?->isSuperAdmin() || $u?->can('medicines.view') ?? false;
    }

    public static function canCreate(): bool
    {
        $u = auth()->user();
        return $u?->isSuperAdmin() || $u?->can('medicines.create') ?? false;
    }

    public static function canEdit($record): bool
    {
        $u = auth()->user();
        return $u?->isSuperAdmin() || $u?->can('medicines.update') ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        $q = parent::getEloquentQuery()->with(['category', 'latestQrCode']);
        $u = auth()->user();
        return $u->isSuperAdmin() ? $q : $q->where('tenant_id', $u->tenant_id);
    }

    public static function form(Form $form): Form
    {
        $u = auth()->user();
        return $form->schema([
            Forms\Components\Section::make('Medicine Details')->schema([
                Forms\Components\Select::make('tenant_id')
                    ->relationship('tenant', 'name')
                    ->required()
                    ->visible(fn () => $u?->isSuperAdmin() ?? false)
                    ->default(fn () => $u?->tenant_id),
                Forms\Components\Select::make('category_id')
                    ->label('Category')
                    ->options(fn () => Category::when(!$u?->isSuperAdmin(), fn ($q) => $q->where('tenant_id', $u?->tenant_id))->pluck('name', 'id'))
                    ->searchable(),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', Str::slug((string) $state))),
                Forms\Components\TextInput::make('slug')->required(),
                Forms\Components\TextInput::make('generic_salt')->label('Generic Salt / Composition'),
                Forms\Components\TextInput::make('brand'),
                Forms\Components\Select::make('schedule_type')->options(['OTC' => 'OTC', 'Rx' => 'Rx (Prescription)'])->default('OTC')->required(),
                Forms\Components\TextInput::make('dosage_form')->placeholder('Tablet / Syrup / Capsule'),
                Forms\Components\TextInput::make('pack_size')->placeholder('10 Tablets / 100ml'),
                Forms\Components\TextInput::make('rack_shelf')->placeholder('A-01'),
            ])->columns(2),

            Forms\Components\Section::make('Pricing & Stock')->schema([
                Forms\Components\TextInput::make('purchase_price')->numeric()->prefix('₹')->default(0)->required(),
                Forms\Components\TextInput::make('mrp')->numeric()->prefix('₹')->default(0)->required(),
                Forms\Components\TextInput::make('selling_price')->numeric()->prefix('₹')->default(0)->required(),
                Forms\Components\TextInput::make('stock_qty')->numeric()->default(0)->required(),
                Forms\Components\TextInput::make('reorder_level')->numeric()->default(10)->required(),
                Forms\Components\Toggle::make('is_active')->default(true),
            ])->columns(3),

            Forms\Components\Section::make('Media & Description')->schema([
                Forms\Components\FileUpload::make('image')->image()->directory('medicines'),
                Forms\Components\Textarea::make('description')->rows(2),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->sortable()->description(fn (Medicine $r) => $r->generic_salt),
            Tables\Columns\TextColumn::make('brand')->searchable(),
            Tables\Columns\TextColumn::make('schedule_type')->badge()->color(fn ($state) => $state === 'Rx' ? 'danger' : 'success'),
            Tables\Columns\TextColumn::make('rack_shelf')->label('Rack'),
            Tables\Columns\TextColumn::make('selling_price')->money('INR')->sortable(),
            Tables\Columns\TextColumn::make('stock_qty')->label('Stock')->badge()
                ->color(fn (Medicine $r) => $r->stock_qty <= 0 ? 'danger' : ($r->stock_qty <= $r->reorder_level ? 'warning' : 'success')),
            Tables\Columns\TextColumn::make('latestQrCode.qr_code_token')->label('QR Token')->fontFamily('mono')->placeholder('Auto'),
        ])->actions([
            Tables\Actions\Action::make('dispense')
                ->label('Dispense')
                ->icon('heroicon-o-minus-circle')
                ->color('warning')
                ->visible(fn () => auth()->user()?->isSuperAdmin() || auth()->user()?->can('medicines.update'))
                ->form([
                    Forms\Components\TextInput::make('qty')->numeric()->default(1)->minValue(1)->required(),
                    Forms\Components\TextInput::make('notes')->placeholder('Counter sale / Rx'),
                ])
                ->action(function (Medicine $record, array $data) {
                    app(StockService::class)->dispense($record, (int) $data['qty'], null, $data['notes'] ?? null);
                    Notification::make()->title("Dispensed {$data['qty']} unit(s) of {$record->name}")->success()->send();
                }),
            Tables\Actions\Action::make('qr_svg')
                ->label('QR SVG')
                ->icon('heroicon-o-qr-code')
                ->visible(fn () => auth()->user()?->isSuperAdmin() || auth()->user()?->can('qr.export'))
                ->url(fn (Medicine $record) => route('pharmacy.qr-download', $record), shouldOpenInNewTab: true),
            Tables\Actions\EditAction::make(),
        ])->bulkActions([
            Tables\Actions\BulkAction::make('print_qr_labels')
                ->label('Print A4 QR Label Sheet')
                ->icon('heroicon-o-printer')
                ->visible(fn () => auth()->user()?->isSuperAdmin() || auth()->user()?->can('qr.export'))
                ->action(function (Collection $records) {
                    $ids = $records->pluck('id')->implode(',');
                    return redirect()->to(route('pharmacy.qr-labels', ['ids' => $ids]));
                }),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMedicines::route('/'),
            'create' => Pages\CreateMedicine::route('/create'),
            'edit'   => Pages\EditMedicine::route('/{record}/edit'),
        ];
    }
}
