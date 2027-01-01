<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $tenant->name . ' — Verified Pharmacy')</title>
    <meta name="description" content="{{ $tenant->seo['description'] ?? $tenant->tagline }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Merriweather:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --rx-primary: {{ $theme['primary_color'] }};
            --rx-secondary: {{ $theme['secondary_color'] }};
            --rx-bg: {{ $theme['bg_color'] }};
            --rx-surface: {{ $theme['surface_color'] }};
        }
        body {
            background-color: var(--rx-bg);
            font-family: '{{ $theme['font_family'] }}', system-ui, sans-serif;
        }
        .rx-surface { background-color: var(--rx-surface); }
        .rx-primary-bg { background-color: var(--rx-primary); }
        .rx-primary-text { color: var(--rx-primary); }
        [x-cloak] { display: none !important; }
    </style>
</head>
@php
    $isDark = strtolower($theme['bg_color']) === '#0f172a';
    $querySuffix = request()->only(['theme', 'primary', 'secondary', 'bg', 'surface', 'font', 'header_style']);
@endphp
<body class="min-h-screen flex flex-col {{ $isDark ? 'text-slate-100' : 'text-slate-900' }} antialiased">

    {{-- Top Info Strip --}}
    <div class="text-white text-xs py-2 px-4 sm:px-8" style="background: var(--rx-secondary);">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                @if($tenant->drug_license_no)
                    <span>DL No: <strong>{{ $tenant->drug_license_no }}</strong></span>
                @endif
                @if($tenant->pharmacist_in_charge)
                    <span class="hidden sm:inline">&bull; Pharmacist: <strong>{{ $tenant->pharmacist_in_charge }}</strong></span>
                @endif
            </div>
            <div class="flex items-center gap-4">
                @if($tenant->phone)
                    <a href="tel:{{ $tenant->phone }}" class="hover:underline">Call: {{ $tenant->phone }}</a>
                @endif
                <a href="{{ url('/pharmacy') }}" class="text-teal-300 hover:underline">Powered by Upchar.shop</a>
            </div>
        </div>
    </div>

    {{-- Storefront Header --}}
    <header class="sticky top-0 z-30 border-b {{ $isDark ? 'border-slate-700' : 'border-slate-200' }} rx-surface shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 {{ ($theme['header_style'] ?? 'classic') === 'compact' ? 'py-2.5' : 'py-4' }} flex {{ ($theme['header_style'] ?? 'classic') === 'centered' ? 'flex-col gap-3 text-center' : 'items-center justify-between gap-4' }}">
            <a href="{{ route('pharmacy.home', array_merge(['tenant' => $tenant->slug], $querySuffix)) }}" class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl text-white flex items-center justify-center font-extrabold text-base shadow-sm" style="background: var(--rx-primary);">
                    {{ strtoupper(substr($tenant->name, 0, 2)) }}
                </div>
                <div class="text-left">
                    <div class="font-extrabold text-lg leading-tight">{{ $tenant->name }}</div>
                    <div class="text-xs opacity-70">{{ $tenant->tagline }}</div>
                </div>
            </a>

            <nav class="flex flex-wrap items-center justify-center gap-5 text-sm font-semibold">
                <a href="{{ route('pharmacy.home', array_merge(['tenant' => $tenant->slug], $querySuffix)) }}" class="hover:opacity-75">Catalog</a>
                <a href="{{ route('pharmacy.about', array_merge(['tenant' => $tenant->slug], $querySuffix)) }}" class="hover:opacity-75">About Us</a>
                <a href="{{ route('pharmacy.gallery', array_merge(['tenant' => $tenant->slug], $querySuffix)) }}" class="hover:opacity-75">Gallery</a>
                <a href="{{ route('pharmacy.contact', array_merge(['tenant' => $tenant->slug], $querySuffix)) }}" class="hover:opacity-75">Contact</a>
                <a href="{{ url('/pharmacy-admin/login') }}" class="px-3.5 py-1.5 rounded-xl text-white text-xs font-bold" style="background: var(--rx-primary);">
                    Staff Portal
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 border-t {{ $isDark ? 'border-slate-800 bg-slate-950' : 'border-slate-200 bg-white' }} py-8 px-4 sm:px-8 text-xs">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 opacity-80">
            <div>&copy; {{ date('Y') }} <strong>{{ $tenant->name }}</strong> &bull; {{ $tenant->address }}, {{ $tenant->city }}</div>
            <div>Built on <a href="{{ url('/pharmacy') }}" class="font-bold underline">Upchar.shop</a> (Workboat Media Private Limited)</div>
        </div>
    </footer>

    {{-- Floating Live Demo Customizer for Demo Tenants --}}
    @if($tenant->is_demo)
    <div x-data="{ open: false }" class="fixed bottom-4 right-4 z-40">
        <button @click="open = !open" class="px-4 py-2.5 rounded-full bg-slate-900 text-white text-xs font-bold shadow-xl border border-slate-700 flex items-center gap-2">
            <span class="h-2.5 w-2.5 rounded-full" style="background: var(--rx-primary);"></span>
            Live Demo Customizer
        </button>
        <div x-show="open" x-cloak class="mt-2 w-72 rounded-2xl bg-white text-slate-900 border border-slate-200 shadow-2xl p-4 space-y-3 text-xs">
            <div class="font-bold text-slate-900 flex items-center justify-between">
                <span>Switch Theme Live</span>
                <button @click="open = false" class="text-slate-400">&times;</button>
            </div>
            <div class="grid grid-cols-2 gap-1.5">
                @foreach(\App\Models\TenantThemeConfig::THEMES as $k => $t)
                    <a href="{{ request()->fullUrlWithQuery(['theme' => $k, 'primary' => $t['primary_color'], 'secondary' => $t['secondary_color'], 'bg' => $t['bg_color'], 'surface' => $t['surface_color'], 'font' => $t['font_family']]) }}"
                       class="p-2 rounded-lg border text-left hover:bg-slate-50 {{ $theme['theme_key'] === $k ? 'border-teal-600 bg-teal-50 font-bold' : 'border-slate-200' }}">
                        {{ $t['name'] }}
                    </a>
                @endforeach
            </div>
            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ url('/pharmacy') }}#live-customizer" class="text-teal-600 font-bold hover:underline">&larr; Back to Upchar.shop</a>
                <a href="{{ url('/pharmacy-admin/login') }}" class="text-slate-600 font-semibold hover:underline">Admin Login</a>
            </div>
        </div>
    </div>
    @endif
</body>
</html>
