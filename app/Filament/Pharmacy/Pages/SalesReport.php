<?php

namespace App\Filament\Pharmacy\Pages;

use App\Models\Category;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Livewire\WithPagination;

class SalesReport extends Page
{
    use WithPagination;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Reports & Analytics';
    protected static ?string $navigationLabel = 'Sales Report';
    protected static ?string $title = 'Pharmacy Sales Report';
    protected static ?string $slug = 'sales-report';
    protected static string $view = 'filament.pharmacy.pages.sales-report';

    public string $preset = '30d';
    public string $dateFrom = '';
    public string $dateTo = '';
    public string $categoryId = '';
    public string $schedule = '';
    public string $paymentMethod = '';
    public string $servedBy = '';
    public string $search = '';
    public string $sortBy = 'sale_date';
    public string $sortDir = 'desc';
    public ?int $selectedSaleId = null;

    public static function canAccess(): bool
    {
        $u = auth()->user();
        return $u?->isSuperAdmin() || $u?->can('reports.sales.view') ?? false;
    }

    public function mount(): void
    {
        $this->applyPreset('30d');
    }

    public function applyPreset(string $preset): void
    {
        $this->preset = $preset;
        $this->dateTo = now()->toDateString();
        $this->dateFrom = match ($preset) {
            'today' => now()->toDateString(),
            '7d'    => now()->subDays(6)->toDateString(),
            '30d'   => now()->subDays(29)->toDateString(),
            'month' => now()->startOfMonth()->toDateString(),
            default => $this->dateFrom ?: now()->subDays(29)->toDateString(),
        };
        $this->resetPage();
    }

    public function updated($property): void
    {
        if ($property !== 'selectedSaleId') {
            $this->resetPage();
        }
    }

    public function toggleSort(string $col): void
    {
        if ($this->sortBy === $col) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $col;
            $this->sortDir = 'desc';
        }
    }

    public function openInvoice(int $saleId): void
    {
        $this->selectedSaleId = $saleId;
    }

    public function closeInvoice(): void
    {
        $this->selectedSaleId = null;
    }

    protected function resolveTenantId(): ?int
    {
        $u = auth()->user();
        if ($u?->isSuperAdmin()) {
            return $u->tenant_id;
        }
        return $u?->tenant_id ?? Tenant::where('is_demo', true)->value('id');
    }

    protected function baseQuery(): Builder
    {
        $tenantId = $this->resolveTenantId();

        return Sale::with(['server', 'items.medicine.category', 'items.medicine.latestQrCode'])
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->when($this->dateFrom, fn ($q) => $q->whereDate('sale_date', '>=', $this->dateFrom))
            ->when($this->dateTo, fn ($q) => $q->whereDate('sale_date', '<=', $this->dateTo))
            ->when($this->paymentMethod, fn ($q) => $q->where('payment_method', $this->paymentMethod))
            ->when($this->servedBy, fn ($q) => $q->where('served_by', (int) $this->servedBy))
            ->when($this->categoryId, fn ($q) => $q->whereHas('items.medicine', fn ($mq) => $mq->where('category_id', (int) $this->categoryId)))
            ->when($this->schedule, fn ($q) => $q->whereHas('items.medicine', fn ($mq) => $mq->where('schedule_type', $this->schedule)))
            ->when(trim($this->search) !== '', function ($q) {
                $s = trim($this->search);
                $q->where(function ($sub) use ($s) {
                    $sub->where('invoice_no', 'like', "%{$s}%")
                        ->orWhere('customer_name', 'like', "%{$s}%")
                        ->orWhereHas('items', fn ($iq) => $iq->where('batch_no', 'like', "%{$s}%")
                            ->orWhereHas('medicine', fn ($mq) => $mq->where('name', 'like', "%{$s}%")));
                });
            });
    }

    public function exportCsv()
    {
        $u = auth()->user();
        abort_unless($u?->isSuperAdmin() || $u?->can('reports.sales.export'), 403);

        $rows = $this->baseQuery()->orderBy($this->sortBy, $this->sortDir)->get();
        $canViewCost = $u?->isSuperAdmin() || $u?->isPharmacyAdmin() || $u?->can('purchases.view');

        return response()->streamDownload(function () use ($rows, $canViewCost) {
            $out = fopen('php://output', 'w');
            $headers = ['Invoice No', 'Date', 'Customer', 'Payment', 'Subtotal', 'Discount', 'Tax (GST)', 'Refund', 'Net Sales', 'Status', 'Staff'];
            if ($canViewCost) {
                $headers[] = 'COGS';
                $headers[] = 'Gross Profit';
            }
            fputcsv($out, $headers);

            foreach ($rows as $r) {
                $line = [
                    $r->invoice_no,
                    $r->sale_date->format('Y-m-d H:i'),
                    $r->customer_name ?? 'Walk-in',
                    strtoupper($r->payment_method),
                    $r->subtotal,
                    $r->discount_amount,
                    $r->tax_amount,
                    $r->refund_amount,
                    $r->net_amount,
                    $r->status,
                    $r->server?->name ?? '-',
                ];
                if ($canViewCost) {
                    $line[] = $r->cogs_amount;
                    $line[] = round((float) $r->net_amount - (float) $r->cogs_amount, 2);
                }
                fputcsv($out, $line);
            }
            fclose($out);
        }, 'pharmacy-sales-report-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv']);
    }

    public function getReportData(): array
    {
        $u = auth()->user();
        $tenantId = $this->resolveTenantId();
        $canViewCost = $u?->isSuperAdmin() || $u?->isPharmacyAdmin() || $u?->can('purchases.view');
        $canExport = $u?->isSuperAdmin() || $u?->can('reports.sales.export');

        $query = $this->baseQuery();
        $totalInvoices = (clone $query)->count();
        $grossSales = (float) (clone $query)->sum('subtotal');
        $discounts = (float) (clone $query)->sum('discount_amount');
        $taxTotal = (float) (clone $query)->sum('tax_amount');
        $refunds = (float) (clone $query)->sum('refund_amount');
        $netSales = (float) (clone $query)->sum('net_amount');
        $cogs = (float) (clone $query)->sum('cogs_amount');
        $grossProfit = $netSales - $cogs;
        $marginPct = $netSales > 0 ? round(($grossProfit / $netSales) * 100, 1) : 0.0;

        $sales = $query->orderBy($this->sortBy, $this->sortDir)->paginate(10);
        $categories = Category::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))->orderBy('name')->get();
        $staffList = User::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId), fn ($q) => $q->whereNotNull('tenant_id'))->orderBy('name')->get();
        $selectedSale = $this->selectedSaleId ? Sale::with(['items.medicine.latestQrCode', 'server'])->find($this->selectedSaleId) : null;

        return compact(
            'canViewCost', 'canExport', 'totalInvoices', 'grossSales', 'discounts', 'taxTotal',
            'refunds', 'netSales', 'cogs', 'grossProfit', 'marginPct',
            'sales', 'categories', 'staffList', 'selectedSale'
        );
    }
}
