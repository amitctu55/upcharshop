{{-- Pharmacy Platform Showcase (Preserved & Integrated from /pharmacy) --}}
<section id="pharmacy-suite" class="py-16 sm:py-20 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Upchar.shop Pharmacy Storefront &amp; Inventory</span>
                <h2 class="font-heading text-3xl sm:text-4xl font-extrabold text-navy-950 mt-1">
                    Live Pharmacy Demos &amp; Theme Customizer
                </h2>
                <p class="text-sm text-slate-600 mt-1">
                    Preview real-time theme, primary/accent color, and surface mode changes, or launch a 1-click Demo Admin / Staff session.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ url('/pharmacy') }}#live-customizer" class="px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">
                    Launch Color &amp; Theme Customizer &nearr;
                </a>
                <a href="{{ url('/demo') }}" class="px-4 py-2.5 rounded-xl bg-white border border-slate-300 hover:bg-slate-100 text-slate-800 text-xs font-bold transition">
                    Try 1-Click Demo Logins &rarr;
                </a>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            @foreach($pharmacyTenants ?? [] as $pTenant)
            @php $pCfg = $pTenant->themeConfig; @endphp
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="h-11 w-11 rounded-2xl text-white flex items-center justify-center font-heading font-extrabold"
                                 style="background: {{ $pCfg?->primary_color ?? '#0d9488' }}">
                                {{ strtoupper(substr($pTenant->name, 0, 2)) }}
                            </div>
                            <div>
                                <h3 class="font-heading font-bold text-lg text-navy-950">{{ $pTenant->name }}</h3>
                                <p class="text-xs text-slate-500">{{ $pTenant->city }} &bull; {{ $pTenant->drug_license_no }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold">
                            {{ \App\Models\TenantThemeConfig::THEMES[$pCfg?->theme_key ?? 'retail-chemist-pro']['name'] ?? 'Custom' }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-600 mt-3">{{ $pTenant->tagline }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 pt-3 border-t border-slate-100">
                    <a href="{{ route('pharmacy.home', $pTenant->slug) }}" class="px-4 py-2 rounded-xl text-white text-xs font-bold"
                       style="background: {{ $pCfg?->primary_color ?? '#0d9488' }}">
                        Live Catalog &amp; QR &rarr;
                    </a>
                    <a href="{{ route('pharmacy.about', $pTenant->slug) }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">About</a>
                    <a href="{{ route('pharmacy.gallery', $pTenant->slug) }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Gallery</a>
                    <a href="{{ route('pharmacy.contact', $pTenant->slug) }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Contact</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
