@extends('layouts.legal')
@section('title', 'Cancellation Policy — Upchar Website Shop (Bhagirathi Enterprises)')
@section('description', 'Cancellation Policy for Upchar Website Shop healthcare, pathology, pharmacy, hotel management, and custom website subscriptions, powered by Bhagirathi Enterprises.')

@section('content')
<div class="max-w-5xl mx-auto grid lg:grid-cols-12 gap-8 items-start">
    <aside class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 sticky top-24 space-y-2 text-xs">
        <div class="font-bold uppercase tracking-wider text-slate-400 mb-2">Table of Contents</div>
        <a href="#before-deploy" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">1. Before Onboarding / Deployment</a>
        <a href="#after-deploy" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">2. After Deployment &amp; Custom Work</a>
        <a href="#recurring" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">3. Recurring SaaS &amp; Hosting Cutoff</a>
        <a href="#how-to-cancel" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">4. How to Submit Cancellation</a>
    </aside>

    <article class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 p-8 space-y-6 text-sm text-slate-700 leading-relaxed shadow-sm">
        <div class="border-b border-slate-100 pb-4">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Service Policy</span>
            <h1 class="font-heading text-3xl font-extrabold text-navy-950 mt-1">Cancellation Policy</h1>
            <p class="text-xs text-slate-400 mt-1">Last Updated: January 2, 2027 &bull; Upchar Website Shop (Powered by Bhagirathi Enterprises)</p>
        </div>

        <section id="before-deploy" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">1. Cancellation Before Onboarding / Deployment</h2>
            <p>Clients may request cancellation before template configuration, custom branding, or domain setup begins. Once confirmed, pending onboarding will be halted immediately.</p>
        </section>

        <section id="after-deploy" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">2. Cancellation After Deployment &amp; Setup Work</h2>
            <p>Where initial setup, theme customization, CSV/XLSX stock import, or custom domain/SSL configuration has already been performed, setup fees for completed work are non-cancellable, while future recurring cycles will be stopped.</p>
        </section>

        <section id="recurring" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">3. Recurring SaaS &amp; Hosting Billing Cutoffs</h2>
            <p>To avoid renewal for the next billing cycle, cancellation requests must be submitted at least <strong>7 days prior</strong> to the renewal date. Access remains active until the end of the current paid period.</p>
        </section>

        <section id="how-to-cancel" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">4. How to Submit a Cancellation Request</h2>
            <p>Call or WhatsApp our support desk at <a href="tel:+916393591977" class="text-brand-600 font-bold">+91 6393591977</a> with your registered business/hospital/pharmacy/hotel name, subdomain/domain, and booking reference. Written confirmation will be provided by <strong>Bhagirathi Enterprises</strong> (Ledhupur, Varanasi, UP, India).</p>
        </section>
    </article>
</div>
@endsection
