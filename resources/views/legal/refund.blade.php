@extends('layouts.legal')
@section('title', 'Refund Policy — Upchar Website Shop (Bhagirathi Enterprises)')
@section('description', 'Refund Policy covering eligibility, non-refundable items, duplicate charges, and timelines for Upchar Website Shop healthcare, hospitality, and custom web services.')

@section('content')
<div class="max-w-5xl mx-auto grid lg:grid-cols-12 gap-8 items-start">
    <aside class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 sticky top-24 space-y-2 text-xs">
        <div class="font-bold uppercase tracking-wider text-slate-400 mb-2">Table of Contents</div>
        <a href="#eligibility" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">1. Eligibility Window</a>
        <a href="#non-refundable" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">2. Non-Refundable Items</a>
        <a href="#duplicates" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">3. Duplicate Charges</a>
        <a href="#timelines" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">4. Processing Timelines</a>
        <a href="#escalation" class="block py-1 text-slate-700 hover:text-brand-600 font-semibold">5. Escalation Contact</a>
    </aside>

    <article class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 p-8 space-y-6 text-sm text-slate-700 leading-relaxed shadow-sm">
        <div class="border-b border-slate-100 pb-4">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Billing &amp; Refunds</span>
            <h1 class="font-heading text-3xl font-extrabold text-navy-950 mt-1">Refund Policy</h1>
            <p class="text-xs text-slate-400 mt-1">Last Updated: January 2, 2027 &bull; Upchar Website Shop (Powered by Bhagirathi Enterprises)</p>
        </div>

        <section id="eligibility" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">1. Eligibility Window</h2>
            <p>Full or partial refunds are eligible if requested within <strong>7 days of payment</strong> and before custom website deployment, domain registration, or onboarding configuration has been completed.</p>
        </section>

        <section id="non-refundable" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">2. Non-Refundable Items</h2>
            <ul class="list-disc pl-5 space-y-1">
                <li>Completed custom website setup, healthcare/pathology/hotel portal branding, or bulk inventory/data import work.</li>
                <li>Third-party domain name registrations, SSL fees, or SMS/API usage credits.</li>
                <li>Past or partially used monthly/annual SaaS billing cycles.</li>
            </ul>
        </section>

        <section id="duplicates" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">3. Duplicate-Charge Resolution</h2>
            <p>If you were charged twice due to a payment gateway or network error, the duplicate amount is 100% refundable upon verification of the transaction ID.</p>
        </section>

        <section id="timelines" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">4. Refund Processing Timelines &amp; Methods</h2>
            <p>Approved refunds are processed within <strong>5–7 business days</strong> back to the original payment method (UPI, bank transfer, or card) used at checkout.</p>
        </section>

        <section id="escalation" class="space-y-2">
            <h2 class="font-heading text-lg font-bold text-navy-950">5. Escalation Contact Details</h2>
            <p>To request a refund or resolve a billing dispute, contact <strong>Bhagirathi Enterprises</strong> (Ledhupur, Varanasi, Uttar Pradesh, India) at <a href="tel:+916393591977" class="text-brand-600 font-bold">+91 6393591977</a>.</p>
        </section>
    </article>
</div>
@endsection
