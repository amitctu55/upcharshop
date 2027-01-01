@extends('layouts.pharmacy')
@section('title', 'About Us — ' . $tenant->name)

@section('content')
@php $isDark = strtolower($theme['bg_color']) === '#0f172a'; @endphp
<section class="py-12 px-4 sm:px-8 max-w-5xl mx-auto space-y-8">
    <div class="rx-surface rounded-3xl border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }} p-8 space-y-4">
        <span class="text-xs font-bold uppercase tracking-widest rx-primary-text">About {{ $tenant->name }}</span>
        <h1 class="text-3xl font-extrabold">{{ $aboutPage?->title ?? 'Licensed, Cold-Chain Certified Pharmacy' }}</h1>
        <p class="text-sm opacity-80 leading-relaxed">{{ $aboutPage?->subtitle ?? $tenant->tagline }}</p>
        <div class="prose prose-sm max-w-none opacity-90 leading-relaxed">
            {!! nl2br(e($aboutPage?->body ?? 'We are committed to dispensing 100% genuine, batch-verified medicines with strict temperature-controlled storage and qualified pharmacist supervision.')) !!}
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-5">
        <div class="rx-surface rounded-2xl border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }} p-6">
            <div class="text-xs font-bold uppercase opacity-60">Drug License Number</div>
            <div class="text-lg font-extrabold mt-1">{{ $tenant->drug_license_no ?? 'Verified Retail License' }}</div>
            <p class="text-xs opacity-70 mt-2">Compliant with CDSCO &amp; State Drug Control norms.</p>
        </div>
        <div class="rx-surface rounded-2xl border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }} p-6">
            <div class="text-xs font-bold uppercase opacity-60">Pharmacist-in-Charge</div>
            <div class="text-lg font-extrabold mt-1">{{ $tenant->pharmacist_in_charge ?? 'Registered Pharmacist' }}</div>
            <p class="text-xs opacity-70 mt-2">Reg No: {{ $tenant->pharmacist_reg_no ?? 'State Pharmacy Council' }}</p>
        </div>
        <div class="rx-surface rounded-2xl border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }} p-6">
            <div class="text-xs font-bold uppercase opacity-60">Cold-Chain &amp; Quality</div>
            <div class="text-lg font-extrabold mt-1">2&deg;C &ndash; 8&deg;C Monitored</div>
            <p class="text-xs opacity-70 mt-2">Continuous digital logging for insulin, vaccines, and biologics.</p>
        </div>
    </div>
</section>
@endsection
