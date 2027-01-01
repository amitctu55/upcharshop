{{-- Combined Architecture & RBAC Section (Hospital 5-Role + Pharmacy Admin/Staff RBAC) --}}
<section id="combined-rbac" class="py-16 sm:py-20 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-10">
        <div class="text-center max-w-3xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Enterprise Multi-Tenant Architecture</span>
            <h2 class="font-heading text-3xl sm:text-4xl font-extrabold text-navy-950 mt-1">
                Unified RBAC, Database CMS &amp; OPD-to-Pharmacy Flow
            </h2>
            <p class="text-sm text-slate-600 mt-2">
                Every hospital and pharmacy tenant runs on isolated, `tenant_id`-scoped relational tables with strict role-based access control and audit logging.
            </p>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 space-y-3">
                <span class="px-2.5 py-1 rounded-full bg-brand-100 text-brand-800 text-[11px] font-bold">Hospital 5-Role RBAC</span>
                <h3 class="font-heading font-bold text-lg text-navy-950">Hospital Staff Panels</h3>
                <ul class="text-xs text-slate-600 space-y-1.5">
                    <li>&bull; <strong>Super Admin:</strong> Multi-hospital provisioning &amp; domains</li>
                    <li>&bull; <strong>Hospital Admin:</strong> Full CMS, doctors, gallery &amp; staff</li>
                    <li>&bull; <strong>Doctor:</strong> Own OPD schedule &amp; patient appointments</li>
                    <li>&bull; <strong>Receptionist:</strong> Token booking, frontdesk &amp; inquiries</li>
                    <li>&bull; <strong>Content Editor:</strong> Pages, news posts, FAQs &amp; banners</li>
                </ul>
            </div>

            <div class="rounded-3xl border border-teal-200 bg-teal-50/40 p-6 space-y-3">
                <span class="px-2.5 py-1 rounded-full bg-teal-100 text-teal-800 text-[11px] font-bold">Pharmacy Admin + Staff RBAC</span>
                <h3 class="font-heading font-bold text-lg text-navy-950">Role-Scoped Pharmacy Panels</h3>
                <ul class="text-xs text-slate-600 space-y-1.5">
                    <li>&bull; <strong>Pharmacy Admin:</strong> Full CMS, theme/colors, RBAC &amp; procurement</li>
                    <li>&bull; <strong>Purchase Staff:</strong> Supplier invoices, batch expiry &amp; CSV/XLSX bulk upload</li>
                    <li>&bull; <strong>Dispenser Staff:</strong> Medicine lookup, QR export &amp; inquiry follow-up</li>
                    <li>&bull; <strong>Content Staff:</strong> Gallery uploads/captions &amp; inquiry viewing</li>
                </ul>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 space-y-3">
                <span class="px-2.5 py-1 rounded-full bg-indigo-100 text-indigo-800 text-[11px] font-bold">Cross-Module Integration</span>
                <h3 class="font-heading font-bold text-lg text-navy-950">OPD &rarr; Pharmacy Stock Sync</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Hospitals with in-house dispensaries can link their OPD appointment desk directly to their Upchar.shop Pharmacy storefront—allowing patients to check prescribed salt availability, scan medicine QR codes, and place WhatsApp refill requests seamlessly.
                </p>
                <div class="pt-2 flex gap-2">
                    <a href="{{ url('/admin/login') }}" class="text-xs font-bold text-brand-600 hover:underline">Hospital Login &rarr;</a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ url('/demo') }}" class="text-xs font-bold text-teal-700 hover:underline">Pharmacy Demo &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>
