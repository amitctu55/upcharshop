<x-filament-panels::page>
@php
    $d = $this->getDashboardData();
    $u = auth()->user();
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/pharmacy-dashboard.css') }}">

<div class="rx-dash-wrap">
    {{-- Method 5: Subtle Three.js Ambient Welcome Strip + Date Range + Quick Actions --}}
    <section class="rx-hero-strip" aria-label="Operations Toolbar">
        <canvas id="rx-hero-three" class="rx-hero-canvas" aria-hidden="true"></canvas>

        <div class="rx-hero-inner">
            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:var(--sp-2);">
                <div>
                    <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:#5eead4;">
                        Clinical Operations &amp; Live Inventory
                    </div>
                    <h2 style="font-size:1.35rem; font-weight:800; letter-spacing:-0.02em; margin:4px 0 0;">
                        Live Inventory, Sales &amp; Procurement Overview
                    </h2>
                </div>

                <div class="rx-segmented" role="group" aria-label="Date range">
                    @foreach(['today' => 'Today', '7d' => '7D', '30d' => '30D', 'month' => 'This Month', 'all' => 'All Time'] as $key => $label)
                        <button type="button" wire:click="setRange('{{ $key }}')"
                                class="rx-seg-btn {{ $range === $key ? 'is-active' : '' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:var(--sp-1); padding-top:4px;">
                @if($u?->isSuperAdmin() || $u?->can('medicines.create'))
                    <a href="{{ url('/pharmacy-admin/medicines/create') }}" class="rx-toolbar-btn rx-toolbar-btn--primary">+ Add Medicine</a>
                @endif
                @if($u?->isSuperAdmin() || $u?->can('bulk_upload.run'))
                    <a href="{{ url('/pharmacy-admin/bulk-medicine-upload') }}" class="rx-toolbar-btn rx-toolbar-btn--ghost">Bulk Upload</a>
                @endif
                @if($u?->isSuperAdmin() || $u?->can('purchases.create'))
                    <a href="{{ url('/pharmacy-admin/purchases/create') }}" class="rx-toolbar-btn rx-toolbar-btn--ghost">+ Record Purchase</a>
                @endif
                @if($u?->isSuperAdmin() || $u?->can('qr.export'))
                    <a href="{{ url('/pharmacy-admin/qr-labels') }}" target="_blank" rel="noopener noreferrer" class="rx-toolbar-btn rx-toolbar-btn--ghost">QR Labels (A4)</a>
                    <a href="{{ url('/pharmacy-admin/website-qr-flyer') }}" target="_blank" rel="noopener noreferrer" class="rx-toolbar-btn rx-toolbar-btn--ghost">Website QR Flyer</a>
                @endif
                @if($u?->isSuperAdmin() || $u?->can('reports.sales.view'))
                    <a href="{{ url('/pharmacy-admin/sales-report') }}" class="rx-toolbar-btn rx-toolbar-btn--ghost">Sales Report &rarr;</a>
                @endif
            </div>
        </div>
    </section>

    {{-- Method 2, 3, 6 & 7: 5 Clickable KPI Cards with tabular-nums & count-up --}}
    <section class="rx-kpi-grid" data-rx-reveal-group aria-label="Key Performance Indicators">
        <a href="{{ url('/pharmacy-admin/medicines') }}" class="rx-card rx-kpi-card" data-rx-reveal>
            <div class="rx-kpi-label">Medicines &amp; Batches</div>
            <div class="rx-kpi-val">
                <span class="rx-num" data-countup="{{ $d['totalMedicines'] }}">{{ $d['totalMedicines'] }}</span>
                <span class="rx-num" style="font-size:13px; color:var(--accent-primary);">/ {{ $d['activeBatches'] }} batches</span>
            </div>
            <div class="rx-kpi-meta rx-num">Rx: {{ $d['rxCount'] }} &bull; OTC: {{ $d['otcCount'] }}</div>
        </a>

        <a href="{{ url('/pharmacy-admin/medicines') }}" class="rx-card rx-kpi-card" data-rx-reveal>
            <div class="rx-kpi-label">Stock Alerts</div>
            <div class="rx-kpi-val" style="color:#d97706;">
                <span class="rx-num" data-countup="{{ $d['lowStockCount'] }}">{{ $d['lowStockCount'] }}</span>
                <span class="rx-num" style="font-size:13px; color:#dc2626;">/ {{ $d['outOfStockCount'] }} out</span>
            </div>
            <div class="rx-kpi-meta">Low stock &amp; out-of-stock SKUs</div>
        </a>

        <a href="{{ url('/pharmacy-admin/medicines') }}" class="rx-card rx-kpi-card" data-rx-reveal>
            <div class="rx-kpi-label">Expiring Soon</div>
            <div class="rx-kpi-val" style="color:#dc2626;">
                <span class="rx-num" data-countup="{{ $d['exp60'] }}">{{ $d['exp60'] }}</span>
                <span style="font-size:12px; color:var(--text-faint);">in 60d</span>
            </div>
            <div class="rx-kpi-meta rx-num">30d: {{ $d['exp30'] }} &bull; 60d: {{ $d['exp60'] }} &bull; 90d: {{ $d['exp90'] }}</div>
        </a>

        <a href="{{ url('/pharmacy-admin/sales-report') }}" class="rx-card rx-kpi-card" data-rx-reveal>
            <div class="rx-kpi-label">Net Sales ({{ strtoupper($range) }})</div>
            <div class="rx-kpi-val rx-num" style="color:#059669;" data-countup="{{ $d['netRevenue'] }}" data-prefix="&#8377;" data-decimals="2">
                &#8377;{{ number_format($d['netRevenue'], 2) }}
            </div>
            <div class="rx-kpi-meta rx-num">
                Gross: &#8377;{{ number_format($d['grossSales'], 0) }}
                @if($d['canViewCost']) &bull; Margin: {{ $d['marginPct'] }}% @endif
            </div>
        </a>

        <a href="{{ $d['canViewCost'] ? url('/pharmacy-admin/purchases') : url('/pharmacy-admin/pharmacy-inquiries') }}" class="rx-card rx-kpi-card" data-rx-reveal>
            <div class="rx-kpi-label">{{ $d['canViewCost'] ? 'Purchase Spend' : 'Inquiries & Staff' }}</div>
            @if($d['canViewCost'])
                <div class="rx-kpi-val rx-num" style="color:var(--accent-indigo);" data-countup="{{ $d['purchaseSpend'] }}" data-prefix="&#8377;" data-decimals="2">
                    &#8377;{{ number_format($d['purchaseSpend'], 2) }}
                </div>
            @else
                <div class="rx-kpi-val rx-num" style="color:var(--accent-indigo);">{{ $d['pendingInquiries'] }} new</div>
            @endif
            <div class="rx-kpi-meta rx-num">Pending Inquiries: {{ $d['pendingInquiries'] }} &bull; Staff: {{ $d['activeStaff'] }}</div>
        </a>
    </section>

    {{-- Charts Row (12-column grid: 8 + 4) --}}
    <section class="rx-two-col" wire:ignore data-rx-reveal-group aria-label="Analytics Charts">
        <div class="rx-card rx-col-8" data-rx-reveal>
            <h3 style="font-size:14px; font-weight:700; margin:0 0 var(--sp-2);">Sales vs. Purchase Spend (Last 10 Days)</h3>
            <canvas id="rxTrendChart" height="105"></canvas>
        </div>
        <div class="rx-card rx-col-4" data-rx-reveal>
            <h3 style="font-size:14px; font-weight:700; margin:0 0 var(--sp-2);">Payment Mode Breakdown</h3>
            <canvas id="rxPaymentChart" height="175"></canvas>
        </div>
    </section>

    {{-- Operational Action Panels (12-column grid: 6 + 6) --}}
    <section class="rx-two-col" data-rx-reveal-group aria-label="Operational Action Panels">
        {{-- Low Stock & Near Expiry Table --}}
        <div class="rx-card rx-col-6" data-rx-reveal style="display:flex; flex-direction:column; gap:var(--sp-2);">
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <h3 style="font-size:14px; font-weight:700; margin:0;">Low Stock &amp; Near-Expiry Alerts</h3>
                <a href="{{ url('/pharmacy-admin/medicines') }}" style="font-size:12px; font-weight:700; color:var(--accent-primary); text-decoration:none;">Manage All &rarr;</a>
            </div>
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; font-size:12px; text-align:left;">
                    <thead>
                        <tr style="border-bottom:1px solid var(--border-hairline); color:var(--text-faint); font-size:11px; text-transform:uppercase;">
                            <th style="padding:8px 4px;">Medicine</th>
                            <th style="padding:8px 4px;">Stock / Batch</th>
                            <th style="padding:8px 4px;">Alert</th>
                            <th style="padding:8px 4px; text-align:right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($d['lowStockItems'] as $m)
                        <tr class="rx-table-row" style="border-bottom:1px solid var(--border-hairline);">
                            <td style="padding:10px 4px; font-weight:700;">{{ $m->name }}</td>
                            <td class="rx-num" style="padding:10px 4px; color:var(--text-sub);">{{ $m->stock_qty }} / min {{ $m->reorder_level }}</td>
                            <td style="padding:10px 4px;"><span class="rx-pill rx-pill--low">Low Stock</span></td>
                            <td style="padding:10px 4px; text-align:right;">
                                <a href="{{ url('/pharmacy-admin/medicines/' . $m->id . '/edit') }}" class="rx-action-chip" style="color:var(--accent-primary);">Restock</a>
                            </td>
                        </tr>
                        @endforeach
                        @foreach($d['nearExpiryBatches'] as $b)
                        <tr class="rx-table-row" style="border-bottom:1px solid var(--border-hairline);">
                            <td style="padding:10px 4px; font-weight:700;">{{ $b->medicine?->name }}</td>
                            <td class="rx-num" style="padding:10px 4px; color:var(--text-sub);">{{ $b->batch_no }} ({{ $b->qty_available }})</td>
                            <td style="padding:10px 4px;"><span class="rx-pill rx-pill--exp">Exp {{ $b->expiry_date->format('d M Y') }}</span></td>
                            <td style="padding:10px 4px; text-align:right;">
                                <a href="{{ url('/pharmacy-admin/qr-labels?ids=' . $b->medicine_id) }}" target="_blank" rel="noopener noreferrer" class="rx-action-chip" style="color:var(--accent-indigo);">QR Label</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Sales & Procurement Timeline Feed --}}
        <div class="rx-card rx-col-6" data-rx-reveal style="display:flex; flex-direction:column; gap:var(--sp-2);">
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <h3 style="font-size:14px; font-weight:700; margin:0;">Recent Sales &amp; Procurement Feed</h3>
                <a href="{{ url('/pharmacy-admin/sales-report') }}" style="font-size:12px; font-weight:700; color:var(--accent-primary); text-decoration:none;">Full Sales Report &rarr;</a>
            </div>
            <div style="display:flex; flex-direction:column; gap:var(--sp-1);">
                @forelse($d['recentSales'] as $s)
                @php
                    $pmClass = match($s->payment_method) {
                        'upi' => 'rx-pill--upi',
                        'cash' => 'rx-pill--cash',
                        'card' => 'rx-pill--card',
                        default => 'rx-pill--credit',
                    };
                @endphp
                <div class="rx-feed-item">
                    <div>
                        <div style="font-size:12px; font-weight:700;">
                            <span class="rx-num">{{ $s->invoice_no }}</span> &bull; {{ $s->customer_name ?? 'Walk-in' }}
                        </div>
                        <div style="font-size:11px; color:var(--text-faint); margin-top:2px; display:flex; align-items:center; gap:6px;">
                            <span>{{ $s->sale_date->format('d M, h:i A') }}</span>
                            <span class="rx-pill {{ $pmClass }}">{{ strtoupper($s->payment_method) }}</span>
                        </div>
                    </div>
                    <strong class="rx-num" style="font-size:13px; color:#059669;">+&#8377;{{ number_format($s->net_amount, 2) }}</strong>
                </div>
                @empty
                <p style="font-size:12px; color:var(--text-faint);">No sales recorded yet.</p>
                @endforelse

                @if($d['canViewCost'])
                    @foreach($d['recentPurchases'] as $p)
                    <div class="rx-feed-item" style="border-left:3px solid var(--accent-indigo);">
                        <div>
                            <div style="font-size:12px; font-weight:700;">
                                <span class="rx-num">{{ $p->invoice_no }}</span> &bull; {{ $p->supplier_name }}
                            </div>
                            <div style="font-size:11px; color:var(--text-faint); margin-top:2px;">
                                Purchase Invoice &bull; {{ $p->purchase_date->format('d M Y') }}
                            </div>
                        </div>
                        <strong class="rx-num" style="font-size:13px; color:var(--accent-indigo);">&#8377;{{ number_format($p->total_amount, 2) }}</strong>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
<script type="module">
    import { initDashboardThree, initDashboardMotionAndCharts } from '{{ asset('js/pharmacy-dashboard.js') }}';

    window.addEventListener('DOMContentLoaded', () => {
        initDashboardThree('rx-hero-three');
        initDashboardMotionAndCharts({
            trendLabels: @json($d['trendLabels']),
            trendSales: @json($d['trendSales']),
            trendPurchases: @json($d['trendPurchases']),
            paymentCounts: @json($d['paymentCounts']),
        });
    });
</script>
</x-filament-panels::page>
