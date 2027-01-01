@extends('layouts.pharmacy')
@section('title', 'Contact Us — ' . $tenant->name)

@section('content')
@php $isDark = strtolower($theme['bg_color']) === '#0f172a'; @endphp

<section class="py-12 px-4 sm:px-8 max-w-6xl mx-auto grid lg:grid-cols-12 gap-8">
    <div class="lg:col-span-5 space-y-5">
        <div class="rx-surface rounded-3xl border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }} p-6 space-y-4">
            <h1 class="text-2xl font-extrabold">Contact {{ $tenant->name }}</h1>
            <p class="text-sm opacity-80">{{ $tenant->address }}, {{ $tenant->city }}</p>
            <div class="flex flex-wrap gap-3">
                @if($tenant->phone)
                    <a href="tel:{{ $tenant->phone }}" class="px-4 py-2.5 rounded-xl text-white text-xs font-bold" style="background: var(--rx-primary);">Call {{ $tenant->phone }}</a>
                @endif
                @if($tenant->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $tenant->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold">WhatsApp Desk</a>
                @endif
            </div>
            @if(!empty($tenant->working_hours))
            <div class="pt-3 border-t {{ $isDark ? 'border-slate-700' : 'border-slate-100' }} text-xs space-y-1">
                <div class="font-bold uppercase opacity-60 mb-1">Store Hours</div>
                @foreach($tenant->working_hours as $day => $hours)
                    <div class="flex justify-between"><span>{{ $day }}</span><strong>{{ $hours }}</strong></div>
                @endforeach
            </div>
            @endif
        </div>
        @if($tenant->map_embed)
            <div class="rounded-3xl overflow-hidden border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }}">{!! $tenant->map_embed !!}</div>
        @endif
    </div>

    <div class="lg:col-span-7">
        <div class="rx-surface rounded-3xl border {{ $isDark ? 'border-slate-700' : 'border-slate-200' }} p-6 sm:p-8">
            <h2 class="text-xl font-extrabold mb-4">Send an Inquiry or Medicine Request</h2>
            @if(session('success'))
                <div class="mb-4 p-4 rounded-2xl bg-emerald-100 text-emerald-900 text-sm font-semibold">{{ session('success') }}</div>
            @endif
            <form method="POST" action="{{ route('pharmacy.contact.store', $tenant->slug) }}" class="space-y-4">
                @csrf
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1">Your Name *</label>
                        <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Phone Number *</label>
                        <input type="text" name="phone" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1">Email</label>
                        <input type="email" name="email" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Subject</label>
                        <input type="text" name="subject" placeholder="Medicine availability / Refill" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Message *</label>
                    <textarea name="message" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900" placeholder="List medicine names or your question..."></textarea>
                </div>
                <button type="submit" class="px-6 py-3 rounded-xl text-white font-bold text-sm" style="background: var(--rx-primary);">Submit Inquiry &rarr;</button>
            </form>
        </div>
    </div>
</section>
@endsection
