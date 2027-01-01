<?php

namespace App\Filament\Pharmacy\Pages;

use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\PharmacyInquiry;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class PharmacyDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Pharmacy Operations Dashboard';
    protected static ?int $navigationSort = -10;
    protected static ?string $slug = '/';
    protected static string $view = 'filament.pharmacy.pages.dashboard';

    public string $range = '30d';

    /** @var array<string, bool> */
    private array $tableCache = [];

    public function setRange(string $range): void
    {
        if (in_array($range, ['today', '7d', '30d', 'month', 'all'], true)) {
            $this->range = $range;
        }
    }

    protected function tableReady(string $table): bool
    {
        if (! array_key_exists($table, $this->tableCache)) {
            $exists = Schema::hasTable($table);
            if (! $exists) {
                Log::warning("PharmacyDashboard: missing table '{$table}', degrading gracefully to empty metrics.");
            }
            $this->tableCache[$table] = $exists;
        }

        return $this->tableCache[$table];
    }

    protected function resolveTenantId(): ?int
    {
        $u = auth()->user();
        if ($u?->isSuperAdmin()) {
            return $u->tenant_id;
        }

        return $u?->tenant_id ?? ($this->tableReady('tenants') ? Tenant::where('is_demo', true)->value('id') : null);
    }

    protected function rangeStart(): ?Carbon
    {
        return match ($this->range) {
            'today' => now()->startOfDay(),
            '7d'    => now()->subDays(6)->startOfDay(),
            '30d'   => now()->subDays(29)->startOfDay(),
            'month' => now()->startOfMonth(),
            default => null,
        };
    }

    public function getDashboardData(): array
    {
        $user = auth()->user();
        $tenantId = $this->resolveTenantId();
        $start = $this->rangeStart();
        $canViewCost = $user?->isSuperAdmin() || $user?->isPharmacyAdmin() || $user?->can('purchases.view');

        // Inventory & Batch metrics
        $totalMedicines = $lowStockCount = $outOfStockCount = $rxCount = $otcCount = 0;
        $lowStockItems = collect();
        if ($this->tableReady('medicines')) {
            $medQuery = Medicine::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId));
            $totalMedicines = (clone $medQuery)->count();
            $lowStockCount = (clone $medQuery)->where('stock_qty', '>', 0)->whereColumn('stock_qty', '<=', 'reorder_level')->count();
            $outOfStockCount = (clone $medQuery)->where('stock_qty', '<=', 0)->count();
            $rxCount = (clone $medQuery)->where('schedule_type', 'Rx')->count();
            $otcCount = (clone $medQuery)->where('schedule_type', 'OTC')->count();
            $lowStockItems = (clone $medQuery)->whereColumn('stock_qty', '<=', 'reorder_level')
                ->orderBy('stock_qty')->limit(6)->get();
        }

        $activeBatches = $exp30 = $exp60 = $exp90 = 0;
        $nearExpiryBatches = collect();
        if ($this->tableReady('medicine_batches')) {
            $batchBase = MedicineBatch::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
                ->where('qty_available', '>', 0);
            $activeBatches = (clone $batchBase)->where('is_active', true)->count();
            $exp30 = (clone $batchBase)->whereBetween('expiry_date', [now(), now()->addDays(30)])->count();
            $exp60 = (clone $batchBase)->whereBetween('expiry_date', [now(), now()->addDays(60)])->count();
            $exp90 = (clone $batchBase)->whereBetween('expiry_date', [now(), now()->addDays(90)])->count();
            $nearExpiryBatches = (clone $batchBase)->with('medicine')
                ->where('expiry_date', '<=', now()->addDays(90))
                ->orderBy('expiry_date')->limit(6)->get();
        }

        // Sales metrics (single aggregate query, guarded if 'sales' table not yet migrated)
        $grossSales = $netRevenue = $cogs = $estimatedMargin = $marginPct = 0.0;
        $paymentCounts = ['Cash' => 0.0, 'UPI / QR' => 0.0, 'Card' => 0.0, 'Credit' => 0.0];
        $recentSales = collect();
        $hasSales = $this->tableReady('sales');

        if ($hasSales) {
            $agg = Sale::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
                ->when($start, fn ($q) => $q->where('sale_date', '>=', $start))
                ->selectRaw('COALESCE(SUM(subtotal), 0) as gross, COALESCE(SUM(net_amount), 0) as net, COALESCE(SUM(cogs_amount), 0) as cogs')
                ->first();

            $grossSales = (float) ($agg?->gross ?? 0);
            $netRevenue = (float) ($agg?->net ?? 0);
            $cogs = (float) ($agg?->cogs ?? 0);
            $estimatedMargin = $netRevenue - $cogs;
            $marginPct = $netRevenue > 0 ? round(($estimatedMargin / $netRevenue) * 100, 1) : 0.0;

            $pmRows = Sale::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
                ->when($start, fn ($q) => $q->where('sale_date', '>=', $start))
                ->selectRaw('payment_method, COALESCE(SUM(net_amount), 0) as total')
                ->groupBy('payment_method')
                ->pluck('total', 'payment_method');

            $paymentCounts = [
                'Cash'     => round((float) ($pmRows['cash'] ?? 0), 2),
                'UPI / QR' => round((float) ($pmRows['upi'] ?? 0), 2),
                'Card'     => round((float) ($pmRows['card'] ?? 0), 2),
                'Credit'   => round((float) ($pmRows['credit'] ?? 0), 2),
            ];

            $recentSales = Sale::with('server')
                ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
                ->latest('sale_date')->limit(5)->get();
        }

        // Purchase metrics
        $purchaseSpend = 0.0;
        $recentPurchases = collect();
        $hasPurchases = $this->tableReady('purchases');
        if ($hasPurchases) {
            $purchaseSpend = (float) Purchase::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
                ->when($start, fn ($q) => $q->where('purchase_date', '>=', $start->toDateString()))
                ->sum('total_amount');
            $recentPurchases = Purchase::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
                ->latest('purchase_date')->limit(5)->get();
        }

        // Inquiries & Staff
        $pendingInquiries = $this->tableReady('pharmacy_inquiries')
            ? PharmacyInquiry::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))->where('status', 'new')->count()
            : 0;
        $activeStaff = $this->tableReady('users')
            ? User::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId), fn ($q) => $q->whereNotNull('tenant_id'))
                ->where('is_active', true)->count()
            : 0;

        // Trend chart (last 10 days)
        $trendLabels = [];
        $trendSales = [];
        $trendPurchases = [];
        for ($d = 9; $d >= 0; $d--) {
            $day = now()->subDays($d);
            $trendLabels[] = $day->format('d M');
            $trendSales[] = $hasSales
                ? round((float) Sale::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
                    ->whereDate('sale_date', $day->toDateString())->sum('net_amount'), 2)
                : 0.0;
            $trendPurchases[] = $hasPurchases
                ? round((float) Purchase::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
                    ->whereDate('purchase_date', $day->toDateString())->sum('total_amount'), 2)
                : 0.0;
        }

        return compact(
            'canViewCost', 'totalMedicines', 'activeBatches', 'lowStockCount', 'outOfStockCount',
            'exp30', 'exp60', 'exp90', 'grossSales', 'netRevenue', 'cogs', 'estimatedMargin', 'marginPct',
            'purchaseSpend', 'pendingInquiries', 'activeStaff',
            'trendLabels', 'trendSales', 'trendPurchases', 'paymentCounts', 'rxCount', 'otcCount',
            'lowStockItems', 'nearExpiryBatches', 'recentSales', 'recentPurchases'
        );
    }
}
