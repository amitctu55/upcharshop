@extends('layouts.pharmacy')
@section('title', $tenant->name . ' — Live Medicine Catalog')

@section('content')
@php
    $isDark = strtolower($theme['bg_color']) === '#0f172a';
    $querySuffix = request()->only(['theme', 'primary', 'secondary', 'bg', 'surface', 'font', 'header_style']);
@endphp

{{-- Hero Banner --}}
<section class="py-10 px-4 sm:px-8">
    <div class="max-w-7xl mx-auto rounded-3xl p-8 sm:p-10 text-white shadow-xl flex flex-col lg:flex-row lg:items-center justify-between gap-6"
         style="background: linear-gradient(135deg, var(--rx-primary), var(--rx-secondary));">
        <div class="space-y-3 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-xs font-bold">
                <span>Verified Pharmacy</span>
                @if($tenant->drug_license_no)<span>&bull; {{ $tenant->drug_license_no }}</span>@endif
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">{{ $tenant->name }}</h1>
            <p class="text-sm sm:text-base text-white/85">{{ $tenant->tagline }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            @if($tenant->whatsapp)
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $tenant->whatsapp) }}?text={{ urlencode('Hello ' . $tenant->name . ', I want to order medicines.') }}"
               target="_blank" rel="noopener noreferrer"
               class="px-5 py-3 rounded-2xl bg-white text-slate-900 font-bold text-sm shadow-sm hover:bg-slate-100 transition">
                Order via WhatsApp
            </a>
            @endif
            <a href="{{ route('pharmacy.contact', array_merge(['tenant' => $tenant->slug], $querySuffix)) }}"
               class="px-5 py-3 rounded-2xl bg-black/25 hover:bg-black/35 text-white font-bold text-sm border border-white/20 transition">
                Upload Prescription / Inquire
            </a>
        </div>
    </div>
</section>

{{-- Search & Filter Bar --}}
<section class="px-4 sm:px-8 max-w-7xl mx-auto">
    <form method="GET" action="{{ route('pharmacy.home', $tenant->slug) }}" class="rx-surface rounded-2xl p-4 border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }} shadow-sm grid sm:grid-cols-12 gap-3 items-center">
        @foreach($querySuffix as $k => $v)
            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
        @endforeach
        <div class="sm:col-span-5">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search medicine name, generic salt, or brand..."
                   class="w-full rounded-xl border {{ $isDark ? 'border-slate-600 bg-slate-800 text-white' : 'border-slate-300 bg-white text-slate-900' }} px-3.5 py-2.5 text-sm">
        </div>
        <div class="sm:col-span-3">
            <select name="category" class="w-full rounded-xl border {{ $isDark ? 'border-slate-600 bg-slate-800 text-white' : 'border-slate-300 bg-white text-slate-900' }} px-3 py-2.5 text-sm">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <select name="schedule" class="w-full rounded-xl border {{ $isDark ? 'border-slate-600 bg-slate-800 text-white' : 'border-slate-300 bg-white text-slate-900' }} px-3 py-2.5 text-sm">
                <option value="">Rx &amp; OTC</option>
                <option value="OTC" @selected(request('schedule') === 'OTC')>OTC Only</option>
                <option value="Rx" @selected(request('schedule') === 'Rx')>Rx Only</option>
            </select>
        </div>
        <div class="sm:col-span-2 flex gap-2">
            <button type="submit" class="w-full py-2.5 rounded-xl text-white font-bold text-sm" style="background: var(--rx-primary);">Filter</button>
        </div>
    </form>
</section>

{{-- Medicine Catalog Grid --}}
<section class="py-8 px-4 sm:px-8 max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-extrabold">Medicine Stock Catalog ({{ $medicines->total() }})</h2>
        <div class="flex gap-2 text-xs">
            <a href="{{ route('pharmacy.home', array_merge(['tenant' => $tenant->slug, 'stock' => 'in_stock'], $querySuffix)) }}" class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold">In Stock</a>
            <a href="{{ route('pharmacy.home', array_merge(['tenant' => $tenant->slug, 'stock' => 'low_stock'], $querySuffix)) }}" class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-bold">Low Stock</a>
        </div>
    </div>

    @if($medicines->isEmpty())
        <div class="rx-surface rounded-3xl p-12 text-center border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }}">
            <p class="text-sm opacity-75">No medicines matched your search criteria.</p>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($medicines as $med)
            @php
                $batch = $med->nearestBatch();
                $status = $med->stockStatus();
                $badgeClass = match($status) {
                    'out_of_stock' => 'bg-rose-100 text-rose-800',
                    'low_stock'    => 'bg-amber-100 text-amber-800',
                    default        => 'bg-emerald-100 text-emerald-800',
                };
            @endphp
            <div class="rx-surface rounded-2xl border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }} p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider opacity-60">{{ $med->category?->name ?? 'General' }} &bull; {{ $med->brand }}</span>
                            <h3 class="font-extrabold text-base mt-0.5">{{ $med->name }}</h3>
                            <p class="text-xs opacity-75 mt-0.5">{{ $med->generic_salt }}</p>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $med->schedule_type === 'Rx' ? 'bg-rose-600 text-white' : 'bg-teal-600 text-white' }}">
                            {{ $med->schedule_type }}
                        </span>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2 text-[11px] opacity-80">
                        <div>Batch: <strong>{{ $batch?->batch_no ?? 'N/A' }}</strong></div>
                        <div>Exp: <strong>{{ $batch?->expiry_date?->format('M Y') ?? 'N/A' }}</strong></div>
                        <div>Pack: <strong>{{ $med->pack_size ?? '-' }}</strong></div>
                        <div>Rack: <strong>{{ $med->rack_shelf ?? '-' }}</strong></div>
                    </div>
                </div>

                <div class="pt-3 border-t {{ $isDark ? 'border-slate-700' : 'border-slate-100' }} flex items-center justify-between gap-2">
                    <div>
                        <span class="text-lg font-extrabold">&#8377;{{ number_format($med->selling_price, 2) }}</span>
                        @if($med->mrp > $med->selling_price)
                            <span class="text-xs line-through opacity-50 ml-1">&#8377;{{ number_format($med->mrp, 2) }}</span>
                        @endif
                        <div class="mt-1">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $badgeClass }}">
                                {{ $med->stockStatusLabel() }} ({{ $med->stock_qty }})
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('pharmacy.medicine', array_merge(['tenant' => $tenant->slug, 'medicine' => $med->slug], $querySuffix)) }}"
                       class="px-3.5 py-2 rounded-xl text-white text-xs font-bold shrink-0" style="background: var(--rx-primary);">
                        Details &amp; QR
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $medicines->links() }}
        </div>
    @endif
</section>
@endsection
