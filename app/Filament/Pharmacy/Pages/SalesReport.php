<?php

namespace App\Filament\Pharmacy\Pages;

use App\Models\Category;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\User;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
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
        $this->preset = '30d';
        $this->dateTo = now()->toDateString();
        $this->dateFrom = now()->subDays(29)->toDateString();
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

    public function resetFilters(): void
    {
        $this->categoryId = '';
        $this->schedule = '';
        $this->paymentMethod = '';
        $this->servedBy = '';
        $this->search = '';
        $this->sortBy = 'sale_date';
        $this->sortDir = 'desc';
        $this->applyPreset('30d');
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
        return $u?->tenant_id ?? (Schema::hasTable('tenants') ? Tenant::where('is_demo', true)->value('id') : null);
    }

    protected function baseQuery(): Builder
    {
        $tenantId = $this->resolveTenantId();

        return Sale::with(['server.roles', 'items.medicine.category', 'items.medicine.latestQrCode'])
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

        if (! Schema::hasTable('sales')) {
            return response("\xEF\xBB\xBFInvoice No,Date,Customer,Payment,Taxable Subtotal,Discount,GST/Tax,Refund,Net Sales,Status,Staff\n", 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        $rows = $this->baseQuery()->orderBy($this->sortBy, $this->sortDir)->get();
        $canViewCost = $u?->isSuperAdmin() || $u?->isPharmacyAdmin() || $u?->can('purchases.view');

        return response()->streamDownload(function () use ($rows, $canViewCost) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM so Excel renders ₹ cleanly
            fwrite($out, "\xEF\xBB\xBF");

            $headers = ['Invoice No', 'Date', 'Customer', 'Payment', 'Taxable Subtotal', 'Discount', 'GST / Tax', 'Refund', 'Net Sales', 'Status', 'Staff'];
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
        }, 'pharmacy-sales-report-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function getReportData(): array
    {
        $u = auth()->user();
        $tenantId = $this->resolveTenantId();
        $canViewCost = $u?->isSuperAdmin() || $u?->isPharmacyAdmin() || $u?->can('purchases.view');
        $canExport = $u?->isSuperAdmin() || $u?->can('reports.sales.export');

        $categories = Schema::hasTable('categories')
            ? Category::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))->orderBy('name')->get()
            : collect();
        $staffList = Schema::hasTable('users')
            ? User::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId), fn ($q) => $q->whereNotNull('tenant_id'))->orderBy('name')->get()
            : collect();

        if (! Schema::hasTable('sales')) {
            Log::warning('SalesReport: missing table sales, rendering empty state.');
            return [
                'canViewCost'     => $canViewCost,
                'canExport'       => $canExport,
                'totalInvoices'   => 0,
                'taxableSubtotal' => 0.0,
                'discounts'       => 0.0,
                'taxTotal'        => 0.0,
                'refunds'         => 0.0,
                'netSales'        => 0.0,
                'cogs'            => 0.0,
                'grossProfit'     => 0.0,
                'marginPct'       => 0.0,
                'chartLabels'     => [],
                'chartNet'        => [],
                'chartCogs'       => [],
                'sales'           => new LengthAwarePaginator([], 0, 10),
                'categories'      => $categories,
                'staffList'       => $staffList,
                'selectedSale'    => null,
            ];
        }

        $query = $this->baseQuery();
        $agg = (clone $query)->selectRaw('COUNT(*) as cnt, COALESCE(SUM(subtotal),0) as gross, COALESCE(SUM(discount_amount),0) as disc, COALESCE(SUM(tax_amount),0) as tax, COALESCE(SUM(refund_amount),0) as ref, COALESCE(SUM(net_amount),0) as net, COALESCE(SUM(cogs_amount),0) as cogs')->first();

        $totalInvoices = (int) ($agg?->cnt ?? 0);
        $taxableSubtotal = (float) ($agg?->gross ?? 0);
        $discounts = (float) ($agg?->disc ?? 0);
        $taxTotal = (float) ($agg?->tax ?? 0);
        $refunds = (float) ($agg?->ref ?? 0);
        $netSales = (float) ($agg?->net ?? 0);
        $cogs = (float) ($agg?->cogs ?? 0);
        $grossProfit = $netSales - $cogs;
        $marginPct = $netSales > 0 ? round(($grossProfit / $netSales) * 100, 1) : 0.0;

        // Daily mini-chart series from filtered query
        $dailyRows = (clone $query)
            ->selectRaw('DATE(sale_date) as day, COALESCE(SUM(net_amount),0) as net, COALESCE(SUM(cogs_amount),0) as cogs')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $chartLabels = $dailyRows->map(fn ($d) => \Carbon\Carbon::parse($d->day)->format('d M'))->values()->all();
        $chartNet = $dailyRows->map(fn ($d) => round((float) $d->net, 2))->values()->all();
        $chartCogs = $dailyRows->map(fn ($d) => round((float) $d->cogs, 2))->values()->all();

        $sales = $query->orderBy($this->sortBy, $this->sortDir)->paginate(10);
        $selectedSale = $this->selectedSaleId ? Sale::with(['items.medicine.latestQrCode', 'server.roles'])->find($this->selectedSaleId) : null;

        return compact(
            'canViewCost', 'canExport', 'totalInvoices', 'taxableSubtotal', 'discounts', 'taxTotal',
            'refunds', 'netSales', 'cogs', 'grossProfit', 'marginPct',
            'chartLabels', 'chartNet', 'chartCogs',
            'sales', 'categories', 'staffList', 'selectedSale'
        );
    }
}
