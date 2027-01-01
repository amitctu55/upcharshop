<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Printable Medicine QR Label Sheet (A4)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            .label-card { break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-slate-100 p-6 font-sans text-slate-900">
    <div class="max-w-5xl mx-auto">
        <div class="no-print mb-6 bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between">
            <div>
                <h1 class="font-bold text-lg">A4 Printable QR Label Sheet</h1>
                <p class="text-xs text-slate-500">Showing {{ $medicines->count() }} medicine labels with batch, expiry, and selling price.</p>
            </div>
            <div class="flex gap-2">
                <a href="/pharmacy-admin" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Back to Admin</a>
                <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-teal-600 text-white text-xs font-bold">Print A4 Sheet</button>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3 bg-white p-4 rounded-2xl shadow-sm">
            @foreach($medicines as $med)
            @php $batch = $med->nearestBatch(); @endphp
            <div class="label-card border border-slate-300 rounded-xl p-3 flex items-center gap-3">
                <div class="w-20 h-20 shrink-0 flex items-center justify-center">
                    {!! str_replace(['width="180"', 'height="180"'], ['width="76"', 'height="76"'], $med->latestQrCode?->svg_markup ?? '') !!}
                </div>
                <div class="min-w-0 text-[11px] leading-tight space-y-0.5">
                    <div class="font-extrabold text-xs truncate">{{ $med->name }}</div>
                    <div class="text-slate-500 truncate">{{ $med->generic_salt }}</div>
                    <div>Batch: <strong>{{ $batch?->batch_no ?? 'N/A' }}</strong></div>
                    <div>Exp: <strong>{{ $batch?->expiry_date?->format('m/Y') ?? 'N/A' }}</strong></div>
                    <div class="font-extrabold text-teal-700 text-xs pt-0.5">MRP &#8377;{{ number_format($med->mrp, 2) }} | Sale &#8377;{{ number_format($med->selling_price, 2) }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>
