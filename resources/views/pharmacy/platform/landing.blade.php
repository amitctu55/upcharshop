<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Upchar Website Shop &bull; Pharmacy, Healthcare, Pathology, Hotel &amp; Custom Websites | Bhagirathi Enterprises</title>
    <meta name="description" content="Upchar Website Shop, powered by Bhagirathi Enterprises in Ledhupur, Varanasi — 100+ websites delivered across Pharmacies, Hospitals, Pathology Labs, Healthcare Services, Hotel Management, and Custom Business Portals.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;700;800&family=Inter:wght@400;500;600;700&family=Merriweather:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        heading: ['"Bricolage Grotesque"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased" x-data="pharmacyStorefront()" x-cloak>

    {{-- Top Utility Bar --}}
    <div class="bg-slate-950 text-slate-300 text-xs py-2.5 px-4 sm:px-8 border-b border-slate-800">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 text-emerald-400 font-semibold">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    upchar.shop &bull; Pharmacy SaaS &amp; Demo Store
                </span>
                <span class="text-slate-600 hidden sm:inline">&bull;</span>
                <span class="hidden sm:inline">Workboat Media Private Limited &bull; 48-Hour Launch</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="tel:+917607777883" class="hover:text-white transition">Onboarding: <strong class="text-white">+91 7607777883</strong></a>
                <span class="hidden md:inline">&bull;</span>
                <a href="mailto:workboatmedia@gmail.com" class="hidden md:inline hover:text-white transition">workboatmedia@gmail.com</a>
                <span>&bull;</span>
                <a href="{{ url('/demo') }}" class="text-amber-400 hover:text-amber-300 font-semibold transition">1-Click Demo Switcher</a>
                <span>&bull;</span>
                <a href="{{ url('/pharmacy-admin/login') }}" class="text-teal-400 hover:text-teal-300 font-semibold transition">Admin &amp; Staff Login &rarr;</a>
            </div>
        </div>
    </div>

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/pharmacy') }}" class="flex items-center gap-2.5">
                <div class="h-9 w-9 rounded-xl bg-teal-600 text-white flex items-center justify-center font-heading font-extrabold text-lg shadow-sm">Rx</div>
                <div>
                    <div class="font-heading font-bold text-slate-900 leading-none">Upchar.shop</div>
                    <div class="text-[11px] text-slate-500 font-medium">Live Your Pharmacy With Us</div>
                </div>
            </a>
            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="#launch-flow" class="hover:text-teal-600 transition">3-Step Launch</a>
                <a href="#live-customizer" class="hover:text-teal-600 transition">Live Demo Switcher</a>
                <a href="#demo-pharmacies" class="hover:text-teal-600 transition">Client Demos</a>
                <a href="#faq" class="hover:text-teal-600 transition">FAQ</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="https://wa.me/917607777883?text=Hi%20Upchar.shop%2C%20I%20want%20to%20launch%20my%20pharmacy%20portal" target="_blank" rel="noopener noreferrer"
                   class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700 text-xs font-bold hover:bg-emerald-100 transition">
                    WhatsApp Us
                </a>
                <button @click="openBooking()" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs sm:text-sm font-bold shadow-sm transition">
                    Book 48-Hr Launch
                </button>
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-white via-teal-50/40 to-slate-50 pt-14 pb-16 px-4 sm:px-8">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-teal-100/80 text-teal-800 text-xs font-bold">
                    <span class="h-2 w-2 rounded-full bg-teal-600"></span>
                    Turnkey Pharmacy SaaS by Workboat Media Private Limited
                </div>
                <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-950 tracking-tight leading-[1.08]">
                    Live Your Pharmacy With Us <span class="text-teal-600">in 48 Hours.</span>
                </h1>
                <p class="text-base sm:text-lg text-slate-600 max-w-2xl leading-relaxed">
                    Launch a branded online pharmacy storefront with live medicine stock search, auto-generated QR code labels, supplier purchase procurement, CSV/XLSX bulk upload, and role-based staff portals on your free <code class="px-1.5 py-0.5 rounded bg-slate-200/70 text-slate-800 text-sm">yourstore.upchar.shop</code> subdomain or custom domain with SSL.
                </p>
                <div class="flex flex-wrap items-center gap-3.5 pt-1">
                    <a href="#live-customizer" class="px-6 py-3.5 rounded-2xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-lg shadow-teal-600/20 transition">
                        Browse Pharmacy Themes &darr;
                    </a>
                    <a href="{{ url('/demo') }}" class="px-6 py-3.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm transition">
                        Try Live Demo (Admin &amp; Staff)
                    </a>
                    <button @click="openBooking()" class="px-5 py-3.5 rounded-2xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 font-bold text-sm transition">
                        Book Launch Slot
                    </button>
                </div>
            </div>

            {{-- Right Hero Card: Quick Capabilities --}}
            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-teal-700">Included in Every Launch</span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">SSL + Hosting Ready</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="font-bold text-slate-900">QR Label Sheets</div>
                            <div class="text-xs text-slate-500 mt-1">Auto-generated SVG &amp; A4 printable grids</div>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="font-bold text-slate-900">Bulk CSV / XLSX</div>
                            <div class="text-xs text-slate-500 mt-1">Pre-import validation &amp; batch upsert</div>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="font-bold text-slate-900">Purchase &rarr; Stock</div>
                            <div class="text-xs text-slate-500 mt-1">Invoices auto-increment batch qty</div>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="font-bold text-slate-900">Granular RBAC</div>
                            <div class="text-xs text-slate-500 mt-1">Owner, Purchase &amp; Dispenser roles</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Trust Metrics Strip --}}
    <section class="bg-slate-950 text-white py-8 px-4 sm:px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="font-heading text-3xl font-extrabold text-teal-400">{{ number_format($metrics['active_pharmacies']) }}+</div>
                <div class="text-xs text-slate-400 uppercase tracking-wider mt-1">Active Pharmacies</div>
            </div>
            <div>
                <div class="font-heading text-3xl font-extrabold text-emerald-400">{{ number_format($metrics['medicines_indexed']) }}+</div>
                <div class="text-xs text-slate-400 uppercase tracking-wider mt-1">Medicines Indexed</div>
            </div>
            <div>
                <div class="font-heading text-3xl font-extrabold text-sky-400">{{ $metrics['uptime'] }}</div>
                <div class="text-xs text-slate-400 uppercase tracking-wider mt-1">Platform Uptime</div>
            </div>
            <div>
                <div class="font-heading text-3xl font-extrabold text-amber-400">{{ $metrics['turnaround'] }}</div>
                <div class="text-xs text-slate-400 uppercase tracking-wider mt-1">Turnaround Time</div>
            </div>
        </div>
    </section>

    {{-- Interactive 3-Step Launch Flow --}}
    <section id="launch-flow" class="py-16 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-teal-600">How It Works</span>
            <h2 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">3-Step Pharmacy Launch Workflow</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach([
                ['step' => '01', 'title' => 'Pick Theme & Color Palette', 'desc' => 'Choose from Retail Chemist Pro, 24x7 Emergency, Ayurvedic & Wellness, or Clinic Dispensary. Customize primary, accent, and background colors live.'],
                ['step' => '02', 'title' => 'Preview Live Demo / Book Slot', 'desc' => 'Test-drive your chosen palette on a real multi-page pharmacy storefront with searchable stock and QR codes, then reserve your launch slot.'],
                ['step' => '03', 'title' => 'Go Live with Stock & Staff Portals', 'desc' => 'Within 48 hours, your subdomain/custom domain goes live with bulk CSV/XLSX stock import, purchase procurement, and staff RBAC logins.'],
            ] as $item)
            <div class="bg-white rounded-3xl p-7 border border-slate-200 shadow-sm hover:shadow-md transition">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-teal-600 text-white font-heading font-extrabold text-sm mb-4">
                    {{ $item['step'] }}
                </div>
                <h3 class="font-heading text-xl font-bold text-slate-900">{{ $item['title'] }}</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

    {{-- Template & Theme Selector (Live Demo Switcher) --}}
    <section id="live-customizer" class="py-16 px-4 sm:px-8 bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Interactive Live Demo Mode</span>
                    <h2 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">Template &amp; Theme Switcher</h2>
                    <p class="text-sm text-slate-600 mt-1">Customize theme, brand colors, surface mode, and typography in real time before booking.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a :href="liveDemoUrl()" target="_blank" rel="noopener noreferrer"
                       class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                        Open Full Live Demo &nearr;
                    </a>
                    <button @click="openBooking()"
                            class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">
                        Book This Setup
                    </button>
                </div>
            </div>

            <div class="grid lg:grid-cols-12 gap-8 items-start">
                {{-- Left Controls --}}
                <div class="lg:col-span-5 space-y-6 bg-slate-50 p-6 rounded-3xl border border-slate-200">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2.5">1. Select Pharmacy Template</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <template x-for="(t, key) in themes" :key="key">
                                <button type="button" @click="selectTheme(key)"
                                        :class="selectedTheme === key ? 'border-teal-600 bg-teal-50/70 ring-2 ring-teal-600/20' : 'border-slate-200 bg-white hover:border-slate-300'"
                                        class="text-left p-3 rounded-2xl border transition">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-bold text-xs text-slate-900" x-text="t.name"></span>
                                        <span class="h-3.5 w-3.5 rounded-full shrink-0 border border-black/10" :style="`background:${t.primary_color}`"></span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-1" x-text="t.badge"></div>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Primary Color</label>
                            <div class="flex items-center gap-2 bg-white p-2 rounded-xl border border-slate-200">
                                <input type="color" x-model="primaryColor" class="h-7 w-9 rounded cursor-pointer border-0 bg-transparent">
                                <span class="text-xs font-mono text-slate-600" x-text="primaryColor"></span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Accent / Secondary</label>
                            <div class="flex items-center gap-2 bg-white p-2 rounded-xl border border-slate-200">
                                <input type="color" x-model="secondaryColor" class="h-7 w-9 rounded cursor-pointer border-0 bg-transparent">
                                <span class="text-xs font-mono text-slate-600" x-text="secondaryColor"></span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Background &amp; Surface Mode</label>
                        <div class="grid grid-cols-4 gap-2">
                            <button type="button" @click="bgColor='#f8fafc'; surfaceColor='#ffffff'" class="p-2 rounded-xl border border-slate-200 bg-slate-50 text-[11px] font-semibold text-slate-700 hover:border-slate-400">Clean Light</button>
                            <button type="button" @click="bgColor='#faf8f5'; surfaceColor='#ffffff'" class="p-2 rounded-xl border border-amber-200 bg-amber-50/50 text-[11px] font-semibold text-amber-900 hover:border-amber-400">Warm Sand</button>
                            <button type="button" @click="bgColor='#ecfeff'; surfaceColor='#ffffff'" class="p-2 rounded-xl border border-cyan-200 bg-cyan-50/50 text-[11px] font-semibold text-cyan-900 hover:border-cyan-400">Clinical Ice</button>
                            <button type="button" @click="bgColor='#0f172a'; surfaceColor='#1e293b'" class="p-2 rounded-xl border border-slate-700 bg-slate-900 text-[11px] font-semibold text-white hover:border-slate-500">Night Mode</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Font Preset</label>
                            <select x-model="fontFamily" class="w-full rounded-xl border-slate-200 bg-white text-xs font-semibold p-2.5 border">
                                <option value="Plus Jakarta Sans">Plus Jakarta Sans</option>
                                <option value="Bricolage Grotesque">Bricolage Grotesque</option>
                                <option value="Inter">Inter</option>
                                <option value="Merriweather">Merriweather</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Header Style</label>
                            <select x-model="headerStyle" class="w-full rounded-xl border-slate-200 bg-white text-xs font-semibold p-2.5 border">
                                <option value="classic">Classic Split</option>
                                <option value="centered">Centered Brand</option>
                                <option value="compact">Compact Utility</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Right Live Browser Preview --}}
                <div class="lg:col-span-7">
                    <div class="rounded-3xl border border-slate-300 overflow-hidden shadow-2xl transition-colors duration-300"
                         :style="`background:${bgColor}; font-family:'${fontFamily}', sans-serif;`">
                        {{-- Fake Browser Chrome --}}
                        <div class="bg-slate-900 px-4 py-2.5 flex items-center justify-between text-xs text-slate-400">
                            <div class="flex items-center gap-1.5">
                                <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                            </div>
                            <div class="bg-slate-800 px-3 py-1 rounded-lg text-[11px] font-mono text-slate-300">
                                https://yourpharmacy.upchar.shop
                            </div>
                            <span class="text-[11px] font-semibold text-teal-400" x-text="themes[selectedTheme]?.name"></span>
                        </div>

                        {{-- Preview Header --}}
                        <div class="px-6 py-4 border-b border-black/5 flex items-center justify-between"
                             :style="`background:${surfaceColor}; color:${isDarkBg() ? '#f8fafc' : '#0f172a'}`"
                             :class="headerStyle === 'centered' ? 'flex-col gap-2 text-center' : ''">
                            <div class="flex items-center gap-2.5">
                                <div class="h-8 w-8 rounded-lg text-white flex items-center justify-center font-bold text-sm" :style="`background:${primaryColor}`">Rx</div>
                                <div class="font-bold text-sm">ApolloCare Medicals</div>
                            </div>
                            <div class="flex items-center gap-4 text-xs font-semibold opacity-80">
                                <span>Catalog</span><span>About</span><span>Gallery</span><span>Contact</span>
                            </div>
                        </div>

                        {{-- Preview Body --}}
                        <div class="p-6 space-y-5">
                            <div class="rounded-2xl p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                                 :style="`background: linear-gradient(135deg, ${primaryColor}, ${secondaryColor})`">
                                <div>
                                    <span class="text-[10px] uppercase tracking-widest font-bold bg-white/20 px-2 py-0.5 rounded-full">DL-UP-20B-2024-8841</span>
                                    <h3 class="text-xl font-extrabold mt-2">Genuine Medicines, Verified Stock</h3>
                                    <p class="text-xs text-white/80 mt-1">Search live inventory, view batch expiry &amp; scan QR labels.</p>
                                </div>
                                <span class="px-4 py-2 rounded-xl bg-white text-slate-900 text-xs font-bold shrink-0 text-center">Order on WhatsApp</span>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-4">
                                @foreach([
                                    ['name' => 'Dolo 650mg Tablet', 'salt' => 'Paracetamol 650mg', 'badge' => 'OTC', 'price' => '₹30.00', 'mrp' => '₹33.60', 'stock' => 'In Stock (120)'],
                                    ['name' => 'Augmentin 625 Duo', 'salt' => 'Amoxycillin + Clavulanate', 'badge' => 'Rx', 'price' => '₹198.00', 'mrp' => '₹223.00', 'stock' => 'In Stock (45)'],
                                ] as $sample)
                                <div class="p-4 rounded-2xl border border-black/5 shadow-sm"
                                     :style="`background:${surfaceColor}; color:${isDarkBg() ? '#f8fafc' : '#0f172a'}`">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <div class="font-bold text-sm">{{ $sample['name'] }}</div>
                                            <div class="text-[11px] opacity-65">{{ $sample['salt'] }}</div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold text-white" :style="`background:${primaryColor}`">{{ $sample['badge'] }}</span>
                                    </div>
                                    <div class="mt-3 flex items-center justify-between text-xs">
                                        <div><strong class="text-sm">{{ $sample['price'] }}</strong> <span class="line-through opacity-50">{{ $sample['mrp'] }}</span></div>
                                        <span class="text-emerald-500 font-bold">{{ $sample['stock'] }}</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Live Client Demos --}}
    <section id="demo-pharmacies" class="py-16 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Live Multi-Tenant Portals</span>
                <h2 class="font-heading text-3xl font-extrabold text-slate-900 mt-1">Explore Live Demo Pharmacies</h2>
            </div>
            <a href="{{ url('/pharmacy-admin/login') }}" class="text-sm font-bold text-teal-600 hover:text-teal-700">Open Admin &amp; Staff Portal &rarr;</a>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            @foreach($tenants as $demo)
            @php $cfg = $demo->themeConfig; @endphp
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-lg transition flex flex-col justify-between gap-5">
                <div>
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="h-11 w-11 rounded-2xl text-white flex items-center justify-center font-heading font-extrabold"
                                 style="background: {{ $cfg?->primary_color ?? '#0d9488' }}">
                                {{ strtoupper(substr($demo->name, 0, 2)) }}
                            </div>
                            <div>
                                <h3 class="font-heading font-bold text-lg text-slate-900">{{ $demo->name }}</h3>
                                <p class="text-xs text-slate-500">{{ $demo->city }} &bull; {{ $demo->drug_license_no }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold">
                            {{ \App\Models\TenantThemeConfig::THEMES[$cfg?->theme_key ?? 'retail-chemist-pro']['name'] ?? 'Custom' }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-600 mt-3">{{ $demo->tagline }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 pt-2 border-t border-slate-100">
                    <a href="{{ route('pharmacy.home', $demo->slug) }}" class="px-4 py-2 rounded-xl text-white text-xs font-bold transition"
                       style="background: {{ $cfg?->primary_color ?? '#0d9488' }}">
                        Visit Live Storefront &rarr;
                    </a>
                    <a href="{{ route('pharmacy.about', $demo->slug) }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">About &amp; License</a>
                    <a href="{{ route('pharmacy.gallery', $demo->slug) }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Gallery</a>
                    <a href="{{ route('pharmacy.contact', $demo->slug) }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Contact</a>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- FAQ Section --}}
    <section id="faq" class="py-16 px-4 sm:px-8 bg-white border-t border-slate-200">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-10">
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Questions</span>
                <h2 class="font-heading text-3xl font-extrabold text-slate-900 mt-1">Frequently Asked Questions</h2>
            </div>
            <div class="space-y-3" x-data="{ open: 0 }">
                @foreach([
                    ['q' => 'How fast can our pharmacy go live on Upchar.shop?', 'a' => 'Within 48 hours of booking your launch slot. We configure your subdomain (e.g., yourstore.upchar.shop) or custom domain with SSL, apply your chosen theme and colors, and import your initial medicine inventory.'],
                    ['q' => 'How do QR codes and printable label sheets work?', 'a' => 'Every medicine added individually, via supplier purchase invoice, or via bulk CSV/XLSX import automatically gets a unique QR code encoding its storefront URL, batch, expiry, and price. You can download individual SVGs or print A4 label sheets.'],
                    ['q' => 'Can purchase staff add stock without seeing admin settings?', 'a' => 'Yes. Our granular RBAC separates Pharmacy Admin, Purchase/Stock Entry Staff, and Counter/Dispenser Staff so each team member only accesses their permitted modules.'],
                    ['q' => 'What happens when we record a supplier purchase invoice?', 'a' => 'Recording a purchase invoice automatically creates or updates the medicine batch, increments stock quantity, updates latest cost/MRP/selling price, and logs an audit-ready stock movement.'],
                ] as $idx => $faq)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 overflow-hidden">
                    <button type="button" @click="open = open === {{ $idx }} ? -1 : {{ $idx }}"
                            class="w-full px-6 py-4 text-left flex items-center justify-between font-bold text-sm text-slate-900">
                        <span>{{ $faq['q'] }}</span>
                        <span x-text="open === {{ $idx }} ? '−' : '+'" class="text-lg text-teal-600"></span>
                    </button>
                    <div x-show="open === {{ $idx }}" class="px-6 pb-4 text-sm text-slate-600 leading-relaxed">
                        {{ $faq['a'] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-slate-950 text-slate-400 py-10 px-4 sm:px-8 text-xs">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <strong class="text-white">Upchar Website Shop</strong> &mdash; Powered by <strong class="text-slate-200">Bhagirathi Enterprises</strong> &bull; 100+ Websites Delivered (Healthcare, Pathology, Pharmacy, Hotel &amp; Custom Portals) &bull; Ledhupur, Varanasi, UP, India
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ url('/about') }}" class="hover:text-white transition">About Us</a>
                <span>&bull;</span>
                <a href="{{ url('/terms-and-conditions') }}" class="hover:text-white transition">Terms</a>
                <span>&bull;</span>
                <a href="{{ url('/cancellation-policy') }}" class="hover:text-white transition">Cancellation</a>
                <span>&bull;</span>
                <a href="{{ url('/refund-policy') }}" class="hover:text-white transition">Refund</a>
                <span>&bull;</span>
                <a href="{{ url('/demo') }}" class="hover:text-white transition">1-Click Demo Login</a>
                <span>&bull;</span>
                <a href="tel:+916393591977" class="hover:text-white transition">+91 6393591977</a>
            </div>
        </div>
    </footer>

    {{-- Onboarding / Book Slot Modal --}}
    <div x-show="bookingOpen"
         @keydown.escape.window="closeBooking()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div @click.outside="closeBooking()" class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-slate-900">Book Your 24-Hour Pharmacy Launch</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Selected Theme: <strong x-text="themes[selectedTheme]?.name"></strong></p>
                </div>
                <button type="button" @click="closeBooking()" aria-label="Close modal" class="text-slate-400 hover:text-slate-700 text-xl font-bold px-2 py-1">&times;</button>
            </div>

            <template x-if="bookingError">
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold" x-text="bookingError"></div>
            </template>

            <template x-if="bookingSuccess">
                <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 text-sm space-y-3">
                    <div class="font-extrabold text-base">Launch Slot Reserved! Ref: <span class="font-mono" x-text="bookingRef"></span></div>
                    <p class="text-xs text-emerald-800" x-text="bookingMessage"></p>
                    <div class="bg-white rounded-xl border border-emerald-200 p-3 text-xs space-y-1.5">
                        <div><span class="font-bold text-slate-700">Drive Path:</span> <code class="font-mono text-emerald-700" x-text="bookingDrive.drive_path"></code></div>
                        <div>
                            <span class="font-bold text-slate-700">Public Drive URL:</span>
                            <a :href="bookingDrive.public_url" target="_blank" rel="noopener noreferrer" class="font-mono text-teal-700 underline break-all" x-text="bookingDrive.public_url"></a>
                        </div>
                        <div>
                            <span class="font-bold text-slate-700">Admin Login:</span>
                            <a :href="bookingDrive.admin_login_url" class="font-mono text-indigo-700 underline break-all" x-text="bookingDrive.admin_login_url"></a>
                        </div>
                    </div>
                    <button type="button" @click="closeBooking()" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">Done</button>
                </div>
            </template>

            <form @submit.prevent="submitBooking" class="space-y-3" x-show="!bookingSuccess">
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pharmacy Name *</label>
                        <input type="text" name="pharmacy_name" x-model="form.pharmacy_name" required placeholder="e.g. MedPlus Care" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Your Name *</label>
                        <input type="text" name="owner_name" x-model="form.owner_name" required placeholder="e.g. Rahul" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Phone / WhatsApp *</label>
                        <input type="text" name="phone" x-model="form.phone" required placeholder="+91 98XXXXXXXX" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">City</label>
                        <input type="text" name="city" x-model="form.city" placeholder="Varanasi" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" x-model="form.email" placeholder="owner@pharmacy.in" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Drive Slug / Folder</label>
                        <input type="text" name="drive_slug" x-model="form.drive_slug"
                               @input="form.drive_slug = form.drive_slug.toLowerCase().replace(/[^a-z0-9-]/g, '')"
                               pattern="^[a-z0-9-]{3,40}$"
                               placeholder="testing2"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                        <p class="text-[11px] text-slate-500 mt-1 font-mono truncate">
                            /drives/pharmacy/<span x-text="form.drive_slug || 'your-store'"></span>/
                        </p>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Notes</label>
                    <textarea name="notes" x-model="form.notes" rows="2" placeholder="Number of SKUs, custom requirements" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <button type="submit" :disabled="submitting" class="w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-700 disabled:opacity-60 text-white font-bold text-sm transition flex items-center justify-center gap-2">
                    <span x-show="!submitting">Reserve Launch Slot &rarr;</span>
                    <span x-show="submitting" class="inline-flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Provisioning Drive...
                    </span>
                </button>
            </form>
        </div>
    </div>

    <script>
        function pharmacyStorefront() {
            const themes = @json($themes);
            const demoSlug = @json($tenants->first()?->slug ?? 'apollocare-rx');
            return {
                themes,
                demoSlug,
                selectedTheme: 'retail-chemist-pro',
                primaryColor: themes['retail-chemist-pro'].primary_color,
                secondaryColor: themes['retail-chemist-pro'].secondary_color,
                bgColor: themes['retail-chemist-pro'].bg_color,
                surfaceColor: themes['retail-chemist-pro'].surface_color,
                fontFamily: themes['retail-chemist-pro'].font_family,
                headerStyle: themes['retail-chemist-pro'].header_style,
                bookingOpen: false,
                bookingSuccess: false,
                bookingError: '',
                bookingRef: '',
                bookingMessage: '',
                bookingDrive: { drive_path: '', public_url: '', admin_login_url: '' },
                submitting: false,
                form: { pharmacy_name: '', owner_name: '', phone: '', email: '', city: '', drive_slug: '', notes: '' },
                selectTheme(key) {
                    this.selectedTheme = key;
                    const t = this.themes[key];
                    this.primaryColor = t.primary_color;
                    this.secondaryColor = t.secondary_color;
                    this.bgColor = t.bg_color;
                    this.surfaceColor = t.surface_color;
                    this.fontFamily = t.font_family;
                    this.headerStyle = t.header_style;
                },
                isDarkBg() {
                    return this.bgColor.toLowerCase() === '#0f172a';
                },
                liveDemoUrl() {
                    const params = new URLSearchParams({
                        theme: this.selectedTheme,
                        primary: this.primaryColor,
                        secondary: this.secondaryColor,
                        bg: this.bgColor,
                        surface: this.surfaceColor,
                        font: this.fontFamily,
                        header_style: this.headerStyle,
                    });
                    return `{{ url('/') }}/${this.demoSlug}?${params.toString()}`;
                },
                openBooking() {
                    this.bookingSuccess = false;
                    this.bookingError = '';
                    this.bookingOpen = true;
                },
                closeBooking() {
                    this.bookingOpen = false;
                },
                async submitBooking() {
                    this.bookingError = '';
                    const slug = (this.form.drive_slug || '').trim().toLowerCase();
                    if (slug && !/^[a-z0-9-]{3,40}$/.test(slug)) {
                        this.bookingError = 'Drive slug must be 3-40 lowercase letters, numbers, or hyphens only (no dots or spaces).';
                        return;
                    }

                    this.submitting = true;
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                        const res = await fetch('{{ url('/pharmacy/book-design') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                            },
                            body: JSON.stringify({
                                ...this.form,
                                drive_slug: slug || null,
                                theme_key: this.selectedTheme,
                                template_name: this.themes[this.selectedTheme]?.name || this.selectedTheme,
                                primary_color: this.primaryColor,
                                bg_color: this.bgColor,
                            }),
                        });

                        const rawText = await res.text();
                        let data = {};
                        try {
                            data = JSON.parse(rawText);
                        } catch {
                            throw new Error(`Unexpected server response (${res.status}). Please refresh and try again.`);
                        }

                        if (!res.ok) {
                            const firstFieldErr = data?.errors ? Object.values(data.errors).flat()[0] : null;
                            throw new Error(firstFieldErr || data?.message || `Booking failed (${res.status}).`);
                        }

                        if (data.success) {
                            this.bookingSuccess = true;
                            this.bookingRef = data.reference;
                            this.bookingMessage = data.message;
                            this.bookingDrive = {
                                drive_path: data.drive_path || '',
                                public_url: data.public_url || '',
                                admin_login_url: data.admin_login_url || '',
                            };
                        } else {
                            throw new Error(data.message || 'Unable to complete booking.');
                        }
                    } catch (err) {
                        this.bookingError = err?.message || 'Network error while submitting booking.';
                    } finally {
                        this.submitting = false;
                    }
                }
            };
        }
    </script>
</body>
</html>
