<?php

namespace App\Filament\Pharmacy\Pages;

use App\Models\Tenant;
use App\Services\Pharmacy\BulkMedicineImportService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Storage;

class BulkMedicineUpload extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-tray';
    protected static ?string $navigationGroup = 'Inventory & Stock';
    protected static ?string $navigationLabel = 'Bulk Upload (CSV/XLSX)';
    protected static string $view = 'filament.pharmacy.pages.bulk-medicine-upload';

    public ?array $data = [];
    public array $validRows = [];
    public array $errorRows = [];
    public ?array $importSummary = null;
    public bool $hasPreview = false;

    public static function canAccess(): bool
    {
        $u = auth()->user();
        return $u?->isSuperAdmin() || $u?->can('bulk_upload.run') ?? false;
    }

    public function mount(): void
    {
        $this->form->fill([
            'tenant_id' => auth()->user()?->tenant_id ?? Tenant::first()?->id,
        ]);
    }

    public function form(Form $form): Form
    {
        $u = auth()->user();
        return $form->schema([
            Forms\Components\Select::make('tenant_id')
                ->label('Target Pharmacy')
                ->options(fn () => Tenant::pluck('name', 'id'))
                ->required()
                ->visible(fn () => $u?->isSuperAdmin() ?? false),
            Forms\Components\FileUpload::make('file')
                ->label('Upload CSV or XLSX File')
                ->acceptedFileTypes(['text/csv', 'text/plain', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', '.csv', '.xlsx'])
                ->disk('local')
                ->directory('bulk-imports')
                ->required(),
        ])->statePath('data');
    }

    public function downloadTemplate()
    {
        $csv = BulkMedicineImportService::sampleCsv();
        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, 'upchar-pharmacy-medicines-template.csv', ['Content-Type' => 'text/csv']);
    }

    public function previewFile(): void
    {
        $state = $this->form->getState();
        $fileRel = $state['file'] ?? null;
        if (! $fileRel) {
            Notification::make()->title('Please upload a CSV or XLSX file first.')->warning()->send();
            return;
        }

        $fullPath = Storage::disk('local')->path($fileRel);
        $ext = pathinfo($fullPath, PATHINFO_EXTENSION);

        $service = app(BulkMedicineImportService::class);
        $parsed = $service->parseFile($fullPath, $ext);
        $validated = $service->validateRows($parsed);

        $this->validRows = $validated['valid'];
        $this->errorRows = $validated['errors'];
        $this->hasPreview = true;
        $this->importSummary = null;

        Notification::make()
            ->title('Validation complete')
            ->body(count($this->validRows) . ' valid row(s), ' . count($this->errorRows) . ' error row(s).')
            ->info()
            ->send();
    }

    public function runImport(): void
    {
        if (empty($this->validRows)) {
            Notification::make()->title('No valid rows to import.')->warning()->send();
            return;
        }

        $tenantId = $this->data['tenant_id'] ?? auth()->user()?->tenant_id;
        $tenant = Tenant::findOrFail($tenantId);

        $summary = app(BulkMedicineImportService::class)->importValidRows($tenant, $this->validRows);
        $this->importSummary = $summary;
        $this->hasPreview = false;
        $this->validRows = [];

        Notification::make()
            ->title('Bulk Import Completed')
            ->body("Inserted: {$summary['inserted']}, Updated: {$summary['updated']}, Failed: {$summary['failed']}")
            ->success()
            ->send();
    }
}
