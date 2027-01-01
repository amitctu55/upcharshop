<?php

namespace App\Filament\Pharmacy\Resources;

use App\Filament\Pharmacy\Resources\GalleryItemResource\Pages;
use App\Models\GalleryItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class GalleryItemResource extends Resource
{
    protected static ?string $model = GalleryItem::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Website CMS';
    protected static ?string $navigationLabel = 'Gallery Manager';

    public static function canViewAny(): bool
    {
        $u = auth()->user();
        return $u?->isSuperAdmin() || $u?->can('gallery.manage') ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        $q = parent::getEloquentQuery();
        $u = auth()->user();
        return $u->isSuperAdmin() ? $q : $q->where('tenant_id', $u->tenant_id);
    }

    public static function form(Form $form): Form
    {
        $u = auth()->user();
        return $form->schema([
            Forms\Components\Select::make('tenant_id')
                ->relationship('tenant', 'name')
                ->required()
                ->visible(fn () => $u?->isSuperAdmin() ?? false)
                ->default(fn () => $u?->tenant_id),
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\Select::make('category')->options(GalleryItem::CATEGORIES)->required()->default('storefront'),
            Forms\Components\FileUpload::make('image_path')->image()->directory('pharmacy-gallery')->required(),
            Forms\Components\TextInput::make('caption'),
            Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->searchable(),
            Tables\Columns\TextColumn::make('category')->badge(),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleryItems::route('/'),
        ];
    }
}
