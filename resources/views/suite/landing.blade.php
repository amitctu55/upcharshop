<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upchar.shop &bull; Modern Healthcare &amp; Pharmacy SaaS Suite</title>
    <meta name="description" content="Launch your Hospital Digital Frontdesk and Pharmacy Inventory Storefront in 48 hours with Upchar.shop by Workboat Media Private Limited.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
</head>
<body>
    <div class="scroll-progress-bar" aria-hidden="true"></div>

    @include('suite.partials.header')

    <main id="main-content">
        @include('suite.partials.hero')
        @include('suite.partials.pillars')
        @include('suite.partials.demos')
        @include('suite.partials.intake')
    </main>

    {{-- GSAP + ScrollTrigger (Method 6) --}}
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
    <script type="module">
        import { initHeroThree } from '{{ asset('js/hero-three.js') }}';
        import { initScrollAndInteractions } from '{{ asset('js/scroll-motion.js') }}';

        window.addEventListener('DOMContentLoaded', () => {
            initHeroThree('hero-three-canvas');
            initScrollAndInteractions();
        });
    </script>
</body>
</html>
