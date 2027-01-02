<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Upchar Website Shop — Powered by Bhagirathi Enterprises')</title>
    <meta name="description" content="@yield('description', 'Upchar Website Shop, powered by Bhagirathi Enterprises — 100+ websites delivered across Hospitals, Pharmacies, Pathology Labs, Healthcare Services, Hotel Management, and Custom Business Portals.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 50: '#f0fdfa', 100: '#ccfbf1', 500: '#0d9488', 600: '#0f766e', 700: '#115e59' },
                        navy: { 800: '#1e293b', 900: '#0f172a', 950: '#020617' }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        heading: ['"Bricolage Grotesque"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "Upchar Website Shop",
        "description": "100+ websites delivered across Hospitals, Pharmacies, Pathology Labs, Healthcare Services, Hotel Management, and Custom Business Portals.",
        "parentOrganization": { "@@type": "Organization", "name": "Bhagirathi Enterprises" },
        "telephone": "+91-6393591977",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "Ledhupur",
            "addressLocality": "Varanasi",
            "addressRegion": "Uttar Pradesh",
            "addressCountry": "IN"
        }
    }
    </script>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen flex flex-col">

    <div class="bg-navy-950 text-slate-300 text-xs py-2 px-4 sm:px-8 border-b border-navy-800">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <span><strong class="text-white">Upchar Website Shop</strong> &bull; Powered by <strong class="text-teal-400">Bhagirathi Enterprises</strong></span>
            <a href="tel:+916393591977" class="hover:text-white font-semibold">Support: +91 6393591977</a>
        </div>
    </div>

    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="h-9 w-9 rounded-xl bg-brand-600 text-white flex items-center justify-center font-heading font-extrabold">U</div>
                <div>
                    <div class="font-heading font-bold text-navy-950 leading-none">Upchar Website Shop</div>
                    <div class="text-[11px] text-slate-500">Powered by Bhagirathi Enterprises</div>
                </div>
            </a>

            <nav aria-label="Legal & Info" class="hidden md:flex items-center gap-5 text-xs font-semibold text-slate-600">
                <a href="{{ url('/about') }}" class="hover:text-brand-600 {{ request()->is('about') ? 'text-brand-600 font-bold' : '' }}">About Us</a>
                <a href="{{ url('/terms-and-conditions') }}" class="hover:text-brand-600 {{ request()->is('terms-and-conditions') ? 'text-brand-600 font-bold' : '' }}">Terms &amp; Conditions</a>
                <a href="{{ url('/cancellation-policy') }}" class="hover:text-brand-600 {{ request()->is('cancellation-policy') ? 'text-brand-600 font-bold' : '' }}">Cancellation Policy</a>
                <a href="{{ url('/refund-policy') }}" class="hover:text-brand-600 {{ request()->is('refund-policy') ? 'text-brand-600 font-bold' : '' }}">Refund Policy</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ url('/pharmacy') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100">Pharmacy Store</a>
                <a href="{{ url('/') }}" class="px-3.5 py-1.5 rounded-lg bg-brand-600 text-white text-xs font-bold hover:bg-brand-700">Main Store</a>
            </div>
        </div>
    </header>

    <main class="flex-1 py-12 px-4 sm:px-8">
        @yield('content')
    </main>

    <footer class="bg-navy-950 text-slate-400 py-10 px-4 sm:px-8 border-t border-navy-800 text-xs">
        <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8">
            <div class="space-y-2">
                <div class="font-heading font-bold text-white text-sm">Upchar Website Shop</div>
                <p>Powered by <strong class="text-slate-200">Bhagirathi Enterprises</strong></p>
                <p class="text-slate-400 leading-relaxed">100+ websites delivered for Hospitals, Pharmacies, Pathology Labs, Healthcare Services, Hotel Management &amp; Custom Businesses.</p>
                <p>Ledhupur, Varanasi, Uttar Pradesh, India</p>
                <p>Phone: <a href="tel:+916393591977" class="text-teal-400 font-semibold hover:underline">+91 6393591977</a></p>
            </div>
            <div>
                <div class="font-bold text-white uppercase tracking-wider text-[11px] mb-2">Company &amp; Policies</div>
                <ul class="space-y-1.5">
                    <li><a href="{{ url('/about') }}" class="hover:text-white">About Us</a></li>
                    <li><a href="{{ url('/terms-and-conditions') }}" class="hover:text-white">Terms &amp; Conditions</a></li>
                    <li><a href="{{ url('/cancellation-policy') }}" class="hover:text-white">Cancellation Policy</a></li>
                    <li><a href="{{ url('/refund-policy') }}" class="hover:text-white">Refund Policy</a></li>
                </ul>
            </div>
            <div>
                <div class="font-bold text-white uppercase tracking-wider text-[11px] mb-2">Portals</div>
                <ul class="space-y-1.5">
                    <li><a href="{{ url('/') }}" class="hover:text-white">Hospital Website Store</a></li>
                    <li><a href="{{ url('/pharmacy') }}" class="hover:text-white">Pharmacy SaaS Store</a></li>
                    <li><a href="{{ url('/demo') }}" class="hover:text-white">1-Click Demo Switcher</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-6xl mx-auto pt-6 mt-6 border-t border-navy-900 flex flex-wrap justify-between gap-2 text-[11px]">
            <span>&copy; {{ date('Y') }} Upchar Website Shop &bull; Powered by Bhagirathi Enterprises. All rights reserved.</span>
            <span>Ledhupur, Varanasi, UP, India</span>
        </div>
    </footer>
</body>
</html>
