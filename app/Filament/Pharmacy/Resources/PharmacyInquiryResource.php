<?php

namespace App\Filament\Pharmacy\Resources;

use App\Filament\Pharmacy\Resources\PharmacyInquiryResource\Pages;
use App\Models\PharmacyInquiry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PharmacyInquiryResource extends Resource
{
    protected static ?string $model = PharmacyInquiry::class;
    protected static ?string $navigationIcon = 'heroicon-o-inbox-stack';
    protected static ?string $navigationGroup = 'Website CMS';
    protected static ?string $navigationLabel = 'Inquiries & Leads';

    public static function canViewAny(): bool
    {
        $u = auth()->user();
        return $u?->isSuperAdmin() || $u?->can('inquiries.manage') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $q = parent::getEloquentQuery();
        $u = auth()->user();
        return $u->isSuperAdmin() ? $q : $q->where('tenant_id', $u->tenant_id);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('reference_no')->disabled(),
            Forms\Components\TextInput::make('name')->disabled(),
            Forms\Components\TextInput::make('phone')->disabled(),
            Forms\Components\TextInput::make('email')->disabled(),
            Forms\Components\TextInput::make('subject')->disabled(),
            Forms\Components\Textarea::make('message')->disabled()->rows(3)->columnSpanFull(),
            Forms\Components\Select::make('status')->options([
                'new' => 'New',
                'in_progress' => 'In Progress',
                'closed' => 'Closed',
            ])->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('reference_no')->fontFamily('mono')->searchable(),
            Tables\Columns\TextColumn::make('type')->badge(),
            Tables\Columns\TextColumn::make('name')->searchable(),
            Tables\Columns\TextColumn::make('phone'),
            Tables\Columns\TextColumn::make('subject')->limit(35),
            Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                'new' => 'warning',
                'in_progress' => 'info',
                default => 'success',
            }),
            Tables\Columns\TextColumn::make('created_at')->since(),
        ])->defaultSort('created_at', 'desc')
          ->filters([
              Tables\Filters\SelectFilter::make('type')->options([
                  'contact' => 'Storefront Contact',
                  'onboarding_lead' => 'Agency Onboarding Lead',
              ]),
              Tables\Filters\SelectFilter::make('status')->options([
                  'new' => 'New',
                  'in_progress' => 'In Progress',
                  'closed' => 'Closed',
              ]),
          ])
          ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPharmacyInquiries::route('/'),
        ];
    }
}
