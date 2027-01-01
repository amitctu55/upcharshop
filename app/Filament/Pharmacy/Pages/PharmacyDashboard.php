<?php

namespace App\Filament\Pharmacy\Pages;

use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\PharmacyInquiry;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Filament\Pages\Page;

class PharmacyDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Pharmacy Operations Dashboard';
    protected static ?int $navigationSort = -10;
    protected static ?string $slug = '/';
    protected static string $view = 'filament.pharmacy.pages.dashboard';

    public string $range = '30d';

    public function setRange(string $range): void
    {
        if (in_array($range, ['today', '7d', '30d', 'month', 'all'], true)) {
            $this->range = $range;
        }
    }

    protected function resolveTenantId(): ?int
    {
        $u = auth()->user();
        if ($u?->isSuperAdmin()) {
            return $u->tenant_id; // null = all tenants, or scoped if assigned
        }

        return $u?->tenant_id ?? Tenant::where('is_demo', true)->value('id');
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

        $medQuery = Medicine::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId));
        $totalMedicines = (clone $medQuery)->count();
        $activeBatches = MedicineBatch::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->where('is_active', true)->where('qty_available', '>', 0)->count();
        $lowStockCount = (clone $medQuery)->where('stock_qty', '>', 0)->whereColumn('stock_qty', '<=', 'reorder_level')->count();
        $outOfStockCount = (clone $medQuery)->where('stock_qty', '<=', 0)->count();

        $exp30 = MedicineBatch::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->where('qty_available', '>', 0)->whereBetween('expiry_date', [now(), now()->addDays(30)])->count();
        $exp60 = MedicineBatch::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->where('qty_available', '>', 0)->whereBetween('expiry_date', [now(), now()->addDays(60)])->count();
        $exp90 = MedicineBatch::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->where('qty_available', '>', 0)->whereBetween('expiry_date', [now(), now()->addDays(90)])->count();

        $saleQuery = Sale::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->when($start, fn ($q) => $q->where('sale_date', '>=', $start));

        $grossSales = (float) (clone $saleQuery)->sum('subtotal');
        $netRevenue = (float) (clone $saleQuery)->sum('net_amount');
        $cogs = (float) (clone $saleQuery)->sum('cogs_amount');
        $estimatedMargin = $netRevenue - $cogs;
        $marginPct = $netRevenue > 0 ? round(($estimatedMargin / $netRevenue) * 100, 1) : 0.0;

        $purchaseSpend = (float) Purchase::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->when($start, fn ($q) => $q->where('purchase_date', '>=', $start->toDateString()))
            ->sum('total_amount');

        $pendingInquiries = PharmacyInquiry::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->where('status', 'new')->count();
        $activeStaff = User::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId), fn ($q) => $q->whereNotNull('tenant_id'))
            ->where('is_active', true)->count();

        // Trend chart (last 10 days or active range)
        $trendLabels = [];
        $trendSales = [];
        $trendPurchases = [];
        for ($d = 9; $d >= 0; $d--) {
            $day = now()->subDays($d);
            $trendLabels[] = $day->format('d M');
            $trendSales[] = round((float) Sale::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
                ->whereDate('sale_date', $day->toDateString())->sum('net_amount'), 2);
            $trendPurchases[] = round((float) Purchase::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
                ->whereDate('purchase_date', $day->toDateString())->sum('total_amount'), 2);
        }

        // Payment mode breakdown
        $paymentCounts = [];
        foreach (['cash' => 'Cash', 'upi' => 'UPI / QR', 'card' => 'Card', 'credit' => 'Credit'] as $pmKey => $pmLabel) {
            $paymentCounts[$pmLabel] = round((float) (clone $saleQuery)->where('payment_method', $pmKey)->sum('net_amount'), 2);
        }

        // Rx vs OTC split
        $rxCount = (clone $medQuery)->where('schedule_type', 'Rx')->count();
        $otcCount = (clone $medQuery)->where('schedule_type', 'OTC')->count();

        // Low stock & near expiry operational rows
        $lowStockItems = (clone $medQuery)->whereColumn('stock_qty', '<=', 'reorder_level')
            ->orderBy('stock_qty')->limit(6)->get();
        $nearExpiryBatches = MedicineBatch::with('medicine')
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->where('qty_available', '>', 0)
            ->where('expiry_date', '<=', now()->addDays(90))
            ->orderBy('expiry_date')->limit(6)->get();

        $recentSales = Sale::with('server')
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->latest('sale_date')->limit(5)->get();
        $recentPurchases = Purchase::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->latest('purchase_date')->limit(5)->get();

        return compact(
            'canViewCost', 'totalMedicines', 'activeBatches', 'lowStockCount', 'outOfStockCount',
            'exp30', 'exp60', 'exp90', 'grossSales', 'netRevenue', 'cogs', 'estimatedMargin', 'marginPct',
            'purchaseSpend', 'pendingInquiries', 'activeStaff',
            'trendLabels', 'trendSales', 'trendPurchases', 'paymentCounts', 'rxCount', 'otcCount',
            'lowStockItems', 'nearExpiryBatches', 'recentSales', 'recentPurchases'
        );
    }
}
