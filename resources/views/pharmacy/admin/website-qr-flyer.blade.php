<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $tenant->name }} — Printable Counter Standee QR Flyer (A4)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
            .flyer { box-shadow: none !important; border: 2px solid #e2e8f0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 p-6 font-sans text-slate-900">
    <div class="no-print max-w-2xl mx-auto mb-6 bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between">
        <div>
            <h1 class="font-bold text-base">A4 Counter / Standee QR Flyer</h1>
            <p class="text-xs text-slate-500">Print and place at your pharmacy counter for instant mobile stock &amp; WhatsApp/SMS orders.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ url('/pharmacy-admin/pharmacy-settings') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold">Back to CMS</a>
            <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-teal-600 text-white text-xs font-bold">Print A4 Flyer</button>
        </div>
    </div>

    <div class="flyer max-w-2xl mx-auto bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden text-center">
        <div class="p-8 text-white" style="background: {{ $tenant->themeConfig?->primary_color ?? '#0d9488' }}">
            <div class="inline-block px-3 py-1 rounded-full bg-white/20 text-xs font-bold uppercase tracking-wider mb-3">
                Verified Pharmacy &bull; {{ $tenant->drug_license_no ?? 'Licensed Medical Store' }}
            </div>
            <h2 class="text-3xl font-extrabold">{{ $tenant->name }}</h2>
            <p class="text-sm text-white/90 mt-1">{{ $tenant->tagline }}</p>
        </div>

        <div class="p-10 space-y-6">
            <div class="text-xl font-extrabold text-slate-900">Scan to Check Live Medicine Stock &amp; Order</div>
            <div class="inline-block p-5 bg-white rounded-3xl border-2 border-slate-200 shadow-sm">
                {!! str_replace(['width="240"', 'height="240"'], ['width="280"', 'height="280"'], $qrSvg) !!}
            </div>
            <div class="text-sm text-slate-600 max-w-md mx-auto">
                Instant medicine search &bull; Rx/OTC &amp; batch expiry details &bull; Direct <strong>WhatsApp</strong> &amp; <strong>SMS</strong> ordering
            </div>
            <div class="pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-1">
                <div><strong>{{ $tenant->address }}, {{ $tenant->city }}</strong></div>
                <div>Phone / WhatsApp: <strong>{{ $tenant->whatsapp ?: $tenant->phone }}</strong></div>
                <div class="font-mono text-[11px]">{{ $qrUrl }}</div>
            </div>
        </div>
    </div>
</body>
</html>
