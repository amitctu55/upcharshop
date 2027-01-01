<?php

namespace App\Filament\Pharmacy\Resources;

use App\Filament\Pharmacy\Resources\PurchaseResource\Pages;
use App\Models\Medicine;
use App\Models\Purchase;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PurchaseResource extends Resource
{
    protected static ?string $model = Purchase::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Inventory & Stock';
    protected static ?string $navigationLabel = 'Purchases & Procurement';

    public static function canViewAny(): bool
    {
        $u = auth()->user();
        return $u?->isSuperAdmin() || $u?->can('purchases.create') ?? false;
    }

    public static function canCreate(): bool
    {
        return self::canViewAny();
    }

    public static function getEloquentQuery(): Builder
    {
        $q = parent::getEloquentQuery()->withCount('items');
        $u = auth()->user();
        return $u->isSuperAdmin() ? $q : $q->where('tenant_id', $u->tenant_id);
    }

    public static function form(Form $form): Form
    {
        $u = auth()->user();
        return $form->schema([
            Forms\Components\Section::make('Supplier Invoice Header')->schema([
                Forms\Components\Select::make('tenant_id')
                    ->relationship('tenant', 'name')
                    ->required()
                    ->visible(fn () => $u?->isSuperAdmin() ?? false)
                    ->default(fn () => $u?->tenant_id),
                Forms\Components\TextInput::make('supplier_name')->required()->placeholder('e.g. MedLine Distributors Pvt Ltd'),
                Forms\Components\TextInput::make('gstin')->label('Supplier GSTIN')->placeholder('09AAACM1234F1Z5'),
                Forms\Components\TextInput::make('invoice_no')->required()->placeholder('INV-2026-001'),
                Forms\Components\DatePicker::make('purchase_date')->default(now())->required(),
                Forms\Components\Select::make('payment_status')->options([
                    'paid' => 'Paid',
                    'pending' => 'Pending',
                    'partial' => 'Partial',
                ])->default('paid')->required(),
                Forms\Components\TextInput::make('tax_amount')->numeric()->prefix('₹')->default(0),
                Forms\Components\Textarea::make('notes')->rows(2)->columnSpanFull(),
            ])->columns(3),

            Forms\Components\Section::make('Line Items (Auto-Increments Stock & Updates Batch/QR)')->schema([
                Forms\Components\Repeater::make('line_items')
                    ->schema([
                        Forms\Components\Select::make('medicine_id')
                            ->label('Medicine')
                            ->options(fn () => Medicine::when(!$u?->isSuperAdmin(), fn ($q) => $q->where('tenant_id', $u?->tenant_id))->pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                        Forms\Components\TextInput::make('batch_no')->required()->placeholder('BATCH-01'),
                        Forms\Components\DatePicker::make('mfg_date'),
                        Forms\Components\DatePicker::make('expiry_date')->required(),
                        Forms\Components\TextInput::make('qty')->numeric()->minValue(1)->default(10)->required(),
                        Forms\Components\TextInput::make('purchase_price')->numeric()->prefix('₹')->required(),
                        Forms\Components\TextInput::make('mrp')->numeric()->prefix('₹')->required(),
                        Forms\Components\TextInput::make('selling_price')->numeric()->prefix('₹')->required(),
                    ])
                    ->columns(4)
                    ->minItems(1)
                    ->defaultItems(1)
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('invoice_no')->searchable()->sortable()->weight('bold'),
            Tables\Columns\TextColumn::make('supplier_name')->searchable(),
            Tables\Columns\TextColumn::make('purchase_date')->date()->sortable(),
            Tables\Columns\TextColumn::make('items_count')->label('Line Items'),
            Tables\Columns\TextColumn::make('total_amount')->money('INR')->sortable(),
            Tables\Columns\TextColumn::make('payment_status')->badge()->color(fn ($state) => match ($state) {
                'paid' => 'success',
                'pending' => 'danger',
                default => 'warning',
            }),
        ])->defaultSort('purchase_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPurchases::route('/'),
            'create' => Pages\CreatePurchase::route('/create'),
        ];
    }
}
