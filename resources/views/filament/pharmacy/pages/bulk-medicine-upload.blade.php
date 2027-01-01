<x-filament-panels::page>
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 bg-white dark:bg-gray-900 p-5 rounded-xl border border-gray-200 dark:border-gray-800">
            <div>
                <h2 class="text-base font-bold">1. Download &amp; Prepare Template</h2>
                <p class="text-xs text-gray-500 mt-0.5">Supports CSV and XLSX. Upserts by Medicine Name + Batch and auto-generates QR codes.</p>
            </div>
            <x-filament::button wire:click="downloadTemplate" color="gray" icon="heroicon-o-arrow-down-tray">
                Download Sample CSV Template
            </x-filament::button>
        </div>

        <form wire:submit="previewFile" class="bg-white dark:bg-gray-900 p-6 rounded-xl border border-gray-200 dark:border-gray-800 space-y-4">
            {{ $this->form }}
            <div class="flex gap-3">
                <x-filament::button type="submit" icon="heroicon-o-magnifying-glass">
                    Validate &amp; Preview Rows
                </x-filament::button>
                @if($hasPreview && count($validRows) > 0)
                    <x-filament::button type="button" wire:click="runImport" color="success" icon="heroicon-o-check-circle">
                        Confirm Import ({{ count($validRows) }} Valid Rows)
                    </x-filament::button>
                @endif
            </div>
        </form>

        @if($importSummary)
            <div class="p-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 space-y-1">
                <div class="font-bold">Import Summary Report</div>
                <div class="text-sm">
                    Inserted: <strong>{{ $importSummary['inserted'] }}</strong> &bull;
                    Updated: <strong>{{ $importSummary['updated'] }}</strong> &bull;
                    Failed: <strong>{{ $importSummary['failed'] }}</strong>
                </div>
            </div>
        @endif

        @if($hasPreview)
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-900 p-5 rounded-xl border border-emerald-200 space-y-3">
                    <h3 class="font-bold text-sm text-emerald-700">Valid Rows ({{ count($validRows) }})</h3>
                    <div class="overflow-x-auto max-h-72 text-xs">
                        <table class="w-full text-left">
                            <thead><tr class="border-b"><th class="py-1.5">Name</th><th>Batch</th><th>Expiry</th><th>Qty</th><th>MRP</th></tr></thead>
                            <tbody>
                                @foreach($validRows as $r)
                                    <tr class="border-b border-gray-100">
                                        <td class="py-1.5 font-semibold">{{ $r['name'] }}</td>
                                        <td>{{ $r['batch_no'] }}</td>
                                        <td>{{ $r['expiry_date'] }}</td>
                                        <td>{{ $r['stock_qty'] }}</td>
                                        <td>₹{{ $r['mrp'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-900 p-5 rounded-xl border border-rose-200 space-y-3">
                    <h3 class="font-bold text-sm text-rose-700">Error Rows ({{ count($errorRows) }})</h3>
                    @forelse($errorRows as $err)
                        <div class="p-2.5 rounded-lg bg-rose-50 text-rose-900 text-xs">
                            <strong>Row {{ $err['row_number'] }} ({{ $err['name'] }}):</strong> {{ implode('; ', $err['errors']) }}
                        </div>
                    @empty
                        <p class="text-xs text-gray-500">No validation errors found.</p>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
