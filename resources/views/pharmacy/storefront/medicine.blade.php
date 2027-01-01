@extends('layouts.pharmacy')
@section('title', $medicine->name . ' — ' . $tenant->name)

@section('content')
@php
    $isDark = strtolower($theme['bg_color']) === '#0f172a';
    $querySuffix = request()->only(['theme', 'primary', 'secondary', 'bg', 'surface', 'font', 'header_style']);
@endphp

<section class="py-10 px-4 sm:px-8 max-w-6xl mx-auto">
    <a href="{{ route('pharmacy.home', array_merge(['tenant' => $tenant->slug], $querySuffix)) }}" class="text-xs font-bold opacity-75 hover:opacity-100">&larr; Back to Catalog</a>

    <div class="mt-4 rx-surface rounded-3xl border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }} p-6 sm:p-8 shadow-sm grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 space-y-5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $medicine->schedule_type === 'Rx' ? 'bg-rose-600 text-white' : 'bg-teal-600 text-white' }}">{{ $medicine->schedule_type }}</span>
                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">{{ $medicine->category?->name ?? 'General' }}</span>
                <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold">{{ $medicine->stockStatusLabel() }} ({{ $medicine->stock_qty }} units)</span>
            </div>

            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $medicine->name }}</h1>
                <p class="text-sm opacity-75 mt-1">Generic Salt: <strong>{{ $medicine->generic_salt ?? 'N/A' }}</strong> &bull; Brand: <strong>{{ $medicine->brand ?? 'N/A' }}</strong></p>
            </div>

            <div class="flex items-baseline gap-3">
                <span class="text-3xl font-extrabold">&#8377;{{ number_format($medicine->selling_price, 2) }}</span>
                @if($medicine->mrp > $medicine->selling_price)
                    <span class="text-base line-through opacity-50">&#8377;{{ number_format($medicine->mrp, 2) }}</span>
                @endif
                <span class="text-xs opacity-70">({{ $medicine->pack_size ?? 'Standard Pack' }})</span>
            </div>

            @if($medicine->description)
                <p class="text-sm opacity-85 leading-relaxed">{{ $medicine->description }}</p>
            @endif

            {{-- Batch & Expiry Table --}}
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider opacity-70 mb-2">Active Batches &amp; Expiry</h2>
                <div class="overflow-x-auto rounded-2xl border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }}">
                    <table class="w-full text-xs text-left">
                        <thead class="{{ $isDark ? 'bg-slate-800' : 'bg-slate-50' }} font-bold">
                            <tr>
                                <th class="px-4 py-2.5">Batch No</th>
                                <th class="px-4 py-2.5">Mfg Date</th>
                                <th class="px-4 py-2.5">Expiry Date</th>
                                <th class="px-4 py-2.5">Available Qty</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y {{ $isDark ? 'divide-slate-700' : 'divide-slate-100' }}">
                            @forelse($medicine->batches as $b)
                                <tr>
                                    <td class="px-4 py-2.5 font-mono font-bold">{{ $b->batch_no }}</td>
                                    <td class="px-4 py-2.5">{{ $b->mfg_date?->format('M Y') ?? '-' }}</td>
                                    <td class="px-4 py-2.5 font-semibold {{ $b->isExpiringSoon() ? 'text-amber-600' : '' }}">{{ $b->expiry_date->format('d M Y') }}</td>
                                    <td class="px-4 py-2.5 font-bold">{{ $b->qty_available }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-3 opacity-60">No batch records logged.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($tenant->whatsapp)
            <div>
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $tenant->whatsapp) }}?text={{ urlencode('Hi ' . $tenant->name . ', I would like to order: ' . $medicine->name . ' (MRP ₹' . $medicine->mrp . ')') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl text-white font-bold text-sm shadow-sm" style="background: var(--rx-primary);">
                    Order {{ $medicine->name }} on WhatsApp &rarr;
                </a>
            </div>
            @endif
        </div>

        {{-- QR Code Panel --}}
        <div class="lg:col-span-4 flex flex-col items-center justify-center p-6 rounded-2xl border {{ $isDark ? 'border-slate-700 bg-slate-800/50' : 'border-slate-200 bg-slate-50' }} text-center space-y-4">
            <div class="text-xs font-bold uppercase tracking-wider opacity-70">Verified Medicine QR Code</div>
            <div id="qr-svg-box" class="bg-white p-3 rounded-2xl shadow-sm inline-block">
                {!! $qrCode->svg_markup !!}
            </div>
            <div class="text-[11px] font-mono opacity-75">Token: {{ $qrCode->qr_code_token }}</div>
            <div class="flex flex-wrap justify-center gap-2">
                <button type="button" onclick="downloadQrSvg()" class="px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800">
                    Download SVG
                </button>
                <button type="button" onclick="downloadQrPng()" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-slate-900 text-xs font-bold hover:bg-slate-100">
                    Download PNG
                </button>
            </div>
        </div>
    </div>
</section>

<script>
    function downloadQrSvg() {
        const svg = document.querySelector('#qr-svg-box svg');
        if (!svg) return;
        const blob = new Blob([svg.outerHTML], { type: 'image/svg+xml;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = '{{ $medicine->slug }}-qr.svg';
        a.click();
        URL.revokeObjectURL(url);
    }
    function downloadQrPng() {
        const svg = document.querySelector('#qr-svg-box svg');
        if (!svg) return;
        const canvas = document.createElement('canvas');
        canvas.width = 400;
        canvas.height = 400;
        const ctx = canvas.getContext('2d');
        const img = new Image();
        const blob = new Blob([svg.outerHTML], { type: 'image/svg+xml;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        img.onload = () => {
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, 400, 400);
            ctx.drawImage(img, 0, 0, 400, 400);
            URL.revokeObjectURL(url);
            const a = document.createElement('a');
            a.href = canvas.toDataURL('image/png');
            a.download = '{{ $medicine->slug }}-qr.png';
            a.click();
        };
        img.src = url;
    }
</script>
@endsection
