@extends('layouts.legal')
@section('title', 'About Us — Upchar Website Shop (Bhagirathi Enterprises)')
@section('description', 'Learn about Upchar Website Shop, powered by Bhagirathi Enterprises in Ledhupur, Varanasi — delivering turnkey hospital and pharmacy websites in 48 hours.')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-bold border border-brand-200">About Upchar Website Shop</span>
            <span class="text-xs text-slate-400">Last Updated: January 2, 2027</span>
        </div>
        <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-navy-950">Turnkey Digital Frontdesks for Hospitals &amp; Pharmacies</h1>
        <p class="text-base text-slate-600 leading-relaxed">
            <strong>Upchar Website Shop</strong>, powered by <strong>Bhagirathi Enterprises</strong>, builds and manages ready-to-launch websites and operations portals for hospitals, specialty clinics, and retail pharmacies across India.
        </p>
        <p class="text-sm text-slate-600 leading-relaxed">
            Instead of waiting months for custom agency builds, healthcare providers pick a verified template, connect their doctor OPD rosters or medicine stock &amp; QR label catalogs, and go live on a custom domain or subdomain within 48 hours—backed by role-based staff portals and dedicated onboarding support.
        </p>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-2">
            <h2 class="font-heading font-bold text-lg text-navy-950">Hospital &amp; Clinic Portals</h2>
            <p class="text-xs text-slate-600 leading-relaxed">Specialty-ready hospital websites with doctor OPD schedules, double-booking prevention, automated token queues, 24&times;7 emergency triggers, and 5-role RBAC.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-2">
            <h2 class="font-heading font-bold text-lg text-navy-950">Pharmacy &amp; QR Inventory</h2>
            <p class="text-xs text-slate-600 leading-relaxed">Searchable medicine stock, batch/expiry tracking, supplier purchase entry, bulk CSV/XLSX import, printable A4 QR label sheets, and Sales Reports.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-2">
            <h2 class="font-heading font-bold text-lg text-navy-950">Dedicated Onboarding</h2>
            <p class="text-xs text-slate-600 leading-relaxed">Direct phone and WhatsApp onboarding assistance from our Varanasi operations team to configure domains, SSL, branding, and initial data.</p>
        </div>
    </div>

    <div class="bg-navy-950 text-white rounded-3xl p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="space-y-1">
            <div class="text-xs uppercase tracking-wider text-teal-400 font-bold">Powered by Bhagirathi Enterprises</div>
            <h3 class="font-heading text-xl font-extrabold">Ledhupur, Varanasi, Uttar Pradesh, India</h3>
            <p class="text-xs text-slate-300">Speak directly with our onboarding &amp; support desk for demos, custom domains, or billing help.</p>
        </div>
        <a href="tel:+916393591977" class="px-6 py-3 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-sm shrink-0 text-center">
            Call +91 6393591977
        </a>
    </div>
</div>
@endsection
