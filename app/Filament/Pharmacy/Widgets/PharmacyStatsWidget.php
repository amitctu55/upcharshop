<?php

namespace App\Filament\Pharmacy\Widgets;

use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\PharmacyInquiry;
use App\Models\Purchase;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PharmacyStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();
        $tenantId = $user?->isSuperAdmin() ? null : $user?->tenant_id;

        $medQuery = Medicine::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId));
        $totalMedicines = (clone $medQuery)->count();
        $lowStock = (clone $medQuery)->whereColumn('stock_qty', '<=', 'reorder_level')->count();

        $expiringSoon = MedicineBatch::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->where('qty_available', '>', 0)
            ->whereBetween('expiry_date', [now(), now()->addDays(60)])
            ->count();

        $purchaseSpend = Purchase::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->sum('total_amount');

        $pendingInquiries = PharmacyInquiry::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->where('status', 'new')
            ->count();

        $activeStaff = User::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId), fn ($q) => $q->whereNotNull('tenant_id'))
            ->where('is_active', true)
            ->count();

        return [
            Stat::make('Total Medicines', $totalMedicines)->color('primary'),
            Stat::make('Low Stock', $lowStock)->color($lowStock > 0 ? 'warning' : 'success'),
            Stat::make('Expiring Soon (60d)', $expiringSoon)->color($expiringSoon > 0 ? 'danger' : 'success'),
            Stat::make('Purchase Spend', '₹' . number_format((float) $purchaseSpend, 2))->color('info'),
            Stat::make('Pending Inquiries', $pendingInquiries)->color($pendingInquiries > 0 ? 'warning' : 'gray'),
            Stat::make('Active Staff', $activeStaff)->color('success'),
        ];
    }
}
