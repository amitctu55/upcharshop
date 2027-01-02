@extends('layouts.legal')
@section('title', 'Terms & Conditions — Upchar Website Shop (Bhagirathi Enterprises)')
@section('description', 'Terms and Conditions governing Upchar Website Shop (Bhagirathi Enterprises) across healthcare, pathology, pharmacy, hotel management, and custom websites.')

@section('content')
<div class="max-w-5xl mx-auto grid lg:grid-cols-12 gap-8 items-start">
    <aside class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 sticky top-24 space-y-2 text-xs">
        <div class="font-bold uppercase tracking-wider text-slate-400 mb-2">Table of Contents</div>
        <a href="#acceptance" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">1. Acceptance &amp; Scope</a>
        <a href="#accounts" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">2. Accounts &amp; RBAC Security</a>
        <a href="#domains" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">3. Custom Domains &amp; SSL</a>
        <a href="#acceptable-use" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">4. Acceptable Use &amp; Compliance</a>
        <a href="#ip" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">5. Intellectual Property</a>
        <a href="#liability" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">6. Third-Party &amp; Liability</a>
        <a href="#governing-law" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">7. Governing Law &amp; Contact</a>
    </aside>

    <article class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 p-8 space-y-6 text-sm text-slate-700 leading-relaxed shadow-sm">
        <div class="border-b border-slate-100 pb-4">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Legal Agreement</span>
            <h1 class="font-heading text-3xl font-extrabold text-navy-950 mt-1">Terms &amp; Conditions</h1>
            <p class="text-xs text-slate-400 mt-1">Last Updated: January 2, 2027 &bull; Upchar Website Shop (Powered by Bhagirathi Enterprises)</p>
        </div>

        <section id="acceptance" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">1. Acceptance &amp; Scope</h2>
            <p>By accessing or subscribing to <strong>Upchar Website Shop</strong> (operated and powered by <strong>Bhagirathi Enterprises</strong>, Ledhupur, Varanasi, Uttar Pradesh, India), you agree to these Terms &amp; Conditions on behalf of your hospital, clinic, pharmacy, pathology lab, hotel, or custom business portal.</p>
        </section>

        <section id="accounts" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">2. Accounts &amp; RBAC Responsibilities</h2>
            <p>Tenant administrators are responsible for maintaining the confidentiality of login credentials, assigning appropriate Role-Based Access Control (RBAC) permissions to staff, and revoking access when staff leave.</p>
        </section>

        <section id="domains" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">3. Custom Domains, Subdomains &amp; SSL</h2>
            <p>Subdomains under our platform are provisioned as part of active subscriptions. For custom domains, clients must maintain valid domain registration and DNS records pointing to our servers; SSL certificates are provisioned subject to DNS propagation.</p>
        </section>

        <section id="acceptable-use" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">4. Acceptable Use &amp; Sector Compliance</h2>
            <p>Clients must provide accurate business, Drug License, diagnostic accreditation, or hospitality registration details where applicable. The platform may not be used to dispense prohibited substances, send spam, or violate applicable Indian healthcare, hospitality, and data protection laws.</p>
        </section>

        <section id="ip" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">5. Intellectual Property</h2>
            <p>All platform source code, templates, QR engines, and UI components remain the intellectual property of <strong>Bhagirathi Enterprises</strong>. Clients retain full ownership of their uploaded logos, photos, medicine catalogs, and patient inquiry records.</p>
        </section>

        <section id="liability" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">6. Third-Party Services &amp; Liability</h2>
            <p>Upchar Website Shop integrates with external networks (SMS gateways, WhatsApp links, domain registrars, DNS). Bhagirathi Enterprises is not liable for outages caused by third-party telecom/DNS providers or indirect business losses.</p>
        </section>

        <section id="governing-law" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">7. Governing Law &amp; Contact</h2>
            <p>These terms are governed by the laws of India, with exclusive jurisdiction in the courts of <strong>Varanasi, Uttar Pradesh</strong>. For questions, contact <strong>Bhagirathi Enterprises</strong> at Ledhupur, Varanasi, UP, India, or call <a href="tel:+916393591977" class="text-brand-600 font-bold">+91 6393591977</a>.</p>
        </section>
    </article>
</div>
@endsection
