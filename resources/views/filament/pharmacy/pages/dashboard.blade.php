<x-filament-panels::page>
@php
    $d = $this->getDashboardData();
    $u = auth()->user();
@endphp

<div class="space-y-6">
    {{-- Top Range Switcher & Quick Actions --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white dark:bg-gray-900 p-4 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-bold uppercase tracking-wider text-gray-500 mr-1">Range:</span>
            @foreach(['today' => 'Today', '7d' => '7D', '30d' => '30D', 'month' => 'This Month', 'all' => 'All Time'] as $key => $label)
                <button type="button" wire:click="setRange('{{ $key }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $range === $key ? 'bg-teal-600 text-white shadow-sm' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($u?->isSuperAdmin() || $u?->can('medicines.create'))
                <a href="{{ url('/pharmacy-admin/medicines/create') }}" class="px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold">+ Add Medicine</a>
            @endif
            @if($u?->isSuperAdmin() || $u?->can('bulk_upload.run'))
                <a href="{{ url('/pharmacy-admin/bulk-medicine-upload') }}" class="px-3 py-1.5 rounded-lg bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 text-gray-800 dark:text-gray-200 text-xs font-bold">Bulk Upload</a>
            @endif
            @if($u?->isSuperAdmin() || $u?->can('purchases.create'))
                <a href="{{ url('/pharmacy-admin/purchases/create') }}" class="px-3 py-1.5 rounded-lg bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 text-gray-800 dark:text-gray-200 text-xs font-bold">+ Record Purchase</a>
            @endif
            @if($u?->isSuperAdmin() || $u?->can('qr.export'))
                <a href="{{ url('/pharmacy-admin/qr-labels') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 text-gray-800 dark:text-gray-200 text-xs font-bold">QR Labels (A4)</a>
            @endif
            @if($u?->isSuperAdmin() || $u?->can('reports.sales.view'))
                <a href="{{ url('/pharmacy-admin/sales-report') }}" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold">Sales Report &rarr;</a>
            @endif
        </div>
    </div>

    {{-- Clickable KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <a href="{{ url('/pharmacy-admin/medicines') }}" class="block bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-teal-500 transition shadow-sm">
            <div class="text-xs font-bold uppercase text-gray-500">Medicines &amp; Batches</div>
            <div class="text-2xl font-extrabold mt-1 text-gray-900 dark:text-white">{{ $d['totalMedicines'] }} <span class="text-sm font-semibold text-teal-600">/ {{ $d['activeBatches'] }} batches</span></div>
            <div class="text-xs text-gray-500 mt-1">Rx: {{ $d['rxCount'] }} &bull; OTC: {{ $d['otcCount'] }}</div>
        </a>

        <a href="{{ url('/pharmacy-admin/medicines') }}" class="block bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-amber-500 transition shadow-sm">
            <div class="text-xs font-bold uppercase text-gray-500">Stock Alerts</div>
            <div class="text-2xl font-extrabold mt-1 text-amber-600">{{ $d['lowStockCount'] }} <span class="text-sm font-semibold text-rose-600">/ {{ $d['outOfStockCount'] }} out</span></div>
            <div class="text-xs text-gray-500 mt-1">Low stock &amp; out-of-stock SKUs</div>
        </a>

        <a href="{{ url('/pharmacy-admin/medicines') }}" class="block bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-rose-500 transition shadow-sm">
            <div class="text-xs font-bold uppercase text-gray-500">Expiring Soon</div>
            <div class="text-2xl font-extrabold mt-1 text-rose-600">{{ $d['exp60'] }} <span class="text-xs font-semibold text-gray-500">in 60d</span></div>
            <div class="text-xs text-gray-500 mt-1">30d: {{ $d['exp30'] }} &bull; 60d: {{ $d['exp60'] }} &bull; 90d: {{ $d['exp90'] }}</div>
        </a>

        <a href="{{ url('/pharmacy-admin/sales-report') }}" class="block bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-emerald-500 transition shadow-sm">
            <div class="text-xs font-bold uppercase text-gray-500">Net Sales ({{ strtoupper($range) }})</div>
            <div class="text-2xl font-extrabold mt-1 text-emerald-600">&#8377;{{ number_format($d['netRevenue'], 2) }}</div>
            <div class="text-xs text-gray-500 mt-1">
                Gross: &#8377;{{ number_format($d['grossSales'], 0) }}
                @if($d['canViewCost']) &bull; Margin: {{ $d['marginPct'] }}% @endif
            </div>
        </a>

        <a href="{{ $d['canViewCost'] ? url('/pharmacy-admin/purchases') : url('/pharmacy-admin/pharmacy-inquiries') }}" class="block bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-indigo-500 transition shadow-sm">
            <div class="text-xs font-bold uppercase text-gray-500">{{ $d['canViewCost'] ? 'Purchase Spend' : 'Inquiries & Staff' }}</div>
            @if($d['canViewCost'])
                <div class="text-2xl font-extrabold mt-1 text-indigo-600">&#8377;{{ number_format($d['purchaseSpend'], 2) }}</div>
            @else
                <div class="text-2xl font-extrabold mt-1 text-indigo-600">{{ $d['pendingInquiries'] }} new</div>
            @endif
            <div class="text-xs text-gray-500 mt-1">Pending Inquiries: {{ $d['pendingInquiries'] }} &bull; Staff: {{ $d['activeStaff'] }}</div>
        </a>
    </div>

    {{-- Charts Row --}}
    <div class="grid lg:grid-cols-12 gap-6" wire:ignore>
        <div class="lg:col-span-8 bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
            <h3 class="font-bold text-sm text-gray-900 dark:text-white mb-3">Sales vs. Purchase Spend (Last 10 Days)</h3>
            <canvas id="rxTrendChart" height="110"></canvas>
        </div>
        <div class="lg:col-span-4 bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
            <h3 class="font-bold text-sm text-gray-900 dark:text-white mb-3">Payment Mode Breakdown</h3>
            <canvas id="rxPaymentChart" height="180"></canvas>
        </div>
    </div>

    {{-- Operational Action Panels --}}
    <div class="grid lg:grid-cols-2 gap-6">
        {{-- Low Stock & Near Expiry --}}
        <div class="bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-sm">Low Stock &amp; Near-Expiry Alerts</h3>
                <a href="{{ url('/pharmacy-admin/medicines') }}" class="text-xs font-bold text-teal-600 hover:underline">Manage All &rarr;</a>
            </div>
            <div class="overflow-x-auto text-xs">
                <table class="w-full text-left">
                    <thead><tr class="border-b text-gray-500"><th class="py-2">Medicine</th><th>Stock / Batch</th><th>Alert</th><th class="text-right">Action</th></tr></thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach($d['lowStockItems'] as $m)
                        <tr>
                            <td class="py-2 font-semibold">{{ $m->name }}</td>
                            <td>{{ $m->stock_qty }} units (min {{ $m->reorder_level }})</td>
                            <td><span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">Low Stock</span></td>
                            <td class="text-right"><a href="{{ url('/pharmacy-admin/medicines/' . $m->id . '/edit') }}" class="text-teal-600 font-bold">Restock</a></td>
                        </tr>
                        @endforeach
                        @foreach($d['nearExpiryBatches'] as $b)
                        <tr>
                            <td class="py-2 font-semibold">{{ $b->medicine?->name }}</td>
                            <td>Batch {{ $b->batch_no }} ({{ $b->qty_available }})</td>
                            <td><span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 font-bold">Exp {{ $b->expiry_date->format('d M Y') }}</span></td>
                            <td class="text-right"><a href="{{ url('/pharmacy-admin/qr-labels?ids=' . $b->medicine_id) }}" target="_blank" class="text-indigo-600 font-bold">QR Label</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Sales & Purchases Feed --}}
        <div class="bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-sm">Recent Sales &amp; Procurement Feed</h3>
                <a href="{{ url('/pharmacy-admin/sales-report') }}" class="text-xs font-bold text-teal-600 hover:underline">Full Sales Report &rarr;</a>
            </div>
            <div class="space-y-2.5 text-xs">
                @forelse($d['recentSales'] as $s)
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-gray-50 dark:bg-gray-800">
                    <div>
                        <span class="font-mono font-bold">{{ $s->invoice_no }}</span> &bull; {{ $s->customer_name ?? 'Walk-in' }}
                        <div class="text-[11px] text-gray-500">{{ $s->sale_date->format('d M, h:i A') }} &bull; {{ strtoupper($s->payment_method) }}</div>
                    </div>
                    <strong class="text-emerald-600">+&#8377;{{ number_format($s->net_amount, 2) }}</strong>
                </div>
                @empty
                <p class="text-gray-500">No sales recorded yet.</p>
                @endforelse

                @if($d['canViewCost'])
                    @foreach($d['recentPurchases'] as $p)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-indigo-50/50 dark:bg-indigo-950/30">
                        <div>
                            <span class="font-mono font-bold">{{ $p->invoice_no }}</span> &bull; {{ $p->supplier_name }}
                            <div class="text-[11px] text-gray-500">Purchase &bull; {{ $p->purchase_date->format('d M Y') }}</div>
                        </div>
                        <strong class="text-indigo-600">&#8377;{{ number_format($p->total_amount, 2) }}</strong>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const trendCtx = document.getElementById('rxTrendChart');
        if (trendCtx && window.Chart) {
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: @json($d['trendLabels']),
                    datasets: [
                        { label: 'Net Sales (₹)', data: @json($d['trendSales']), borderColor: '#0d9488', backgroundColor: 'rgba(13,148,136,0.12)', tension: 0.35, fill: true },
                        { label: 'Purchase Spend (₹)', data: @json($d['trendPurchases']), borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,0.08)', tension: 0.35, fill: true }
                    ]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });
        }
        const payCtx = document.getElementById('rxPaymentChart');
        if (payCtx && window.Chart) {
            new Chart(payCtx, {
                type: 'doughnut',
                data: {
                    labels: @json(array_keys($d['paymentCounts'])),
                    datasets: [{ data: @json(array_values($d['paymentCounts'])), backgroundColor: ['#10b981', '#0d9488', '#6366f1', '#f59e0b'] }]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });
        }
    });
</script>
</x-filament-panels::page>
