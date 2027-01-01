<x-filament-panels::page>
@php $r = $this->getReportData(); @endphp

<style>
    @media print {
        .fi-sidebar, .fi-topbar, .no-print { display: none !important; }
        .fi-main, .fi-main-ctn { margin: 0 !important; padding: 0 !important; width: 100% !important; }
    }
</style>

<div class="space-y-6">
    {{-- Filter Bar --}}
    <div class="no-print bg-white dark:bg-gray-900 p-5 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                @foreach(['today' => 'Today', '7d' => '7D', '30d' => '30D', 'month' => 'This Month', 'custom' => 'Custom'] as $k => $lbl)
                    <button type="button" wire:click="applyPreset('{{ $k }}')"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $preset === $k ? 'bg-teal-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300' }}">
                        {{ $lbl }}
                    </button>
                @endforeach
            </div>
            <div class="flex items-center gap-2">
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

    {{-- Summary Strip --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-{{ $r['canViewCost'] ? '8' : '6' }} gap-3">
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
            <div class="text-[11px] font-bold uppercase text-gray-500">Invoices</div>
            <div class="text-lg font-extrabold mt-0.5">{{ $r['totalInvoices'] }}</div>
        </div>
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
            <div class="text-[11px] font-bold uppercase text-gray-500">Gross Sales</div>
            <div class="text-lg font-extrabold mt-0.5">&#8377;{{ number_format($r['grossSales'], 2) }}</div>
        </div>
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
            <div class="text-[11px] font-bold uppercase text-gray-500">Discounts</div>
            <div class="text-lg font-extrabold mt-0.5 text-amber-600">&#8377;{{ number_format($r['discounts'], 2) }}</div>
        </div>
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
            <div class="text-[11px] font-bold uppercase text-gray-500">GST / Tax</div>
            <div class="text-lg font-extrabold mt-0.5">&#8377;{{ number_format($r['taxTotal'], 2) }}</div>
        </div>
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
            <div class="text-[11px] font-bold uppercase text-gray-500">Refunds</div>
            <div class="text-lg font-extrabold mt-0.5 text-rose-600">&#8377;{{ number_format($r['refunds'], 2) }}</div>
        </div>
        <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-emerald-200 dark:border-emerald-800">
            <div class="text-[11px] font-bold uppercase text-emerald-600">Net Sales</div>
            <div class="text-lg font-extrabold mt-0.5 text-emerald-600">&#8377;{{ number_format($r['netSales'], 2) }}</div>
        </div>
        @if($r['canViewCost'])
            <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-800">
                <div class="text-[11px] font-bold uppercase text-gray-500">COGS</div>
                <div class="text-lg font-extrabold mt-0.5">&#8377;{{ number_format($r['cogs'], 2) }}</div>
            </div>
            <div class="bg-white dark:bg-gray-900 p-4 rounded-xl border border-indigo-200 dark:border-indigo-800">
                <div class="text-[11px] font-bold uppercase text-indigo-600">Gross Profit</div>
                <div class="text-lg font-extrabold mt-0.5 text-indigo-600">&#8377;{{ number_format($r['grossProfit'], 0) }} <span class="text-xs">({{ $r['marginPct'] }}%)</span></div>
            </div>
        @endif
    </div>

    {{-- Invoices Table --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 dark:bg-gray-800 font-bold uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3 cursor-pointer" wire:click="toggleSort('sale_date')">Date &uarr;&darr;</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Payment</th>
                        <th class="px-4 py-3">Items</th>
                        <th class="px-4 py-3">GST</th>
                        <th class="px-4 py-3 cursor-pointer" wire:click="toggleSort('net_amount')">Net Sales &uarr;&darr;</th>
                        <th class="px-4 py-3">Staff</th>
                        <th class="px-4 py-3 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($r['sales'] as $sale)
                    <tr class="hover:bg-gray-50/70 dark:hover:bg-gray-800/50">
                        <td class="px-4 py-3 font-mono font-bold">{{ $sale->invoice_no }}</td>
                        <td class="px-4 py-3">{{ $sale->sale_date->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-3">{{ $sale->customer_name ?? 'Walk-in' }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-800 font-bold uppercase">{{ $sale->payment_method }}</span></td>
                        <td class="px-4 py-3">{{ $sale->items->count() }}</td>
                        <td class="px-4 py-3">&#8377;{{ number_format($sale->tax_amount, 2) }}</td>
                        <td class="px-4 py-3 font-bold text-emerald-600">&#8377;{{ number_format($sale->net_amount, 2) }}</td>
                        <td class="px-4 py-3">{{ $sale->server?->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-right">
                            <button type="button" wire:click="openInvoice({{ $sale->id }})" class="text-teal-600 font-bold hover:underline">
                                View Items
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="px-4 py-8 text-center text-gray-500">No invoices matched the selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-100 dark:border-gray-800">
            {{ $r['sales']->links() }}
        </div>
    </div>

    {{-- Invoice Detail Modal --}}
    @if($r['selectedSale'])
    <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-900 rounded-2xl max-w-2xl w-full p-6 space-y-4 shadow-2xl border border-gray-200 dark:border-gray-800">
            <div class="flex items-center justify-between border-b pb-3">
                <div>
                    <h3 class="font-bold text-base">Invoice {{ $r['selectedSale']->invoice_no }}</h3>
                    <p class="text-xs text-gray-500">{{ $r['selectedSale']->customer_name }} &bull; {{ $r['selectedSale']->sale_date->format('d M Y, h:i A') }}</p>
                </div>
                <button type="button" wire:click="closeInvoice" class="text-gray-400 hover:text-gray-700 font-bold text-lg">&times;</button>
            </div>

            <table class="w-full text-xs text-left">
                <thead><tr class="border-b text-gray-500"><th class="py-2">Medicine</th><th>Batch</th><th>Qty</th><th>Price</th><th>Total</th><th>QR</th></tr></thead>
                <tbody class="divide-y">
                    @foreach($r['selectedSale']->items as $item)
                    <tr>
                        <td class="py-2 font-semibold">{{ $item->medicine?->name }}</td>
                        <td class="font-mono">{{ $item->batch_no }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>&#8377;{{ number_format($item->unit_price, 2) }}</td>
                        <td class="font-bold">&#8377;{{ number_format($item->line_total, 2) }}</td>
                        <td>
                            @if($item->medicine)
                                <a href="{{ route('pharmacy.qr-download', $item->medicine) }}" target="_blank" class="text-teal-600 font-bold hover:underline">SVG</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-between items-center pt-3 border-t text-xs">
                <span>Payment: <strong class="uppercase">{{ $r['selectedSale']->payment_method }}</strong></span>
                <span class="text-sm font-extrabold text-emerald-600">Net Total: &#8377;{{ number_format($r['selectedSale']->net_amount, 2) }}</span>
            </div>
        </div>
    </div>
    @endif
</div>
</x-filament-panels::page>
