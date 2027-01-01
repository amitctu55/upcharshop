{{-- Interactive Demo Showcase: Hospital + Pharmacy Side-by-Side / Filterable Tabs --}}
<section id="suite-demos" class="py-16 sm:py-20 bg-white border-b border-slate-200" x-data="{ suiteTab: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Unified Healthcare SaaS Suite</span>
                <h2 class="font-heading text-3xl sm:text-4xl font-extrabold text-navy-950 mt-1">
                    Interactive Hospital &amp; Pharmacy Demo Showcase
                </h2>
                <p class="text-sm text-slate-600 mt-1">
                    Switch between Hospital Portals and Pharmacy Portals—or explore both side-by-side.
                </p>
            </div>

            <div class="inline-flex rounded-2xl bg-slate-100 p-1.5 border border-slate-200 text-xs font-bold">
                <button type="button" @click="suiteTab = 'all'"
                        :class="suiteTab === 'all' ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-4 py-2 rounded-xl transition">All Demos</button>
                <button type="button" @click="suiteTab = 'hospital'"
                        :class="suiteTab === 'hospital' ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-4 py-2 rounded-xl transition">Hospital Portals</button>
                <button type="button" @click="suiteTab = 'pharmacy'"
                        :class="suiteTab === 'pharmacy' ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-4 py-2 rounded-xl transition">Pharmacy Portals</button>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            {{-- Hospital Demo Preview Card --}}
            <div x-show="suiteTab === 'all' || suiteTab === 'hospital'"
                 class="rounded-3xl border border-slate-200 bg-slate-50 p-7 shadow-sm flex flex-col justify-between gap-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-teal-100 text-teal-800 text-xs font-bold">Hospital Digital Frontdesk</span>
                        <span class="text-xs font-mono text-slate-500">8 Curated Themes</span>
                    </div>
                    <h3 class="font-heading text-2xl font-extrabold text-navy-950">Hospital Website &amp; OPD Suite</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Live OPD token booking, doctor rosters &amp; schedules, ICU / 108 emergency triggers, department pages, gallery, and multi-tenant Filament CMS.
                    </p>
                    <div class="grid grid-cols-2 gap-2.5 text-xs">
                        <div class="bg-white p-3 rounded-xl border border-slate-200 font-semibold text-slate-700">Live OPD Token Booking</div>
                        <div class="bg-white p-3 rounded-xl border border-slate-200 font-semibold text-slate-700">Doctor Rosters &amp; Slots</div>
                        <div class="bg-white p-3 rounded-xl border border-slate-200 font-semibold text-slate-700">ICU / 108 Emergency Bar</div>
                        <div class="bg-white p-3 rounded-xl border border-slate-200 font-semibold text-slate-700">5-Role Hospital RBAC</div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3 pt-2 border-t border-slate-200">
                    <a href="#templates" class="px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition">
                        Browse 8 Hospital Templates &darr;
                    </a>
                    <a href="{{ url('/admin/login') }}" class="px-4 py-2.5 rounded-xl bg-white border border-slate-300 hover:bg-slate-100 text-slate-800 text-xs font-bold transition">
                        Hospital Admin Login &rarr;
                    </a>
                </div>
            </div>

            {{-- Pharmacy Demo Preview Card --}}
            <div x-show="suiteTab === 'all' || suiteTab === 'pharmacy'"
                 class="rounded-3xl border border-teal-200 bg-gradient-to-br from-teal-50/60 to-white p-7 shadow-sm flex flex-col justify-between gap-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">Pharmacy SaaS &amp; Inventory</span>
                        <span class="text-xs font-mono text-teal-700">4 Themes + Live Color Picker</span>
                    </div>
                    <h3 class="font-heading text-2xl font-extrabold text-navy-950">Live Your Pharmacy With Us</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Searchable medicine stock, automatic QR code labels (SVG/PNG/A4 sheets), supplier purchase entry, bulk CSV/XLSX upload, and isolated Admin + Staff RBAC portals.
                    </p>
                    <div class="grid grid-cols-2 gap-2.5 text-xs">
                        <div class="bg-white p-3 rounded-xl border border-teal-100 font-semibold text-slate-700">Live Stock &amp; QR Lookup</div>
                        <div class="bg-white p-3 rounded-xl border border-teal-100 font-semibold text-slate-700">Bulk CSV / XLSX Import</div>
                        <div class="bg-white p-3 rounded-xl border border-teal-100 font-semibold text-slate-700">Purchase &rarr; Batch Stock</div>
                        <div class="bg-white p-3 rounded-xl border border-teal-100 font-semibold text-slate-700">1-Click Demo Admin/Staff</div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3 pt-2 border-t border-teal-100">
                    <a href="{{ url('/pharmacy') }}" class="px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">
                        Open Pharmacy Storefront &rarr;
                    </a>
                    <a href="{{ url('/demo') }}" class="px-4 py-2.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-xs font-bold transition">
                        1-Click Demo Admin / Staff
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
