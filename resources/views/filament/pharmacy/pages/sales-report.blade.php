<x-filament-panels::page>
@php $r = $this->getReportData(); @endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .rx-sr-num { font-family: 'JetBrains Mono', ui-monospace, monospace; font-variant-numeric: tabular-nums; }
    @media print {
        .fi-sidebar, .fi-topbar, .no-print { display: none !important; }
        .fi-main, .fi-main-ctn { margin: 0 !important; padding: 0 !important; width: 100% !important; }
    }
</style>

<div class="space-y-6" style="font-family: 'Plus Jakarta Sans', system-ui, sans-serif;">
    {{-- Filter & Export Toolbar --}}
    <div class="no-print bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1.5 bg-gray-100 dark:bg-gray-800 p-1 rounded-xl">
                @foreach(['today' => 'Today', '7d' => '7D', '30d' => '30D', 'month' => 'This Month', 'custom' => 'Custom'] as $k => $lbl)
                    <button type="button" wire:click="applyPreset('{{ $k }}')"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $preset === $k ? 'bg-teal-600 text-white shadow-sm' : 'text-gray-700 dark:text-gray-300 hover:bg-white/60' }}">
                        {{ $lbl }}
                    </button>
                @endforeach
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" wire:click="resetFilters"
                        class="px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 text-xs font-bold text-gray-700 dark:text-gray-300 hover:bg-gray-50">
                    Reset Filters
                </button>
                @if($r['canExport'])
                    <x-filament::button wire:click="exportCsv" color="success" size="sm" icon="heroicon-o-arrow-down-tray">
                        Export CSV
                    </x-filament::button>
                @endif
                <x-filament::button onclick="window.print()" color="gray" size="sm" icon="heroicon-o-printer">
                    Print / PDF
                </x-filament::button>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-3 text-xs">
            <div>
                <label class="block font-bold mb-1">From</label>
                <input type="date" wire:model.live="dateFrom" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-xs">
            </div>
            <div>
                <label class="block font-bold mb-1">To</label>
                <input type="date" wire:model.live="dateTo" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-xs">
            </div>
            <div>
                <label class="block font-bold mb-1">Category</label>
                <select wire:model.live="categoryId" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-xs">
                    <option value="">All</option>
                    @foreach($r['categories'] as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold mb-1">Rx / OTC</label>
                <select wire:model.live="schedule" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-xs">
                    <option value="">All</option>
                    <option value="Rx">Rx Only</option>
                    <option value="OTC">OTC Only</option>
                </select>
            </div>
            <div>
                <label class="block font-bold mb-1">Payment</label>
                <select wire:model.live="paymentMethod" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-xs">
                    <option value="">All</option>
                    <option value="cash">Cash</option>
                    <option value="upi">UPI / QR</option>
                    <option value="card">Card</option>
                    <option value="credit">Credit</option>
                </select>
            </div>
            <div>
                <label class="block font-bold mb-1">Staff</label>
                <select wire:model.live="servedBy" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-xs">
                    <option value="">All Staff</option>
                    @foreach($r['staffList'] as $st)
                        <option value="{{ $st->id }}">{{ $st->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold mb-1">Search</label>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Invoice / Med / Batch..."
                       class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-xs">
            </div>
        </div>
    </div>

    {{-- 2-Row Standardized KPI Strip with Explicit Formulas --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800" title="Count of filtered sales invoices">
            <div class="text-[11px] font-bold uppercase text-gray-500">Invoices</div>
            <div class="text-xl font-extrabold mt-0.5 rx-sr-num">{{ $r['totalInvoices'] }}</div>
            <div class="text-[10px] text-gray-400 mt-0.5">Filtered range</div>
        </div>
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800" title="Pre-tax item subtotal before discounts and GST">
            <div class="text-[11px] font-bold uppercase text-gray-500">Taxable Subtotal</div>
            <div class="text-xl font-extrabold mt-0.5 rx-sr-num">&#8377;{{ number_format($r['taxableSubtotal'], 2) }}</div>
            <div class="text-[10px] text-gray-400 mt-0.5">Pre-tax item total</div>
        </div>
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800" title="Promotional or bill-level discounts">
            <div class="text-[11px] font-bold uppercase text-gray-500">Discounts</div>
            <div class="text-xl font-extrabold mt-0.5 text-amber-600 rx-sr-num">&minus;&#8377;{{ number_format($r['discounts'], 2) }}</div>
            <div class="text-[10px] text-gray-400 mt-0.5">Bill discounts</div>
        </div>
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800" title="Total GST collected on taxable value">
            <div class="text-[11px] font-bold uppercase text-gray-500">GST / Tax</div>
            <div class="text-xl font-extrabold mt-0.5 text-sky-600 rx-sr-num">+&#8377;{{ number_format($r['taxTotal'], 2) }}</div>
            <div class="text-[10px] text-gray-400 mt-0.5">Tax added</div>
        </div>
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800" title="Returns and partial refunds">
            <div class="text-[11px] font-bold uppercase text-gray-500">Refunds</div>
            <div class="text-xl font-extrabold mt-0.5 text-rose-600 rx-sr-num">&minus;&#8377;{{ number_format($r['refunds'], 2) }}</div>
            <div class="text-[10px] text-gray-400 mt-0.5">Returns / reversals</div>
        </div>
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-emerald-200 dark:border-emerald-800" title="Net Sales = Taxable Subtotal - Discounts + GST - Refunds">
            <div class="text-[11px] font-bold uppercase text-emerald-700 dark:text-emerald-400">Net Sales</div>
            <div class="text-xl font-extrabold mt-0.5 text-emerald-600 rx-sr-num">&#8377;{{ number_format($r['netSales'], 2) }}</div>
            <div class="text-[10px] text-gray-400 mt-0.5">Taxable &minus; Disc + GST &minus; Ref</div>
        </div>
        @if($r['canViewCost'])
            <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800" title="Cost of Goods Sold">
                <div class="text-[11px] font-bold uppercase text-gray-500">COGS</div>
                <div class="text-xl font-extrabold mt-0.5 rx-sr-num">&#8377;{{ number_format($r['cogs'], 2) }}</div>
                <div class="text-[10px] text-gray-400 mt-0.5">Purchase cost</div>
            </div>
            <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-indigo-200 dark:border-indigo-800" title="Gross Profit = Net Sales - COGS">
                <div class="text-[11px] font-bold uppercase text-indigo-600">Gross Profit</div>
                <div class="text-xl font-extrabold mt-0.5 text-indigo-600 rx-sr-num">
                    &#8377;{{ number_format($r['grossProfit'], 2) }}
                    <span class="ml-1 px-1.5 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-[10px]">{{ $r['marginPct'] }}%</span>
                </div>
                <div class="text-[10px] text-gray-400 mt-0.5">Net Sales &minus; COGS</div>
            </div>
        @endif
    </div>

    {{-- Compact Mini-Chart: Net Sales vs. COGS by Day --}}
    @if(!empty($r['chartLabels']))
    <div class="no-print bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm" wire:ignore>
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-bold text-xs uppercase tracking-wider text-gray-500">Net Sales vs. COGS by Day</h3>
        </div>
        <canvas id="salesReportMiniChart" height="68"></canvas>
    </div>
    @endif

    {{-- Invoices Table --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 dark:bg-gray-800 font-bold uppercase text-gray-500 text-[11px]">
                    <tr>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3 cursor-pointer" wire:click="toggleSort('sale_date')">Date &uarr;&darr;</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Payment</th>
                        <th class="px-4 py-3 text-right">Taxable</th>
                        <th class="px-4 py-3 text-right">Disc</th>
                        <th class="px-4 py-3 text-right">GST</th>
                        <th class="px-4 py-3 text-right">Refund</th>
                        <th class="px-4 py-3 text-right cursor-pointer" wire:click="toggleSort('net_amount')">Net Sales &uarr;&darr;</th>
                        <th class="px-4 py-3">Staff</th>
                        <th class="px-4 py-3 text-right no-print">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($r['sales'] as $sale)
                    @php
                        $pmBadge = match($sale->payment_method) {
                            'upi'    => 'bg-teal-100 text-teal-800',
                            'cash'   => 'bg-emerald-100 text-emerald-800',
                            'card'   => 'bg-indigo-100 text-indigo-800',
                            default  => 'bg-amber-100 text-amber-800',
                        };
                        $staffRole = $sale->server?->roles?->first()?->name;
                    @endphp
                    <tr class="hover:bg-gray-50/70 dark:hover:bg-gray-800/50">
                        <td class="px-4 py-3 font-bold rx-sr-num">{{ $sale->invoice_no }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $sale->sale_date->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-3">{{ $sale->customer_name ?? 'Walk-in' }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $pmBadge }}">{{ $sale->payment_method }}</span></td>
                        <td class="px-4 py-3 text-right rx-sr-num">&#8377;{{ number_format($sale->subtotal, 2) }}</td>
                        <td class="px-4 py-3 text-right rx-sr-num text-amber-600">&#8377;{{ number_format($sale->discount_amount, 2) }}</td>
                        <td class="px-4 py-3 text-right rx-sr-num">&#8377;{{ number_format($sale->tax_amount, 2) }}</td>
                        <td class="px-4 py-3 text-right rx-sr-num text-rose-600">&#8377;{{ number_format($sale->refund_amount, 2) }}</td>
                        <td class="px-4 py-3 text-right font-bold text-emerald-600 rx-sr-num">&#8377;{{ number_format($sale->net_amount, 2) }}</td>
                        <td class="px-4 py-3">
                            <div>{{ $sale->server?->name ?? '-' }}</div>
                            @if($staffRole)
                                <span class="text-[10px] text-gray-400 font-semibold">{{ $staffRole }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right no-print">
                            <button type="button" wire:click="openInvoice({{ $sale->id }})" class="text-teal-600 font-bold hover:underline">
                                View Items
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="px-4 py-10 text-center text-gray-500 space-y-2">
                            <div class="font-bold">No invoices matched the selected filters.</div>
                            <button type="button" wire:click="resetFilters" class="text-xs font-bold text-teal-600 underline">Reset Filters</button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-100 dark:border-gray-800 no-print">
            {{ $r['sales']->links() }}
        </div>
    </div>

    {{-- Invoice Detail Modal --}}
    @if($r['selectedSale'])
    <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4 no-print">
        <div class="bg-white dark:bg-gray-900 rounded-2xl max-w-3xl w-full p-6 space-y-4 shadow-2xl border border-gray-200 dark:border-gray-800">
            <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-800 pb-3">
                <div>
                    <h3 class="font-bold text-base rx-sr-num">Invoice {{ $r['selectedSale']->invoice_no }}</h3>
                    <p class="text-xs text-gray-500">
                        {{ $r['selectedSale']->customer_name ?? 'Walk-in' }} &bull;
                        {{ $r['selectedSale']->sale_date->format('d M Y, h:i A') }} &bull;
                        Status: <strong class="uppercase">{{ $r['selectedSale']->status }}</strong>
                    </p>
                </div>
                <button type="button" wire:click="closeInvoice" class="text-gray-400 hover:text-gray-700 font-bold text-xl">&times;</button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-800 text-gray-500">
                            <th class="py-2">Medicine</th>
                            <th>Batch</th>
                            <th class="text-right">MRP</th>
                            <th class="text-right">Unit Price</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">GST</th>
                            <th class="text-right">Line Total</th>
                            <th class="text-right">QR</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach($r['selectedSale']->items as $item)
                        <tr>
                            <td class="py-2 font-semibold">{{ $item->medicine?->name }}</td>
                            <td class="rx-sr-num">{{ $item->batch_no }}</td>
                            <td class="text-right rx-sr-num">&#8377;{{ number_format($item->medicine?->mrp ?? $item->unit_price, 2) }}</td>
                            <td class="text-right rx-sr-num">&#8377;{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-right rx-sr-num">{{ $item->qty }}</td>
                            <td class="text-right rx-sr-num">&#8377;{{ number_format($item->tax_amount, 2) }}</td>
                            <td class="text-right font-bold rx-sr-num">&#8377;{{ number_format($item->line_total, 2) }}</td>
                            <td class="text-right">
                                @if($item->medicine)
                                    <a href="{{ route('pharmacy.qr-download', $item->medicine) }}" target="_blank" rel="noopener noreferrer" class="text-teal-600 font-bold hover:underline">SVG</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap justify-between items-center pt-3 border-t border-gray-200 dark:border-gray-800 text-xs gap-2">
                <span>
                    Payment: <strong class="uppercase">{{ $r['selectedSale']->payment_method }}</strong>
                    @if($r['selectedSale']->refund_amount > 0)
                        &bull; <span class="text-rose-600 font-bold">Refunded: &#8377;{{ number_format($r['selectedSale']->refund_amount, 2) }}</span>
                    @endif
                </span>
                <span class="text-sm font-extrabold text-emerald-600 rx-sr-num">
                    Net Total: &#8377;{{ number_format($r['selectedSale']->net_amount, 2) }}
                </span>
            </div>
        </div>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('salesReportMiniChart');
        if (ctx && window.Chart) {
            new window.Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($r['chartLabels']),
                    datasets: [
                        { label: 'Net Sales (₹)', data: @json($r['chartNet']), backgroundColor: 'rgba(13,148,136,0.8)', borderRadius: 6 },
                        @if($r['canViewCost'])
                        { label: 'COGS (₹)', data: @json($r['chartCogs']), backgroundColor: 'rgba(99,102,241,0.65)', borderRadius: 6 },
                        @endif
                    ]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });
        }
    });
</script>
</x-filament-panels::page>
